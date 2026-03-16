<?php

namespace App\Rules;

use App\Helpers\FinancialInformationHelper;
use Illuminate\Contracts\Validation\Rule;

class ValidSwiftCode implements Rule
{
    private $valid_format = true;

    /**
     * Create a new rule instance.
     *
     * @return void
     */
    public function __construct()
    {
    }

    /**
     * Determine if the validation rule passes.
     * Swift code should be 8 or 11 letters or digits.
     *
     * @param  string  $attribute
     * @param  mixed  $value
     * @return bool
     */
    public function passes($attribute, $value)
    {
        if (blank($value) || is_local_env() || auth()?->user()?->isAdmin()) {
            return true;
        }

        $value = strtoupper($value);

        if (!preg_match('/^[A-Z]{4}[A-Z]{2}[A-Z0-9]{2}([A-Z0-9]{3})?$/i', $value)) {
            $this->valid_format = false;

            return false;
        }

        return FinancialInformationHelper::swiftCodeValidation($value);
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message()
    {
        return $this->valid_format
        ? trans('validation.invalid')
        : trans('validation.invalid_swift_format');
    }
}
