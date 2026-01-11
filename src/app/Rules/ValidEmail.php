<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class ValidEmail implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  Closure(string): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        // Check if email format is valid
        // Disallow the use of '+' character in the email

        if (!filter_var($value, FILTER_VALIDATE_EMAIL) || strpos($value, '+') !== false) {
            $fail(__('validation.invalid', ['attribute' => $attribute]));

            return;
        }

        // Extract the domain part of the email
        $domain = substr(strrchr($value, '@'), 1);
        // Check if the domain has valid DNS MX records
        if (!checkdnsrr($domain, 'MX')) {
            $fail(__('validation.invalid_domain', ['attribute' => $attribute]));

            return;
        }
    }
}
