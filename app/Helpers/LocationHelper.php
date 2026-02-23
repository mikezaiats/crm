<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Throwable;

class LocationHelper
{
    /**
     * Get location details for a given IP address.
     *
     * @param  string|null  $ip
     * @return object|null
     */
    public static function getLocation($ip = null)
    {
        try {
            $ip = trim($ip) ?: ip_address();
            if (!filter_var($ip, FILTER_VALIDATE_IP)) {
                return;
            }

            $config = config('services.ip_geolocation');
            if (!$config || empty($config['api_key']) || empty($config['base_url'])) {
                return;
            }

            $cacheKey = "geo_location_{$ip}";

            return Cache::remember($cacheKey, now()->addWeek(), function () use ($ip, $config) {
                $response = Http::acceptJson()
                    ->timeout(5)
                    ->retry(2, 200)
                    ->when(is_local_env(), fn ($client) => $client->withoutVerifying())
                    ->get($config['base_url'], [
                        'token' => $config['api_key'],
                        'ip' => $ip,
                    ]);

                if (!$response->ok()) {
                    return;
                }

                $data = $response->json();

                return json_decode(json_encode($data));
            });
        } catch (Throwable $e) {
            report_error(['table_name' => 'location_ip_geolocation'], $e);

            return;
        }
    }

    public static function getAnalysis($ip = null)
    {
        try {
            $ip = trim($ip) ?: ip_address();
            if (!filter_var($ip, FILTER_VALIDATE_IP)) {
                return;
            }

            $config = config('services.scamalytics');
            if (!$config || empty($config['api_key']) || empty($config['base_url'])) {
                return;
            }
        } catch (Throwable $e) {
            report_error(['table_name' => 'location_scamalytics_analysis'], $e);

            return;
        }
    }
}
