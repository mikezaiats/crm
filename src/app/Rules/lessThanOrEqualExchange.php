<?php

namespace App\Rules;

use App\Helpers\ExchangeRateHelper;
use App\Models\Currency;
use Illuminate\Contracts\Validation\Rule;

class lessThanOrEqualExchange implements Rule
{
    private $exchange_rate;

    /**
     * Create a new rule instance.
     *
     * @return void
     */
    public function __construct()
    {
    }

    /**
     * Determine if the validation rule passes.
     *
     * @param  string  $attribute
     * @param  mixed  $value
     * @return bool
     */
    public function passes($attribute, $value)
    {
        $request = request()->request;

        $rec_amount = floatval($request->get('rec_amount'));
        $req_amount = floatval($request->get('req_amount'));

        $req_currency = $request->get('req_currency');
        $rec_currency_id = $request->get('rec_currency');
        $rec_currency = Currency::query()->where('id', $rec_currency_id)->pluck('code')->first();

        $exchange_rate = 1;

        if ($request->has('exchange_rate')) {
            $exchange_rate = $request->get('exchange_rate');
        }

        if ($req_currency != $rec_currency) {
            $exchange_details = ExchangeRateHelper::getExchangeRate([
                'transfer_amount' => $req_amount,
                'from_currency' => $req_currency,
                'to_currency' => $rec_currency,
            ]);

            if ($exchange_details && $exchange_details['status'] == 'success') {
                $data = $exchange_details['data'];
                $req_amount = $data['net_amount'];
                $exchange_rate = $data['exchange_rate'];
            }
        }

        $this->exchange_rate = $exchange_rate;

        $buffer = 0.05;

        if ($rec_amount <= ($req_amount + $req_amount * $buffer)) {
            return true;
        }

        return false;
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message()
    {
        return trans('validation.custom.less_lan_equal_amount', ['ex_rate' => $this->exchange_rate]);
    }
}
