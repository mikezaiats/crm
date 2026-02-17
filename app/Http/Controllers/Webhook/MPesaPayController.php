<?php

namespace App\Http\Controllers\Webhook;

use Exception;
use App\Models\AppWallet;
use App\Helpers\MailHelper;
use App\Models\Transaction;
use App\Models\TemporaryFund;
use App\Models\PaymentGateway;
use App\Helpers\TransactionHelper;
use App\Http\Controllers\Controller;
use App\Services\TransactionService;
use App\Models\PaymentMethodWebhookLog;

/*
 *
    * {
    *   "Body":{
    *       "stkCallback":{
    *           "ResultCode":0,
    *           "ResultDesc":"The service request is processed successfully.",
    *           "CallbackMetadata":{
    *           "Item":[
    *               {
    *                   "Name":"Amount",
    *                   "Value":1600
    *               },
    *               {
    *                   "Name":"MpesaReceiptNumber",
    *                   "Value":"SAV3OHRU2X"
    *               },
    *               {
    *                   "Name":"TransactionDate",
    *                   "Value":20240131210246
    *               },
    *               {
    *                   "Name":"PhoneNumber",
    *                   "Value":254793669090
    *               }
    *           ]
    *           },
    *           "CheckoutRequestID":"ws_CO_31012024210221072793669090",
    *           "MerchantRequestID":"b142-4f5f-b5fc-6567c8885b4c24287121"
    *       }
    *   }
    * }
 */
class MPesaPayController extends Controller
{
    public function status()
    {
        $data = \request()->all();
        $slug = 'm-pesapay';

        $paymentGateway = PaymentGateway::query()->where('slug', $slug)->first();

        PaymentMethodWebhookLog::query()->create([
            'payment_gateway_id' => $paymentGateway?->id,
            'response' => [
                'request' => request()->all(),
                'header' => request()->headers->all(),
                'method' => request()->method(),
                'type' => 'deposit webhook',
            ],
        ]);

        if (!isset($data['Body']['stkCallback']['MerchantRequestID']) ||
            !isset($data['Body']['stkCallback']['CheckoutRequestID'])
            || !isset($data['Body']['stkCallback']['ResultCode'])) {
            return;
        }

        $tempFundsObj = $this->getTransaction($data['Body']['stkCallback']['MerchantRequestID'], $data['Body']['stkCallback']['CheckoutRequestID']);
        if (!$tempFundsObj || !$paymentGateway) {
            return;
        }

        $status = $this->getTransactionStatus((int) $data['Body']['stkCallback']['ResultCode']);

        // add the transaction ID
        $tempFundsObj->extra_transaction_id = array_column($data['Body']['stkCallback']['CallbackMetadata']['Item'] ?? [], 'Value', 'Name')['MpesaReceiptNumber'] ?? null;

        $tempFundsObj?->increment('attempts');

        if ($status === 'approved' && $tempFundsObj->attempts === 1) {
            TransactionHelper::approve($tempFundsObj);

            return;
        }

        $tempFundsObj->comment = $data['Body']['stkCallback']['ResultDesc'] ?? null;

        TransactionHelper::reject($tempFundsObj);
    }

    protected function getTransaction($token, $checkoutId)
    {
        return TemporaryFund::query()->where([
            'status' => '0',
            'fund_token' => $token,
            'order_id' => $checkoutId,
        ])->first();
    }

    public function withdrawStatus()
    {
        $data = \request()->all();
        $data = $data['Result'];

        $slug = 'm-pesapay';
        $paymentGateway = PaymentGateway::query()->where('slug', $slug)->first();

        PaymentMethodWebhookLog::query()->create([
            'payment_gateway_id' => $paymentGateway?->id,
            'response' => [
                'request' => request()->all(),
                'header' => request()->headers->all(),
                'method' => request()->method(),
                'type' => 'withdrawal webhook',
            ],
        ]);

        $transaction = Transaction::query()->where('extra_transaction_id', $data['ConversationID'])->first();

        if ($data['ResultCode'] != '0') {
            $transaction->status = Transaction::STATUS_REJECTED;
            $transaction->save();
            $application_id = $transaction->application_id;
            $appWallet = AppWallet::query()->where('application_id', $application_id)->first();

            TransactionService::walletDeposit($appWallet, $transaction->req_amount);
        }

        if ($data['ResultCode'] == '0') {
            $transaction->status = Transaction::STATUS_APPROVED;
            $transaction->save();

            try {
                MailHelper::sendTransactionNotification($transaction);
            } catch (Exception $e) {
                report_error(['table_name' => 'payment_method_webhook_logs', 'error' => 'MPesaPay withdrawal notification failed'], $e);
            }
        }
    }

    protected function getTransactionStatus($status): string
    {
        return match ($status) {
            0 => 'approved',
            default => 'rejected'
        };
    }
}
