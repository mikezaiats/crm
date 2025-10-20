<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\TradingPlatform;
use App\Models\TradingServerConfig;

class HomeController extends Controller
{
    public function index()
    {
        $queryParams = request()->query();

        return to_route('login', $queryParams);
    }

    public function webTrader($platform = null, $type = 'real', $order = 1)
    {
        $login = null;
        $version = null;
        $server = null;
        $web_trading_url = null;
        $trading_platforms = [];

        if (!$platform) {
            $site_id = site_current()?->id;

            $trading_platforms = TradingPlatform::query()
                ->whereJsonContains('websites', (string) $site_id)
                ->pluck('name', 'id')->toArray();

            abort_if(empty($trading_platforms), 404);

            // to handle the case where there is only one trading platform
            if ($trading_platforms && count($trading_platforms) == 1) {
                $platform = array_first($trading_platforms);
            }
        }

        if ($platform) {
            // Construct the key for identifying the trading platform configuration
            $key = "{$platform}_{$type}_{$order}";

            // Retrieve the trading platform configuration based on the current site and server name
            $tradingServerConfig = TradingServerConfig::query()
                ->where('affiliate_website_id', site_current()?->id)
                ->whereHas('tradingServer', function ($query) use ($key) {
                    $query->where('name', $key);
                })
                ->whereIn('key', [
                    'SERVER_NAME',
                    'WEB_TRADING_URL',
                ])
                ->pluck('value', 'key')
                ->toArray();

            // Abort with a 404 error if the configuration is not found
            abort_if(empty($tradingServerConfig), 404);

            // Extract the platform version, ensuring it contains only numbers and periods
            $version = preg_replace('/[^0-9.]+/', '', $platform);

            // Extract server name and web trading URL from the configuration if available
            $server = $tradingServerConfig['SERVER_NAME'] ?? null;
            $web_trading_url = null;

            if ($version == 5 && isset($tradingServerConfig['WEB_TRADING_URL'])) {
                $web_trading_url = sprintf(
                    '%s/terminal?lang=%s&theme-mode=0&mode=connect',
                    $tradingServerConfig['WEB_TRADING_URL'],
                    locale()
                );
            }
        }

        // Render the web trader view with the extracted variables
        return view('templates.crm.members.web-trader', compact(
            'version',
            'server',
            'web_trading_url',
            'login',
            'trading_platforms'
        ));
    }
}
