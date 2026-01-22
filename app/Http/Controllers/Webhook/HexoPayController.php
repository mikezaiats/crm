<?php

namespace App\Http\Controllers\Webhook;

use App\Helpers\TransactionHelper;
use App\Http\Controllers\Controller;
use App\Models\PaymentGateway;
use App\Models\PaymentMethodWebhookLog;
use App\Models\TemporaryFund;

/*
REQUEST
(
    [parameters:protected] => Array
    (
    [transaction] => Array
    (
        [uid] => e2ab49c6-f067-4cf7-9265-767e5c90a417
        [type] => payment
        [status] => successful
        [amount] => 1600
        [currency] => USD
        [description] => description
        [created_at] => 2021-05-20T12:38:09Z
        [updated_at] => 2021-05-20T12:43:14Z
        [method_type] => coinify
        [payment] => Array
        (
            [status] => successful
            [gateway_id] => 30387
            [ref_id] => 1406058
            [message] => Transaction was successfully processed
        )

        [coinify] => Array
        (
            [type] => coinify
        )

        [customer] => Array
        (
            [last_name] => Mazen
            [first_name] => Ahmad
            [ip] => ::1
        )

        [message] => Transaction was successfully processed
        [tracking_id] => Coinify-1621514373
        [test] => 1
        [language] => en
        [paid_at] => 2021-05-20T12:43:14+00:00
        [billing_address] => Array
        (
            [last_name] => Mazen
            [first_name] => Ahmad
            [ip] => ::1
        )

        [additional_data] => Array
        (
            [fund_token] => a1a35008c861acabf7e5982f950a5317
            [payment_method] => Array
            (
                [type] => alternative
            )
        )

        [be_protected_verification] => Array
        (
            [rules] => Array
            (
                [Hexopay] => Array
                (
                )

                [27_Dima Obiadat] => Array
                (
                )

                [27_8397_IngotBrokers Test] => Array
                (
                )
            )

            [white_black_list] => Array
            (
                [ip] => absent
                [email] => absent
            )
        )
    )
    )
)

 */

class HexoPayController extends Controller
{
    private $approvedStatues = ['successful'];

    private $rejectedStatues = ['failed'];

    public function validateCallback($payment_config)
    {
        $status = false;

        if ($payment_config
            && array_key_exists('HEXO_COINIFY_SHOP_ID', $payment_config)
            && array_key_exists('HEXO_COINIFY_SECRET_KEY', $payment_config)) {
            $request = app('request');
            $header_accept = $request->headers->all();

            if (!isset($header_accept)) {
                return false;
            }

            $shop_id = $payment_config['HEXO_COINIFY_SHOP_ID'];
            $secret_key = $payment_config['HEXO_COINIFY_SECRET_KEY'];
            $request_shop_id = $header_accept['php-auth-user'][0];
            $request_secret_key = $header_accept['php-auth-pw'][0];

            if ($request_shop_id == $shop_id && $secret_key == $request_secret_key) {
                $status = true;
            }
        }

        return $status;
    }

    public function status()
    {
        $request = app('request');

        $callback_request = $request->request;
        $transaction = $callback_request->get('transaction');
        $status = $transaction['status'];
        $type = $transaction['type'];

        $payment_gateway = PaymentGateway::query()->where('slug', 'coinify')->first();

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
            if ($payment_gateway && $type == 'payment') {
                $payment_config = $payment_gateway->paymentGatewayConfigs->pluck('value', 'key')->toArray();
                $validate_request = $this->validateCallback($payment_config);
                if ($validate_request) {
                    $order_id = $transaction['tracking_id'];
                    $fund_token = $transaction['additional_data']['fund_token'];

                    $tempFundsObj = TemporaryFund::query()->where([
                        'order_id' => $order_id,
                        'payment_gateway_id' => $payment_gateway?->id,
                        'status' => '0',
                        'fund_token' => $fund_token,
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
}
