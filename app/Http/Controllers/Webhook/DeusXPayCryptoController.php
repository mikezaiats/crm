<?php

namespace App\Http\Controllers\Webhook;

use App\Helpers\TransactionHelper;
use App\Http\Controllers\Controller;
use App\Models\PaymentGateway;
use App\Models\PaymentGatewayConfig;
use App\Models\PaymentMethodWebhookLog;
use App\Models\TemporaryFund;
use App\Models\Transaction;
use App\Payments\DeusXPayCrypto;
use Illuminate\Http\Request;

class DeusXPayCryptoController extends Controller
{
    public function status(Request $request)
    {
        $slug = 'deus-x-pay';

        $paymentGateway = PaymentGateway::query()->where('slug', $slug)->first();

        PaymentMethodWebhookLog::query()->create([
            'payment_gateway_id' => $paymentGateway?->id,
            'response' => [
                'request' => request()->all(),
                'header' => request()->headers->all(),
                'method' => request()->method(),
                'type' => 'webhook',
            ],
        ]);

        $isDeposit = $request->has('payment') && !$request->has('withdrawal');

        $paymentConfig = PaymentGatewayConfig::getPaymentGatewayConfig(
            slug: $slug,
            affiliateName: $request->user()?->application?->getLeadSource()
        );

        if (!$paymentConfig
            || !array_key_exists('BASE_URL', $paymentConfig)
            || !array_key_exists('PROFILE_ID', $paymentConfig)
            || !array_key_exists('API_KEY', $paymentConfig)
            || !array_key_exists('API_SECRET', $paymentConfig)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Payment method not configured',
            ], 400);
        }

        $isValidSignature = $this->isValidSignature(
            $request->get('signature'),
            $request->all(),
            $paymentConfig
        );

        if (!$isValidSignature) {
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid signature',
            ], 400);
        }

        if ($isDeposit) {
            return $this->handleDepositStatus($request, $paymentGateway, $paymentConfig);
        }

        return $this->handleWithdrawStatus($request);
    }

    protected function handleWithdrawStatus(Request $request)
    {
        $passthrough = $request->input('withdrawal.passthrough');
        $transactionId = $passthrough ? json_decode($passthrough, true)['transaction_id'] ?? null : null;
        $withdrawalId = $request->input('withdrawal.id');
        $reference = $request->input('withdrawal.reference');
        $status = $request->input('withdrawal.status');

        $transaction = Transaction::find($transactionId);

        if (!$transaction) {
            return response()->json([
                'status' => 'error',
                'message' => 'Transaction not found',
            ], 404);
        }

        if ($transaction->status == Transaction::STATUS_APPROVED) {
            return response()->json([
                'status' => 'success',
                'message' => 'Transaction already processed',
            ]);
        }

        $transaction->extra_transaction_id = $withdrawalId;
        $transaction->extra_details = [
            'withdrawal_id' => $withdrawalId,
            'currency' => $request->input('withdrawal.currency'),
            'network' => $request->input('withdrawal.network'),
            'txid' => $request->input('withdrawal.txid'),
        ];

        if (strtolower($status) == DeusXPayCrypto::$completedStatus) {
            $transaction->status = Transaction::STATUS_APPROVED;
        }

        $transaction->save();

        return response()->json([
            'status' => 'success',
            'message' => 'Withdrawal webhook processed successfully',
        ]);
    }

    protected function handleDepositStatus(Request $request, PaymentGateway $paymentGateway, array $paymentConfig)
    {
        $fundToken = json_decode($request->input('payment.passthrough'), true)['fund_token'] ?? null;
        $status = $request->input('payment.status');
        $transactionTd = $request->input('payment.id') ?? null;

        $tempFundsObj = TemporaryFund::query()
            ->where([
                'fund_token' => $fundToken,
                'payment_gateway_id' => $paymentGateway?->id,
            ])
            ->first();

        if (!$tempFundsObj) {
            return response()->json([
                'status' => 'error',
                'message' => 'Transaction not found',
            ], 404);
        }

        if ($tempFundsObj->status != '0') {
            return response()->json([
                'status' => 'success',
                'message' => 'Transaction already processed with status ' . TemporaryFund::$statuses[$tempFundsObj->status] ?? 'Unknown',
            ]);
        }

        $deuxPayment = new DeusXPayCrypto($paymentConfig);

        $transactionResponse = $deuxPayment->getDepositTransactionStatus(
            transactionId: $transactionTd
        );

        if ($transactionResponse['status'] != 'success') {
            return response()->json([
                'status' => 'error',
                'message' => 'Transaction status fetch failed : ' . $transactionResponse['message'],
            ]);
        }

        // if the paid amount is different from the requested amount, update the requested amount
        if ($transactionResponse['paid_amount_in_currency'] != $tempFundsObj->req_amount) {
            $tempFundsObj->req_amount = $transactionResponse['paid_amount_in_currency'];
            $tempFundsObj->save();
        }

        if (in_array($status, array_keys(DeusXPayCrypto::$successStatuses))) {
            if ($status != DeusXPayCrypto::$completedStatus) {
                return response()->json([
                    'status' => 'success',
                    'message' => 'Transaction is in ' . $status . ' status, waiting for completion',
                ]);
            }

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
        ]);
    }

    protected function isValidSignature(?string $signature, array $payload, array $paymentConfig): bool
    {
        if (!$signature) {
            return false;
        }

        $callbackId = $payload['callback_id'] ?? null;

        if (!$callbackId) {
            return false;
        }

        $webhookToken = $paymentConfig['WEBHOOK_TOKEN'] ?? null;

        if (!$webhookToken) {
            return false;
        }

        $expectedSignature = hash_hmac('sha256', $callbackId, $webhookToken);

        return hash_equals($expectedSignature, $signature);
    }
}
