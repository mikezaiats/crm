<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AffiliateWebsite;
use App\Models\TradingPlatform;
use App\Models\TradingServer;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TradingServerController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request)
    {
        $tradingServers = TradingServer::query();

        if ($name = $request->get('name')) {
            $tradingServers->where('name', 'like', "%{$name}%");
        }

        if ($tradingPlatformId = $request->get('trading_platform_id')) {
            $tradingServers->where('trading_platform_id', $tradingPlatformId);
        }

        if ($type = $request->get('type')) {
            $tradingServers->where('type', $type);
        }

        $tradingServers = $tradingServers
            ->withAggregate('tradingPlatform', 'name')
            ->latest('id')
            ->paginate();

        return view('templates.crm.admin.trading_server.index', [
            'tradingServers' => $tradingServers,
            'tradingPlatforms' => TradingPlatform::all(),
            'types' => TradingServer::$types,
            'request' => $request,
        ]);
    }

    public function create()
    {
        return view('templates.crm.admin.trading_server.create', [
            'tradingPlatforms' => TradingPlatform::all(),
            'types' => TradingServer::$types,
            'affiliateWebsites' => AffiliateWebsite::has('regulationEntity')
                ->withAggregate('regulationEntity', 'name')
                ->get(),
        ]);
    }

    public function store(Request $request)
    {
        $server_data = $request->validate([
            'name' => ['required', 'string', 'max:191'],
            'display_name' => ['required', 'string', 'max:191'],
            'trading_platform_id' => ['required', 'integer', Rule::exists(TradingPlatform::class, 'id')->withoutTrashed()],
            'type' => ['required', 'string', Rule::in(TradingServer::$types)],
            'prefix' => ['required', 'string', 'max:191'],
            'limit' => ['required', 'integer'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $server_data['activated_at'] = $request->boolean('is_active') ? now() : null;
        unset($server_data['is_active']);

        TradingServer::query()->create($server_data);

        $request->session()->flash('success', trans('content.added_successfully'));

        return redirect()->route('trading-servers.index');
    }

    public function show($id, $locale = null)
    {
        if (!$locale) {
            $locale = locale();
        }

        $readonly = null;
        if (!$this->user->can('edit-trading_server')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $locale, $readonly);
    }

    public function edit($id, $locale = 'en', $readonly = null)
    {
        $tradingServer = TradingServer::findOrFail($id);

        return view('templates.crm.admin.trading_server.edit', [
            'tradingServer' => $tradingServer,
            'tradingPlatforms' => TradingPlatform::all(),
            'types' => TradingServer::$types,
            'readonly' => $readonly,
            'locale' => $locale,
        ]);
    }

    public function update(Request $request, $id)
    {
        $server = TradingServer::query()->findOrFail($id);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:191'],
            'display_name' => ['required', 'string', 'max:191'],
            'trading_platform_id' => [
                'required',
                'integer',
                Rule::exists(TradingPlatform::class, 'id')->withoutTrashed()
            ],
            'type' => ['required', 'string', Rule::in(TradingServer::$types)],
            'prefix' => ['required', 'string', 'max:191'],
            'limit' => ['required', 'integer'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $server->update([
            'name' => $validated['name'],
            'display_name' => $validated['display_name'],
            'trading_platform_id' => $validated['trading_platform_id'],
            'type' => $validated['type'],
            'prefix' => $validated['prefix'],
            'limit' => $validated['limit'],
            'activated_at' => $request->boolean('is_active') ? now() : null,
        ]);

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->back();
    }

    public function destroy(Request $request, $id)
    {
        $server = TradingServer::findOrFail($id);

        if ($server->mtAccounts->count() > 0) {
            $request->session()->flash('fail', trans('content.cant_delete_trading_server'));
        } else {
            $server->delete();

            $request->session()->flash('success', trans('content.deleted_successfully'));
        }
    }
}
