<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AffiliateWebsite;
use App\Models\TradingServer;
use App\Models\TradingServerConfig;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TradingServerConfigController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request)
    {
        $trading_server_id = $request->get('trading_server_id');

        $websites = AffiliateWebsite::query()->pluck('name', 'id')->toArray();

        $server_configs = TradingServerConfig::query();

        if ($trading_server_id) {
            $server_configs = $server_configs->where('trading_server_id', $trading_server_id);
        }

        if ($request->has('trading_server_id')) {
            $server_configs->where('trading_server_id', $request->get('trading_server_id'));
        }

        if ($request->has('website_id')) {
            $server_configs->where('affiliate_website_id', $request->get('website_id'));
        }

        if ($request->has('key')) {
            $server_configs->where('key', 'like', '%'. $request->get('key') . '%');
        }

        $server_configs = $server_configs
            ->withAggregate('tradingServer', 'display_name')
            ->withAggregate('affiliateWebsite', 'name')
            ->latest('id')
            ->paginate();

        $trading_servers = TradingServer::query()->get();

        return view('templates.crm.admin.trading_server_config.index', compact(
            'server_configs',
            'request',
            'websites',
            'trading_server_id',
            'trading_servers'
        ));
    }

    public function create(Request $request)
    {
        $websites = AffiliateWebsite::query()->pluck('name', 'id')->toArray();

        $trading_server = null;

        if ($request->trading_server_id) {
            $trading_server = TradingServer::query()->where('id', $request->trading_server_id)->first();
        }

        $servers = TradingServer::query()->get();

        return view('templates.crm.admin.trading_server_config.create', compact(
            'websites',
            'trading_server',
            'request',
            'servers'
        ));
    }

    public function store(Request $request)
    {
        $configs = $request->validate([
            'key' => [
                'required' ,
                'string' ,
                Rule::unique(TradingServerConfig::class)->where(function ($query) use ($request) {
                    return $query->where('trading_server_id', $request->trading_server_id)
                        ->where('affiliate_website_id', $request->affiliate_website_id);
                })
            ],
            'value' => 'required|string',
            'trading_server_id' => 'required|exists:trading_servers,id',
            'affiliate_website_id' => 'required|exists:affiliate_websites,id',
        ]);

        TradingServerConfig::create($configs);

        $request->session()->flash('success', 'Trading server config created successfully');

        return redirect()->route('trading-server-configs.index', ['trading_server_id' => $request->trading_server_id]);
    }

    public function show($id, $locale = null)
    {
        $readonly = null;
        if (!$this->user->can('edit-trading_server_config')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $locale, $readonly);
    }

    public function edit($id, $locale = 'en', $readonly = null)
    {
        return view('templates.crm.admin.trading_server_config.edit', [
            'readonly' => $readonly,
            'locale' => $locale,
            'servers' => TradingServer::query()->get(),
            'websites' => AffiliateWebsite::query()->pluck('name', 'id')->toArray(),
            'config' => TradingServerConfig::withAggregate('tradingServer', 'name')
                ->withAggregate('AffiliateWebsite', 'name')->findOrFail($id)
        ]);
    }

    public function update(Request $request, $id)
    {
        $configs = TradingServerConfig::query()->findOrFail($id);

        $validated = $request->validate([
            'key' => [
                'required',
                'string',
                Rule::unique(TradingServerConfig::class)->where(function ($query) use ($request) {
                    return $query->where('trading_server_id', $request->trading_server_id)
                        ->where('affiliate_website_id', $request->affiliate_website_id);
                })->ignore($configs->id)
            ],
            'value' => 'required|string',
            'trading_server_id' => [
                'required',
                Rule::exists('trading_servers', 'id')],
            'affiliate_website_id' => [
                'required',
                Rule::exists('affiliate_websites', 'id')],
        ]);

        $configs->update([
            'key' => $validated['key'],
            'value' => $validated['value']
        ]);

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->back();
    }

    public function destroy(Request $request, $id)
    {
        $config = TradingServerConfig::findOrFail($id);

        $config->delete();

        $request->session()->flash('success', trans('content.deleted_successfully'));
    }
}
