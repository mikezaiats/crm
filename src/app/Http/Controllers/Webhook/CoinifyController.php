<?php

namespace App\Http\Controllers\Webhook;

use App\Http\Controllers\Controller;
use App\Models\PaymentGatewayConfig;

class CoinifyController extends Controller
{
    private $approved_statues = ['complete'];

    private $rejected_statues = ['expired'];

    private $payment_slug = 'coinify';

    private $ipn_secret;

    public function validateCallback($callback_raw, $signature)
    {
        $this->ipn_secret = 'SECRET_HERE';

        if ($signature == null && isset($_SERVER['HTTP_X_COINIFY_CALLBACK_SIGNATURE'])) {
            $signature = $_SERVER['HTTP_X_COINIFY_CALLBACK_SIGNATURE'];
        }

        $expected_signature = strtolower(hash_hmac('sha256', $callback_raw, $this->ipn_secret, false));
        if (strtolower($signature) != $expected_signature) {
            return false;
        }

        return true;
    }

    public function status()
    {
        $request = app('request');

        $callback_raw = 'callback_raw';
        $signature = 'signature';
        $is_valid = $this->validateCallback($callback_raw, $signature);

        if ($is_valid) {
            $payment_config = PaymentGatewayConfig::getPaymentGatewayConfig($this->payment_slug);
            if ($payment_config
                && array_key_exists('API_SECRET', $payment_config)
                && array_key_exists('API_KEY', $payment_config)
                && array_key_exists('BASE_URL', $payment_config)) {
                $apiSecret = $payment_config['API_SECRET'];
                $apiKey = $payment_config['API_KEY'];
                $baseUrl = $payment_config['BASE_URL'];

                $request = app('request');
            }
        }
    }
}
