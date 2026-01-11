<?php

namespace App\Http\Controllers\Webhook;

use App\Http\Controllers\Controller;
use App\Models\PaymentGateway;
use App\Models\PaymentMethodWebhookLog;

class PayspaceController extends Controller
{
    public function status()
    {
        $request = app('request');
        $callbackRequest = $request->request;

        $paymentGateway = PaymentGateway::query()->where('slug', 'payspace')->With([
            'paymentGatewayConfigs'
        ])->first();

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
        if ($paymentConfig && array_key_exists('API_PASSWORD', $paymentConfig)) {
            $apiPassword = $paymentConfig['API_PASSWORD'];

            $email = $callbackRequest->get('email');
            $order = $callbackRequest->get('order');
            $card = $callbackRequest->get('card');
            $sign = $callbackRequest->get('sign');
            $status = $callbackRequest->get('status');

            $hashedSign = md5(strtoupper(strrev($email).$apiPassword.$order.strrev(substr($card, 0, 6).substr($card, -4))));

            if ($sign === $hashedSign) {
                switch ($status) {
                    case 'SALE':
                        break;
                    case 'REFUND':
                        break;
                    case 'CHARGEBACK':

                        break;
                    default:
                }
            }
        }
    }
}
