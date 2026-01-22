<?php

namespace App\Rules;

use App\Models\Country;
use Illuminate\Contracts\Validation\Rule;
use libphonenumber\NumberParseException;
use libphonenumber\PhoneNumberUtil;

class IsValidPhoneNumber implements Rule
{
    /**
     * Create a new rule instance.
     *
     * @return void
     */
    public function __construct(protected $countryId)
    {
    }

    /**
     * @param $attribute
     * @param $value
     * @return bool
     * @throws NumberParseException
     */
    public function passes($attribute, $value): bool
    {
        $country = Country::query()->where(['id' => $this->countryId])->first();

        if (!$country) {
            return false;
        }

        $phoneUtil = PhoneNumberUtil::getInstance();

        // handle jordan entity
        $phoneNumberProto = $phoneUtil->parse($value, $country->country_code);

        return $phoneUtil->isValidNumber($phoneNumberProto);
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message(): string
    {
        return __('content.invalid_phone_number');
    }
}
