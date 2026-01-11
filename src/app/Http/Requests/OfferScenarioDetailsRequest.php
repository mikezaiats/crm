<?php

namespace App\Http\Requests;

use App\Rules\MarkupCheck;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class OfferScenarioDetailsRequest extends FormRequest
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
    public function rules()
    {
        $security = request()->get('security_id');
        $symbol = request()->get('symbol_id');

        $rules = [
            'offer_scenario_id' => 'required|exists:offer_scenarios,id,deleted_at,NULL',
            'security_id' => 'nullable|exists:securities,id,deleted_at,NULL|'. Rule::requiredIf(!$symbol),
            'symbol_id' => 'nullable|exists:symbols,id,deleted_at,NULL|'. Rule::requiredIf(!$security),
            'markup' => 'bail|required|numeric|min:0|gt:0|max:500',
            'lp' => 'bail|required|numeric|min:0|max:30|gt:0',
            'max_commission' => 'bail|required|numeric|min:0|max:30|gt:0',
            'values_type' => ['required'],
        ];

        $validator = Validator::make(request()->all(), $rules);
        if ($validator->passes()) {
            $rules['lp'] = new MarkupCheck();
            $rules['max_commission'] = new MarkupCheck();
        }

        return  $rules;
    }
}
