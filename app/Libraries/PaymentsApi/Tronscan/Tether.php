<?php

namespace App\Libraries\PaymentsApi\Tronscan;

use Exception;
use GuzzleHttp\Client;
use Illuminate\Support\Str;

class Tether
{
    public const URL = 'https://apilist.tronscanapi.com/api/';

    protected $client;

    public function __construct($apiToken = null)
    {
        $this->client = new Client([
            'base_uri' => self::URL,
            'defaults' => [
                'headers' => [
                    'Content-Type' => 'application/json',
                    'TRON-PRO-API-KEY' => $apiToken,
                ],
            ],
            'verify' => !is_local_env(),
        ]);
    }

    public function getTransaction($hash)
    {
        if (Str::contains($hash, '0x')) {
            $hash = str_replace('0x', '', $hash);
        }

        try {
            $transaction = $this->client->get('transaction-info', [
                'query' => [
                    'hash' => $hash,
                ],
            ]);

            $transaction = json_decode($transaction->getBody()->getContents(), true);
        } catch (Exception $e) {
            report_error(
                ['table_name' => 'Tether Class: getTransaction'],
                $e
            );

            $transaction = [];
        }

        return $transaction;
    }
}
