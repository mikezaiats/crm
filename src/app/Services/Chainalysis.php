<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class Chainalysis
{
    private $apiKey;

    private $http;

    private $baseUrl;

    public function __construct()
    {
        $this->apiKey = config('services.chainalysis.api_key');
        $this->baseUrl = config('services.chainalysis.base_url');

        $this->http = Http::withHeaders([
            'Token' => $this->apiKey,
            'Accept' => 'application/json',
        ])
        ->when(is_local_env(), function ($v) {
            return $v->withoutVerifying();
        })
            ->asJson()
            ->acceptJson();
    }

    public function registerTransfer($appId, $outputAddress, $network, $asset, $txHash, $timestamp)
    {
        $response = $this->http->post($this->baseUrl . "/users/{$appId}/transfers", [
            'network' => $network,
            'asset' => $asset,
            'transferReference' => "{$txHash}:{$outputAddress}",
            'direction' => 'received',
            'transferTimestamp' => $timestamp,
        ]);

        return $response;
    }

    public function getSummary($externalId)
    {
        $response = $this->http->get($this->baseUrl . '/transfers/ ' . $externalId);

        return $response;
    }
}
