<?php

namespace App\Http\Controllers\Admin;

use App\Enums\MetaTrader4Enum;
use App\Enums\MetaTrader5Enum;
use Exception;
use App\Models\ErrorLog;
use App\Models\MtAccount;
use App\Jobs\ProcessDataExportJob;
use Illuminate\Http\Request;
use App\Models\TradingPlatform;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\MTSync\Real\MT4Trade;
use App\Models\MTSync\Real\MT5Order;

class MtPendingOrdersController extends Controller
{
    private $actions;

    private $reasons;

    public function __construct()
    {
        $this->actions = [
            'mt4' => MetaTrader4Enum::DEAL_ACTION,
            'mt5' => MetaTrader5Enum::ORDER_TYPES,
        ];

        $this->reasons = [
            'mt4' => MetaTrader4Enum::REASON,
            'mt5' => MetaTrader5Enum::REASON,
        ];
    }

    public function index(Request $request, $export = 0)
    {
        $pending_orders = [];

        $platform = null;

        $trading_platforms = TradingPlatform::query()->pluck('name', 'id')->toArray();

        $trading_platform_selected = $request->get('trading_platform');

        $login_selected = $request->get('login');

        $actions = $this->actions;

        $reasons = $this->reasons;

        if (($trading_platform_selected && array_key_exists($trading_platform_selected, $trading_platforms)) || $login_selected) {
            # FILTER SYMBOL
            $login_selected = $request->get('login');
            if ($login_selected) {
                $trading_platform_selected = MtAccount::query()
                    ->withAggregate('mtGroup', 'trading_platform_id')
                    ->where('login', $login_selected)
                    ->first()?->mt_group_trading_platform_id;

                $login_selected = (array) $login_selected;
            } else {
                $login_selected = MtAccount::query()->whereHas('application', function ($a) {
                    $a->userApplications();
                })->whereHas('mtGroup', function ($g) use ($trading_platform_selected) {
                    $g->where('trading_platform_id', $trading_platform_selected)
                        ->where('account_type', 'real');
                })->activeAccount()->pluck('login')->ToArray();
            }

            # FILTER SYMBOL
            $symbol_selected = $request->get('symbol');
            if ($symbol_selected) {
                $symbol_selected = explode(', ', $symbol_selected);
            }

            # FILTER PLATFORM
            if ($trading_platform_selected == 1) {
                $platform = 'mt4';

                $conn = (new MT4Trade())->getConnectionName();
                $isPgsql = config("database.connections.{$conn}.driver") === 'pgsql';
                $reasonColumn = $isPgsql ? 'comment as reason' : 'reason';

                $pending_orders = MT4Trade::query()
                    ->where('close_time', '>', MetaTrader4Enum::OPENED_TRADE_DATE)
                    ->whereNot('symbol', '')
                    ->whereIn('action', ['2', '3', '4', '5', '6', '7'])
                    ->whereIn('login', $login_selected)
                    ->when($symbol_selected, function ($query) use ($symbol_selected) {
                        $query->whereIn('symbol', $symbol_selected);
                    })->select([
                        'volume',
                        'login',
                        'ticket',
                        'symbol',
                        'action',
                        'open_time as time',
                        'open_price as price',
                        'sl_price',
                        'tp_price',
                        $reasonColumn,
                    ]);
            } else {
                $platform = 'mt5';

                $conn = (new MT5Order())->getConnectionName();
                $isPgsql = config("database.connections.{$conn}.driver") === 'pgsql';
                $volume_initialColumn = $isPgsql ? 'volume_initial::numeric/10000 as volume' : 'volume/10000 as volume';

                $pending_orders = MT5Order::query()
                    ->whereNot('symbol', '')
                    ->whereIn('login', $login_selected)
                    ->when($symbol_selected, function ($query) use ($symbol_selected) {
                        $query->whereIn('symbol', $symbol_selected);
                    })->select([
                        DB::raw($volume_initialColumn),
                        'login',
                        'order as ticket',
                        'symbol',
                        'type as action',
                        'order_price as price',
                        'time_setup as time',
                        'reason',
                        'sl_price',
                        'tp_price',
                    ]);
            }

            if ($export) {
                return $pending_orders->orderBy('time');
            }

            $pending_orders = $pending_orders->latest('time')->paginate();
        }

        return view('templates.crm.admin.report_analytic.mt_pending_orders', compact(
            'trading_platforms',
            'request',
            'pending_orders',
            'actions',
            'reasons',
            'platform'
        ));
    }

    public function export(Request $request)
    {
        try {
            $query = $this->index(request: $request, export: true);

            ProcessDataExportJob::dispatch(
                exportType: 'mt_pending_orders',
                baseQuery: $query->toSql(),
                bindings: $query->getBindings(),
                filters: $request->all(),
                user: auth()->user(),
                fileName: 'MetaTrader Pending Orders'
            );

            session()->flash('info', __('content.export_send_by_mail'));
        } catch (Exception $e) {
            session()->flash('info', __('content.request_failed'));

            ErrorLog::query()->create([
                'user_id' => auth()->user()?->id,
                'application_id' => auth()->user()?->application_id,
                'table_name' => 'export',
                'error' => $e->getMessage(),
                'ip_address' => ip_address(),
                'request' => json_encode($request->request->all()),
            ]);
        }

        return redirect()->back();
    }
}
