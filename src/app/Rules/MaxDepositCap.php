<?php

namespace App\Rules;

use App\Helpers\ExchangeRateHelper;
use App\Models\Currency;
use App\Models\PaymentGateway;
use App\Models\TransactionType;
use Illuminate\Contracts\Validation\Rule;

class MaxDepositCap implements Rule
{
    private $max_deposit_cap = null;

    private $user;

    private $message;

    public function __construct($user = null)
    {
        if (!$user) {
            $user = auth()->user();
        }

        $this->user = $user;

        if ($this->user->can(['mobile-semi-approved'])) {
            // for mobile users
            $this->max_deposit_cap = PaymentGateway::MAX_DEPOSIT_FOR_MOBILE;
        } elseif (!has_mobile_eligibility() && $this->user->can(['not-verified', 'direct-deposit-account'])) {
            // for web users
            if ($this->user->can('access-glb-domain')) {
                $this->max_deposit_cap = PaymentGateway::MAX_DEPOSIT_PRE_APPROVED_GLOBAL;
            } else {
                $this->max_deposit_cap = PaymentGateway::MAX_DEPOSIT_PRE_APPROVED;
            }
        }

        $this->message = trans('validation.custom.max_deposit_cap', [
            'amount' => $this->max_deposit_cap,
        ]);
    }

    public function passes($attribute, $amount)
    {
        if ($this->max_deposit_cap) {
            $net_value = $amount;

            $deposit = TransactionType::query()->where('key', 'deposit')->first();

            $from_currency = request()->currency;
            if ($from_currency) {
                if (is_numeric($from_currency)) {
                    $from_currency = Currency::query()->where('id', $from_currency)->pluck('code')->first();
                }

                // get exchange rate
                $exchange_details = ExchangeRateHelper::getExchangeRate([
                    'transfer_amount' => $amount,
                    'from_currency' => $from_currency,
                    'to_currency' => 'USD',
                ]);

                if (!array_key_exists('data', $exchange_details)) {
                    $this->message = trans('validation.custom.exchange_rate_issue');

                    return false;
                }

                $net_value = $exchange_details['data']['net_amount'];
            }

            if ($net_value > $this->max_deposit_cap
                || ($this->user->application->totalTransactions([$deposit->key, 'deposit_correction']) + $net_value) > $this->max_deposit_cap) {
                return false;
            }
        }

        return true;
    }

    public function message()
    {
        return $this->message;
    }
}
