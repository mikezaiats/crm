<?php

namespace App\Http\Requests;

use App\Rules\MessageLengthSMS;
use App\Rules\ValidMobileNumbersRule;
use Illuminate\Foundation\Http\FormRequest;

class BulkSMSRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'clients' => ['required', 'string', new ValidMobileNumbersRule()],
            'message' => ['required', 'string', new MessageLengthSMS()]
        ];
    }

    public function authorize(): bool
    {
        return true;
    }
}
