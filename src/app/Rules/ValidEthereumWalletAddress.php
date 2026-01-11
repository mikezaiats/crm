<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;

class ValidEthereumWalletAddress implements Rule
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
     * ethereum address should start with 0x and 40 characters from a-f uppercase and lowercase letters
     *
     * @param  string  $attribute
     * @param  mixed  $value
     * @return bool
     */
    public function passes($attribute, $value)
    {
        return preg_match('/^0[xX]{1}[a-fA-F0-9]{40}$/', $value);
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
