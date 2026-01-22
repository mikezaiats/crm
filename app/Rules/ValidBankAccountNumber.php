<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;

class ValidBankAccountNumber implements Rule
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
     * Most of the banks have unique account numbers.
     * Account number length varies from 6 digits to 30 digits.
     * Most of the banks (67 out of 78) have included branch code as part of the account number structure.
     * Some banks have product code as part of the account number structure.
     * 40 out of 78 banks do not have check digit as part of the account number structure.
     * All banks have purely numeric account numbers, except one or two foreign banks.
     * Only in the case of 20 banks, account numbers are formed without any pattern with a unique running serial number.
     *
     * @param  string  $attribute
     * @param  mixed  $value
     * @return bool
     */
    public function passes($attribute, $value)
    {
        return preg_match("/^\d{6,30}$/", $value);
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
