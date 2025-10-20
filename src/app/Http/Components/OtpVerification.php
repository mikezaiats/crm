<?php

namespace App\Http\Components;

use Exception;
use App\Mail\OTPMail;
use Livewire\Component;

use App\Models\Application;
use App\Services\OtpService;
use App\Services\TwilioService;
use Illuminate\Support\Facades\Mail;

class OtpVerification extends Component
{
    public $phone_number;

    public $resendAttempts = 0;

    public $maxResendAttempts = 3;

    public $otp;

    public $smsFailed;

    public $registerData;

    public $email;

    public function mount()
    {
        $this->registerData = session()->get('user_register_step');

        $this->smsFailed = $this->registerData['sms_failed'] ?? false;

        if ($this->smsFailed) {
            $this->email = $this->registerData['email'];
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

        if ($this->smsFailed) {
            $isValid = resolve(OtpService::class)->validateOtp(
                identifier: $this->email,
                otp: $validate['otp']
            );

            if ($isValid) {
                $userData = session()->get('user_register_step');
                $userData['verifications'] = 'email';
                session()->put('user_register_step', $userData);

                $this->register();
            } else {
                $this->addError('otp', trans('validation.invalid_otp'));
            }
        } else {
            $twilioService = new TwilioService();

            $verificationResult = $twilioService->verifyVerificationCode($validate['otp'], $this->phone_number);
            if ($verificationResult) {
                $userData = session()->get('user_register_step');
                $userData['verifications'] = 'sms';
                session()->put('user_register_step', $userData);

                $this->register();
            } else {
                $this->addError('otp', trans('validation.invalid_otp'));
            }
        }
    }

    private function register()
    {
        $userData = session()->get('user_register_step');

        $appType = $userData['app_type'];

        $userObj = Application::createUserApplication($userData, $appType);
        if ($userObj) {
            auth()->loginUsingId($userObj->id);
        }

        return redirect()->route('dashboard', ['type' => $appType]);
    }

    public function resendOtp()
    {
        if ($this->resendAttempts == $this->maxResendAttempts) {
            $this->addError('otp', trans(('content.otp_max_attempts')));

            return;
        }

        try {
            if ($this->smsFailed) {
                // send via email
                $otp = resolve(OtpService::class)->generateOtp($this->email);

                Mail::to($this->email)->send(new OTPMail($otp));
            } else {
                // send via sms
                $twilioService = new TwilioService();

                $isSent = $twilioService->sendVerificationCode($this->phone_number);
                if (!$isSent['status']) {
                    $this->addError('otp', trans('validation.invalid_otp'));
                }
            }

            $this->resendAttempts++;
        } catch (Exception $e) {
            return back()->with('status', trans('content.failed_to_send_otp', [], locale()));
        }
    }
}
