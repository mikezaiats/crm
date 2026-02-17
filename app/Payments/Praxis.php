<?php

namespace App\Payments;

use Exception;
use Nette\Utils\Json;
use GuzzleHttp\Client;
use App\Models\TemporaryFund;
use App\Models\PaymentGateway;

class Praxis
{
    public static $approvedStatus = [
        'approved',
        'authorized',
        'pending',
    ];

    public static $failedStatus = [
        'rejected',
        'cancelled',
        'error',
    ];

    protected $paymentGateway;

    protected $paymentGatewayConfig;

    protected $user;

    protected $intent;

    protected $client;

    protected $time_stamp;

    protected $order_id;

    public const API_VERSION = '1.3';

    public function __construct($auth)
    {
        $this->paymentGateway = PaymentGateway::query()->where('slug', 'praxis-cashier')->with([
            'paymentGatewayConfigs'
        ])->firstOrFail();

        $this->paymentGatewayConfig = $this->paymentGateway->paymentGatewayConfigs;

        $this->paymentGatewayConfig = $this->paymentGatewayConfig->mapWithKeys(function ($item) {
            return [$item['key'] => $item['value']];
        });

        $this->user = $auth;

        $this->intent = 'payment';

        $this->client = new Client([
            ['verify' => is_local_env() ? false : true],
        ]);

        $this->time_stamp = time();

        $this->order_id = $this->getOrderID();
    }

    public function generateRedirectUrl($amount, $pay_currency)
    {
        $token = $this->getToken();

        $post_data = [
            'cid' => str($this->user->id),
            'application_key' => $this->paymentGatewayConfig['APPLICATION_KEY'],
            'merchant_id' => $this->paymentGatewayConfig['MERCHANT_ID'],
            'intent' => $this->intent,
            'order_id' => $this->order_id,
            'currency' => $pay_currency->code,
            // Certain currencies don't have cents or have the fraction of 1000.
            // In most cases the fraction is 100, for ex., USD 1 = 100 cents.
            'amount' => $amount * 100,
            'locale' => $this->getLocale(),
            'return_url' => route('praxis-status-check'),
            'notification_url' => route('praxis-webhook'),
            'timestamp' => $this->time_stamp,
            'version' => self::API_VERSION,
            'customer_data' => array_filter([
                'first_name' => $this->user->first_name,
                'last_name' => $this->user->last_name,
                'country' => $this->user->country->country_code,
                'email' => $this->user->email,
            ]),
        ];

        try {
            $headers = [
                'GT-Authentication' => $token,
                'Content-Type' => 'application/json',
                'Charset' => 'UTF-8',
            ];

            $response = $this->client->post($this->paymentGatewayConfig['END_POINT'], [
                'headers' => $headers,
                'body' => Json::encode($post_data),
            ]);

            $redirect_url = Json::decode($response->getBody()->getContents());

            TemporaryFund::query()->create([
                'user_id' => $this->user->id,
                'application_id' => $this->user->application_id,
                'payment_gateway_id' => $this->paymentGateway->id,
                'req_amount' => $amount,
                'req_currency' => $pay_currency->id,
                'fund_token' => $this->order_id,
                'ip_address' => ip_address(),
                'status' => '0',
                'order_id' => $this->order_id,
                'rec_mt_account_id' => request()->get('mt_account'),
            ]);

            return $redirect_url->redirect_url ?? false;
        } catch (Exception $e) {
            report_error(['table_name' => 'praxis_payment'], $e);
        }
    }

    private function getToken(): string
    {
        $concatenated_string = $this->getConcatenatedString();

        $signature = $this->generateSignature($concatenated_string);

        return $signature;
    }

    private function generateSignature($input)
    {
        return hash('sha384', $input);
    }

    private function getConcatenatedString(): string
    {
        $concatenated_string = '';
        $concatenated_string .= $this->paymentGatewayConfig['MERCHANT_ID'];
        $concatenated_string .= $this->paymentGatewayConfig['APPLICATION_KEY'];
        $concatenated_string .= $this->time_stamp;
        $concatenated_string .= $this->intent;
        $concatenated_string .= $this->user->id;
        $concatenated_string .= $this->order_id;
        $concatenated_string .= $this->paymentGatewayConfig['MERCHANT_SECRET'];

        return $concatenated_string;
    }

    private function getOrderID(): string
    {
        return md5($this->user->id . time());
    }

    private function getLocale()
    {
        return match (locale()) {
            'ar' => 'ar-SA',
            'cs' => 'cs-CZ',
            'cn' => 'zh-CN',
            'nl' => 'nl-NL',
            'tl' => 'tl-PH',
            'fi' => 'fi-FI',
            'fr' => 'fr-FR',
            'de' => 'de-DE',
            'el' => 'el-GR',
            'he' => 'he-IL',
            'hi' => 'hi-IN',
            'hu' => 'hu-HU',
            'it' => 'it-IT',
            'id' => 'id-ID',
            'ja' => 'ja-JP',
            'ko' => 'ko-KR',
            'lt' => 'lt-LT',
            'ms' => 'ms-MY',
            'pl' => 'pl-PL',
            'pt' => 'pt-PT',
            'ru' => 'ru-RU',
            'sk' => 'sk-SK',
            'es' => 'es-ES',
            'sv' => 'sv-SE',
            'th' => 'th-TH',
            'tr' => 'tr-TR',
            'vi' => 'vi-VN',
            'hy' => 'hy-AM',
            'bg' => 'bg-BG',
            'kh' => 'kh-KH',
            'da' => 'da-DK',
            'et' => 'et-EE',
            'ka' => 'ka-GE',
            'lv' => 'lv-LV',
            'nn' => 'nn-NO',
            'sr' => 'sr-RS',
            'sl' => 'sl-SI',
            'ta' => 'ta-IN',
            'uk' => 'uk-UA',
            'sq' => 'sq-AL',
            default => 'en-GB',
        };
    }
}
