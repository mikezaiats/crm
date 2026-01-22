<?php

namespace App\Rules;

use App\Models\User;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\Hash;

class StrongPassword implements ValidationRule
{
    public function __construct(
        public ?User $user = null
    ) {
        if (is_null($this->user)) {
            $this->user = auth()->user();
        }
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (!preg_match('/^(?=.*?[A-Z])(?=.*?[a-z])(?=.*?[0-9])(?=.*?[#?!@$%^&*-]).{8,}$/', (string) $value)) {
            $fail('validation.custom.strong_pass')->translate();
        }

        if (!$this->user) {
            return;
        }

        // check if the new password is in the last 5 passwords
        $lastFivePasswords = $this->user->passwords()
            ->latest()
            ->limit(5)
            ->pluck('password')
            ->toArray();

        // if the new password is in the last 5 passwords
        foreach ($lastFivePasswords as $password) {
            if (Hash::check($value, $password)) {
                $fail('content.password_must_be_different_from_last_5_passwords')->translate();
            }
        }
    }
}
