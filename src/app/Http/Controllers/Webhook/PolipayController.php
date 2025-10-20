<?php

namespace App\Http\Controllers\Webhook;

use App\Helpers\TransactionHelper;
use App\Http\Controllers\Controller;
use App\Models\PaymentGateway;
use App\Models\PaymentMethodWebhookLog;
use App\Models\TemporaryFund;
use App\Payments\PoliPay;

/*
 * (
[parameters:protected] => Array
(
[Token] => q0GeGD+vfnbg50jOGKJZD0Mu0kMPe3Qg
)
)
 */
class PolipayController extends Controller
{
    private $approvedStatues = ['Completed'];

    private $rejectedStatues = ['TimedOut', 'Failed', 'ReceiptUnverified', 'Cancelled'];

    public function status()
    {
        $request = app('request');
        $request = $request->request;

        $token = $request->get('Token');

        if (!empty($token)) {
            $paymentGateway = PaymentGateway::query()->where('slug', 'polipay')->with(['paymentGatewayConfigs'])->first();
            if ($paymentGateway) {
                // add the request to the log (token)
                PaymentMethodWebhookLog::query()->create([
                    'payment_gateway_id' => $paymentGateway?->id,
                    'response' => [
                        'request' => request()->all(),
                        'header' => request()->headers->all(),
                        'method' => request()->method(),
                        'type' => 'webhook',
                    ],
                ]);

                $paymentConfig = $paymentGateway->paymentGatewayConfigs->pluck('value', 'key')->toArray();
                if ($paymentConfig
                    && array_key_exists('BASE_URL', $paymentConfig)
                    && array_key_exists('MERCHANT_CODE', $paymentConfig)
                    && array_key_exists('AUTHENTICATION_CODE', $paymentConfig)) {
                    $depositBaseUrl = $paymentConfig['BASE_URL'];
                    $depositMerchantCode = $paymentConfig['MERCHANT_CODE'];
                    $depositAuthenticationCode = $paymentConfig['AUTHENTICATION_CODE'];

                    $payment = new PoliPay();
                    $payment->setApiCredentials($depositBaseUrl, $depositMerchantCode, $depositAuthenticationCode);
                    $paymentResponse = $payment->getTransaction($token);

                    // add the response to the log (transaction details)
                    PaymentMethodWebhookLog::query()->create([
                        'payment_gateway_id' => $paymentGateway?->id,
                        'response' => [
                            'request' => $paymentResponse,
                            'header' => request()->headers->all(),
                            'method' => request()->method(),
                            'type' => 'webhook',
                        ],
                    ]);

                    $paymentResponse = json_decode($paymentResponse, true);

                    if (!empty($paymentResponse) && $paymentResponse['status'] == 'success') {
                        $responceData = $paymentResponse['data'];
                        $transactionStatus = $responceData['TransactionStatus'];
                        $transactionRefNo = $responceData['TransactionRefNo'];
                        $merchantReference = $responceData['MerchantReference'];

                        $tempFundsObj = TemporaryFund::query()->where([
                            'order_id' => $merchantReference,
                            'payment_gateway_id' => $paymentGateway?->id,
                            'extra_transaction_id' => $transactionRefNo,
                            'status' => '0',
                        ])->with([
                            'user.language',
                            'application.appWallet',
                            'application.affiliateWebsite',
                            'reqCurrency',
                            'paymentGateway',
                            'recMtAccount.mtGroup.currency',
                        ])->first();

                        $tempFundsObj?->increment('attempts');

                        if ($tempFundsObj && $tempFundsObj->attempts == 1) {
                            if (in_array($transactionStatus, $this->approvedStatues)) {
                                TransactionHelper::approve($tempFundsObj);
                            } elseif (in_array($transactionStatus, $this->rejectedStatues)) {
                                TransactionHelper::reject($tempFundsObj);
                            }
                        }
                    }
                }
            }
        }
    }
}
