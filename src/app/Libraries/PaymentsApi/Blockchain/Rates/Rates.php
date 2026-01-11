<?php

namespace App\Libraries\PaymentsApi\Blockchain\Rates;

class Rates
{
    public $blockchain;

    public function __construct($blockchain)
    {
        $this->blockchain = $blockchain;
    }

    public function get()
    {
        $rates = [];

        $json = $this->blockchain->get('ticker', ['format' => 'json']);
        foreach ($json as $cur => $data) {
            $rates[$cur] = new Ticker($cur, $data);
        }

        return $rates;
    }

    public function toBTC($amount, $symbol)
    {
        $params = [
            'currency' => $symbol,
            'value' => $amount,
            'format' => 'json',
        ];

        return $this->blockchain->get('tobtc', $params);
    }

    public function fromBTC($amount, $symbol = '')
    {
        $params = [
            'currency' => $symbol,
            'value' => $amount,
            'format' => 'json',
        ];

        return $this->blockchain->get('frombtc', $params);
    }

    public function toUSD($amount, $time = '')
    {
        $params = [
            'currency' => 'USD',
            'value' => $amount,
            'format' => 'json',
            'time' => $time,
        ];

        return $this->blockchain->get('frombtc', $params);
    }
}
