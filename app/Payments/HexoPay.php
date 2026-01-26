<?php

namespace App\Payments;

use App\Models\Currency;
use App\Models\ErrorLog;
use App\Models\PaymentGatewayConfig;
use Illuminate\Support\Str;

class HexoPay
{
    protected $shop_id;

    protected $secret_key;

    protected $payment_type;

    protected $gateway_base;

    protected $checkout_base;

    protected $sandbox;

    public function __construct($payment_type = null, $shop_id = null, $secret_key = null, $gateway_base = null, $checkout_base = null)
    {
        $this->sandbox = false;
        $this->payment_type = $payment_type;
        $this->shop_id = $shop_id;
        $this->secret_key = $secret_key;
        $this->gateway_base = $gateway_base;
        $this->checkout_base = $checkout_base;
    }

    public function getIpAddress($ip_address = null)
    {
        $default_ip = '103.21.244.1';

        if (!$ip_address) {
            $ip_address = ip_address();
        }

        if (!Str::contains($ip_address, '.')) {
            return $default_ip;
        }

        return $ip_address;
    }

    public function convertAmount($amount, $currency_code)
    {
        $new_amount = 0;

        $decimal_points = $this->getCurrencyDecimalPoints($currency_code);
        $new_amount = round($amount, $decimal_points) * (pow(10, $decimal_points));

        return $new_amount;
    }

    public function getCurrencyDecimalPoints($currency = [])
    {
        $decimal_point = 2;

        $arr_currencies = [
            'JOD' => 3,
            'KWD' => 3,
            'OMR' => 3,
            'TND' => 3,
            'BHD' => 3,
            'LYD' => 3,
            'IQD' => 3,
        ];

        if (isset($arr_currencies[$currency])) {
            $decimal_point = $arr_currencies[$currency];
        }

        return $decimal_point;
    }

    public function getLanguage()
    {
        $language_array = ['es', 'tr', 'de', 'it', 'ru', 'zh', 'fr', 'da', 'sv', 'no', 'fi', 'pl', 'ja', 'be'];
        $language = 'en';
        $current_language = locale();

        if (in_array($current_language, $language_array)) {
            $language = $current_language;
        }

        return $language;
    }

    public function getPaymentToken($amount, $currency, $order_id, $custom_data = [], $description = 'description')
    {
        $request_array = [
            'request' => [
                'amount' => $this->convertAmount($amount, $currency),
                'currency' => $currency,
                'description' => $description,
                'method' => ['type' => $this->payment_type],
                'tracking_id' => $order_id,
                'ip' => $this->getIpAddress(),
                'language' => $this->getLanguage(),
                'return_url' => route('view-success-deposit'),
                'notification_url' => route('hexopay-transaction'),
                'test' => $this->sandbox,
                'customer' => [
                    'first_name' => isset($custom_data['first_name']) ? $custom_data['first_name'] : '',
                    'last_name' => isset($custom_data['last_name']) ? $custom_data['last_name'] : '',
                ],
                'additional_data' => ['fund_token' => isset($custom_data['fund_token']) ? $custom_data['fund_token'] : ''],
            ],
        ];

        return json_decode($this->callApi($request_array));
    }

    public function getPayRetailersToken($amount, $currency, $order_id, $custom_data = [], $description = 'description')
    {
        $request_array = [
            'request' => [
                'amount' => $this->convertAmount($amount, $currency),
                'currency' => $currency,
                'description' => $description,
                'test' => $this->sandbox,
                // 'expired_at' => "2025-01-01T15:00:00+01:00",
                'tracking_id' => $order_id,
                'ip' => isset($custom_data['ip_address']) ? $this->getIpAddress($custom_data['ip_address']) : $this->getIpAddress(),
                'language' => $this->getLanguage(),
                'notification_url' => route('pay-retails-transaction'),
                'return_url' => route('view-success-deposit'),
                'method' => [
                    'type' => $this->payment_type,
                    'login_id' => $custom_data['login_id'],
                    'channel' => $custom_data['channel'],
                ],
                'customer' => [
                    'first_name' => $custom_data['first_name'] ?? '',
                    'last_name' => $custom_data['last_name'] ?? '',
                    // must be one of: AR, BR, CL, CO, CR, EC, SV, MX, PA, PE
                    'country' => $custom_data['country'],
                    'email' => $custom_data['email'],
                    'city' => $custom_data['city'],
                    'phone' => $custom_data['phone'],
                    'address' => $custom_data['address'],
                    'id_number' => $custom_data['id_number'],
                ],
                'additional_data' => ['fund_token' => $custom_data['fund_token'] ?? ''],
            ],
        ];

        return json_decode($this->callApi($request_array));
    }

