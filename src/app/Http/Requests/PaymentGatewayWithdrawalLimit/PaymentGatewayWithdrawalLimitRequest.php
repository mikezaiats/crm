<?php

namespace App\Http\Requests\PaymentGatewayWithdrawalLimit;

use App\Models\Country;
use App\Models\PaymentGateway;
use App\Models\PaymentGatewayWithdrawalLimit;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class PaymentGatewayWithdrawalLimitRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'payment_gateway_id' => [
                'required',
                Rule::exists(PaymentGateway::class, 'id')->withoutTrashed(),
            ],
            'countries' => [
                'nullable',
                'array'
            ],
            'countries.*' => [
                Rule::exists(Country::class, 'id')->withoutTrashed(),
            ],
            'limit_type' => [
                'required',
                Rule::in(['amount', 'count']),
            ],
            'limit_value' => [
                'required',
                Rule::when(
                    $this->limit_type === 'count',
                    ['integer', 'min:1'],
                    ['numeric', 'min:0']
                ),
            ],
            'limit_interval' => [
                'required',
                Rule::in(['daily', 'weekly', 'monthly']),
            ],
            'enabled' => [
                'required',
                'boolean'
            ],
            'notify_on_limit_reached' => [
                'required',
                'boolean'
            ],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator) {
                if ($this->hasConflictingRule()) {
                    $validator->errors()->add(
                        'payment_gateway_id',
                        'A conflicting withdrawal limit rule already exists for the selected payment method, interval, type, and countries.'
                    );
                }
            }
        ];
    }

    protected function hasConflictingRule(): bool
    {
        $paymentGatewayId = $this->payment_gateway_id;
        $limitInterval = $this->limit_interval;
        $limitType = $this->limit_type;
        $countries = $this->countries ?? [];

        // Get existing rules for same payment method, interval, and type
        $existingRules = PaymentGatewayWithdrawalLimit::query()
            ->where('payment_gateway_id', $paymentGatewayId)
            ->where('limit_interval', $limitInterval)
            ->where('limit_type', $limitType)
            ->when($currentId = $this->route('param'), function ($q) use ($currentId) {
                $q->where('id', '!=', $currentId);
            })
            ->get();

        foreach ($existingRules as $existingRule) {
            $existingCountries = $existingRule->countries ?? [];

            // If either is empty or contains 'all', they conflict
            if (blank($countries) || in_array('all', $countries) ||
                blank($existingCountries) || in_array('all', $existingCountries)) {
                return true;
            }

            // Check if there's any overlap in country IDs
            if (!blank(array_intersect($countries, $existingCountries))) {
                return true;
            }
        }

        return false;
    }
}
