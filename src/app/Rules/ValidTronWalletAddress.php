<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;

class ValidTronWalletAddress implements Rule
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
     * This regex pattern checks for:
     * A string that starts with the letter "T".
     * Followed by 33 alphanumeric characters (both uppercase and lowercase letters are allowed).
     * The string should end after these 33 characters.
     * However, it's important to note that while this regex will validate the format of a TRON address, it won't guarantee that the address is actually valid on the TRON network.
     * Always ensure you're sending funds to a legitimate and correct address.
     *
     * @param  string  $attribute
     * @param  mixed  $value
     * @return bool
     */
    public function passes($attribute, $value)
    {
        return preg_match('/^0[xX]{1}[a-fA-F0-9]{40}$/', $value) || preg_match('/^T[a-zA-Z0-9]{33}$/', $value);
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