    public function getInteracPaymentToken($amount, $currency, $order_id, $custom_data = [], $description = 'description')
    {
        $request_array = [
            'request' => [
                'amount' => $this->convertAmount($amount, $currency),
                'currency' => $currency,
                'description' => $description,
                'method' => [
                    'type' => $this->payment_type,
                    'login_id' => $custom_data['login_id'],
                    'channel' => $custom_data['channel'],
                ],
                'tracking_id' => $order_id,
                'ip' => isset($custom_data['ip_address']) ? $this->getIpAddress($custom_data['ip_address']) : $this->getIpAddress(),
                'language' => $this->getLanguage(),
                'return_url' => route('view-success-deposit'),
                'notification_url' => route('interac-transaction'),
                'test' => $this->sandbox,
                'customer' => [
                    'first_name' => isset($custom_data['first_name']) ? $custom_data['first_name'] : '',
                    'last_name' => isset($custom_data['last_name']) ? $custom_data['last_name'] : '',
                    'email' => $custom_data['email'],
                    'phone' => $custom_data['phone'],
                ],
                'additional_data' => ['fund_token' => isset($custom_data['fund_token']) ? $custom_data['fund_token'] : ''],
            ],
        ];

        return json_decode($this->callApi($request_array));
    }

    private function callApi($request_array)
    {
        $headers = [];
        $process = curl_init($this->gateway_base);
        $json = json_encode($request_array);
        $curl_timeout = 30;
        $curl_connect_timeout = 10;

        if (!empty($request_array)) {
            curl_setopt(
                $process,
                CURLOPT_HTTPHEADER,
                array_merge(
                    ['Accept: application/json', 'Content-type: application/json'],
                    $headers
                )
            );
            curl_setopt($process, CURLOPT_POST, 1);
            curl_setopt($process, CURLOPT_POSTFIELDS, $json);
        } else {
            curl_setopt(
                $process,
                CURLOPT_HTTPHEADER,
                array_merge(
                    ['Accept: application/json'],
                    $headers
                )
            );
        }

        curl_setopt($process, CURLOPT_URL, $this->gateway_base);
        curl_setopt($process, CURLOPT_USERPWD, $this->shop_id.':'.$this->secret_key);
        curl_setopt($process, CURLOPT_CONNECTTIMEOUT, $curl_connect_timeout);
        curl_setopt($process, CURLOPT_TIMEOUT, $curl_timeout);
        curl_setopt($process, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($process, CURLOPT_SSL_VERIFYPEER, !is_local_env());
        curl_setopt($process, CURLOPT_SSL_VERIFYHOST, !is_local_env() ? 2 : 0);

        $response = curl_exec($process);

        $error = curl_error($process);

        curl_close($process);

        return $response;
    }

    public static function handleHexopayPayment($request, $user, $transaction)
    {
        $status = 'failed';
        $slug = 'interac';

        $aff_website_name = $user->application->affiliateWebsite->name;
        $payment_config = PaymentGatewayConfig::getPaymentGatewayConfig($slug, null, $aff_website_name);
        if ($payment_config
            && array_key_exists('HEXO_INTERAC_SHOP_ID_SANDBOX', $payment_config)
            && array_key_exists('HEXO_INTERAC_SECRET_KEY_SANDBOX', $payment_config)
            && array_key_exists('HEXO_INTERAC_GATEWAY_PAYOUT_BASE_SANDBOX', $payment_config)
        ) {
            $shop_id = $payment_config['HEXO_INTERAC_SHOP_ID_SANDBOX'];
            $secret_key = $payment_config['HEXO_INTERAC_SECRET_KEY_SANDBOX'];
            $gateway_base = $payment_config['HEXO_INTERAC_GATEWAY_PAYOUT_BASE_SANDBOX'];

            $currency = Currency::id($transaction->rec_currency)->first();
            $api = new HexoPay($slug, $shop_id, $secret_key, $gateway_base);

            $fund_token = generate_unique_token();
            $order_id = (string) $transaction->id;
            $custom_data = [
                'login_id' => (string) $user->application->id,
                'first_name' => $user->first_name,
                'last_name' => $user->last_name,
                'email' => $user->email,
                'fund_token' => $fund_token,
                'channel' => 'ETO',
                'phone' => $user->phone,
                'ip_address' => $transaction->ip_address,
            ];

            $payment_result = $api->getInteracPaymentToken($transaction->rec_amount, $currency->code, $order_id, $custom_data);
            if (!empty($payment_result)
                && isset($payment_result->transaction->status)
                && $payment_result->transaction->status == 'pending'
            ) {
                $status = 'success';
            } else {
                ErrorLog::query()->create([
                    'user_id' => $user->id,
                    'application_id' => $user->application_id,
                    'table_name' => 'transactions',
                    'error' => isset($payment_result->transaction->message) ? $payment_result->transaction->message : '',
                    'ip_address' => ip_address(),
                    'request' => json_encode($request->request->all()),
                ]);
                $status = 'failed';
            }
        }

        return $status;
    }
}
