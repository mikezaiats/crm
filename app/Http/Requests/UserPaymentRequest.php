<?php

namespace App\Http\Requests;

use App\Models\Currency;
use App\Models\MtAccount;
use App\Models\PaymentGateway;
use App\Models\User;
use App\Payments\Help2Pay;
use App\Payments\PayFawry;
use App\Rules\EnglishAlphaNumberDash;
use App\Rules\MaxDepositCap;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\Rule;

class UserPaymentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    public function prepareForValidation()
    {
        if (Session::has('g2p_deposit_order')) {
            $this->merge([
                'amount' => Session::get('g2p_deposit_order.amount'),
                'currency' => Session::get('g2p_deposit_order.currency'),
                'card_id' => Session::get('g2p_deposit_order.card_id'),
                'month' => Session::get('g2p_deposit_order.month'),
                'year' => Session::get('g2p_deposit_order.year'),
            ]);
        }
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $rules = [];

        $user = auth()->user();
        $slug = $this->get('slug');

        $paymentGateway = PaymentGateway::query()->where('slug', $slug)->first();

        if (!$paymentGateway) {
            return $rules;
        }

        # payment method config exceptions
        $paymentGatewayException = $paymentGateway->getPaymentGatewayException();
        $minDepositCondition = $paymentGatewayException['min_deposit'] ? 'min:' . $paymentGatewayException['min_deposit'] : 'min:1';
        $maxDepositCondition = $paymentGatewayException['max_deposit'] ? 'max:' . $paymentGatewayException['max_deposit'] : '';

        # payment method currencies
        $currencyIds = json_decode($paymentGateway->currencies, true);
        $currency_codes = Currency::query()->whereIn('id', $currencyIds)->pluck('code')->toArray();

        $currentYear = date('y');

        switch ($slug) {
            case 'wire-transfer':
            case 'wire-transfer-jo':
                $rules = [
                    'amount' => ['required', 'numeric'],
                    'currency' => ['required', 'numeric', Rule::in($currencyIds)],
                    'proof_of_payment' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:8192',
                    'site_bank_id' => 'sometimes|required|exists:site_banking_details,id',
                ];

                break;

            case 'paypal':
            case 'skrill':
                $rules = [
                    'amount' => ['required', 'numeric'],
                    'currency' => ['required', 'numeric', Rule::in($currencyIds)],
                    'account_number' => 'required|email',
                ];

                break;

            case 'fawry':
                $paymentMethods = implode(',', PayFawry::PAYMENT_METHODS);

                $rules = [
                    'amount' => ['required', 'numeric'],
                    'currency' => ['required', 'string', 'in:' . implode(',', $currencyIds)],
                    'payment_method' => ['required', 'string', "in:$paymentMethods"],
                    'full_name' => ['required', 'string', 'max:255'],
                    'email' => ['required', 'email', 'max:255'],
                    'phone_number' => [
                        'required',
                        'string',
                        'regex:/^(\+?20|0)?(10|11|12|15)\d{8}$/'
                    ],
                ];

                break;

            case 'new-age-crypto':
            case 'deus-x-pay':
            case 'astropay':
            case 'sticpay':
            case 'bttpay':
            case 'mepspay':
            case 'polipay':
            case 'tazapay':
            case 'network-pay':
            case 'praxis-cashier':
            case 'e-fawateercom':
            case 'ozow':
            case 'perfect-money':
                $rules = [
                    'amount' => ['required', 'numeric'],
                    'currency' => ['required', 'string', 'in:' . implode(',', $currencyIds)],
                ];

                break;

            case 'tron-usdt':
                $rules = [
                    'amount' => ['required', 'numeric'],
                    'confirmation_deposit_funds' => 'required|accepted',
                ];

                break;

            case 'tether-usdt':
                $rules = [
                    'amount' => ['required', 'numeric'],
                    'confirmation_deposit_funds' => 'required|accepted',
                ];

                break;

            case 'bitcoin':
            case 'meta-mask-ethereum':
            case 'coinify':
                $rules = [
                    'amount' => ['required', 'numeric'],
                ];

                break;

            case 'payid':
                $rules = [
                    'amount' => ['required', 'numeric'],
                    'currency' => ['required', 'numeric'],
                    'proof_of_payment' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:6144',
                    'account_currency' => 'nullable',
                    'site_bank_id' => 'sometimes|required|exists:site_banking_details,id',
                ];

                break;

            case 'ethereum':
                $rules = [
                    'amount' => ['required', 'numeric'],
                    'confirmation_deposit_funds' => 'required|accepted',
                ];

                break;

            case 'local-exchanger-transfer':
            case 'local-bangladesh-transfer':
            case 'local-egypt-transfer':
                $rules = [
                    'amount' => ['required', 'numeric'],
                    'from_currency' => ['required', 'numeric'],
                    'proof_of_payment' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:8192',
                ];

                break;

            case 'cliq':
                $rules = [
                    'amount' => ['required', 'numeric'],
                    'currency' => ['required', 'numeric'],
                    'proof_of_payment' => 'required|file|mimes:jpeg,png,jpg,gif,pdf|max:8192',
                    'site_bank_id' => 'sometimes|required|exists:site_banking_details,id',
                ];

                break;

            case 'cellulant':
            case 'cellulant-egp':
                $rules = [
                    'amount' => ['required', 'numeric'],
                    'currency' => ['required', 'numeric', Rule::in($currencyIds)],
                    'phone_number' => ['required', 'numeric'],
                ];

                break;

            case 'ipay':
                $rules = [
                    'amount' => ['required', 'numeric'],
                    'currency' => ['required', 'numeric', Rule::in($currencyIds)],
                    'phone_number' => 'required',
                    'email' => 'required|max:191|email:rfc,spoof,filter',
                ];

                break;

            case 'thunderx-instant':
            case 'thunderx-qr':
                $rules = [
                    'amount' => ['required', 'numeric'],
                    'currency' => 'required|in:' . implode(',', (array) $currency_codes),
                ];

                break;

            case 'interac':
                $rules = [
                    'amount' => ['required', 'numeric'],
                    'currency' => ['required', 'numeric', Rule::in($currencyIds)],
                ];

                break;
            case 'orange-money':
            case 'zain-cash':
                $rules = [
                    'amount' => ['required', 'numeric'],
                    'currency' => ['required', 'numeric', Rule::in($currencyIds)],
                    'alias' => ['required', 'regex:/^(\+962|962|0)(7[78]|79)[0-9]{7}$/'],
                    'otp' => 'nullable|numeric',
                ];

                break;

            case 'm-pesapay':
                $rules = [
                    'amount' => ['required', 'numeric'],
                    'phone_number' => ['required', 'numeric', 'regex:/^254(7|1)([0-9]{8})$/'],
                    'currency' => ['required', 'numeric', Rule::in($currencyIds)],
                ];

                break;

            case 'gate-to-pay':
                $rules = [
                    'amount' => ['required', 'numeric'],
                    'currency' => ['required', 'numeric', Rule::in($currencyIds)],
                    'card_id' => 'required',
                    'month' => 'required|max:12|min:1|digits:2',
                    'year' => 'required|numeric|min:' . $currentYear . '|max:' . $currentYear + 10 . '|digits:2',
                    'otp' => 'nullable',
                ];

                break;

            case 'help2pay':
                $payment_currencies = Help2Pay::CURRENCIES;
                $payment_banks = Help2Pay::DEPOSIT_BANKS;
                $allowed_banks = [];

                $allowed_currency_codes = array_keys($payment_currencies);
                foreach ($payment_banks as $curr => $b) {
                    if ($this->get('currency') == $curr) {
                        $allowed_banks = array_merge($allowed_banks, array_keys($b));

                        break;
                    }
                }

                $rules = [
                    'amount' => ['required', 'numeric'],
                    'currency' => 'required|in:' . implode(',', (array) $allowed_currency_codes),
                    'account_number' => 'required|string|max:191',
                    'bank_name' => 'required|string|in:' . implode(',', (array) $allowed_banks),
                ];

                break;

            case 'pay-retailers':
                $rules = [
                    'amount' => ['required', 'numeric'],
                    'currency' => 'required',
                    'country' => 'required',
                    'bank_details' => 'required',
                    'id_number' => 'required',
                ];

                break;

            case 'credit-card':
                $rules = [
                    'amount' => ['required', 'numeric'],
                    'currency' => 'required|numeric',
                    'account_number' => 'required|numeric',
                    'name' => 'required|string',
                    'email' => 'required|max:191|email:rfc,spoof,filter',
                    'zip_code' => 'required|string',
                    'address' => 'required|string',
                    'city' => 'required|string',
                    'country_id' => 'required|numeric|exists:countries,id,deleted_at,NULL',
                    'state' => 'required|string',
                ];

                break;

            case 'nganluong':
                $rules = [
                    'amount' => ['required', 'numeric'],
                    'currency' => 'required|numeric',
                    'account_number' => 'required|numeric',
                    'name' => 'required|string',
                    'email' => 'required|max:191|email:rfc,spoof,filter',
                    'post_code' => 'required|numeric',
                    'phone_number' => 'required|numeric',
                    'address' => 'required|string',
                    'ng_payment_options' => 'required',
                    'bankcode' => 'required',
                ];

                break;

            case 'fasapay':
            case 'neteller':
                $rules = [
                    'amount' => ['required', 'numeric'],
                    'currency' => ['required', 'numeric', Rule::in($currencyIds)],
                    'account_number' => 'required',
                ];

                break;

            case 'payspace':
            case 'bridgerpay':
                $rules = [
                    'amount' => ['required', 'numeric'],
                    'currency' => ['required', 'numeric', Rule::in($currencyIds)],
                    'account_number' => 'required|numeric',
                ];

                break;

            case 'zain-cash-iraq':
                $rules = [
                    'amount' => ['required', 'numeric'],
                    'phone_number' => ['required', 'regex:/^(\+964|964|\+962|962)(7[78]|79)[0-9]{7}$/'],
                    'pay_amount' => ['required', 'numeric'],
                    'proof_of_payment' => 'required|file|mimes:jpeg,png,jpg,gif,pdf|max:8192',
                ];

                break;

            case 'u-wallet':
                $rules = [
                    'amount' => ['required', 'numeric'],
                    'currency' => ['required', 'numeric', Rule::in($currencyIds)],
                    'type' => ['required', 'in:mobile,alias'],
                    'phone_number' => [
                        Rule::requiredIf(function () {
                            return $this->get('type') == 'mobile';
                        }),
                        'nullable',
                        'regex:/^(\+962|962|0)78[0-9]{7}$/',
                    ],
                    'alias_name' => [
                        Rule::requiredIf(function () {
                            return $this->get('type') == 'alias';
                        }),
                        'nullable',
                        'string',
                        'max:255',
                        'min:3',
                    ],
                ];

                break;

            case 'zotapay':
                $rules = [
                    'account_number' => 'required|numeric|digits:16',
                    'amount' => ['required', 'numeric'],
                    'currency' => ['required', 'numeric', Rule::in($currencyIds)],
                    'address' => 'required|string|max:191',
                    'city' => 'required|string|max:191',
                    'zip_code' => 'required|integer',
                    'state' => 'required|max:2',
                ];

                break;

            default:
                $rules = [
                    'amount' => ['required', 'numeric'],
                ];

                break;
        }

        # amount validation rules
        if (!empty($minDepositCondition)) {
            $rules['amount'][] = $minDepositCondition;
        }
        if (!empty($maxDepositCondition)) {
            $rules['amount'][] = $maxDepositCondition;
        }
        $rules['amount'][] = new MaxDepositCap($user);

        # handle deposit to account validation rules
        $this->appendMtAccountRule($user, $rules, request());

        # agreement confirmation validation rules
        $rules['confirmation'] = 'required|accepted';
        $rules['deposit_confirmation'] = [
            'nullable',
            'boolean',
            Rule::requiredIf(function () use ($user) {
                return $user->cannot('access-asic-domain');
            }),
        ];

        if (in_array($slug, ['orange-money', 'gate-to-pay', 'zain-cash'])) {
            $rules['confirmation'] = 'nullable';
            $rules['deposit_confirmation'] = 'nullable';
        }

        if ($this->has('otp') && in_array($slug, ['orange-money', 'zain-cash'])) {
            $rules['otp'] .= '|required';
        }

        if ($slug === 'gate-to-pay' && session()->has('show_otp') && session()->get('show_otp') == true) {
            $rules['otp'] .= '|required';
            $rules['confirmation'] = 'required|accepted';
            $rules['deposit_confirmation'] = 'required|accepted';
        }

        if (in_array($slug, ['new-age-crypto', 'deus-x-pay'])) {
            $rules['cryptocurrency'] = ['required', 'string'];
        }

        if ($slug === 'help2pay') {
            $app_payment = $user->application->appPaymentBank()
                ->where('payment_gateway_id', $paymentGateway->id)
                ->where('account_number', $this->get('account_number'))
                ->first();

            if (!$app_payment) {
                $rules['account_number'] .= '|unique:app_payment_banks,account_number,NULL,id,deleted_at,NULL';
                $rules['beneficiary_name'] = ['required', 'max:191', new EnglishAlphaNumberDash()];
            }
        }

        if ($slug === 'm-pesapay') {
            $app_payment = $user->application->appPaymentGateway()
                ->where('payment_gateway_id', $paymentGateway->id)
                ->where('account_number', $this->get('phone_number'))
                ->first();

            if (!$app_payment) {
                $rules['phone_number'][] = 'unique:app_payment_gateways,account_number,NULL,id,deleted_at,NULL';
            }
        }

        if (in_array($slug, ['payspace', 'fasapay', 'skrill', 'neteller', 'paypal' , 'zotapay'])) {
            $app_payment = $user->application->appPaymentGateway()
                ->where('payment_gateway_id', $paymentGateway->id)
                ->where('account_number', $this->get('account_number'))
                ->first();

            if (!$app_payment) {
                $rules['account_number'] .= '|unique:app_payment_gateways,account_number,NULL,id,deleted_at,NULL';
            }
        }

        $rules['slug'] = ['required', 'string'];
        $rules['payment_gateway_id'] = ['nullable', 'numeric', 'exists:payment_gateways,id,deleted_at,NULL'];

        return $rules;
    }

    private function appendMtAccountRule(?User $user, array &$rules, Request $request)
    {
        if ($user->can('direct-deposit-mt')) {
            $rules['mt_account'] = [
                'required'
            ];

            $accounts = MtAccount::getUserTransactionalAccounts($user);

            if ($request->mt_account) {
                if ($request->mt_account == 'wallet') {
                    unset($rules['mt_account']);

                    return;
                }

                $mt_real_account_ids = array_keys($accounts);
                $rules['mt_account'][] = Rule::exists('mt_accounts', 'id')->whereNull('deleted_at');
                $rules['mt_account'][] = Rule::in($mt_real_account_ids);
            }
        }
    }

    public function messages(): array
    {
        return [
            'alias.regex' => trans('validation.wallets'),
        ];
    }
}
