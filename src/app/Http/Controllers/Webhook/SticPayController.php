<?php

namespace App\Http\Controllers\Webhook;

use App\Helpers\TransactionHelper;
use App\Http\Controllers\Controller;
use App\Models\PaymentGateway;
use App\Models\PaymentMethodWebhookLog;
use App\Models\TemporaryFund;

//[callback] => stdClass Object
//(
//[type] =>“payment”
//[code] => -1
// [message] => [parameters] => stdClass Object ( [sign] => 226e2e78ebb61c3ba6e07c85b613f7d6 [fee_currency] => USD [fee] => 442 [transaction_code] => 232857 [transaction_time] => 2018-03-15 16:22:45 [merchant_email] => merchant@sticpay.com [order_no] => 12345abcde [order_time] => 2018-03-15 07:22:21 [order_amount] => 5.03 [order_currency] => USD
//[interface_version] => v1.1
// [input_charset] => UTF-8
// [sign_type] => MD5
// )
// )

class SticPayController extends Controller
{
    private $approvedStatues = ['-1', '0'];

    private $rejectedStatues = ['1', '100', '200', '300', '400'];

    public function validateCallback($signature_data = [], $received_signature = null)
    {
        if (!empty($signature_data) && $received_signature) {
            $signature_string = urldecode(http_build_query($signature_data, '', '&'));
            $calculated_signature = md5($signature_string);

            if ($calculated_signature == $received_signature) {
                return true;
            }

            return false;
        }

        return false;
    }

    public function status()
    {
        $request = app('request');
        $callback_request = $request->request;
        $transaction = $callback_request->get('callback');

        $transaction = json_decode($transaction, true);

        $status = $transaction['code'];
        $type = $transaction['type'];

        $payment_gateway = PaymentGateway::query()->where('slug', 'sticpay')->first();

        PaymentMethodWebhookLog::query()->create([
            'payment_gateway_id' => $payment_gateway?->id,
            'response' => [
                'request' => request()->all(),
                'header' => request()->headers->all(),
                'method' => request()->method(),
                'type' => 'webhook',
            ],
        ]);

        if (in_array($status, array_merge($this->approvedStatues, $this->rejectedStatues))) {
            if ($payment_gateway) {
                $response_param = $transaction['parameters'] ?? null;
                $response_param = json_decode($response_param, true);
                $payment_config = $payment_gateway->paymentGatewayConfigs->pluck('value', 'key')->toArray();

                if ($response_param && array_key_exists('MERCHANT_EMAIL', $payment_config)) {
                    $signature_data = [
                        'merchant_email' => $payment_config['MERCHANT_EMAIL'],
                        'order_no' => $response_param['order_no'],
                        'order_time' => $response_param['order_time'],
                        'order_amount' => $response_param['order_amount'],
                        'order_currency' => $response_param['order_currency'],
                        'transaction_code' => $response_param['transaction_code'],
                        'transaction_time' => $response_param['transaction_time'],
                        'key' => $payment_config['API_KEY'],
                    ];

                    $validate_request = $this->validateCallback($signature_data, $response_param['sign']);

                    if ($validate_request) {
                        $tempFundsObj = TemporaryFund::query()->where([
                            'order_id' => $response_param['order_no'],
                            'payment_gateway_id' => $payment_gateway?->id,
                            'status' => '0',
                            'fund_token' => $response_param['extra_return_param'],
                        ])->with([
                            'user.language',
                            'application.appWallet',
                            'application.affiliateWebsite',
                            'reqCurrency',
                            'paymentGateway',
                            'recMtAccount.mtGroup.currency',
                        ])->first();

                        if ($tempFundsObj && $tempFundsObj->attempts == 1) {
                            if (in_array($status, $this->approvedStatues)) {
                                TransactionHelper::approve($tempFundsObj);
                                echo 'OK';
                            } elseif (in_array($status, $this->rejectedStatues)) {
                                TransactionHelper::reject($tempFundsObj);
                            }
                        }
                    }
                }
            }
        }
    }
}
