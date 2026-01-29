<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\OTPMail;
use App\Models\Country;
use App\Models\User2FADevice;
use App\Models\UserVerification;
use App\Services\OtpService;
use App\Services\TwilioService;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Propaganistas\LaravelPhone\PhoneNumber;
use Throwable;
use Twilio\Exceptions\TwilioException;

class TwoFactorController extends Controller
{
    protected $otpService;

    protected $twilioService;

    public function __construct(OtpService $otpService, TwilioService $twilioService)
    {
        $this->otpService = $otpService;
        $this->twilioService = $twilioService;
    }

    public function currentUser2FADevices(): JsonResponse
    {
        $user = auth()->user();

        $devices = $user->twoFactorDevices()->get()->toArray();

        $affiliateWebsiteId = $user->application?->affiliate_website_id ?? null;

        $validPhone = false;

        $otpChannels = Country::query()
            ->where('id', $user->country_id)
            ->when(!empty($affiliateWebsiteId), function ($query) use ($affiliateWebsiteId) {
                $query->where(function ($query) use ($affiliateWebsiteId) {
                    $query->whereJsonContains('websites', (string) $affiliateWebsiteId)
                        ->orWhereJsonContains('nationalities_websites', (string) $affiliateWebsiteId);
                });
            })
            ->value('otp_verification_channels') ?? [];

        $availableMethods = [
            [
                'type' => 'email',
                'name' => 'Email'
            ],[
                'type' => 'app',
                'name' => '2FA App'
            ], [
                'type' => 'sms',
                'name' => 'SMS'
            ]
        ];

        try {
            $phone = convert_to_e164($user->phone);
            if ($phone) {
                $validPhone = (new PhoneNumber($phone))->isValid();
            }
        } catch (Throwable $e) {
        }

        // remove sms type
        $disableSmsOtp = $validPhone && in_array('sms', $otpChannels, true) && !$user->can('access-employee-account');
        if ($disableSmsOtp) {
            $availableMethods = array_values(array_filter(
                $availableMethods,
                fn ($method) => $method['type'] !== 'sms'
            ));
        }

        return response()->json(['data' => [
            'available' => $availableMethods,
            'current' => $devices,
            'user' => [
                'phone' => $user->phone,
                'email' => $user->email,
            ]
        ]]);
    }

    public function enableUser2FA(): JsonResponse
    {
        $user = auth()->user();

        if ($user?->twoFactorDevices()->type('app')->count() > 0) {
            # get qr code url
            if ($user->twoFactorDevices()->type('app')->first()->confirmed) {
                return response()->json([
                    'message' => 'OTP is already confirmed.',
                    'confirmed' => 1
                ], 401);
            } else {
                $user->twoFactorDevices()->type('app')->delete();
            }
        }

        $device = new User2FADevice();
        $device->user_id = $user->id;
        $device->type = 'app';
        $device->secret = $this->otpService->generate2FASecret();
        $device->save();

        $qrCodeUrl = $this->otpService->getQRCodeURL($device->secret, $user->email);

        return response()->json([
            'qr_code_url' => $qrCodeUrl,
            'secret' => $user->twoFactorDevices()->type('app')->first()->secret,
            'data' => $device->toArray(),
            'message' => '2FA enabled successfully.',
            'confirmed' => 0
        ]);
    }

    public function enableUserSmsOTP(Request $request): JsonResponse
    {
        $user = auth()->user();

        if ($user?->twoFactorDevices()->type('sms')->count() > 0) {
            # delete existing device and create new one
            if ($user->twoFactorDevices()->type('sms')->first()->confirmed) {
                return response()->json([
                    'message' => 'OTP is already confirmed.',
                    'confirmed' => 1
                ], 401);
            } else {
                $user->twoFactorDevices()->type('sms')->delete();
            }
        }

        $device = new User2FADevice();
        $device->user_id = $user->id;
        $device->type = 'sms';
        $device->phone_number = convert_to_e164($user->phone);
        $device->save();

        try {
            $this->twilioService->sendVerificationCode($user->phone);
        } catch (TwilioException $e) {
            return response()->json([
                'error' => trans('content.failed_to_send_otp', [], locale()),
                'confirmed' => 0
            ], 500);
        }

        return response()->json([
            'data' => $device->toArray(),
            'message' => 'OTP enabled successfully.'
        ]);
    }

