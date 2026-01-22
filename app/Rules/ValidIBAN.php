<?php

namespace App\Rules;

use App\Helpers\FinancialInformationHelper;
use Illuminate\Contracts\Validation\Rule;

class ValidIBAN implements Rule
{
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
     * the IBAN is allowed to have up to 30 numbers or uppercase letters.
     * And can be written with either spaces or dashes or nothing in between.
     * For example: CC12 XXXX 12XX 1234 1234 1234 1234 1234 123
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

        return preg_match("/^([A-Z]{2}[ \-]?[0-9]{2})(?=(?:[ \-]?[A-Z0-9]){9,30}$)((?:[ \-]?[A-Z0-9]{3,5}){2,7})([ \-]?[A-Z0-9]{1,3})?$/", $value)
        && FinancialInformationHelper::ibanValidation($value);
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message()
    {
        return trans('validation.invalid');
    }
}
