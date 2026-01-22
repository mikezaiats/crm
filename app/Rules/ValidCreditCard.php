<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;

class ValidCreditCard implements Rule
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
     *
     * Visa (group #1) starts with 4
     * MasterCard (group #2) starts with 5, 222, 22, 2, 27
     * American Express (group #3) starts with 3
     * Diners Club (group #4) starts with 3
     * Discover (group #5) starts with 6
     * JCB (group #6) starts with 2131, 1800, 35
     *
     * @param  string  $attribute
     * @param  mixed  $value
     * @return bool
     */
    public function passes($attribute, $value)
    {
        return preg_match("/^(?:4[0-9]{12}(?:[0-9]{3})?|[25][1-7][0-9]{14}|6(?:011|5[0-9][0-9])[0-9]{12}|3[47][0-9]{13}|3(?:0[0-5]|[68][0-9])[0-9]{11}|(?:2131|1800|35\d{3})\d{11})$/", $value);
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
