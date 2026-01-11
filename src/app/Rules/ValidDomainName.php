<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;

class ValidDomainName implements Rule
{
    public function passes($attribute, $value)
    {
        return preg_match('/^([a-zA-Z0-9-]+\.)+[a-zA-Z]{2,}$/', $value);
    }

    public function message(): string
    {
        return trans('validation.invalid');
    }
}
