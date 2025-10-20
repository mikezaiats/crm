<?php

namespace App\Libraries\PaymentsApi\Etherscan;

use App\Libraries\PaymentsApi\Etherscan\Exception\ErrorException;

class Request
{
    /**
     * cURL handle.
     *
     * @var resource
     */
    private static $ch = null;

    /**
     * Etherscan API Key value.
     *
     * @var string
     */
    private $apiKeyToken = '';

    /**
     * Testnet name or Mainnet if null.
     *
     * @var string
     */
    private $net = null;

    public function __construct($apiKeyToken, $net = null)
    {
        $this->apiKeyToken = $apiKeyToken;
        $this->net = $net;
    }

    /**
     * Executes simple GET request to the Etherscan public API.
     *
     * @param  string  $url API method URL.
     * @return array JSON data.
     */
    public static function json($url)
    {
        $opts = [
            'http' => [
                'method' => 'GET',
                'timeout' => 10,
            ],
        ];
        $context = stream_context_create($opts);
        $feed = file_get_contents($url, false, $context);
        $json = json_decode($feed, true);

        return $json;
    }

    /**
     * Executes curl request to the Etherscan API.
     *
     * @param  array  $req Request parameters list.
     * @return array JSON data.
     *
     * @throws ErrorException If Curl error or Etherscan API error occurred.
     */
    public function exec(array $req = [])
    {
        // delay 0.25 second, we are useing a free plan, 5 requests/second
        usleep(250000);

        // API settings
        $req['apikey'] = $this->apiKeyToken;

        // curl handle (initialize if required)
        if (is_null(self::$ch)) {
            self::$ch = curl_init();
            curl_setopt(self::$ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt(self::$ch, CURLOPT_USERAGENT, 'Mozilla/4.0 (compatible; Etherscan PHP API; '.php_uname('a').'; PHP/'.phpversion().')');
        }

        curl_setopt(self::$ch, CURLOPT_URL, APIConfig::getAPIUrl($this->net));
        curl_setopt(self::$ch, CURLOPT_POSTFIELDS, http_build_query($req));
        curl_setopt(self::$ch, CURLOPT_SSL_VERIFYPEER, !is_local_env());
        curl_setopt(self::$ch, CURLOPT_POST, true);

        // run the query
        $res = curl_exec(self::$ch);

        if ($res === false) {
            throw new ErrorException('Curl error: '.curl_error(self::$ch));
        }

        $json = json_decode($res, true);

        // Check for the Etherscan API error
        if (isset($json['error'])) {
            throw new ErrorException("Etherscan API error: {$json['error']}");
        }

        return $json;
    }
}
