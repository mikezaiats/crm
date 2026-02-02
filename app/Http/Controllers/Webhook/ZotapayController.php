<?php

namespace App\Http\Controllers\Webhook;

use App\Helpers\TransactionHelper;
use App\Http\Controllers\Controller;
use App\Models\PaymentGateway;
use App\Models\PaymentMethodWebhookLog;
use App\Models\TemporaryFund;

/*
    [parameters:protected] => Array
    (
    [type] => SALE
    [status] => APPROVED
    [errorMessage] =>
    [endpointID] => 503732
    [processorTransactionID] => fd913ca9-9da3-4f5e-9142-29c0deefa344
    [orderID] => 24094305
    [merchantOrderID] => 20210125173815
    [amount] => 350.00
    [currency] => USD
    [customerEmail] => e.aboushi@ingotbrokers.com
    [signature] => 8544f8f8d36a212aa650f877741c814f79f2fa90e6f72622df2a5d5dd41843b9
    )

    # STATUESES
    CREATED      Order was created.
    PROCESSING   Order is being processed, continue polling until final status.
    PENDING      Order is still in processing state, awaiting next step.
    APPROVED     Order is approved, final status.
    DECLINED     Order is declined, final status.
    FILTERED     Order is declined by fraud-prevention system.
    ERROR        Order is declined due to a technical error, please inform our support team. final status.
    UNKNOWN      Order status is unknown, please inform our support team. not a final status.
 */
//https://mg-docs.zotapay.com/deposit/1.0/#callback-notification
class ZotapayController extends Controller
{
    private $approvedStatues = ['APPROVED'];

    private $rejectedStatues = ['DECLINED', 'FILTERED', 'ERROR'];

    public function status()
    {
        $request = app('request');
        $request = $request->request;

        $paymentGateway = PaymentGateway::query()->where('slug', 'zotapay')->with(['paymentGatewayConfigs'])->first();

        PaymentMethodWebhookLog::query()->create([
            'payment_gateway_id' => $paymentGateway?->id,
            'response' => [
                'request' => request()->all(),
                'header' => request()->headers->all(),
                'method' => request()->method(),
                'type' => 'webhook',
            ],
        ]);

        if ($paymentGateway) {
            $paymentConfig = $paymentGateway->paymentGatewayConfigs->pluck('value', 'key')->toArray();
            if ($paymentConfig && array_key_exists('API_KEY', $paymentConfig)) {
                $merchantSecretKey = $paymentConfig['API_KEY'];

                $status = $request->get('status');
                $endpointID = $request->get('endpointID');
                $merchantOrderID = $request->get('merchantOrderID');
                $amount = $request->get('amount');
                $customerEmail = $request->get('customerEmail');
                $orderID = $request->get('orderID');
                $signature = $request->get('signature');

                $dataToSign = [
                    'endpointID' => $endpointID,
                    'orderID' => $orderID,
                    'merchantOrderID' => $merchantOrderID,
                    'status' => $status,
                    'amount' => $amount,
                    'customerEmail' => $customerEmail,
                    'MerchantSecretKey' => $merchantSecretKey,
                ];
                $stringToSign = implode('', $dataToSign);
                $stringToSign = hash('sha256', $stringToSign);

                if ($stringToSign == $signature) {
                    $tempFundsObj = TemporaryFund::query()->where([
                        'order_id' => $merchantOrderID,
                        'payment_gateway_id' => $paymentGateway?->id,
                        'status' => '0',
                    ])->whereHas('user', function ($u) use ($customerEmail) {
                        $u->where('email', $customerEmail);
                    })->with([
                        'application',
                        'reqCurrency',
                        'paymentGateway',
                        'recMtAccount.mtGroup.currency',
                    ])->first();

                    $tempFundsObj?->increment('attempts');

                    if ($tempFundsObj->attempts > 1) {
                        return response()->json([
                            'status' => 'error',
                            'message' => 'Transaction already being processed',
                        ]);
                    }

                    if (in_array($status, $this->approvedStatues)) {
                        TransactionHelper::approve($tempFundsObj);
                    } elseif (in_array($status, $this->rejectedStatues)) {
                        TransactionHelper::reject($tempFundsObj);
                    }
                }
            }
        }
    }
}
