<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;

class MessageLengthSMS implements Rule
{
    public function __construct()
    {
    }

    public function passes($attribute, $value): bool
    {
        # check if the message has arabic characters
        if (preg_match('/[\x{0600}-\x{06FF}]/u', $value)) {
            # if the message has arabic characters then max:70 chars
            return strlen($value) <= 70;
        } else {
            # if the message has no arabic characters then max:140 chars
            return strlen($value) <= 140;
        }
    }

    public function message(): string
    {
        return __('content.invalid_message_length');
    }
}
