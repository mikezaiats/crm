<?php

namespace App\Http\Requests;

use App\Models\User;
use App\Models\Transaction;
use App\Models\PaymentGateway;
use App\Models\TransactionType;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class StoreTransactionRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $transaction_types_list = TransactionType::getTransactionTypes();

        $transaction_type = $this->transaction_type;

        $user = null;
        $accounts = $optional_account_number_payments = [];

        if ($this->user_id) {
            $user = User::findOrFail($this->user_id);
            session(['user' => $user]);

            $bank_accounts = $user->application->appPaymentBank->pluck('id')->toArray();
            $other_accounts = $user->application->appPaymentGateway->pluck('id')->toArray();
            $accounts = array_merge((array) $bank_accounts, (array) $other_accounts);

            $optional_account_number_payments = PaymentGateway::query()->inFinanceable()->pluck('id')->toArray();
        }

        $rules = [
            'user_id' => [
                'required',
                'exists:users,id,deleted_at,NULL'
            ],
            'transaction_type' => [
                'required',
                'in:' . implode(',', array_keys($transaction_types_list))
            ],
            'req_amount' => [
                'required',
                'numeric',
                'min:0'
            ],
            'req_currency' => [
                'nullable',
                'exists:currencies,id,deleted_at,NULL',
                Rule::requiredIf(function () use ($transaction_type) {
                    return !in_array($transaction_type, ['Held', 'Withdrawal Correction', 'Deposit Correction']);
                })
            ],
            'attachment' => [
                'nullable',
                'mimes:jpeg,png,jpg,gif,pdf',
                'max:6144',
                Rule::requiredIf(function () use ($transaction_type) {
                    return in_array($transaction_type, ['Held']);
                })
            ],
            'trans_comment' => [
                'nullable',
                'string',
                'max:199',
                Rule::requiredIf(function () use ($transaction_type) {
                    return in_array($transaction_type, ['Held']);
                })
            ],
            'extra_transaction_id' => [
                'nullable',
                'string',
                'max:191',
            ],
            'app_payment_id' => [
                'nullable',
                'exists:payment_gateways,id,deleted_at,NULL',
                Rule::requiredIf(in_array($transaction_type, [
                    'Deposit',
                    'Withdrawal',
                ])),
            ],
            'account_number' => [
                'nullable',
                'in:' . implode(',', array_values((array) $accounts)),
                Rule::requiredIf(!in_array($this->app_payment_id, $optional_account_number_payments) && $transaction_type == 'Withdrawal'),
            ],
            'mt_account_id' => [
                'nullable',
                'exists:mt_accounts,id,deleted_at,NULL',
                Rule::requiredIf(function () use ($user) {
                    return $user?->cannot('access-app-wallet');
                })
            ],
            'receiver_account' => [
                'nullable',
                'exists:applications,id,deleted_at,NULL',
                Rule::requiredIf(function () use ($transaction_type) {
                    return in_array($transaction_type, Transaction::$agent_transactions);
                })
            ],
        ];

        return $rules;
    }
}
