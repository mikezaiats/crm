<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AffiliateWebsite;
use App\Models\TradingPlatform;
use App\Models\TradingPlatformConfig;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TradingPlatformConfigController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request)
    {
        $platform_config = TradingPlatformConfig::query();

        $platform_selected = $request->get('trading_platform_id');

        if ($request->has('trading_platform_id')) {
            $platform_config->platform($request->get('trading_platform_id'));
        }

        if ($request->has('website')) {
            $platform_config->website($request->get('website'));
        }

        if ($request->has('key')) {
            $platform_config->key($request->get('key'));
        }

        if ($request->has('value')) {
            $platform_config->platformvalue($request->get('value'));
        }

        $platform_config = $platform_config->with(['tradingPlatform', 'affiliateWebsite'])->latest('id')->paginate();

        $platforms = TradingPlatform::get();

        $websites = AffiliateWebsite::query()->pluck('name', 'id');

        return view('templates.crm.admin.trading_platform_configuration.index', compact('platform_config', 'platforms', 'websites', 'platform_selected', 'request'));
    }

    public function create()
    {
        $platforms = TradingPlatform::get();
        $affiliate_websites = AffiliateWebsite::all();

        return view('templates.crm.admin.trading_platform_configuration.create', compact('platforms', 'affiliate_websites'));
    }

    public function store(Request $request)
    {
        $key = $request->get('key');
        $trading_platform_id = $request->get('trading_platform_id');
        $affiliate_website_id = $request->get('affiliate_website_id');

        $platform_config = $this->validate(request(), [
            'trading_platform_id' => 'required|numeric|exists:trading_platforms,id,deleted_at,NULL',
            'affiliate_website_id' => 'required|numeric|exists:affiliate_websites,id,deleted_at,NULL',
            'value' => 'required|string|max:191',
            'key' => [
                'required',
                'string',
                'max:191',
                Rule::unique('trading_platform_configs')->where(function ($q) use ($key, $trading_platform_id, $affiliate_website_id) {
                    return $q
                        ->where('key', $key)
                        ->where('trading_platform_id', $trading_platform_id)
                        ->where('affiliate_website_id', $affiliate_website_id)
                        ->whereNull('deleted_at');
                }),
            ],
        ]);

        $platform_config['key'] = strtoupper(str_replace(' ', '_', $platform_config['key']));
        TradingPlatformConfig::query()->create($platform_config);

        $request->session()->flash('success', trans('content.added_successfully'));

        return redirect()->route('trading-platform-configurations.index');
    }

    public function show($id)
    {
        $readonly = null;
        if (!$this->user->can('edit-trading_platform_configuration')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $readonly);
    }

    public function edit($id, $readonly = null)
    {
        $platform_config = TradingPlatformConfig::findOrFail($id);

        $platforms = TradingPlatform::get();

        $affiliate_websites = AffiliateWebsite::all();

        return view('templates.crm.admin.trading_platform_configuration.edit', compact('platform_config', 'platforms', 'affiliate_websites', 'readonly'));
    }

    public function update(Request $request, $id)
    {
        $platform_config = TradingPlatformConfig::findOrFail($id);

        $key = $request->get('key');
        $trading_platform_id = $request->get('trading_platform_id');
        $affiliate_website_id = $request->get('affiliate_website_id');

        $config_validation = $this->validate(request(), [
            'trading_platform_id' => 'required|numeric|exists:trading_platforms,id,deleted_at,NULL',
            'affiliate_website_id' => 'required|numeric|exists:affiliate_websites,id,deleted_at,NULL',
            'value' => 'required|string|max:191',
            'key' => [
                'required',
                'string',
                'max:191',
                Rule::unique('trading_platform_configs')->where(function ($q) use ($id, $key, $trading_platform_id, $affiliate_website_id) {
                    return $q
                        ->where('id', '!=', $id)
                        ->where('key', $key)
                        ->where('trading_platform_id', $trading_platform_id)
                        ->where('affiliate_website_id', $affiliate_website_id)
                        ->whereNull('deleted_at');
                }),
            ],
        ]);

        $platform_config->trading_platform_id = $config_validation['trading_platform_id'];
        $platform_config->affiliate_website_id = $config_validation['affiliate_website_id'];
        $platform_config->key = strtoupper(str_replace(' ', '_', $config_validation['key']));
        $platform_config->value = $config_validation['value'];
        $platform_config->save();

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->route('trading-platform-configurations.index');
    }

    public function destroy(Request $request, $id)
    {
        $platform_config = TradingPlatformConfig::findOrFail($id);
        $platform_config->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }
}
