<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;

class ValidBitcoinWalletAddress implements Rule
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
     * bitcoin address is
     * - an identifier of 26-35 alphanumeric characters
     * - beginning with the number 1 or 3
     * - random digits
     * - uppercase
     * - lowercase letters
     * - with the exception that the uppercase letter O, uppercase letter I, lowercase letter l, and the number 0 are never used to prevent visual ambiguity
     *
     * @param  string  $attribute
     * @param  mixed  $value
     * @return bool
     */
    public function passes($attribute, $value)
    {
        return preg_match('/^(bc1|[13])[a-zA-HJ-NP-Z0-9]{25,89}$/', $value);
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
