<?php

namespace App\Rules;

use Illuminate\Support\Facades\Validator;
use Propaganistas\LaravelPhone\Rules\Phone;
use Illuminate\Contracts\Validation\ValidationRule;
use Closure;

class ValidCombinedPhone implements ValidationRule
{
    protected $postCode;

    public function __construct($postCode = null)
    {
        $this->postCode = $postCode;
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (is_local_env()) {
            return;
        }

        $fullPhone = convert_to_e164($this->postCode.$value);

        $validator = Validator::make(
            ['phone' => $fullPhone],
            ['phone' => [new Phone()]]
        );

        if ($validator->fails()) {
            $fail($validator->errors()->first('phone') ?: __('validation.invalid', ['attribute' => $attribute]));
        }
    }
}
