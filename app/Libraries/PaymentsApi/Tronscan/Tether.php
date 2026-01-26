<?php

namespace App\Libraries\PaymentsApi\Tronscan;

use App\Models\ErrorLog;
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
            ErrorLog::query()->create([
                'user_id' => auth()?->user()?->id ?? null,
                'application_id' => auth()?->user()?->application_id ?? null,
                'table_name' => 'Tether Class: getTransaction',
                'error' => $e,
                'ip_address' => ip_address(),
            ]);

            $transaction = [];
        }

        return $transaction;
    }
}
