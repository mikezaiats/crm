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

    public string $email = '';

    public string $password = '';

    public bool $remember = false;

    /**
     * The maximum number of attempts to allow.
     */
    protected int $maxAttempts = 3;

    /**
     * The number of minutes to throttle for.
     */
    protected int $decayMinutes = 1;

    public function rules(): array
    {
        return [
            'email' => 'required|email|max:191',
            'password' => 'required|string',
            'remember' => 'boolean',
        ];
    }

    /**
     * Required by ThrottlesLogins / AuthenticatesUsers.
     */
    public function username(): string
    {
        return 'email';
    }

    public function submit(Request $request)
    {
        $this->validate();

        // Ensure the request contains what throttling expects
        $request->merge([$this->username() => $this->email]);

        if (method_exists($this, 'hasTooManyLoginAttempts') && $this->hasTooManyLoginAttempts($request)) {
            $this->fireLockoutEvent($request);
            $this->logFailedLoginAttempt($request, 'Too many login attempts on this account');

            return $this->sendLockoutResponse($request);
        }

        $credentials = $this->credentials();

        // If credentials are invalid -> log ONCE and return
        if (!auth()->validate($credentials)) {
            $this->incrementLoginAttempts($request);
            $this->logFailedLoginAttempt($request, 'Invalid credentials');

            return $this->sendFailedLoginResponse($request);
        }

        // Now we know password is correct; safely retrieve user and do extra checks
        /** @var User|null $user */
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

            // If user has a confirmed primary 2FA device -> go OTP flow before logging in
            if ($user->twoFactorDevices()->confirmed(true)->isPrimary(true)->exists()) {
                return $this->sendOtpAndRedirect($user);
            }
        }

        // Attempt login (should normally succeed since validate() passed, but keep it for guard/session edge cases)
        if ($this->attemptLogin($request)) {
            $this->clearLoginAttempts($request);

            $postLoginResponse = $this->handlePostLoginActions(auth()->user());
            if ($postLoginResponse) {
                return $postLoginResponse;
            }

            return $this->sendLoginResponse($request);
        }

        // Edge-case failure: log ONCE
        $this->incrementLoginAttempts($request);

        $this->logFailedLoginAttempt($request, 'Login attempt failed');

        return $this->sendFailedLoginResponse($request);
    }

    /**
     * Custom method to log failed login attempts.
     * SECURITY: never log plaintext passwords or the full Request object.
     */
    private function logFailedLoginAttempt(Request $request, string $message): void
    {
        try {
            $user = User::query()->where('email', $this->email)->first();

            activity()
                ->causedBy($user ?? new User())
                ->performedOn($user)
                ->withProperties([
                    'email' => $this->email ?: null,
                    'user_id' => $user?->id,
                    'ip' => $request->ip(),
                    'user_agent' => $request->userAgent(),
                ])
                ->useLog('AuthLogin')
                ->log($message);
        } catch (Throwable $e) {
            report_error(['table_name' => 'auth_login_activity_log'], $e);
        }
    }

    /**
     * Send OTP and redirect to the OTP verification route.
     */
    private function sendOtpAndRedirect(User $user)
    {
        // must have confirmed devices
        $hasConfirmedDevices = $user->twoFactorDevices()->confirmed(true)->exists();
        if (!$hasConfirmedDevices) {
            // no confirmed device: proceed with normal login path (submit will continue)
            return;
        }

        // Choose default method from confirmed+primary
        $default_method = $user->twoFactorDevices()
            ->confirmed(true)
            ->isPrimary(true)
            ->value('type');

        // Fallback
        if (!in_array($default_method, ['sms', 'email'], true)) {
            $default_method = 'email';
        }

        $user->is_sms_failed = false;

        $otpService = new OtpService();
        $otp = $otpService->generateOtp($user->id);

        try {
            if ($default_method === 'sms') {
                $twilio_service = new TwilioService();
                $smsResponse = $twilio_service->sendVerificationCode($user->phone);

                if (empty($smsResponse['status'])) {
                    // SMS failed -> fallback to email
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
                ],
            ]);

            // Fail-safe: fallback to email
            $user->is_sms_failed = true;
            $default_method = 'email';

            $emailResponse = $this->sendOtpByEmail($user, $otp);
            if (!$emailResponse['status']) {
                return back()->with('status', $emailResponse['message']);
            }
        }

        session()->put('user_login_step', $user);

        return redirect()->route('otp-verify-login', [
            'method' => $default_method,
        ]);
    }

    private function sendOtpByEmail(User $user, string $otp): array
    {
        $cacheKey = generate_string_key($user->email, 'email');
        $cached = cache($cacheKey);

        $data = $cached ? json_decode($cached, true) : null;
        if (!is_array($data)) {
            $data = ['count' => 0, 'last_sent' => 0];
        }

        // 3 times per 10 minutes
        if (($data['count'] ?? 0) >= 3) {
            return [
                'status' => false,
                'message' => trans('content.failed_to_send_otp', [], locale()),
            ];
        }

        // Between each resend 60 seconds
        if (time() - (int) ($data['last_sent'] ?? 0) < 60) {
            return [
                'status' => false,
                'message' => trans('content.failed_to_resend_otp', [
                    'seconds' => 60,
                ], locale()),
            ];
        }

        try {
            Mail::to($user->email)
                ->locale($user->language->abbreviation ?? 'en')
                ->send(new OTPMail($otp, $user));
        } catch (Throwable $e) {
            report_error(['table_name' => 'send_otp_mail'], $e);

            return [
                'status' => false,
                'message' => trans('content.failed_to_send_otp', [], locale()),
            ];
        }

        // update cache window (10 minutes)
        $data['count'] = ((int) ($data['count'] ?? 0)) + 1;
        $data['last_sent'] = time();
        cache()->put($cacheKey, json_encode($data), now()->addMinutes(10));

        return [
            'status' => true,
            'message' => null,
        ];
    }

    /**
     * Handle post-login actions such as session cleanup and password expiration checks.
     * Return a response if we need to interrupt normal flow.
     */
    private function handlePostLoginActions(User $user)
    {
        if ($user->isPasswordExpired()) {
            // Safer to logout and force change
            Auth::logout();

            request()->session()->invalidate();
            request()->session()->regenerateToken();

            return redirect()
                ->route('password.change')
                ->with('status', __('content.your_password_has_expired'));
        }

        return;
    }

    public function render()
    {
        return view('components.auth-login');
    }

    public function redirectPath(): string
    {
        return route('dashboard');
    }

    protected function attemptLogin(Request $request): bool
    {
        return $this->guard()->attempt($this->credentials(), (bool) $this->remember);
    }

    private function credentials(): array
    {
        return [
            'email' => $this->email,
            'password' => $this->password,
        ];
    }
}
