<?php

namespace App\Http\Controllers\Webhook;

use App\Helpers\TransactionHelper;
use App\Http\Controllers\Controller;
use App\Models\PaymentGateway;
use App\Models\PaymentGatewayConfig;
use App\Models\PaymentMethodWebhookLog;
use App\Models\TemporaryFund;
use App\Models\Transaction;
use App\Payments\NewAgeCryptoPay;
use Illuminate\Http\Request;

class NewAgeCryptoController extends Controller
{
    public function depositStatus(Request $request)
    {
        $slug = 'new-age-crypto';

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

        if (!$paymentGateway) {
            return response()->json([
                'status' => 'error',
                'message' => 'Payment method not found',
            ], 400);
        }

        $paymentConfig = PaymentGatewayConfig::getPaymentGatewayConfig(
            slug: $slug,
            affiliateName: $request->user()?->application?->getLeadSource()
        );

        if (!$paymentConfig
            || !array_key_exists('DEPOSIT_MERCHANT_ID', $paymentConfig)
            || !array_key_exists('DEPOSIT_API_PUBLIC_KEY', $paymentConfig)
            || !array_key_exists('DEPOSIT_API_SECRET_KEY', $paymentConfig)
            || !array_key_exists('DEPOSIT_BASE_URL', $paymentConfig)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Payment method not configured',
            ], 400);
        }

        $isValidSignature = $this->isValidSignature(
            $request->header('signature'),
            $request->all(),
            $paymentConfig
        );

        if (!$isValidSignature) {
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid signature',
            ], 400);
        }

        $fundToken = $request->get('ref_id');
        $status = $request->get('status');
        $transactionTd = $request->get('transaction_id');
        $coin = $request->get('coin');
        $sourceAddress = $request->get('source_address');

        $tempFundsObj = TemporaryFund::query()->where([
            'fund_token' => $fundToken,
            'payment_gateway_id' => $paymentGateway?->id,
        ])->first();

        if (!$tempFundsObj) {
            return response()->json([
                'status' => 'error',
                'message' => 'Transaction not found',
            ], 404);
        }

        if ($tempFundsObj->status != '0') {
            return response()->json([
                'status' => 'success',
                'message' => 'Transaction already processed',
            ]);
        }

        $newAgePayment = new NewAgeCryptoPay($paymentConfig);

        $transactionResponse = $newAgePayment->getDepositTransactionStatus(
            fundToken:  $fundToken
        );

        if ($transactionResponse['status'] != 'success') {
            return response()->json([
                'status' => 'error',
                'message' => 'Transaction not found',
            ], 404);
        }

        // if the paid amount is different from the requested amount, update the requested amount
        if ($transactionResponse['total_payment'] != $tempFundsObj->req_amount) {
            $tempFundsObj->req_amount = $transactionResponse['total_payment'];
            $tempFundsObj->save();
        }

        if ($status == 'Paid') {
            $tempFundsObj?->increment('attempts');

            if ($tempFundsObj->attempts > 1) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Transaction already being processed',
                ]);
            }

            $tempFundsObj->extra_transaction_id = $transactionTd;

            TransactionHelper::approve($tempFundsObj);

            return response()->json([
                'status' => 'success',
                'message' => 'Transaction approved',
            ]);
        }

        $tempFundsObj?->increment('attempts');

        TransactionHelper::reject($tempFundsObj);

        return response()->json([
            'status' => 'error',
            'message' => 'Transaction rejected',
        ], 400);
    }

    public function withdrawStatus(Request $request)
    {
        $slug = 'new-age-crypto';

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

        if (!$paymentGateway) {
            return response()->json([
                'status' => 'error',
                'message' => 'Payment method not found',
            ], 400);
        }

        $paymentConfig = PaymentGatewayConfig::getPaymentGatewayConfig(
            slug: $slug,
            affiliateName: $request->user()?->application?->getLeadSource()
        );

        if (!$paymentConfig
            || !array_key_exists('WITHDRAWAL_MERCHANT_ID', $paymentConfig)
            || !array_key_exists('WITHDRAWAL_API_PUBLIC_KEY', $paymentConfig)
            || !array_key_exists('WITHDRAWAL_API_SECRET_KEY', $paymentConfig)
            || !array_key_exists('WITHDRAWAL_BASE_URL', $paymentConfig)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Payment method not configured',
            ], 400);
        }

        $isValidSignature = $this->isValidSignature(
            $request->header('signature'),
            $request->all(),
            $paymentConfig,
            'Withdrawal'
        );

        if (!$isValidSignature) {
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid signature',
            ], 400);
        }

        $transactionTd = $request->get('ref_id');
        $status = $request->get('status');
        $extraTransactionTd = $request->get('transaction_id');

        $transaction = Transaction::find($transactionTd);

        if (!$transaction) {
            return response()->json([
                'status' => 'error',
                'message' => 'Transaction not found',
            ], 404);
        }

        if (in_array($status, ['Paid' , 'Pending'])) {
            $transaction->extra_transaction_id = $extraTransactionTd;
            $transaction->extra_details = [
                'amount' => $request->get('amount'),
                'price' => $request->get('price'),
                'date_time' => $request->get('date_time'),
                'coin' => $request->get('coin'),
            ];
        } else {
            return response()->json([
                'status' => 'error',
                'message' => 'Transaction rejected',
            ], 400);
        }

        $transaction->save();

        return response()->json([
            'status' => 'success',
            'message' => 'Transaction approved',
        ]);
    }

    public function isValidSignature(?string $signature, array $payload, array $paymentConfig, string $type = 'Deposit'): bool
    {
        if (!$signature) {
            return false;
        }

        if ($type === 'Deposit') {
            $secretKey = $paymentConfig['DEPOSIT_API_SECRET_KEY'];
        } else {
            $secretKey = $paymentConfig['WITHDRAWAL_API_SECRET_KEY'];
        }

        $hmacSha512Hash = hash_hmac('sha512', json_encode($payload), $secretKey);

        return $signature === $hmacSha512Hash;
    }
}
