<?php

namespace App\Payments;

class AstroPay
{
    private $api_url;

    private $api_key;

    private $secret_key;

    public function __construct($payment_config)
    {
        switch (config('app.env')) {
            case 'production':
                $this->api_url = $payment_config['BASE_URL'];

                break;
            default:
                $this->api_url = $payment_config['SANDBOX_BASE_URL'];

                break;
        }

        $this->api_key = $payment_config['API_KEY'];
        $this->secret_key = $payment_config['SECRET_KEY'];
    }

    public function deposit($request_param)
    {
        $url = $this->api_url.'/merchant/v1/deposit/init';
        $response = $this->callApi($url, $request_param);

        return $response;
    }

    private function callApi($url, $request_array)
    {
        $signature = $this->calculateSignature($request_array);
        $headers = ['Merchant-Gateway-Api-Key:'.$this->api_key, 'Signature:'.$signature];
        $process = curl_init($url);
        $json = json_encode($request_array);

        curl_setopt($process, CURLOPT_AUTOREFERER, true);
        curl_setopt($process, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($process, CURLOPT_MAXREDIRS, 20);
        curl_setopt(
            $process,
            CURLOPT_HTTPHEADER,
            array_merge(
                ['Accept: application/json', 'Content-type: application/json'],
                $headers
            )
        );
        curl_setopt($process, CURLOPT_POST, true);
        curl_setopt($process, CURLOPT_POSTFIELDS, $json);
        curl_setopt($process, CURLOPT_URL, $url);
        curl_setopt($process, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($process, CURLOPT_SSL_VERIFYPEER, !is_local_env());

        $response = curl_exec($process);

        curl_close($process);

        if ($response != null) {
            return json_decode($response, 0);
        }

        return false;
    }

    private function calculateSignature($request_array)
    {
        if (is_array($request_array)) {
            $signature = hash_hmac('sha256', json_encode($request_array), $this->secret_key, false);
        } else {
            $signature = hash_hmac('sha256', $request_array, $this->secret_key, false);
        }

        return $signature;
    }
}
