<?php

namespace App\Http\Requests;

use App\Models\Role;
use App\Models\Country;
use App\Rules\ValidCryptoWalletAddress;
use App\Rules\ValidIBAN;
use App\Models\Application;
use App\Payments\Cellulant;
use App\Rules\ValidBSBCode;
use App\Rules\ValidSwiftCode;
use App\Models\PaymentGateway;
use App\Rules\ValidCreditCard;
use Illuminate\Validation\Rule;
use App\Models\BankTransferSpecs;
use Illuminate\Support\Facades\DB;
use App\Rules\EnglishAlphaNumberDash;
use App\Rules\ValidBankAccountNumber;
use App\Rules\ValidTronWalletAddress;
use Illuminate\Support\Facades\Session;
use App\Rules\ValidBitcoinWalletAddress;
use App\Rules\ValidEthereumWalletAddress;
use Illuminate\Foundation\Http\FormRequest;

class FinancialInformationRequest extends FormRequest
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
        $rules = [];

        $gateway_slug = $payment_bank_validation = $payment_id = $withdraw_option = null;
        $application_ids = Application::activeAppIds();

        $payment_gateway_id = $this->get('payment_gateway_id');
        $account_number = $this->get('account_number');
        $application_id = $this->get('application_id');
        $withdraw_option = $this->get('withdraw_option');
        $iban = $this->get('iban');
        $country_id = $this->get('country_id');

        if (!$application_id) {
            $application_id = auth()->user()?->application_id;
        }

        $application = Application::query()->where('id', $application_id)->with([
            'affiliateWebsite:id,iso'
        ])->first();

        $affiliateWebsiteIso = $application?->affiliateWebsite?->iso ?? null;

        if (in_array($this->method(), ['PUT', 'PATCH'])) {
            $payment_id = $this->route('id') ?? $this->route('param');
        }

        if ($payment_gateway_id) {
            $gateway_slug = PaymentGateway::query()->where('id', $payment_gateway_id)->value('slug');
        }

        // bcz we have 2 country selects in the form
        if ($gateway_slug == 'cellulant' && $this->has('cellulant_country_id')) {
            $country_id = $this->get('cellulant_country_id');
        }

        // app payment methods validation
        $rules += [
            'slugname' => 'required',
            'payment_gateway_id' => ['required', 'numeric', 'exists:payment_gateways,id,deleted_at,NULL'],
            'application_id' => [
                Rule::when(!in_array(auth()->user()?->role?->name, Role::$client_roles), ['required', 'numeric', 'in:' . implode(',', (array) $application_ids)], ['nullable'])
            ],
            'account_number' => $this->buildPaymentValidationRules($gateway_slug, $account_number, $payment_gateway_id, $application, $payment_id, 'account_number'),
        ];

        // validate fields for bank transfer // extra information
        if (in_array($gateway_slug, PaymentGateway::$required_bank_gateways)) {
            if ($affiliateWebsiteIso == 'au' && in_array($gateway_slug, ['wire-transfer'])) {
                $rules['bank_statement'] = [
                    Rule::RequiredIf(function () {
                        return in_array($this->method(), ['POST']);
                    }),
                    'file',
                    'image',
                    'mimes:jpeg,png,jpg,gif',
                    'max:2048'
                ];
            }

            if ($gateway_slug == 'cellulant') {
                $rules += [
                    'withdraw_option' => 'required',
                    'iban' => ['nullable'],
                    'routing' => ['nullable'],
                    'swift_code' => ['nullable'],
                    'bsb_code' => ['nullable'],
                ];

                if (in_array($this->method(), ['PUT', 'PATCH'])) {
                    $rules += [
                        'country_id' => [
                            'required',
                            'integer',
                            'exists:countries,id,deleted_at,NULL'
                        ],
                    ];
                } else {
                    $rules += [
                        'cellulant_country_id' => [
                            'required',
                            'integer',
                            'exists:countries,id,deleted_at,NULL'
                        ],
                    ];
                }

                if ($withdraw_option == '1') {
                    $country_code = null;
                    if ($country_id) {
                        $country_code = Country::query()->where('id', $country_id)->value('country_code');
                    }

                    $rules += [
                        'bank_name' => ['nullable', 'string:191', new EnglishAlphaNumberDash(), Rule::requiredIf(function () use ($gateway_slug, $country_code) {
                            return in_array($gateway_slug, ['cellulant']) && ($country_code && empty(Cellulant::COUNTRY_BANKS[$country_code]));
                        })],
                        'bank_name_select' => ['nullable', 'string:191', new EnglishAlphaNumberDash(), Rule::requiredIf(function () use ($gateway_slug, $country_code) {
                            return in_array($gateway_slug, ['cellulant']) && ($country_code && !empty(Cellulant::COUNTRY_BANKS[$country_code]));
                        })],
                        'account_number' => 'required',
                        'currency_id' => 'required',
                        'beneficiary_name' => 'required',
                    ];
                } elseif ($withdraw_option == '2') {
                    $rules += [
                        'mobile_provider' => 'sometimes|' . Rule::requiredIf(!request()->mobile_provider_select),
                        'mobile_provider_select' => 'sometimes|' . Rule::requiredIf(!request()->mobile_provider),
                    ];
                }
            } else {
                $rules += [
                    'country_id' => ['nullable', 'integer', 'exists:countries,id,deleted_at,NULL', Rule::requiredIf(function () use ($gateway_slug) {
                        return !in_array($gateway_slug, ['zain-cash', 'orange-money']);
                    })],
                    'currency_id' => ['nullable', 'exists:currencies,id,deleted_at,NULL', Rule::requiredIf(function () use ($gateway_slug) {
                        return !in_array($gateway_slug, ['zain-cash', 'orange-money']);
                    })],
                    'beneficiary_name' => ['required', 'string:191', new EnglishAlphaNumberDash()],
                    'bank_name' => ['nullable', 'string:191', new EnglishAlphaNumberDash(), Rule::requiredIf(function () use ($gateway_slug) {
                        return !in_array($gateway_slug, ['help2pay', 'cellulant', 'thunderx-instant', 'zain-cash', 'orange-money']);
                    })],
                    'bank_name_select' => ['nullable', 'string:191', new EnglishAlphaNumberDash(), Rule::requiredIf(function () use ($gateway_slug, $country_id) {
                        return in_array($gateway_slug, ['cellulant']) && ($country_id && !empty(Cellulant::COUNTRY_BANKS[$country_id]));
                    })],
                    'iban' => ['nullable'],
                ];
            }

            if ($country_id) {
                $payment_bank_validation = BankTransferSpecs::query()->where('country_id', $country_id)->first();
                if ($payment_bank_validation) {
                    $iban_check = $payment_bank_validation->iban;
                    $routing_check = $payment_bank_validation->routing;
                    $swift_code_check = $payment_bank_validation->swift_code;
                    $bsb_code_check = $payment_bank_validation->bsb_code;
                    $account_number_check = $payment_bank_validation->account_number;

                    $dont_validate_slugs = [
                        'cellulant',
                        'irr-local-transfer',
                    ];

                    if ($iban_check && !in_array($gateway_slug, $dont_validate_slugs)) {
                        $rules['iban'] = $this->buildPaymentValidationRules($gateway_slug, $iban, $payment_gateway_id, $application, $payment_id, 'iban');

                        if ($gateway_slug != 'irr-local-transfer') {
                            $rules['swift_code'][] = new ValidSwiftCode();
                        }
                    }

                    if ($routing_check && !in_array($gateway_slug, ['cellulant', 'thunderx-instant'])) {
                        $rules['routing'] = ['required', 'string', 'string:191', 'size:9'];
                    }

                    if ($swift_code_check && $gateway_slug != 'cellulant') {
                        $rules['swift_code'] = ['required', 'string:191'];

                        if ($gateway_slug != 'irr-local-transfer') {
                            $rules['swift_code'][] = new ValidSwiftCode();
                        }
                    }

                    if ($bsb_code_check && $gateway_slug != 'cellulant') {
                        $rules['bsb_code'] = ['required', 'string:191'];

                        if ($gateway_slug != 'irr-local-transfer') {
                            $rules['bsb_code'][] = new ValidBSBCode();

                            // validate swift code if data added
                            $rules['swift_code'] = [
                                'nullable',
                                'string:191',
                                new ValidSwiftCode(),
                            ];
                        }
                    }

                    if (!$account_number_check) {
                        array_splice($rules['account_number'], 0, 1);
                        array_unshift($rules['account_number'], 'nullable');
                    }
                }
            }
        }

        // check patterns
        if (in_array($gateway_slug, ['skrill'])) {
            $rules['account_number'][] = 'email';
        } elseif (in_array($gateway_slug, ['bitcoin'])) {
            $rules['account_number'][] = new ValidBitcoinWalletAddress();
        } elseif (in_array($gateway_slug, ['ethereum', 'tether-usdt'])) {
            $rules['account_number'][] = new ValidEthereumWalletAddress();
        } elseif (in_array($gateway_slug, ['new-age-crypto' , 'deus-x-pay'])) {
            $rules['coin'] = ['required', 'string'];
            $rules['account_number'][] = ['required', new ValidCryptoWalletAddress()];
        } elseif (in_array($gateway_slug, ['tron-usdt'])) {
            $rules['account_number'][] = new ValidTronWalletAddress();
        } elseif (in_array($gateway_slug, ['zain-cash'])) {
            $rules['account_number'][] = ['required', 'regex:/^(\+962|+964|962|964|0)(7[78]|79)[0-9]{7}$/'];
            $rules['beneficiary_name'] = ['required', 'string:191', new EnglishAlphaNumberDash()];
        } elseif (in_array($gateway_slug, ['zain-cash-iraq'])) {
            $rules['account_number'][] = ['required', 'regex:/^(\+964|964|\+962|962)(7[78]|79)[0-9]{7}$/'];
            $rules['qr_code'] = [
                Rule::RequiredIf(function () {
                    return in_array($this->method(), ['POST']);
                }),
                'file',
                'image',
                'mimes:jpeg,png,jpg,gif',
                'max:2048'
            ];
        } elseif (in_array($gateway_slug, ['orange-money'])) {
            $rules['account_number'][] = ['required', 'regex:/^(\+962|962|0)(7[78]|79)[0-9]{7}$/'];
            $rules['beneficiary_name'] = ['required', 'string:191', new EnglishAlphaNumberDash()];
        } elseif (in_array($gateway_slug, PaymentGateway::$credit_cards)) {
            $rules['account_number'][] = new ValidCreditCard();
        } elseif (in_array($gateway_slug, PaymentGateway::$required_bank_gateways) && !in_array($gateway_slug, ['cellulant'])) {
            $rules['account_number'][] = new ValidBankAccountNumber();
        } elseif (in_array($gateway_slug, ['cellulant']) && $withdraw_option == '1') {
            $rules['account_number'][] = new ValidBankAccountNumber();
        } elseif (in_array($gateway_slug, ['cellulant']) && $withdraw_option == '2') {
            $rules['account_number'][] = 'required';
        } elseif (in_array($gateway_slug, ['u-wallet', 'cliq'])) {
            $rules['wallet_type'] = ['required', 'in:mobile,alias'];
            $rules['account_number'][] = ['required'];

            if ($this->get('wallet_type') == 'alias') {
                $rules['account_number'][] = [
                    'required',
                    'string',
                    'max:255',
                    'min:3',
                    'unique:app_payment_gateways,account_number,NULL,id,deleted_at,NULL',
                    new EnglishAlphaNumberDash()
                ];
            }

            if ($this->get('wallet_type') == 'mobile') {
                $rules['account_number'] = [
                    'required',
                    'unique:app_payment_gateways,account_number,NULL,id,deleted_at,NULL',
                    'regex:/^(\+962|962|0|00962)(7[7-9])[0-9]{7}$/'
                ];
            }
        } elseif (in_array($gateway_slug, ['cliq-g2p'])) {
            $rules['wallet_type'] = ['required', 'in:mobile,alias'];
            $rules['account_number'][] = [
                'required',
                'unique:app_payment_gateways,account_number,NULL,id,deleted_at,NULL'
            ];

            if ($this->get('wallet_type') == 'alias') {
                $rules['account_number'][] = [
                    'required',
                    'string',
                    'max:255',
                    'min:3',
                    'unique:app_payment_gateways,account_number,NULL,id,deleted_at,NULL',
                    new EnglishAlphaNumberDash()
                ];
            }

            if ($this->get('wallet_type') == 'mobile') {
                $rules['account_number'] = [
                    'required',
                    'unique:app_payment_gateways,account_number,NULL,id,deleted_at,NULL',
                    'regex:/^(\+962|962|0|00962)(7[7-9])[0-9]{7}$/'
                ];
            }
        } elseif (in_array($gateway_slug, ['fawry'])) {
            $rules['account_number'][] = [
                'required',
                'string',
                'regex:/^(\+?20|0)?(10|11|12|15)\d{8}$/'
            ];
            $rules['full_name'] = [
                'required','string', 'max:255'
            ];
            $rules['id_card'] = [
                in_array($this->method(), ['PUT', 'PATCH']) ? 'nullable' : 'required',
                'mimes:png,jpg,jpeg,pdf',
                'max:4096'
            ];
        }

        return $rules;
    }

    public function messages()
    {
        $payment_gateway_id = $this->get('payment_gateway_id');

        $message = 'regex';
        if ($payment_gateway_id) {
            $gateway_slug = PaymentGateway::query()->where('id', $payment_gateway_id)->pluck('slug')->first();
            if ($gateway_slug == 'orange-money' || $gateway_slug == 'zain-cash') {
                $message = 'wallets';
            }
        }

        return [
            'account_number.regex' => trans("validation.$message"),
        ];
    }

    private function checkUniqueEntity($column, $application, $request, $gateway_slug)
    {
        if (in_array($gateway_slug, PaymentGateway::$required_bank_gateways)) {
            $relation = 'appPaymentBank';
        } else {
            $relation = 'appPaymentGateway';
        }
        $payment_gateway_id = request()->payment_gateway_id;

        return Application::query()
            ->whereHas($relation, function ($bank) use ($column, $request, $payment_gateway_id) {
                $bank->where($column, $request)
                    ->where('payment_gateway_id', $payment_gateway_id);
            })
            ->whereHas('affiliateWebsite', function ($website) use ($application) {
                $website->where('id', $application->affiliate_website_id);
            })
            ->whereNull('deleted_at')
            ->exists();
    }

    private function buildPaymentValidationRules($gateway_slug, $value, $payment_gateway_id, $application, $payment_id, $column)
    {
        $payment_table = (in_array($gateway_slug, PaymentGateway::$exists_in_app_banks)) ? 'app_payment_banks' : 'app_payment_gateways';

        $rules = ['required'];

        # if the auth is client , then the account number is always (UNIQUE)
        if (in_array(auth()->user()?->role?->name, Role::$client_roles)) {
            $rules[] = Rule::unique($payment_table)
            ->where(function ($q) use ($value, $payment_gateway_id, $payment_id, $column, $application) {
                $q->where('payment_gateway_id', $payment_gateway_id);
                $q->where($column, $value);

                # if the user is trying to update his financial information
                if (in_array($this->method(), ['PUT', 'PATCH'])) {
                    $q->where('id', '!=', $payment_id)->where('application_id', '=', $application->id);
                }

                return $q->whereNull('deleted_at');
            });

            if ($column == 'iban') {
                $rules[] = new ValidIBAN();
            }
        } else {
            # if the employee is trying to Verify Financial Information with existing account number on SAME entity , (UNIQUE)
            if ($this->checkUniqueEntity($column, $application, request()->account_number, $gateway_slug)) {
                $rules[] = Rule::unique($payment_table)->where(function ($q) use ($value, $payment_gateway_id, $payment_id, $column, $application) {
                    $q->where('payment_gateway_id', $payment_gateway_id);
                    $q->where($column, $value);
                    if (in_array($this->method(), ['PUT', 'PATCH'])) {
                        $q->where('id', '!=', $payment_id)->where('application_id', '=', $application->id);
                    }

                    return $q->whereNull('deleted_at');
                });

                if ($column == 'iban') {
                    $rules[] = new ValidIBAN();
                }
            } else {
                # in case account number exists on (DIFF) entity , we only alert him
                $exists = DB::table($payment_table)
                    ->where($column, $value)
                    ->where('payment_gateway_id', $payment_gateway_id)
                    ->whereNull('deleted_at')
                    ->exists();

                if ($exists) {
                    Session::flash('info', trans('content.existing_financial_information'));
                }
            }
        }

        return $rules;
    }
}
