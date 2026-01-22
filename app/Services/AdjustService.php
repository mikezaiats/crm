<?php

namespace App\Services;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Fluent;

class AdjustService
{
    protected PendingRequest $httpClient;

    protected array $serviceConfig;

    public function __construct(
        protected string $deviceToken,// idfa for ios, gps_adid for android
        protected string $deviceType // ios or android
    ) {
        $this->serviceConfig = config('services.adjust');

        $this->httpClient = Http::baseUrl($this->serviceConfig['base_url'])
            ->withToken($this->serviceConfig['api_token'])
            ->withoutVerifying();
    }

    public function sendEvent(null|string $eventToken, array $params = []): array
    {
        if (blank($eventToken)) {
            return [
                'success' => false,
                'error' => 'Event token not exists.',
            ];
        }

        $data = new Fluent([
            'adid' => $this->deviceToken,
            's2s' => 1,
            'app_token' => $this->serviceConfig['app_token'],
            'event_token' => $eventToken,
            'environment' => $this->serviceConfig['environment'],
            'created_at_unix' => now('GMT+3')->toDateTimeString(),
        ]);

        //        if ($this->deviceType === 'ios') {
        //            $data->idfa = $this->deviceToken;
        //        } else {
        //            $data->gps_adid = $this->deviceToken;
        //        }

        //        if (!blank($params)) {
        //            $data->callback_params = json_encode($params);
        //        }

        $response = $this->httpClient
            ->asForm()
            ->post('/event', $data->toArray());

        if ($response->successful()) {
            return [
                'success' => true,
                'data' => $response->json(),
            ];
        }

        return [
            'success' => false,
            'error' => $response->json('error'),
        ];
    }
}
