<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class MarketAnalysisController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $is_dark = $user->getUserThemeMode() === 'dark';
        $entity = $user->application->affiliate_website_id;
        $lang = $user->language->abbreviation ?? 'en';

        $no_crypto = !$user->canAny(['access-global-regulation', 'access-employee-account']);

        $technical_views = $this->generateTradingCentralToken($user, $lang, $is_dark, 'av_ideas', $no_crypto);

        $economic_calendar = $this->generateTradingCentralToken($user, $lang, $is_dark, 'economic_calendar');

        return view('templates.crm.members.client-market-analysis', compact(
            'is_dark',
            'economic_calendar',
            'technical_views'
        ));
    }

    private function generateTradingCentralToken($user, $lang, $is_dark, $page, $no_crypto = false)
    {
        $trading_central_config = config('services.trading_central');
        $key = $trading_central_config['api_key'];
        $base_url = $trading_central_config['base_url'];

        $params = http_build_query([
            'page' => $page,
            'usi' => $user->id,
            'aci' => now('GMT')->format('YmdHis'),
            'lang' => $lang,
            'theme' => $is_dark ? 'dark' : 'light',
            'uty' => $no_crypto ? 'nonCrypto' : null
        ]);

        $encrypted = openssl_encrypt($params, 'DES-EDE3-ECB', $key, OPENSSL_RAW_DATA);

        $encoded = urlencode(base64_encode($encrypted));

        $url = $base_url . '?tkn=' . $encoded;

        return $url;
    }
}
