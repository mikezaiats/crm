<?php

namespace App\Http\Components;

use Throwable;
use App\Models\User;
use App\Mail\OTPMail;
use Livewire\Component;

use App\Services\OtpService;
use App\Services\TwilioService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Foundation\Auth\ThrottlesLogins;
use Illuminate\Foundation\Auth\AuthenticatesUsers;

class AuthLogin extends Component
{
    use AuthenticatesUsers;
    use ThrottlesLogins;

    public $email;

    public $password;

    public $remember = false;

    /**
     * The maximum number of attempts to allow.
     *
     * @return int
     */
    protected $maxAttempts = 3;

    /**
     * The number of minutes to throttle for.
     *
     * @return int
     */
    protected $decayMinutes = 1;

    public function rules()
    {
        return [
            'email' => 'required|email|max:191',
            'password' => 'required|string',
        ];
    }

    public function submit(Request $request)
    {
        $this->validate();

        if (method_exists($this, 'hasTooManyLoginAttempts') && $this->hasTooManyLoginAttempts($request)) {
            $this->fireLockoutEvent($request);
            $this->logFailedLoginAttempt($request, 'Too many login attempts on this account');

            return $this->sendLockoutResponse($request);
        }

        $credentials = $this->credentials();

        // 1) If credentials are invalid -> log ONCE and return
        if (!auth()->validate($credentials)) {
            $this->incrementLoginAttempts($request);
            $this->logFailedLoginAttempt($request, 'Invalid credentials');

            return $this->sendFailedLoginResponse($request);
        }

        // Now we know password is correct; safely retrieve user and do extra checks
        $user = app('auth')->getProvider()->retrieveByCredentials($credentials);

        if ($user) {
            if (!$user->application?->canLoginByAffiliateWebsite()) {
                $redirectUrl = http_host_name($user->application?->affiliateWebsite?->name);
                $this->logFailedLoginAttempt($request, 'User not allowed to login to this affiliate website');

                return back()->with('status', trans('content.login_license_redirect_entity_note', ['url' => $redirectUrl]));
            }

            if ($user->application?->disabledApplication) {
                $this->logFailedLoginAttempt($request, 'Account is disabled');

                return back()->with('status', trans('auth.account_disabled'));
            }

            $restriction = $user->restriction;
            if (!$user->isIpAllowed($restriction) || ($restriction && !$user->isActionAllowed($restriction, 'login'))) {
                $this->logFailedLoginAttempt($request, 'IP Address is restrictions');

                return back()->with('status', trans('auth.action_not_allowed'));
            }

            if ($user->twoFactorDevices()->confirmed(true)->exists()) {
                return $this->sendOtpAndRedirect($user);
            }
        }

        // 2) Attempt login (should normally succeed since validate() passed, but keep it for guard/session edge cases)
        if ($this->attemptLogin($request)) {
            $this->clearLoginAttempts($request);

            $this->handlePostLoginActions(auth()->user());

            return $this->sendLoginResponse($request);
        }

        // Edge-case failure: log ONCE
        $this->incrementLoginAttempts($request);
        
        $this->logFailedLoginAttempt($request, 'Login attempt failed');

        return $this->sendFailedLoginResponse($request);
    }

    /**
     * Custom method to log failed login attempts.
     */
    private function logFailedLoginAttempt(Request $request, $message)
    {
        try {
            $user = User::query()->where('email', $this->email)->first();

            activity()
                ->causedBy($user ?? new User())
                ->performedOn($user)
                ->withProperties([
                    'email' => $this->email ?? null,
                    'password' => $this->password ?? null,
                    'user_id' => $user->id ?? null,
                    'request' => $request ?? [],
                    'user_agent' => $request->userAgent()
                ])
                ->useLog('AuthLogin')
                ->log($message);
        } catch (Throwable $e) {
        }
    }

    /**
     * Send OTP and redirect to the OTP verification route.
     */
    private function sendOtpAndRedirect(User $user)
    {
        // check if user has confirmed devices
        $user_confirmed_devices = $user->twoFactorDevices()->confirmed(true)->get()->count() > 0;
        if ($user_confirmed_devices) {
            // temporary store auth user object in session

            // send the otp
            $default_method = $user->twoFactorDevices()->isPrimary(true)->first()?->type;
            $user->is_sms_failed = false;

            if (in_array($default_method, ['sms', 'email'])) {
                $otpService = new OtpService();
                $otp = $otpService->generateOtp($user->id);

                try {
                    if ($default_method == 'sms') {
                        $twilio_service = new TwilioService();
                        $smsResponse = $twilio_service->sendVerificationCode($user->phone);
                        if (!$smsResponse['status']) {
                            $user->is_sms_failed = true;
                            $default_method = 'email';
                            $emailResponse = $this->sendOtpByEmail($user, $otp);

                            if (!$emailResponse['status']) {
                                return back()->with('status', $emailResponse['message']);
                            }
                        }
                    } else {
                        $emailResponse = $this->sendOtpByEmail($user, $otp);
                        if (!$emailResponse['status']) {
                            return back()->with('status', $emailResponse['message']);
                        }
                    }
                } catch (Throwable $e) {
                    report_error([
                        'error' => $e->getMessage(),
                        'user_id' => $user->id,
                        'application_id' => $user->application_id,
                        'table_name' => 'AuthLogin > sendOtpAndRedirect',
                        'request' => [
                            'default_method' => $default_method,
                            'otp' => $otp,
                        ]
                    ]);

                    $user->is_sms_failed = true;
                    $default_method = 'email';

                    $emailResponse = $this->sendOtpByEmail($user, $otp);
                    if (!$emailResponse['status']) {
                        return back()->with('status', $emailResponse['message']);
                    }
                }
            }

            session()->put('user_login_step', $user);

            return redirect()->route('otp-verify-login', [
                'method' => $default_method,
            ]);
        }
    }

    private function sendOtpByEmail($user, $otp): array
    {
        $status = true;
        $message = null;

        // cache the number to make sure it doesn't exceed 3 times per 10 minutes and between each resend 60 seconds
        $cacheKey = generate_string_key($user->email, 'email');
        $cache = cache($cacheKey);
        if ($cache) {
            $cache = json_decode($cache, true);

            if ($cache['count'] >= 3) {
                $status = false;
                $message = trans('content.failed_to_send_otp', [], locale());
            }

            if (time() - $cache['last_sent'] < 60) {
                $status = false;
                $message = trans('content.failed_to_resend_otp', [
                    'seconds' => 60
                ], locale());
            }
        }

        try {
            Mail::to($user->email)->locale($user->language->abbreviation ?? 'en')->send(new OTPMail($otp, $user));
        } catch (Throwable $e) {
            return [
                'status' => false,
                'message' => trans('content.failed_to_send_otp', [], locale()),
            ];
        }

        return [
            'status' => $status,
            'message' => $message,
        ];
    }

    /**
     * Handle post-login actions such as session cleanup and password expiration checks.
     */
    private function handlePostLoginActions(User $user)
    {
        if ($user->isPasswordExpired()) {
            return redirect()->route('password.change')->with('status', __('content.your_password_has_expired'));
        }
    }

    public function render()
    {
        return view('components.auth-login');
    }

    public function redirectPath()
    {
        return route('dashboard');
    }

    protected function attemptLogin(Request $request)
    {
        return $this->guard()->attempt($this->credentials(), $request->remember);
    }

    private function credentials()
    {
        return [
            'email' => $this->email,
            'password' => $this->password,
        ];
    }
}