    public function enableUserEmailOTP(Request $request)
    {
        $user = auth()->user();

        if ($user?->twoFactorDevices()->type('email')->count() > 0) {
            # delete existing device and create new one
            if ($user->twoFactorDevices()->type('email')->first()->confirmed) {
                return response()->json([
                    'message' => 'OTP is already confirmed.',
                    'confirmed' => 1
                ], 401);
            } else {
                $user->twoFactorDevices()->type('email')->delete();
            }
        }

        $device = new User2FADevice();
        $device->user_id = $user->id;
        $device->type = 'email';
        $device->email = $user->email;
        $device->save();

        $otp = $this->otpService->generateOtp($user->id);

        try {
            # cache the number to make sure it doesn't exceed 3 times per 10 minutes and between each resend 60 seconds
            $cacheKey = 'email_' . $user->email;
            $cache = cache($cacheKey);
            if ($cache) {
                $cache = json_decode($cache, true);
                if ($cache['count'] >= 3) {
                    return response()->json(['error' => trans('content.failed_to_send_otp', [], locale())], 401);
                }
                if (time() - $cache['last_sent'] < 60) {
                    return response()->json(['error' => trans('content.failed_to_resend_otp', [
                        'seconds' => 60
                    ], locale())], 401);
                }
            }

            Mail::to($user->email)->locale($user->language->abbreviation ?? 'en')->send(new OTPMail($otp, $user));

            if ($cache) {
                $cache['count'] += 1;
                $cache['last_sent'] = time();
            } else {
                $cache = [
                    'count' => 1,
                    'last_sent' => time()
                ];
            }

            cache([$cacheKey => json_encode($cache)], now()->addMinutes(10));
        } catch (Exception $e) {
            return response()->json(['error' => 'Failed to send OTP.'], 500);
        }

        return response()->json([
            'data' => $device->toArray(),
            'message' => 'OTP enabled successfully.'
        ]);
    }

    public function disableUser2FA(Request $request): JsonResponse
    {
        $request->validate([
            'device_id' => 'required|exists:user_2fa_devices,id',
            'otp' => 'required|numeric'
        ]);

        $user = auth()->user();

        $device = User2FADevice::query()->where([
            'user_id' => $user->id,
            'id' => $request->device_id,
        ])->first();

        if (!$device) {
            return response()->json(['error' => 'Invalid device.'], 401);
        }

        if ($device->type == 'email') {
            if (!$this->otpService->validateOtp(auth()->id(), $request->otp)) {
                return response()->json(['error' => 'Invalid OTP.'], 401);
            }
        } elseif ($device->type === 'sms') {
            $verify = $this->twilioService->verifyVerificationCode($request->otp, $user->phone);
            if (!$verify) {
                return response()->json(['error' => 'Invalid OTP.'], 401);
            }
        } elseif ($device->type === 'app') {
            if (!$this->otpService->verifyUserAppOtp($device->secret, $request->otp)) {
                return response()->json(['error' => 'Invalid OTP.'], 401);
            }
        }

        $device->delete();

        # check if he has any other device make primary if there are no primary devices
        $primary_device = $user->twoFactorDevices()->isPrimary(true)->first();
        if (!$primary_device) {
            $user->twoFactorDevices()->first()?->update(['is_primary' => true]);
        }

        return response()->json(['message' => '2FA disabled successfully.']);
    }

    public function verifyUserAppOtp(Request $request): JsonResponse
    {
        $user = auth()->user();

        $request->validate([
            'otp' => 'required|numeric'
        ]);

        $devices = User2FADevice::query()->where([
            'user_id' => auth()->id()
        ])->get();

        $device = $devices->where('type', 'app')->first();

        if (!$device) {
            return response()->json(['error' => 'Invalid device.'], 401);
        }

        $otp = $request->otp;

        if ($this->otpService->verifyUserAppOtp($device->secret, $otp)) {
            // OTP is valid

            if (!$device->confirmed) {
                $device->confirmed = true;
                # if there is no primary device then make this one primary
                if (!$user->twoFactorDevices()->isPrimary(true)->first()) {
                    $device->is_primary = true;
                }
                $device->save();
            }

            return response()->json(['message' => '2FA verified successfully.']);
        } else {
            return response()->json(['error' => 'Invalid OTP.'], 401);
        }
    }

