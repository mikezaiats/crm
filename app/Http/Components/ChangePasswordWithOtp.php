<?php

namespace App\Http\Components;

use App\Mail\ChangePasswordNotifyClient;
use App\Mail\OTPMail;
use App\Rules\StrongPassword;
use App\Services\OtpService;
use App\Services\TwilioService;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Livewire\Component;
use Throwable;

class ChangePasswordWithOtp extends Component
{
    public string $current_password = '';

    public string $new_password = '';

    public string $new_password_confirmation = '';

    public string $email_otp = '';

    public string $mobile_otp = '';

    public string $step = 'password'; // password, email_otp, mobile_otp, complete

    public bool $showDisclaimer = false;

    public array $resendAttempts = [
        'email' => 0,
        'mobile' => 0,
    ];

    public int $maxResendAttempts = 3;

    protected $listeners = ['otpResent'];

    public function rules(): array
    {
        $rules = [
            'current_password' => 'required',
            'new_password' => [
                'required',
                'different:current_password',
                'confirmed',
                'min:8',
                new StrongPassword(auth()->user()),
            ],
            'new_password_confirmation' => 'required',
        ];

        if ($this->step === 'email_otp') {
            $rules['email_otp'] = 'required|string|min:6|max:6';
        }

        if ($this->step === 'mobile_otp') {
            $rules['mobile_otp'] = 'required|string|min:6|max:6';
        }

        return $rules;
    }

    public function submitPasswordForm(): void
    {
        $this->validate([
            'current_password' => 'required',
            'new_password' => [
                'required',
                'different:current_password',
                'confirmed',
                'min:8',
                new StrongPassword(auth()->user()),
            ],
            'new_password_confirmation' => 'required',
        ], [
            'new_password.regex' => trans('content.new_password_rule'),
        ]);

        if (!Hash::check($this->current_password, auth()->user()->password)) {
            $this->addError('current_password', trans('content.current_password_not_correct'));

            return;
        }

        $user = auth()->user();

        if ($user->can('approved-account') && $user->isClient()) {
            $this->showDisclaimer = true;

            return;
        }

        $emailSent = $this->sendEmailOtp();

        if (!$emailSent) {
            $smsSent = $this->sendMobileOtp();

            if (!$smsSent) {
                $this->changePassword();
            }
        }
    }

    public function acknowledgeDisclaimer(): void
    {
        $this->showDisclaimer = false;
        $this->sendEmailOtp();
    }

    public function closeOtpModal(): void
    {
        $this->step = 'password';
        $this->email_otp = '';
        $this->mobile_otp = '';
        $this->resetErrorBag();
    }

    public function submitEmailOtp(): void
    {
        $this->validate([
            'email_otp' => 'required|string|min:6|max:6',
        ]);

        $otpService = new OtpService();
        $isValid = $otpService->validateOtp(
            identifier: auth()->user()->email,
            otp: $this->email_otp
        );

        if (!$isValid) {
            $this->addError('email_otp', trans('validation.invalid_otp'));

            return;
        }

        // Try to send mobile OTP, if it fails, proceed with password change
        $smsSent = $this->sendMobileOtp();

        if (!$smsSent) {
            // SMS failed, proceed directly to password change
            $this->changePassword();
        } else {
            // SMS sent successfully, proceed to mobile OTP verification
            $this->step = 'mobile_otp';
        }
    }

    public function submitMobileOtp(): void
    {
        $this->validate([
            'mobile_otp' => 'required|string|min:6|max:6',
        ]);

        $expectedOtp = config('app.env') === 'production'
            ? $this->generateMobileOtp()
            : '123456';

        $otpService = new OtpService();
        $isValid = config('app.env') === 'production'
            ? $otpService->validateOtp(
                identifier: auth()->user()->phone,
                otp: $this->mobile_otp
            )
            : $this->mobile_otp === $expectedOtp;

        if (!$isValid) {
            $this->addError('mobile_otp', trans('validation.invalid_otp'));

            return;
        }

        $this->changePassword();
    }

    public function resendOtp(): void
    {
        $channel = $this->step === 'email_otp' ? 'email' : 'mobile';

        if ($this->resendAttempts[$channel] >= $this->maxResendAttempts) {
            $this->addError('otp', trans('content.otp_max_attempts'));

            return;
        }

        if ($this->step === 'email_otp') {
            $this->sendEmailOtp(true);
            $this->resendAttempts['email']++;
            $this->dispatch('otpResent', attempts: $this->resendAttempts['email'], channel: 'email');
        } elseif ($this->step === 'mobile_otp') {
            $this->sendMobileOtp(true);
            $this->resendAttempts['mobile']++;
            $this->dispatch('otpResent', attempts: $this->resendAttempts['mobile'], channel: 'mobile');
        }
    }

    public function render()
    {
        return view('components.change-password-with-otp');
    }

    private function sendEmailOtp(bool $isResend = false): bool
    {
        $user = auth()->user();
        $otpService = new OtpService();
        $otp = $otpService->generateOtp($user->email);

        try {
            Mail::to($user->email)
                ->locale($user->language->abbreviation ?? 'en')
                ->send(new OTPMail($otp, $user));

            $this->step = 'email_otp';

            if ($isResend) {
                session()->flash('info', trans('content.otp_resent_successfully'));
            }

            return true;
        } catch (Throwable $e) {
            dd($e);
            return false;
        }
    }

    private function sendMobileOtp(bool $isResend = false): bool
    {
        $user = auth()->user();

        $otpService = new OtpService();
        $otp = $otpService->generateOtp($user->phone);

        try {
            $twilioService = new TwilioService();
            $smsResponse = $twilioService->sendVerificationCode($user->phone);

            if (empty($smsResponse['status'])) {
                if ($isResend) {
                    $this->addError('mobile_otp', trans('content.failed_to_send_otp'));
                }

                return false;
            }

            if ($isResend) {
                session()->flash('info', trans('content.otp_resent_successfully'));
            }

            return true;
        } catch (Throwable $e) {

            return false;
        }
    }

    private function generateMobileOtp(): string
    {
        $user = auth()->user();
        $otpService = new OtpService();

        return (string) $otpService->generateOtp($user->phone);
    }

    private function changePassword(): void
    {
        $user = auth()->user();

        $user->password = Hash::make($this->new_password);

        $user->passwords()->create([
            'password' => $user->password,
        ]);

        $user->save();

        try {
            Mail::to($user->getRawOriginal('email'))->send(new ChangePasswordNotifyClient($user));
        } catch (Throwable $e) {
        }

        $this->step = 'complete';
        session()->flash('success', trans('content.password_updated_successfully'));

        $this->redirect(route('profile-password'), navigate: true);
    }
}
