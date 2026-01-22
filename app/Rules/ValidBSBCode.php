<?php

namespace App\Rules;

use App\Helpers\FinancialInformationHelper;
use Illuminate\Contracts\Validation\Rule;

class ValidBSBCode implements Rule
{
    /**
     * Create a new rule instance.
     *
     * @return void
     */
    private $valid_format = true;

    public function __construct()
    {
    }

    /**
     * Determine if the validation rule passes.
     * A BSB (Bank State Branch) code in Australia typically consists of six digits, formatted as XXX-XXX, w
     * here X represents a digit from 0 to 9. To create a regular expression (regex) for validating a BSB code,
     * you would want to ensure that the string contains exactly six digits, possibly separated by a hyphen.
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

        if (!preg_match('/^\d{3}-\d{3}$/', $value)) {
            $this->valid_format = false;

            return false;
        }

        return FinancialInformationHelper::BSBCodeValidation($value);
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message()
    {
        return $this->valid_format
          ? trans('validation.invalid') // invalid value message
          : trans('validation.invalid_bsb_format'); // Specific format failure message
    }
}