    public function verifyUserSmsOtp(Request $request): JsonResponse
    {
        $validatedData = $request->validate([
            'otp' => 'required|numeric'
        ]);

        $user = auth()->user();

        # make it confirmed
        $device = User2FADevice::query()->where([
            'user_id' => $user->id,
            'type' => 'sms',
        ])->first();

        if (!$device) {
            return response()->json(['error' => 'Invalid device.'], 401);
        }

        if (!$device->confirmed) {
            $device->confirmed = true;

            # if there is no primary device then make this one primary
            if (!$user->twoFactorDevices()->isPrimary(true)->first()) {
                $device->is_primary = true;
            }

            $device->save();
        }

        $verify = $this->twilioService->verifyVerificationCode($validatedData['otp'], $user->phone);
        if (!$verify) {
            return response()->json(['error' => 'Invalid OTP.'], 401);
        }

        // add to verified devices
        UserVerification::query()->updateOrCreate([
            'user_id' => $device->user_id,
        ], [
            'phone_verified_at' => now(),
        ]);

        return response()->json([
            'message' => 'OTP verified successfully.'
        ]);
    }

    public function verifyUserEmailOtp(Request $request): JsonResponse
    {
        $validatedData = $request->validate([
            'otp' => 'required|numeric'
        ]);

        $user = auth()->user();

        if ($this->otpService->validateOtp($user->id, $validatedData['otp'])) {
            # make it confirmed
            $device = User2FADevice::query()->where([
                'user_id' => $user->id,
                'type' => 'email',
            ])->first();

            if (!$device) {
                return response()->json(['error' => 'Invalid device.'], 401);
            }

            if (!$device->confirmed) {
                $device->confirmed = true;

                # if there is no primary device then make this one primary
                if (!$user->twoFactorDevices()->isPrimary(true)->first()) {
                    $device->is_primary = true;
                }

                $device->save();
            }

            $cacheKey = 'email_' . $user->email;
            cache()->forget($cacheKey);

            // add to verified devices
            UserVerification::query()->updateOrCreate([
                'user_id' => $device->user_id,
            ], [
                'email_verified_at' => now(),
            ]);

            // OTP is valid
            return response()->json(['message' => 'OTP verified successfully.']);
        } else {
            return response()->json(['error' => 'Invalid OTP.'], 401);
        }
    }

    public function sendUserOtp(Request $request): JsonResponse
    {
        $validatedData = $request->validate([
            'method' => 'required|in:sms,email'
        ]);

        $user = auth()->user();

        $device = User2FADevice::query()->where([
            'user_id' => $user->id,
            'type' => $validatedData['method'],
        ])->first();

        if (!$device) {
            // TO DO: make it from the user object
            $device = new User2FADevice();
            $device->user_id = $user->id;
            $device->type = $validatedData['method'];
            if ($validatedData['method'] === 'sms') {
                $device->phone_number = convert_to_e164($user->phone);
            } else {
                $device->email = $user->email;
            }
            $device->save();
        }

        $this->handleSendOtp($validatedData['method'], $user);

        return response()->json(['message' => 'OTP sent successfully.']);
    }

