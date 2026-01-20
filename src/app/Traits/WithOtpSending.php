<?php

namespace App\Traits;

use Exception;
use App\Services\OtpService;
use App\Services\TwilioService;
use App\Mail\VerificationCodeMail;
use Illuminate\Support\Facades\Mail;

trait WithOtpSending
{
    /**
     * Validated user data for OTP flow.
     */
    protected array $otpUserData = [];

    /**
     * Initialize OTP flow based on channel configuration.
     *
     * @param array $userData All validated user data (email, first_name, phone, post_code, etc.)
     * @param array $otpChannels OTP channels configuration ['sms'], ['email'], or ['sms', 'email']
     * @return array ['success' => bool, 'error_field' => ?string, 'error_message' => ?string, 'skip_otp' => ?bool]
     */
    protected function initializeOtpFlow(array $userData, array $otpChannels): array
    {
        $this->otpUserData = $userData;

        // Email only
        if (count($otpChannels) === 1 && in_array('email', $otpChannels)) {
            return $this->handleEmailOnlyFlow();
        }

        // SMS only
        if (count($otpChannels) === 1 && in_array('sms', $otpChannels)) {
            return $this->handleSmsOnlyFlow();
        }

        // Both channels
        if (count($otpChannels) === 2 && in_array('sms', $otpChannels) && in_array('email', $otpChannels)) {
            return $this->handleBothChannelsFlow();
        }

        return ['success' => false, 'skip_otp' => true];
    }

    protected function getOtpPhoneNumber(): string
    {
        return ($this->otpUserData['post_code'] ?? '') . ($this->otpUserData['phone'] ?? '');
    }

    protected function getOtpEmail(): string
    {
        return $this->otpUserData['email'] ?? '';
    }

    protected function getOtpFirstName(): string
    {
        return $this->otpUserData['first_name'] ?? '';
    }

    protected function handleEmailOnlyFlow(): array
    {
        $emailSent = $this->sendEmailOtp($this->getOtpEmail(), $this->getOtpFirstName());

        if ($emailSent) {
            session()->put('user_register_step.otp_channels', 'email');
            session()->put('user_register_step.current_verification', 'email');
            session()->put('user_register_step.sms_failed', true);

            return ['success' => true];
        }

        return [
            'success' => false,
            'error_field' => 'email',
            'error_message' => trans('validation.invalid', ['attribute' => 'email']),
        ];
    }

    protected function handleSmsOnlyFlow(): array
    {
        $smsResult = $this->sendSmsOtp($this->getOtpPhoneNumber());

        if ($smsResult['success']) {
            session()->put('user_register_step.otp_channels', 'sms');
            session()->put('user_register_step.current_verification', 'sms');
            session()->put('user_register_step.sms_failed', false);

            return ['success' => true];
        }

        // Invalid phone number - show error, don't redirect
        if ($smsResult['invalid_phone']) {
            return [
                'success' => false,
                'error_field' => 'phone',
                'error_message' => trans('validation.invalid', ['attribute' => 'phone']),
            ];
        }

        // Other SMS failure - fallback to email
        $emailSent = $this->sendEmailOtp($this->getOtpEmail(), $this->getOtpFirstName());

        if ($emailSent) {
            session()->put('user_register_step.otp_channels', 'sms');
            session()->put('user_register_step.current_verification', 'email');
            session()->put('user_register_step.sms_failed', true);

            return ['success' => true];
        }

        return [
            'success' => false,
            'error_field' => 'email',
            'error_message' => trans('validation.invalid', ['attribute' => 'email']),
        ];
    }

    protected function handleBothChannelsFlow(): array
    {
        // For "both", send email first
        $emailSent = $this->sendEmailOtp($this->getOtpEmail(), $this->getOtpFirstName());

        if ($emailSent) {
            session()->put('user_register_step.otp_channels', 'both');
            session()->put('user_register_step.current_verification', 'email');
            session()->put('user_register_step.sms_failed', false);

            return ['success' => true];
        }

        return [
            'success' => false,
            'error_field' => 'email',
            'error_message' => trans('validation.invalid', ['attribute' => 'email']),
        ];
    }

    protected function sendEmailOtp(string $email, string $firstName): bool
    {
        if (empty($email)) {
            return false;
        }

        try {
            $code = resolve(OtpService::class)->generateOtp($email);

            Mail::to($email)
                ->locale(locale())
                ->send(new VerificationCodeMail(
                    code: $code,
                    userName: $firstName,
                    lang: locale()
                ));

            return true;
        } catch (Exception $e) {
            return false;
        }
    }

    /**
     * @return array{success: bool, invalid_phone: bool}
     */
    protected function sendSmsOtp(string $phoneNumber): array
    {
        if (empty($phoneNumber)) {
            return ['success' => false, 'invalid_phone' => false];
        }

        $twilioService = new TwilioService();
        $result = $twilioService->sendVerificationCode($phoneNumber);

        if ($result['status']) {
            return ['success' => true, 'invalid_phone' => false];
        }

        // Check if it's an invalid phone number error (60200)
        $isInvalidPhone = isset($result['code']) && $result['code'] === 60200;

        return [
            'success' => false,
            'invalid_phone' => $isInvalidPhone,
        ];
    }
}
