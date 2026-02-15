<?php

namespace App\Http\Components;

use App\Mail\OTPMail;
use App\Models\User2FADevice;
use App\Services\OtpService;
use App\Services\TwilioService;
use Illuminate\Support\Facades\Mail;
use Livewire\Component;
use Livewire\WithFileUploads;
use Throwable;

class FinancialInformationWithOtp extends Component
{
    use WithFileUploads;

    public array $formData = [];

    public string $otp = '';

    public string $step = 'form'; // form, otp_verification, complete

    public string $otpChannel = ''; // email, sms, 2fa

    public string $paymentType = '';

    public ?int $recordId = null;

    public bool $isEdit = false;

    public int $resendAttempts = 0;

    public int $maxResendAttempts = 3;

    protected $listeners = ['otpResent'];

    public function mount(string $paymentType, ?int $recordId = null): void
    {
        $this->paymentType = $paymentType;
        $this->recordId = $recordId;
        $this->isEdit = !is_null($recordId);
    }

    public function submitForm(): void
    {
        // For new-age-crypto only
        if ($this->paymentType !== 'new-age-crypto') {
            return;
        }

        // Validate the form data using the FinancialInformationRequest rules
        $this->validate($this->getValidationRules());

        // Determine which OTP channel to use
        $this->otpChannel = $this->getUserPreferredOtpChannel();

        // Send OTP
        $this->sendOtp();
    }

    public function submitOtp(): void
    {
        $this->validate([
            'otp' => 'required|string|min:6|max:6',
        ]);

        $otpService = new OtpService();
        $user = auth()->user();

        // Validate OTP based on channel (only email and sms supported)
        $identifier = match ($this->otpChannel) {
            'sms' => $user->phone,
            default => $user->email, // email or any fallback
        };

        $isValid = $otpService->validateOtp(
            identifier: $identifier,
            otp: $this->otp
        );

        if (!$isValid) {
            $this->addError('otp', trans('validation.invalid_otp'));

            return;
        }

        // OTP is valid, save the financial information
        $this->saveFinancialInformation();
    }

    public function resendOtp(): void
    {
        if ($this->resendAttempts >= $this->maxResendAttempts) {
            $this->addError('otp', trans('content.otp_max_attempts'));

            return;
        }

        $this->sendOtp(true);
        $this->resendAttempts++;
        $this->dispatch('otpResent', attempts: $this->resendAttempts);
    }

    public function closeOtpModal(): void
    {
        $this->step = 'form';
        $this->otp = '';
        $this->resetErrorBag();
    }

    public function render()
    {
        return view('components.financial-information-with-otp');
    }

    private function getUserPreferredOtpChannel(): string
    {
        $user = auth()->user();

        // Get the primary 2FA device
        $primaryDevice = User2FADevice::query()
            ->where('user_id', $user->id)
            ->confirmed(true)
            ->isPrimary(true)
            ->first();

        if ($primaryDevice) {
            // Map the device type to OTP channel
            // Note: 'app' type falls back to email for financial OTP
            return match ($primaryDevice->type) {
                'sms' => 'sms',
                'email' => 'email',
                default => 'email', // fallback to email (including 'app' type)
            };
        }

        // No primary device found, use email as fallback
        return 'email';
    }

    private function sendOtp(bool $isResend = false): void
    {
        $user = auth()->user();
        $otpService = new OtpService();

        try {
            if ($this->otpChannel === 'email') {
                $otp = $otpService->generateOtp($user->email);

                Mail::to($user->email)
                    ->locale($user->language->abbreviation ?? 'en')
                    ->send(new OTPMail($otp, $user));

                $this->step = 'otp_verification';

                if ($isResend) {
                    session()->flash('info', trans('content.otp_resent_successfully'));
                }
            } elseif ($this->otpChannel === 'sms') {
                $otp = $otpService->generateOtp($user->phone);

                $twilioService = new TwilioService();
                $smsResponse = $twilioService->sendVerificationCode($user->phone);

                if (empty($smsResponse['status'])) {
                    $this->addError('otp', trans('content.failed_to_send_otp'));

                    return;
                }

                $this->step = 'otp_verification';

                if ($isResend) {
                    session()->flash('info', trans('content.otp_resent_successfully'));
                }
            }
        } catch (Throwable $e) {
            $this->addError('otp', trans('content.failed_to_send_otp'));
        }
    }

    private function saveFinancialInformation(): void
    {
        // This method will be called by the controller
        // For now, we'll emit an event that the controller can listen to
        $this->dispatch('financialInformationVerified', formData: $this->formData);
        $this->step = 'complete';
    }

    private function getValidationRules(): array
    {
        // Basic validation rules for new-age-crypto
        return [
            'formData.account_number' => 'required|string',
            'formData.cryptocurrency' => 'required|string',
            'formData.payment_gateway_id' => 'required|exists:payment_gateways,id',
        ];
    }
}
