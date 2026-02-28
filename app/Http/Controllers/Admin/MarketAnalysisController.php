<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AccountForm;

class MarketAnalysisController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $is_dark = $user->getUserThemeMode() === 'dark';

        $entity = $user->application?->affiliate_website_id;

        $no_crypto = !$user->canAny(['access-global-regulation', 'access-employee-account']);

        $technical_views = $this->generateTradingCentralToken($is_dark, 'av_ideas', $no_crypto);

        $economic_calendar = $this->generateTradingCentralToken($is_dark, 'economic_calendar');

        $has_deposited = $user->application()->depositFrom(100)->exists();

        $file = AccountForm::getTranslatedContent(AccountForm::getData(new AccountForm(), [
            'where_in_arr' => ['key' => [
                'alpha-generation-user-manual',
            ]],
            'where_json_contains' => ['countries' => ['all', $user->country_id]],
            'with_relations' => ['translations'],
        ]), session('locale'))->pluck('file')->first();

        $alpha_generation_manual = $file ? asset('/storage/account-forms/' . $file) : null;

        return view('templates.crm.members.client-market-analysis', compact(
            'is_dark',
            'economic_calendar',
            'technical_views',
            'has_deposited',
            'alpha_generation_manual',
        ));
    }

    public function tradingCentralTokenApi(Request $request)
    {
        $user = auth()->user();

        $is_dark = $request->query('is_dark', false);

        $page = $request->query('page', 'av_ideas');

        $no_crypto = !$user->canAny(['access-global-regulation', 'access-employee-account']);

        $url = $this->generateTradingCentralToken($is_dark, $page, $no_crypto);

        return response()->json(['url' => $url, 'is_dark' => $is_dark, 'page' => $page]);
    }

    private function generateTradingCentralToken($is_dark = 'dark', $page, $no_crypto = false)
    {
        $user = auth()->user();

        $lang = $user->language->abbreviation ?? 'en';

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

        return $base_url . '?tkn=' . $encoded;
    }
}
