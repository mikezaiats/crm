<?php

namespace App\Http\Controllers\Webhook;

use App\Helpers\TransactionHelper;
use App\Http\Controllers\Controller;
use App\Models\PaymentGateway;
use App\Models\PaymentMethodWebhookLog;
use App\Models\TemporaryFund;

class PayRetailsController extends Controller
{
    private array $approvedStatues = ['successful'];

    private array $rejectedStatues = ['failed'];

    public function validateCallback($payment_config): bool
    {
        $status = false;

        if ($payment_config
            && array_key_exists('HEXO_PAY_RETAILERS_SHOP_ID', $payment_config)
            && array_key_exists('HEXO_PAY_RETAILERS_SECRET_KEY', $payment_config)) {
            $request = app('request');
            $header_accept = $request->headers->all();

            if (!isset($header_accept)) {
                return false;
            }

            $shop_id = $payment_config['HEXO_PAY_RETAILERS_SHOP_ID'];
            $secret_key = $payment_config['HEXO_PAY_RETAILERS_SECRET_KEY'];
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
        $status = $transaction['status'] ?? null;
        $type = $transaction['type'] ?? null;

        if (!in_array($status, array_merge($this->approvedStatues, $this->rejectedStatues))) {
            return;
        }

        // get Pay retail payment details
        $payment_gateway = PaymentGateway::query()->where('slug', 'pay-retailers')->first();

        PaymentMethodWebhookLog::query()->create([
            'payment_gateway_id' => $payment_gateway?->id,
            'response' => [
                'request' => request()->request->all(),
                'header' => request()->headers->all(),
                'method' => request()->method(),
                'type' => 'webhook',
            ],
        ]);

        if (!$payment_gateway || $type !== 'payment') {
            return;
        }

        $payment_config = $payment_gateway->paymentGatewayConfigs->pluck('value', 'key')->toArray();
        $validate_request = $this->validateCallback($payment_config);

        // get Pay retail payment invalid
        if (!$validate_request) {
            return;
        }

        $order_id = $transaction['tracking_id'];

        // validate token
        $fund_token = $transaction['additional_data']['fund_token'];
        $user_id = $transaction['customer']['id_number'];

        $tempFundsObj = TemporaryFund::query()
            ->where([
                'order_id' => $order_id,
                'payment_gateway_id' => $payment_gateway?->id,
                'status' => '0',
                'fund_token' => $fund_token,
                'user_id' => $user_id,
            ])->with([
                'user.language',
                'application.appWallet',
                'application.affiliateWebsite',
                'reqCurrency',
                'paymentGateway',
                'recMtAccount.mtGroup.currency',
            ])->first();

        $tempFundsObj?->increment('attempts');

        if (!$tempFundsObj || $tempFundsObj->attempts > 1) {
            return false;
        }

        if (in_array($status, $this->approvedStatues)) {
            TransactionHelper::approve($tempFundsObj);

            return response('OK', 200);
        } elseif (in_array($status, $this->rejectedStatues)) {
            TransactionHelper::reject($tempFundsObj);

            return response('OK', 200);
        }
    }
}
