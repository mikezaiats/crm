<?php

namespace App\Libraries\PaymentsApi\Blockchain;

use App\Libraries\PaymentsApi\Blockchain\Create\Create;
use App\Libraries\PaymentsApi\Blockchain\Exception\ApiError;
use App\Libraries\PaymentsApi\Blockchain\Exception\Error;
use App\Libraries\PaymentsApi\Blockchain\Exception\HttpError;
use App\Libraries\PaymentsApi\Blockchain\Explorer\Explorer;
use App\Libraries\PaymentsApi\Blockchain\PushTX\Push;
use App\Libraries\PaymentsApi\Blockchain\Rates\Rates;
use App\Libraries\PaymentsApi\Blockchain\Receive\Receive;
use App\Libraries\PaymentsApi\Blockchain\Stats\Stats;
use App\Libraries\PaymentsApi\Blockchain\Wallet\Wallet;

// Check if BCMath module installed
if (!function_exists('bcscale')) {
    throw new Error('BC Math module not installed.');
}

// Check if curl module installed
if (!function_exists('curl_init')) {
    throw new Error('cURL module not installed.');
}

class Blockchain
{
    public const URL = 'https://blockchain.info/';

    public const DEBUG = false;

    public $log = [];

    public $service_url ;

    public Wallet $Wallet ;

    public Stats $Stats;

    public Receive $Receive;

    public Rates $Rates;

    public Push $Push;

    public Explorer $Explorer;

    public Create $Create;

    private $ch;

    private $api_code = null;

    public function __construct($api_code = null)
    {
        $this->service_url = null;

        if (!is_null($api_code)) {
            $this->api_code = $api_code;
        }

        $this->ch = curl_init();
        curl_setopt($this->ch, CURLOPT_USERAGENT, 'Blockchain-PHP/1.0');
        curl_setopt($this->ch, CURLOPT_HEADER, false);
        curl_setopt($this->ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($this->ch, CURLOPT_CONNECTTIMEOUT, 30);
        curl_setopt($this->ch, CURLOPT_TIMEOUT, 60);
        curl_setopt($this->ch, CURLOPT_SSL_VERIFYPEER, !is_local_env());

        $this->Create = new Create($this);
        $this->Explorer = new Explorer($this);
        $this->Push = new Push($this);
        $this->Rates = new Rates($this);
        $this->Receive = new Receive($this->ch);
        $this->Stats = new Stats($this);
        $this->Wallet = new Wallet($this);
    }

    public function __destruct()
    {
        curl_close($this->ch);
    }

    public function setTimeout($timeout)
    {
        curl_setopt($this->ch, CURLOPT_TIMEOUT, intval($timeout));
    }

    public function setServiceUrl($service_url)
    {
        if (substr($service_url, -1, 1) != '/') {
            $service_url = $service_url.'/';
        }
        $this->service_url = $service_url;
    }

    public function post($resource, $data = null)
    {
        $url = Blockchain::URL;

        if (($resource == 'api/v2/create') || (substr($resource, 0, 8) === 'merchant')) {
            if ($this->service_url == null) {
                throw new ApiError('When calling a merchant endpoint or creating a wallet, service_url must be set');
            }
            $url = $this->service_url;
        }

        curl_setopt($this->ch, CURLOPT_URL, $url.$resource);
        curl_setopt($this->ch, CURLOPT_POST, true);
        curl_setopt($this->ch, CURLOPT_HTTPHEADER, ['Content-Type: application/x-www-form-urlencoded']);

        if (!is_null($this->api_code)) {
            $data['api_code'] = $this->api_code;
        }

        curl_setopt($this->ch, CURLOPT_POSTFIELDS, http_build_query($data));

        $json = $this->_call();

        // throw ApiError if we get an 'error' field in the JSON
        if (array_key_exists('error', $json)) {
            throw new ApiError($json['error']);
        }

        return $json;
    }

    public function get($resource, $params = [])
    {
        $url = Blockchain::URL;

        if (($resource == 'api/v2/create') || (substr($resource, 0, 8) === 'merchant')) {
            $url = SERVICE_URL;
        }

        curl_setopt($this->ch, CURLOPT_POST, false);

        if (!is_null($this->api_code)) {
            $params['api_code'] = $this->api_code;
        }
        curl_setopt($this->ch, CURLOPT_HTTPHEADER, []);

        $query = http_build_query($params);
        curl_setopt($this->ch, CURLOPT_URL, $url.$resource.'?'.$query);

        return $this->_call();
    }

    private function _call()
    {
        $t0 = microtime(true);
        $response = curl_exec($this->ch);
        $dt = microtime(true) - $t0;

        if (curl_error($this->ch)) {
            $info = curl_getinfo($this->ch);

            throw new HttpError('Call to '.$info['url'].' failed: '.curl_error($this->ch));
        }
        $json = json_decode($response, true);
        if (is_null($json)) {
            // this is possibly a from btc request with a comma separation
            $json = json_decode(str_replace(',', '', $response));
            if (is_null($json)) {
                throw new Error('Fn_call: Unable to decode JSON response from Blockchain: '.$response);
            }
        }

        if (self::DEBUG) {
            $info = curl_getinfo($this->ch);
            $this->log[] = [
                'curl_info' => $info,
                'elapsed_ms' => round(1000 * $dt),
            ];
        }

        return $json;
    }
}
