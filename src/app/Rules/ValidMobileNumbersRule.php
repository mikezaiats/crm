<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;

class ValidMobileNumbersRule implements Rule
{
    public function __construct()
    {
    }

    public function passes($attribute, $value): bool
    {
        $numbers = explode(',', $value);

        # check if the numbers are valid and are numbers
        foreach ($numbers as $number) {
            if (!is_numeric($number)) {
                return false;
            }
        }

        return true;
    }

    public function message(): string
    {
        return __('content.invalid_mobile_numbers');
    }
}