    public function updateUser2FADevice(Request $request): JsonResponse
    {
        $request->validate([
            'device_id' => 'required|exists:user_2fa_devices,id',
            'is_primary' => 'sometimes|boolean',
            'otp' => 'required_if:is_primary,true|numeric'
        ]);

        if ($request->has('otp') && $request->is_primary) {
            $device = User2FADevice::query()->where([
                'user_id' => auth()->id(),
                'id' => $request->device_id,
            ])->first();

            if (!$device) {
                return response()->json(['error' => 'Invalid device.'], 401);
            }

            if ($device->type === 'email') {
                if ($this->otpService->validateOtp(auth()->id(), $request->otp)) {
                    // OTP is valid
                    // remove old primary
                    User2FADevice::query()->where([
                        'user_id' => auth()->id(),
                        'is_primary' => true,
                    ])->update(['is_primary' => false]);
                    $device->is_primary = $request->is_primary;
                    $device->save();

                    $cacheKey = $device->type === 'sms' ? 'sms_' . auth()->user()->phone : 'email_' . auth()->user()->email;
                    cache()->forget($cacheKey);
                } else {
                    return response()->json(['error' => 'Invalid OTP.'], 401);
                }
            } elseif ($device->type === 'sms') {
                $verify = $this->twilioService->verifyVerificationCode($request->otp, auth()->user()->phone);
                if (!$verify) {
                    return response()->json(['error' => 'Invalid OTP.'], 401);
                } else {
                    User2FADevice::query()->where([
                        'user_id' => auth()->id(),
                        'is_primary' => true,
                    ])->update(['is_primary' => false]);
                    $device->is_primary = $request->is_primary;
                    $device->save();

                    $cacheKey = $device->type === 'sms' ? 'sms_' . auth()->user()->phone : 'email_' . auth()->user()->email;
                    cache()->forget($cacheKey);
                }
            } elseif ($device->type === 'app') {
                if ($this->otpService->verifyUserAppOtp($device->secret, $request->otp)) {
                    // OTP is valid
                    // remove old primary
                    User2FADevice::query()->where([
                        'user_id' => auth()->id(),
                        'is_primary' => true,
                    ])->update(['is_primary' => false]);
                    $device->is_primary = $request->is_primary;
                    $device->save();
                } else {
                    return response()->json(['error' => 'Invalid OTP.'], 401);
                }
            }
        } else {
            $device = User2FADevice::find($request->device_id);

            // Update device details
            if ($request->has('is_primary')) {
                $device->is_primary = $request->is_primary;
            }

            $device->save();
        }

        return response()->json(['message' => '2FA device updated successfully.']);
    }

    public function removeUser2FADevice(Request $request): JsonResponse
    {
        $request->validate([
            'device_id' => 'required|exists:user_2fa_devices,id',
            'otp' => 'required|numeric'
        ]);

        $device = User2FADevice::query()->where([
            'user_id' => auth()->id(),
            'id' => $request->device_id,
        ])->first();

        if (!$device) {
            return response()->json(['error' => 'Invalid device.'], 401);
        }

        if ($device->type === 'email') {
            if (!$this->otpService->validateOtp(auth()->id(), $request->otp)) {
                $cacheKey = $device->type === 'sms' ? 'sms_' . auth()->user()->phone : 'email_' . auth()->user()->email;
                cache()->forget($cacheKey);

                return response()->json(['error' => 'Invalid OTP.'], 401);
            }
        } elseif ($device->type === 'sms') {
            $verify = $this->twilioService->verifyVerificationCode($request->otp, auth()->user()->phone);
            if (!$verify || auth()->user()->is_sms_failed) {
                return response()->json(['error' => 'Invalid OTP.'], 401);
            }
        } elseif ($device->type === 'app') {
            if (!$this->otpService->verifyUserAppOtp($device->secret, $request->otp)) {
                return response()->json(['error' => 'Invalid OTP.'], 401);
            }
        }

        $device->delete();

        return response()->json(['message' => '2FA device removed successfully.']);
    }

    public function showOtpForm($method)
    {
        // if the user already logged in then redirect to dashboard
        $auth_user = auth()->user();
        if ($auth_user) {
            return redirect()->route('dashboard');
        }

        // get the auth user
        $user = session()->get('user_login_step');

        $current_device = request()->route('method');

        $is_sms_failed = $user->is_sms_failed ?? false;

        if (!$current_device) {
            $current_device = $user?->twoFactorDevices()->first()?->type ?? 'app';
        }

        if (!$user) {
            return redirect()->route('login');
        }

        $devices = $user?->twoFactorDevices()->confirmed(true)->get()->pluck(['type'])->toArray() ?? [];
        if (!$devices) {
            return redirect()->back()->withErrors(['error' => 'Invalid device.']);
        }

        // if is_sms_failed, remove the sms from the devices
        if ($is_sms_failed) {
            $devices = array_diff($devices, ['sms']);
        }

        $current_device_content = trans("content.{$current_device}", [], locale());

        return view('templates.site.auth.code', compact('current_device', 'is_sms_failed', 'current_device_content', 'devices', 'user'));
    }

