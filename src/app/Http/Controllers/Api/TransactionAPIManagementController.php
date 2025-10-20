<?php

namespace App\Http\Controllers\Api;

use App\Models\Role;
use App\Models\User;
use App\Models\Currency;
use App\Models\MtAccount;
use App\Helpers\MailHelper;
use App\Models\Transaction;
use Illuminate\Http\Request;
use App\Models\TemporaryFund;
use App\Models\AppPaymentBank;
use App\Models\PaymentGateway;
use App\Models\TransactionType;
use Illuminate\Http\JsonResponse;
use App\Helpers\TransactionHelper;
use App\Helpers\ExchangeRateHelper;
use App\Http\Controllers\Controller;
use App\Services\TransactionService;

class TransactionAPIManagementController extends Controller
{
    /**
     * @param  Request  $request
     *
     *  Required Params:
     *
     * @array(
     * "slug" => "wire-transfer",
     * "login" => 550000112,
     * "currency" => 1,
     * "amount" => 132
     *)
     *
     * @return JsonResponse
     */
    public function deposit(Request $request): JsonResponse
    {
        [$data, $user, $mt_account, $payment_gateway_id, $currency, $amount] = $this->PrepareData($request);

        $proof_of_payment = null;
        $fund_token = generate_unique_token();

        $temp_data = [
            'user_id' => $user->id,
            'application_id' => $user->application_id,
            'payment_gateway_id' => $payment_gateway_id,
            'req_amount' => $amount,
            'req_currency' => $currency,
            'ip_address' => ip_address(),
            'status' => '0',
            'rec_mt_account_id' => $mt_account,
            'fund_token' => $fund_token,
            'attachment' => $proof_of_payment,
        ];

        $tempFundsObj = TemporaryFund::query()->create($temp_data);

        TransactionHelper::approve($tempFundsObj);

        $tempFundsObj->transaction->status = 1;
        $tempFundsObj->transaction->save();

        return response()->json([
            'status' => 'success',
            'message' => 'Successfully created',
            'data' => $temp_data,
        ]);
    }

    /**
     * @param  Request  $request
     *
     *  Required Params:
     *
     * @array(
     * "slug" => "wire-transfer",
     * "login" => 550000112,
     * "currency" => 1,
     * "amount" => 132,
     * "payment_id" => 1
     *)
     *
     * @return JsonResponse
     */
    public function withdraw(Request $request): JsonResponse
    {
        [$data, $user, $mt_account, $payment_gateway_id, $currency, $amount] = $this->PrepareData($request);

        $payment_id = $data['payment_id'];

        $app_payment_gateway = AppPaymentBank::query()->where([
            'id' => $payment_id,
            'application_id' => $user->application_id,
        ])->with(['paymentGateway'])->first();

        if ($app_payment_gateway && $app_payment_gateway->paymentGateway) {
            $payment_gateway = $app_payment_gateway->paymentGateway;
            $payment_gateway_id = $payment_gateway->id;
        }

        $app_payment_bank = $user->application->appPaymentBank->where('id', $payment_id)->first();

        $from_currency_code = Currency::query()->where('id', $currency)->pluck('code')->first();

        $sender_mt_account = MtAccount::query()->where('id', $mt_account)->first();

        $to_currency_code = $sender_mt_account->mtGroup->currency->code;

        // get the free margin
        $net_amount_ex = ExchangeRateHelper::getExchangeRate([
            'transfer_amount' => MtAccount::getMtAvailableMargin($mt_account),
            'from_currency' => $to_currency_code,
            'to_currency' => $from_currency_code,
        ]);

        if ($net_amount_ex['status'] !== 'success') {
            return response()->json([
                'status' => 'error',
                'message' => 'Transaction Error, try again later.',
                'data' => $net_amount_ex,
            ]);
        }

        $account_balance = $net_amount_ex['data']['net_amount'];

        if ($account_balance < $amount) {
            return response()->json([
                'status' => 'error',
                'message' => 'Insufficient balance.',
                'data' => $net_amount_ex,
            ]);
        }

        $withdraw_balance = ExchangeRateHelper::getExchangeRate([
            'transfer_amount' => $amount,
            'from_currency' => $from_currency_code,
            'to_currency' => $to_currency_code,
        ]);

        if ($withdraw_balance['status'] !== 'success') {
            return response()->json([
                'status' => 'error',
                'message' => 'Transaction Error, try again later.',
                'data' => $withdraw_balance,
            ]);
        }

        $rec_amount_net = $withdraw_balance['data']['net_amount'];
        $rec_currency_id = $sender_mt_account->mtGroup->currency_id;
        $exchange_rate = $withdraw_balance['data']['exchange_rate'];

        // withdraw fees
        $withdrawal_fees = PaymentGateway::getPaymentWithdrawalFees($payment_gateway->id, $user);
        $rec_amount = $rec_amount_net - ($rec_amount_net * $withdrawal_fees);

        // withdraw from mt account
        $tx_comment = 'To '. $payment_gateway->name;
        $transfer_amount = TransactionService::mtWithdraw($mt_account, $rec_amount_net, $tx_comment);

        if ($transfer_amount && $transfer_amount['status'] != 'success') {
            return response()->json([
                'status' => 'error',
                'message' => 'Transaction Error, try again later.',
                'data' => $transfer_amount,
            ]);
        }

        // get role to assign and create a transaction
        $transaction_type = TransactionType::query()->where('key', 'withdrawal')->first();

        $assignedRole = Role::assigneeBasedWorkflow(
            category: 'transaction',
            type: $transaction_type->name,
            affiliate_website_id: $user->application->affiliate_website_id,
        );

        $transaction = Transaction::query()->create([
            'application_id' => $user->application_id,
            'account_manager_id' => $user->application?->getAccountManager()?->id,
            'user_id' => $user->id,
            'executed_by' => $user->id,
            'transaction_type_id' => $transaction_type->id,
            'app_payment_id' => $app_payment_bank->id,
            'source' => $payment_gateway_id,
            'status' => Transaction::STATUS_PENDING,
            'ip_address' => ip_address(),
            'req_amount' => $amount,
            'req_currency' => $currency,
            'rec_amount' => $rec_amount,
            'rec_currency' => $rec_currency_id,
            'exchange_rate' => $exchange_rate,
            'role_id' => $assignedRole->id,
            'sender_mt_account_id' => $mt_account,
        ]);

        MailHelper::sendTransactionNotification($transaction);

        return response()->json([
            'status' => 'success',
            'message' => 'Withdrawal request has been submitted.',
            'data' => $transaction,
        ]);
    }

    /**
     * @param  Request  $request
     * @return array
     */
    private function PrepareData(Request $request): array
    {
        $data = $request->get('data');
        $slug = $data['slug'];
        $login = $data['login'];
        $user = User::getUserByLogin($login);
        $mt_account = MtAccount::getByLogin($login)->id;

        $payment_gateways = PaymentGateway::query()->where('slug', $slug)->first();
        $payment_gateway_id = $payment_gateways->id;
        $currency = $data['currency'];
        $amount = (float) $data['amount'];

        return [$data, $user, $mt_account, $payment_gateway_id, $currency, $amount];
    }
}
