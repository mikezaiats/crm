<?php

namespace App\Http\Controllers\Webhook;

use App\Helpers\TransactionHelper;
use App\Http\Controllers\Controller;
use App\Models\PaymentGateway;
use App\Models\PaymentGatewayConfig;
use App\Models\PaymentMethodWebhookLog;
use App\Models\TemporaryFund;
use App\Payments\UWallet;
use Illuminate\Http\Request;

class UWalletWebhookController extends Controller
{
    public function status(Request $request)
    {
        $slug = 'u-wallet';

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

        $paymentConfig = PaymentGatewayConfig::getPaymentGatewayConfig(
            slug: $slug,
            affiliateName: $request->user()?->application?->getLeadSource()
        );

        if (!$paymentConfig
            || !array_key_exists('API_URL', $paymentConfig)
            || !array_key_exists('SecurityKey', $paymentConfig)
            || !array_key_exists('Password', $paymentConfig)
            || !array_key_exists('MerchantID', $paymentConfig)
            || !array_key_exists('CorrelationID', $paymentConfig)
            || !array_key_exists('UserID', $paymentConfig)) {
            return response()->json([
                'status' => 'rejected',
                'message' => 'Payment method not configured',
            ]);
        }

        $fundToken = $request->input('MessageTrxID');
        $externalTransactionId = $request->input('MSGID');
        $errorCode = $request->input('errorCode');
        $statusCode = $request->input('StatusCode');
        $statusDescription = $request->input('StatusDescription');

        $tempFundsObj = TemporaryFund::query()
            ->where([
                'fund_token' => $fundToken,
                'payment_gateway_id' => $paymentGateway?->id,
            ])->first();

        if (!$tempFundsObj) {
            return response()->json([
                'status' => 'rejected',
                'message' => 'Transaction not found',
            ]);
        }

        if ($tempFundsObj->status != '0') {
            return response()->json([
                'status' => 'approved',
                'message' => 'Transaction already processed with status ' . TemporaryFund::$statuses[$tempFundsObj->status] ?? 'Unknown',
            ]);
        }

        $tempFundsObj?->increment('attempts');

        if ($tempFundsObj->attempts > 1) {
            return response()->json([
                'status' => 'error',
                'message' => 'Transaction already being processed',
            ]);
        }

        if ($errorCode != UWallet::SUCCESS || $statusCode != UWallet::SUCCESS) {
            $message = UWallet::getMessagespurchase($statusCode);
            $tempFundsObj->comment = $message;

            TransactionHelper::reject($tempFundsObj);

            return response()->json([
                'status' => 'rejected',
                'message' => 'Transaction rejected : ' . $statusDescription ?? 'Unknown error',
            ]);
        }

        $tempFundsObj->extra_transaction_id = $externalTransactionId;

        TransactionHelper::approve($tempFundsObj);

        return response()->json([
            'status' => 'approved',
            'message' => 'Transaction approved',
        ]);
    }
}
