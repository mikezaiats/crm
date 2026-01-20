<?php

namespace App\Traits;

use App\Helpers\SiteLicenseHelper;
use App\Models\User;
use App\Models\UserLoginLog;

trait WithCustomValidation
{
    protected function updateRegisterLabel($countryId)
    {
        $countryRegisterCheck = SiteLicenseHelper::checkCountry(
            countryId:$countryId,
            token:$this->token
        );

        $action = $countryRegisterCheck['action'] ?? null;

        if ($action && $action == 'waiting_list') {
            $this->showPassword = false;
            $this->buttonLabel = 'notify_me_once_available';
        } else {
            $this->showPassword = true;

            if (!$this->hasOtp || blank($this->otpChannels)) {
                $this->buttonLabel = 'register';

                return;
            }

            $this->buttonLabel = 'send_otp';
        }
    }

    public function updated(string $propertyName): void
    {
        // List of INGOT office IP addresses
        $officeIpAddresses = array_keys(UserLoginLog::$local_ip_address_lookup);

        $isOtpGloballyEnabled = site_config('has_onboarding_otp') === 'true';

        $isRequestFromIngotOffice = in_array(ip_address(), $officeIpAddresses, true);

        if ($isRequestFromIngotOffice) {
            // Instantiate a user with provided email and first name
            $user = new User([
                'email' => $this->email ?? null,
                'first_name' => $this->first_name ?? null,
            ]);

            // Disable OTP if user is identified as a test user; otherwise, use global settings
            $this->hasOtp = !$user->isTest() && $isOtpGloballyEnabled && empty($this->token);
        }

        // Call updateRegisterLabel method if it exists and property is not 'country' to update the register btn label
        if ($propertyName !== 'country' && method_exists($this, 'updateRegisterLabel')) {
            $this->updateRegisterLabel($this->country);
        }
    }
}
