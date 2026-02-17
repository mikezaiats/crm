<?php

namespace App\Http\Components;

use Exception;
use Livewire\Component;
use App\Models\Application;
use App\Services\OtpService;
use App\Services\TwilioService;
use App\Traits\WithOtpSending;

class OtpVerification extends Component
{
    use WithOtpSending;

    public $phone_number;

    public $resendAttempts = [
        'sms' => 0,
        'email' => 0,
    ];

    public $maxResendAttempts = 3;

    public $otp;

    public $smsFailed;

    public $registerData;

    public $email;

    public $otp_channels;

    public $currentVerification;

    public function mount()
    {
        $this->registerData = session()->get('user_register_step');

        // Set the trait's user data for reuse
        $this->otpUserData = $this->registerData ?? [];

        $this->smsFailed = $this->registerData['sms_failed'] ?? false;
        $this->otp_channels = $this->registerData['otp_channels'] ?? null;
        $this->currentVerification = $this->registerData['current_verification'] ?? ($this->smsFailed ? 'email' : 'sms');
        $this->email = $this->registerData['email'] ?? null;

        $defaultAttempts = ['sms' => 0, 'email' => 0];
        $sessionAttempts = session()->get('otp_resend_attempts');

        if (is_array($sessionAttempts) && isset($sessionAttempts['sms'], $sessionAttempts['email'])) {
            $this->resendAttempts = $sessionAttempts;
        } else {
            $this->resendAttempts = $defaultAttempts;
        }

        if ($this->registerData) {
            $this->phone_number = convert_to_e164($this->registerData['post_code'] . $this->registerData['phone']);
        }
    }

    public function rules()
    {
        return [
            'otp' => 'required|string|min:6|max:6',
        ];
    }

    public function render()
    {
        return view('components.otp-verification');
    }

    public function submit()
    {
        $validate = $this->validate([
            'otp' => 'required|string|min:6|max:6',
        ]);

        if ($this->currentVerification === 'email') {
            $isValid = resolve(OtpService::class)->validateOtp(
                identifier: $this->email,
                otp: $validate['otp']
            );

            if (!$isValid) {
                $this->addError('otp', trans('validation.invalid_otp'));

                return;
            }

            // Email verified - update session
            $this->updateVerificationsInSession();

            // For "both" channels flow, attempt SMS after email verification
            if ($this->otp_channels === 'both') {
                $smsResult = $this->sendSmsOtp($this->phone_number);

                if ($smsResult['success']) {
                    // Switch to SMS verification on the same page
                    $this->currentVerification = 'sms';
                    $this->smsFailed = false;
                    $this->otp = '';
                    session()->put('user_register_step.current_verification', 'sms');
                    session()->put('user_register_step.sms_failed', false);

                    $this->dispatch('channelChanged', channel: 'sms');

                    return;
                }

                // SMS failed - silently complete registration
            }

            $this->register();

            return;
        }

        // SMS verification
        $twilioService = new TwilioService();
        $verificationResult = $twilioService->verifyVerificationCode($validate['otp'], $this->phone_number);

        if ($verificationResult) {
            $this->updateVerificationsInSession();

            $this->register();
        } else {
            $this->addError('otp', trans('validation.invalid_otp'));
        }
    }

    private function updateVerificationsInSession(): void
    {
        $userData = session()->get('user_register_step');
        $userData['verifications'] = match ($this->otp_channels) {
            'both' => ['email', 'sms'],
            'email' => ['email'],
            default => ['sms'],
        };
        session()->put('user_register_step', $userData);
    }

    private function register()
    {
        $userData = session()->get('user_register_step');

        $appType = $userData['app_type'];

        $userObj = Application::createUserApplication($userData, $appType);
        if ($userObj) {
            auth()->loginUsingId($userObj->id);
        }

        session()->forget('otp_resend_attempts');

        return redirect()->route('dashboard', ['type' => $appType]);
    }

    public function resendOtp()
    {
        $channel = $this->currentVerification;

        // Ensure resendAttempts is a valid array
        if (!is_array($this->resendAttempts)) {
            $this->resendAttempts = ['sms' => 0, 'email' => 0];
        }

        $attempts = $this->resendAttempts[$channel] ?? 0;

        if ($attempts >= $this->maxResendAttempts) {
            $this->addError('otp', trans('content.otp_max_attempts'));

            return;
        }

        try {
            if ($channel === 'email') {
                // Ensure email is available
                if (empty($this->email)) {
                    $this->addError('otp', trans('content.failed_to_send_otp'));

                    return;
                }

                // Send via email - use component properties directly
                $firstName = $this->registerData['first_name'] ?? '';
                $this->sendEmailOtp($this->email, $firstName);
            } else {
                // Ensure phone number is available
                if (empty($this->phone_number)) {
                    $this->addError('otp', trans('content.failed_to_send_otp'));

                    return;
                }

                // Send via SMS using trait helper
                $smsResult = $this->sendSmsOtp($this->phone_number);

                if (!$smsResult['success']) {
                    $this->addError('otp', trans('validation.invalid_otp'));

                    return;
                }
            }

            $this->resendAttempts[$channel]++;
            session()->put('otp_resend_attempts', $this->resendAttempts);

            $this->dispatch('otpResent', attempts: $this->resendAttempts, channel: $channel);
        } catch (Exception $e) {
            report_error(['table_name' => 'otp_resend'], $e);

            return back()->with('status', trans('content.failed_to_send_otp', [], locale()));
        }
    }
}