    private function handleSendOtp($method, $user)
    {
        if ($method === 'sms') {
            try {
                $isValidAndOtpSent = $this->twilioService->sendVerificationCode($user->phone);
                if (!$isValidAndOtpSent['status'] || $isValidAndOtpSent['status'] === false) {
                    // handle email otp and redirect
                    $user->is_sms_failed = true;
                    $this->handleSendOtp('email', $user);
                } else {
                    $user->is_sms_failed = false;
                }
            } catch (TwilioException $e) {
                return response()->json([
                    'error' => trans('content.failed_to_send_otp', [], locale()),
                    'message' => $e->getMessage()
                ], 500);
            }
        } else {
            try {
                # cache the number to make sure it doesn't exceed 3 times per 10 minutes and between each resend 60 seconds
                $cacheKey = 'email_' . $user->email;
                $cache = cache($cacheKey);
                if ($cache) {
                    $cache = json_decode($cache, true);
                    if ($cache['count'] >= 3) {
                        return response()->json(['error' => trans('content.failed_to_send_otp', [], locale())], 401);
                    }
                    if (time() - $cache['last_sent'] < 60) {
                        return response()->json(['error' => trans('content.failed_to_resend_otp', [
                            'seconds' => 60
                        ], locale())], 401);
                    }
                }

                $otp = $this->otpService->generateOtp($user->id);

                Mail::to($user->email)->locale($user->language->abbreviation ?? 'en')->send(new OTPMail($otp, $user));

                if ($cache) {
                    $cache['count'] += 1;
                    $cache['last_sent'] = time();
                } else {
                    $cache = [
                        'count' => 1,
                        'last_sent' => time()
                    ];
                }

                cache([$cacheKey => json_encode($cache)], now()->addMinutes(10));
            } catch (Exception $e) {
                return response()->json([
                    'error' => 'Failed to send OTP.',
                    'message' => $e->getMessage()
                ], 500);
            }
        }
    }

    public function resendOtp($method)
    {
        $user = session()->get('user_login_step');
        if (!$user) {
            return redirect()->route('login');
        }

        if ('app' === $method) {
            return redirect()->back()->withErrors(['error' => 'Invalid method.']);
        }

        $this->handleSendOtp($method, $user);

        return redirect()->back()->with(['message' => 'OTP sent successfully.']);
    }

    public function verifyOtp(Request $request)
    {
        $request->validate([
            'otp' => 'required|numeric',
            'method' => 'required|in:sms,email,app'
        ]);

        $user = session()->get('user_login_step');
        $method = $request->get('method');

        if (!$user) {
            return redirect()->route('login');
        }

        if ($method === 'email') {
            if (!$this->otpService->validateOtp($user->id, $request->otp)) {
                return back()->withErrors(['otp' => __('validation.invalid_otp', [], locale())])->withInput();
            }
        } elseif ($method === 'sms') {
            $verify = $this->twilioService->verifyVerificationCode($request->otp, $user->phone);
            if (!$verify) {
                return back()->withErrors(['otp' => __('validation.invalid_otp', [], locale())])->withInput();
            }
        } elseif ($method === 'app') {
            $device = $user?->twoFactorDevices()->where('type', $method)->first() ?? [];
            if (!$device || !$this->otpService->verifyUserAppOtp($device->secret, $request->otp)) {
                return back()->withErrors(['otp' => __('validation.invalid_otp', [], locale())])->withInput();
            }
        }

        # login user and redirect to dashboard
        auth()->login($user);

        # remove temp auth user from session
        session()->forget('user_login_step');

        return redirect()->route('dashboard');
    }

    public function switchVerifyMethod($method)
    {
        $user = session()->get('user_login_step');

        if (!$user) {
            return redirect()->route('login');
        }

        if (in_array($method, ['sms', 'email'])) {
            // send the otp first
            $this->handleSendOtp($method, $user);

            if ($user->is_sms_failed) {
                $method = 'email';
            }
        }

        // redirect
        return redirect()->route('otp-verify-login', ['method' => $method]);
    }

    public function resendOtpCode(Request $request)
    {
        $user = $request->user();

        session()->forget('errors');

        if (!$user) {
            return redirect()->route('login');
        }

        $isValidAndOtpSent = app(TwilioService::class)->sendVerificationCode($user->phone);

        if (!$isValidAndOtpSent) {
            return response()
                ->json([
                    'success' => false,
                    'message' => __('content.failed_to_send_otp')
                ], 500);
        }

        return response()
            ->json([
                'success' => true,
                'message' => __('content.otp_has_sent')
            ]);
    }
}
