<?php

namespace App\Http\Requests;

use App\Enums\CareerStatusesEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CareerRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        $rules = [
            'title' => ['required', 'max:255'],
            'location' => ['required', 'max:255'],
            'url' => ['required', 'max:255', 'url'],
            'status' => ['required', 'string', Rule::enum(CareerStatusesEnum::class)],
            'department_id' => ['required', 'exists:departments,id'],
            'websites' => ['required', 'array'],
            'websites.*' => ['required', 'exists:affiliate_websites,id,deleted_at,NULL'],
            'countries' => ['required', 'array'],
            'countries.*' => ['required'],
            'all_countries' => ['nullable'],
        ];

        if ($this->request->get('all_countries')) {
            unset($rules['countries'], $rules['countries.*']);
        }

        return $rules;
    }
}
