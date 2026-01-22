<?php

namespace App\Http\Controllers\Admin;

use App\Models\TradingPlatform;
use App\Models\TradingServer;
use App\Models\Whitelabel;
use App\Models\WhitelabelTradingPlatform;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class WhitelabelTradingPlatformController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request)
    {
        $whitelabelTradingPlatforms = WhitelabelTradingPlatform::query();

        if ($request->has('whitelabel_id')) {
            $whitelabelTradingPlatforms->where('whitelabel_id', $request->get('whitelabel_id'));
        }

        $whitelabelTradingPlatforms = $whitelabelTradingPlatforms
            ->with(['whitelabel','tradingPlatform' , 'tradingServer'])
            ->paginate();

        return view('templates.crm.admin.whitelabel.trading_platforms.index', compact('request', 'whitelabelTradingPlatforms'));
    }

    public function create()
    {
        $whitelabels = Whitelabel::all();

        $tradingServers = TradingServer::all();

        $tradingPlatforms = TradingPlatform::all();

        return view('templates.crm.admin.whitelabel.trading_platforms.create', compact('whitelabels', 'tradingServers', 'tradingPlatforms'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'whitelabel_id' => 'required|exists:whitelabels,id',
            'trading_server_id' => 'required|exists:trading_servers,id',
            'trading_platform_id' => 'required|exists:trading_platforms,id',
            'cash_account' => 'nullable|integer',
            'agent_account' => 'nullable|integer',
        ]);

        WhitelabelTradingPlatform::query()->create([
            'whitelabel_id' => $request->get('whitelabel_id'),
            'trading_server_id' => $request->get('trading_server_id'),
            'trading_platform_id' => $request->get('trading_platform_id'),
            'cash_account' => $request->get('cash_account'),
            'agent_account' => $request->get('agent_account'),
        ]);

        $request->session()->flash('success', trans('content.created_successfully'));

        return redirect()->route('whitelabel-trading-platforms.index');
    }

    public function show($id)
    {
        $readonly = null;
        if (!$this->user->can('edit-whitelabel_trading_platform')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $readonly);
    }

    public function edit($id, $readonly = null)
    {
        $whitelabelTradingPlatform = WhitelabelTradingPlatform::find($id);

        $whitelabels = Whitelabel::all();

        $tradingServers = TradingServer::all();

        $tradingPlatforms = TradingPlatform::all();

        return view('templates.crm.admin.whitelabel.trading_platforms.edit', compact('whitelabels', 'readonly', 'tradingPlatforms', 'whitelabelTradingPlatform', 'tradingServers'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'whitelabel_id' => 'required|exists:whitelabels,id',
            'trading_server_id' => 'required|exists:trading_servers,id',
            'trading_platform_id' => 'required|exists:trading_platforms,id',
            'cash_account' => 'nullable|integer',
            'agent_account' => 'nullable|integer',
        ]);

        $whitelabelTradingPlatform = WhitelabelTradingPlatform::find($id);

        $whitelabelTradingPlatform->update([
            'whitelabel_id' => $request->get('whitelabel_id'),
            'trading_server_id' => $request->get('trading_server_id'),
            'trading_platform_id' => $request->get('trading_platform_id'),
            'cash_account' => $request->get('cash_account'),
            'agent_account' => $request->get('agent_account'),
        ]);

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->route('whitelabel-trading-platforms.index');
    }

    public function destroy(Request $request, $id)
    {
        $whitelabelTradingPlatform = WhitelabelTradingPlatform::findOrFail($id);
        $whitelabelTradingPlatform->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }
}
