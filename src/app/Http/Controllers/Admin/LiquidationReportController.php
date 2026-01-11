<?php

namespace App\Http\Controllers\Admin;

use App\Enums\MetaTrader4Enum;
use App\Enums\MetaTrader5Enum;
use Exception;
use App\Models\MtGroup;
use App\Models\ErrorLog;
use App\Models\MtAccount;
use App\Models\WatchList;
use App\Models\Application;
use App\Jobs\ProcessDataExportJob;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use App\Models\TradingPlatform;
use App\Http\Controllers\Controller;
use App\Models\MTSync\Real\MT4Trade;
use App\Models\MTSync\Real\MT5Deal;

class LiquidationReportController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request, $export = 0)
    {
        $user = $this->user;

        $mt_login_arr = $mt_liquidation_arr = [];

        $target_app_ids = Application::activeAppIds();
        $watch_lists = WatchList::query()->where('user_id', $user->id)->pluck('name', 'id')->toArray();
        $trading_platforms = TradingPlatform::query()->pluck('name', 'id')->toArray();
        $mt_groups = MtGroup::query()->pluck('name', 'id')->toArray();

        $mt_accounts_list = MtAccount::query();

        $mt_accounts_list->whereIntegerInRaw('application_id', $target_app_ids)
            ->whereHas('mtGroup', function ($q) {
                $q->whereIn('account_type', ['real']);
            });

        $login_selected = $request->get('login');
        if (!empty($login_selected)) {
            $mt_accounts_list->where('login', $login_selected);
        }

        $mt_group_selected = $request->get('mt_group');
        if (!empty($mt_group_selected)) {
            $mt_accounts_list->whereHas('mtGroup', function ($m) use ($mt_group_selected) {
                $m->where('id', $mt_group_selected);
            });
        }

        $trading_platform_selected = $request->get('trading_platform');
        if (!empty($trading_platform_selected)) {
            $mt_accounts_list->whereHas('mtGroup', function ($g) use ($trading_platform_selected) {
                $g->where('trading_platform_id', $trading_platform_selected);
            });
        }

        $city_selected = $request->get('city');
        if (!empty($city_selected)) {
            $mt_accounts_list->whereHas('application', function ($a) use ($city_selected) {
                $a->whereHas('user', function ($u) use ($city_selected) {
                    $u->where('city', 'like', '%' . $city_selected . '%');
                });
            });
        }

        $watch_list_selected = $request->get('watch_list');
        if (!empty($watch_list_selected)) {
            $mt_accounts_list->whereHas('watchListMtAccounts', function ($m) use ($watch_list_selected) {
                $m->whereHas('watchList', function ($w) {
                    $w->where('user_id', $this->user->id);
                })->where('watch_list_id', $watch_list_selected);
            });
        }

        $from_date_selected = $request->get('from_date');
        $startDate = ($from_date_selected ? $from_date_selected : date('Y-m-d')) . ' 00:00:00';

        $to_date_selected = $request->get('to_date');
        $endDate = ($to_date_selected ? $to_date_selected : date('Y-m-d')) . ' 23:59:59';

        $symbol_selected = $request->get('symbol');
        if ($symbol_selected) {
            $symbol_selected = explode(', ', $symbol_selected);
        }

        $actions = [
            'mt4' => MetaTrader4Enum::DEAL_ACTION,
            'mt5' => MetaTrader5Enum::DEAL_ACTION,
        ];

        if (!blank($trading_platform_selected)) {
            if ($trading_platform_selected == '1') {
                $mt_liquidation_arr = MT4Trade::query()
                    ->with([
                        'account.mtAccount.mtGroup.tradingPlatform:id,name',
                        'account.mtAccount.mtGroup.currency:id,code',
                    ])
                    ->whereDate('close_time', '>=', $startDate)
                    ->whereDate('close_time', '<=', $endDate)
                    ->whereDate('close_time', '>', MetaTrader4Enum::OPENED_TRADE_DATE)
                    ->where(
                        fn (Builder $query) => $query->where('comment', 'LIKE', 'stopout')
                        ->orWhere('comment', 'LIKE', 'so:')
                    )->when($symbol_selected, function ($query) use ($symbol_selected) {
                        $query->whereIn('symbol', $symbol_selected);
                    })
                    ->whereIntegerInRaw('login', $mt_accounts_list->pluck('login')->toArray())
                    ->select([
                        'login',
                        'ticket',
                        'symbol',
                        'action',
                        'volume',
                        'close_time',
                        'open_price',
                        'close_price',
                        'profit',
                        'comment',
                        'account_id',
                    ])->latest('close_time');
            } else {
                $mt_liquidation_arr = MT5Deal::query()
                    ->with([
                        'account.mtAccount.mtGroup.tradingPlatform:id,name',
                        'account.mtAccount.mtGroup.currency:id,code',
                    ])
                    ->where('time', '>=', $startDate)
                    ->where('time', '<=', $endDate)
                    ->where('reason', '5')
                    ->whereIntegerInRaw('login', $mt_accounts_list->pluck('login')->toArray())
                    ->when($symbol_selected, function ($query) use ($symbol_selected) {
                        $query->whereIn('symbol', $symbol_selected);
                    })->select([
                        'deal',
                        'login',
                        'order as ticket',
                        'symbol',
                        'action',
                        'volume',
                        'time as close_time',
                        'price as open_price',
                        'price_position as close_price',
                        'profit',
                        'comment',
                        'reason',
                        'account_id',
                    ])->latest('time');
            }

            if ($export) {
                return $mt_liquidation_arr;
            }

            $mt_liquidation_arr = $mt_liquidation_arr->paginate();
        }

        return view('templates.crm.admin.report_analytic.liquidation', compact(
            'request',
            'watch_lists',
            'mt_groups',
            'trading_platforms',
            'mt_liquidation_arr',
            'mt_login_arr',
            'actions',
        ));
    }

    public function export(Request $request)
    {
        try {
            $query = $this->index(request: $request, export: true);

            ProcessDataExportJob::dispatch(
                exportType: 'liquidations',
                baseQuery: $query->toSql(),
                bindings: $query->getBindings(),
                filters: $request->all(),
                user: auth()->user(),
                fileName: 'Liquidation Report'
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
