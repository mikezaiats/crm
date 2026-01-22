<?php

namespace App\Http\Controllers\Api;

use App\Models\Role;
use App\Models\Currency;
use App\Helpers\MailHelper;
use App\Models\Application;
use App\Models\Transaction;
use App\Services\TransactionService;
use Illuminate\Http\Request;
use App\Models\PaymentGateway;
use App\Models\TransactionType;
use App\Helpers\ExchangeRateHelper;
use App\Http\Controllers\Controller;
use App\Models\PaymentMethodWebhookLog;
use Illuminate\Support\Facades\Validator;
use App\Libraries\Manaf\TransferDepositions;

class GateToPayController extends Controller
{
    public function transferFunds(Request $request)
    {
        $slug = 'gate-to-pay';
        $status = '0';
        $net_amount = null;

        $paymentGateway = PaymentGateway::query()->where('slug', $slug)->firstOrFail();

        PaymentMethodWebhookLog::query()->create([
            'payment_gateway_id' => $paymentGateway?->id,
            'response' => [
                'request' => request()->request->all(),
                'header' => request()->headers->all(),
                'method' => request()->method(),
                'type' => 'mobile',
            ],
        ]);

        // validate the request
        $deposit = $paymentGateway->getPaymentGatewayException();
        $minDepositCondition = 'min:1';
        $maxDepositCondition = $deposit['max_deposit'] ? 'max:' . $deposit['max_deposit'] : '';

        $rules = [
            'customerId' => 'required',
            'depositAmount' => ['required', 'numeric'],
            'currency' => 'required',
            'transactionId' => 'required',
        ];

        if (!empty($minDepositCondition)) {
            $rules['depositAmount'][] = $minDepositCondition;
        }

        if (!empty($maxDepositCondition)) {
            $rules['depositAmount'][] = $maxDepositCondition;
        }

        // remove the extra N letter from the customer id
        $request->customerId = str_replace('N', '', $request->customerId);

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json([
                'isSuccess' => false,
                'errors' => $validator->messages(),
            ]);
        }

        // check the receiver user
        $application = Application::query()
            ->where('id', $request->customerId)
            ->with([
                'mainAppWallet.currency',
                'appMtWallet.mtGroup.currency',
            ])
            ->first();

        if (!$application) {
            return response()->json([
                'isSuccess' => false,
                'errors' => 'Invalid customer ID',
            ]);
        }

        // get the user wallet and currency
        if ($application->mainAppWallet) {
            $walletCurrency = $application->mainAppWallet->currency;
            $walletCurrencyCode = $walletCurrency->code;
            $walletCurrencyId = $walletCurrency->id;
        } elseif ($application->appMtWallet) {
            $walletCurrency = $application->appMtWallet->mtGroup->currency;
            $walletCurrencyCode = $walletCurrency->code;
            $walletCurrencyId = $walletCurrency->id;
        } else {
            return response()->json([
                'isSuccess' => false,
                'errors' => 'User does not have a wallet to receive funds!',
            ]);
        }

        // get exchange rate
        $exchange_details = ExchangeRateHelper::getExchangeRate([
            'transfer_amount' => $request->depositAmount,
            'from_currency' => $request->currency,
            'to_currency' => $walletCurrencyCode,
        ]);

        $ticket_no = null;

        if ($exchange_details['status'] == 'success') {
            $net_amount = $exchange_details['data']['net_amount'];

            if ($application->mainAppWallet) {
                $deposit = TransactionService::walletDeposit($application->mainAppWallet, $net_amount);
            } elseif ($application->appMtWallet) {
                $deposit = TransactionService::mtDeposit($application->appMtWallet->id, $net_amount);

                if (array_key_exists('ticket', $deposit)) {
                    $ticket_no = $deposit['ticket'];
                    $ticket_no = " | MetaTrader Ticket No: {$ticket_no}";
                }

                if ($deposit && is_array($deposit)) {
                    $deposit = $deposit['status'];
                }
            }

            if ($deposit && $deposit == 'success') {
                $status = '1';
            }
        }

        $transactionType = TransactionType::query()->where('key', 'deposit')->first();

        $reqCurrencyId = Currency::code($request->currency)->value('id');

        if ($status == '1') {
            $assignedRoleId = $application->mainUser->role_id;
        } else {
            $assignedRole = Role::assigneeBasedWorkflow(
                category: 'transaction',
                type: $transactionType->name,
                affiliate_website_id: $application->affiliate_website_id,
            );
            $assignedRoleId = $assignedRole->id;
        }

        // if transaction is success then create an approved transactions,
        // if not, we will create a pending transaction
        $transaction = Transaction::query()->create([
            'application_id' => $application->id,
            'user_id' => $application->mainUser->id,
            'transaction_type_id' => $transactionType->id,
            'rec_mt_account_id' => $application->appMtWallet->id ?? null,
            'status' => $status,
            'ip_address' => ip_address(),
            'exchange_rate' => $exchange_details['data']['exchange_rate'] ?? null,
            'req_amount' => $request->depositAmount,
            'req_currency' => $reqCurrencyId,
            'rec_amount' => $net_amount,
            'rec_currency' => $walletCurrencyId,
            'role_id' => $assignedRoleId,
            'executed_by' => $application->mainUser->id,
            'account_manager_id' => $application?->getAccountManager()?->id,
            'extra_transaction_id' => $request->transactionId ?? null,
            'source' => $paymentGateway->id,
            'comment' => 'Feed My Trading Account' . $ticket_no,
            'fee' => 0
        ]);

        // notify the account manager
        MailHelper::sendTransactionNotification($transaction);

        if ($application->isEligibleForManaf()) {
            $this->integrationWithManaf(class: TransferDepositions::class, object: $transaction, method: 'transferDepositionByTradeNumber');
        }

        return response()->json([
            'isSuccess' => true,
            'errors' => [],
        ]);
    }
}
