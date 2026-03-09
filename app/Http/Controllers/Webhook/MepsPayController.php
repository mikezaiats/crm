<?php

namespace App\Http\Controllers\Webhook;

use App\Helpers\TransactionHelper;
use App\Http\Controllers\Controller;
use App\Models\AppPaymentGateway;
use App\Models\PaymentGateway;
use App\Models\PaymentMethodWebhookLog;
use App\Models\TemporaryFund;

class MepsPayController extends Controller
{
    /*
    {
    "request":{
    "cart_id":"69241200663df8c479c69b3.38556732",
    "tran_ref":"PTJ2303632895561",
    "ipn_trace":"IPNS0002.63DF8CB6.0000BD4A",
    "tran_type":"Sale",
    "profile_id":100303,
    "tran_class":"ECom",
    "tran_total":"1000.000",
    "cart_amount":"1000.000",
    "merchant_id":46726,
    "payment_info":{
    "card_type":"Debit",
    "expiryYear":2026,
    "issuerName":"Jordan Ahli Bank",
    "card_scheme":"MasterCard",
    "expiryMonth":2,
    "issuerCountry":"JO",
    "payment_method":"MasterCard",
    "payment_description":"5576 70## #### 5395"
    },
    "cart_currency":"JOD",
    "tran_currency":"JOD",
    "payment_result":{
    "avs_result":"P",
    "cvv_result":"P",
    "acquirer_rrn":"303611327343",
    "response_code":"314",
    "response_status":"D",
    "acquirer_message":"05:Do not honour",
    "response_message":"Not authorised",
    "transaction_time":"2023-02-05T11:02:14Z"
    },
    "cart_description":"INGOT Brokers Online Funding",
    "customer_details":{
    "ip":"212.34.16.34",
    "city":"ALBALQA",
    "name":"Alaa M Aladwan",
    "email":"edwaaani@yahoo.com",
    "state":"AM",
    "country":"JO",
    "street1":"ALRAMAH"
    },
    "shipping_details":{
    "city":"Albalqa",
    "name":"Alaa Mohammad Aladwan",
    "email":"edwaaani@yahoo.com",
    "state":"BA",
    "country":"JO",
    "street1":"Alramah"
    }
    }
    }
     */
    private $approvedStatues = ['A'];

    private $rejectedStatues = ['F', 'C', 'D'];

    public function status()
    {
        $request = app('request');

        $paymentGateway = PaymentGateway::query()->where('slug', 'mepspay')->first();

        if (!$paymentGateway) {
            return response()->json([
                'status' => 'false',
                'message' => 'Payment method not found',
            ]);
        }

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
            && array_key_exists('MERCHANT_ID', $paymentConfig)
            && array_key_exists('API_PASSWORD', $paymentConfig)
        ) {
            $cartId = $request->get('cart_id');

            $status = $request->get('payment_result')['response_status'];

            $response_code = $request->get('payment_result')['response_code'] ?? null;
            $response_message = $request->get('payment_result')['response_message'] ?? null;
            $comment = implode(' - ', [$response_code, $response_message]);

            $tran_ref = $request->get('tran_ref');

            $tempFundsObj = TemporaryFund::query()->where([
                'order_id' => $cartId,
                'payment_gateway_id' => $paymentGateway?->id,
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

            $extra_comment = [];

            if ($tempFundsObj && $tempFundsObj->attempts == 1) {
                $tempFundsObj->extra_transaction_id = $tran_ref;

                if (in_array($status, $this->approvedStatues)) {
                    // Check if the customer's card is saved
                    $financialInfo = AppPaymentGateway::query()
                        ->where('account_number', $request->get('payment_info')['payment_description'])
                        ->where('application_id', $tempFundsObj->application_id)
                        ->where('payment_gateway_id', $tempFundsObj->payment_gateway_id)
                        ->first();

                    if ($financialInfo) {
                        $tempFundsObj->app_payment_id = $financialInfo->id;

                        $customerDetails = $request->get('customer_details') ?? [];
                        $paymentInfo = $request->get('payment_info') ?? [];
                        $financialInfo->update(['extra_data' => [
                            'name' => $customerDetails['name'] ?? null,
                            'country' => $customerDetails['country'] ?? null,
                            'state' => $customerDetails['state'] ?? null,
                            'card_number' => $paymentInfo['payment_description'] ?? null,
                            'bank_name' => $paymentInfo['issuerName'] ?? null,
                            'currency' => $request->get('cart_currency'),
                            'payment_method' => $paymentInfo['payment_method'] ?? null,
                            'card_scheme' => $paymentInfo['card_scheme'] ?? null,
                        ]]);
                    } else {
                        $tempFundsObj->extra_data = [
                            'application_id' => $tempFundsObj->application_id,
                            'payment_gateway_id' => $tempFundsObj->payment_gateway_id,
                            'account_number' => $request->get('payment_info')['payment_description'],
                            'verified' => false,
                        ];
                    }

                    TransactionHelper::approve($tempFundsObj, $extra_comment);

                    return response()->json([
                        'status' => 'success',
                        'message' => 'Transaction approved',
                        'data' => $request->all(),
                    ]);
                } elseif (in_array($status, $this->rejectedStatues)) {
                    $tempFundsObj->comment = $comment ?? null;

                    TransactionHelper::reject($tempFundsObj);

                    return response()->json([
                        'status' => 'false',
                        'message' => 'Transaction rejected',
                    ]);
                }
            } else {
                return response()->json([
                    'status' => 'false',
                    'message' => 'Transaction not found',
                ]);
            }
        }
    }
}
