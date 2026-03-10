<?php

namespace App\Http\Controllers\Admin;

use App\Enums\MetaTrader4Enum;
use App\Enums\MetaTrader5Enum;
use App\Helpers\IngotHelper;
use App\Http\Controllers\Controller;
use App\Jobs\ProcessDataExportJob;
use App\Models\Application;
use App\Models\ClassificationOption;
use App\Models\Country;
use App\Models\ErrorLog;
use App\Models\MtAccount;
use App\Models\MTSync\Real\MT4Trade;
use App\Models\MTSync\Real\MT5Deal;
use App\Models\TradingPlatform;
use App\Models\WatchList;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;

class ClosedPositionReportController extends Controller
{
    private $user;

    private $actions;

    private $platform;

    private $reasons;

    public function __construct()
    {
        $this->user = auth()->user();

        $this->actions = [
            'mt4' => MetaTrader4Enum::TRADE_DEAL_ACTION,
            'mt5' => MetaTrader5Enum::TRADE_DEAL_ACTION,
        ];

        $this->reasons = [
            'mt4' => MetaTrader4Enum::REASON,
            'mt5' => MetaTrader5Enum::REASON,
        ];
    }

    public function index(Request $request, $export = 0)
    {
        $user = $this->user;
        $application_id = $user->application_id;

        $mt_login_arr = $mt_positions_obj = $mt_positions_list = [];
        $platform = $start_date = $end_date = null;

        $actions = $this->actions;

        $reasons = $this->reasons;

        $trading_platforms = TradingPlatform::query()->pluck('name', 'id')->toArray();

        $login_selected = $request->get('login');
        $trading_platform_selected = $request->get('trading_platform');

        if (($trading_platform_selected && array_key_exists($trading_platform_selected, $trading_platforms)) || $login_selected) {
            $mt_accounts_list = MtAccount::query();

            $mt_accounts_list->whereHas('application', function ($a) {
                $a->userApplications();
            });

            $mt_accounts_list->whereHas('mtGroup', function ($q) {
                $q->whereIn('account_type', ['real']);
            });

            if ($request->has('account_manager')) {
                $account_managers_ids = IngotHelper::checkAccountManagerFilter($request->get('account_manager'));

                $mt_accounts_list->whereHas('application', function ($a) use ($account_managers_ids) {
                    $a->whereHas('appRelation', function ($r) use ($account_managers_ids) {
                        $r->whereIn('parent_app_id', $account_managers_ids)
                            ->orWhereIn('closer_app_id', $account_managers_ids)
                            ->orWhereIn('follower_app_id', $account_managers_ids);
                    });
                });
            }

            if (!empty($trading_platform_selected)) {
                $mt_accounts_list->whereHas('mtGroup', function ($g) use ($trading_platform_selected) {
                    $g->where('trading_platform_id', $trading_platform_selected);
                });
            }

            if (!empty($login_selected)) {
                $mt_accounts_list->where('login', $login_selected);
            }

            $mt_group_selected = $request->get('mt_group');
            if (!empty($mt_group_selected)) {
                $mt_accounts_list->whereHas('mtGroup', function ($m) use ($mt_group_selected) {
                    $m->where('id', $mt_group_selected);
                });
            }

            $country_selected = $request->get('country');
            if (!empty($country_selected)) {
                $mt_accounts_list->whereHas('application.user.country', function ($c) use ($country_selected) {
                    $c->where('id', $country_selected);
                });
            }

            $city_selected = $request->get('city');
            if (!empty($city_selected)) {
                $mt_accounts_list->whereHas('application.user', function ($u) use ($city_selected) {
                    $u->where('city', 'like', '%' . $city_selected . '%');
                });
            }

            if ($request->has('account_type')) {
                $client_type = $request->get('account_type');
                $mt_accounts_list->whereHas('application', function ($m) use ($client_type) {
                    $m->appClassification($client_type);
                });
            }

            $watch_list_selected = $request->get('watch_list');
            if (!empty($watch_list_selected)) {
                $mt_accounts_list->whereHas('watchListMtAccounts', function ($m) use ($watch_list_selected) {
                    $m->whereHas('watchList', function ($w) {
                        $w->where('user_id', $this->user->id);
                    })
                    ->where('watch_list_id', $watch_list_selected);
                });
            }

            $from_date_selected = $request->get('from_date');
            if ($from_date_selected && is_valid_date($from_date_selected)) {
                $start_date = Carbon::parse($from_date_selected)->startOfDay();
            }

            $to_date_selected = $request->get('to_date');
            if ($to_date_selected && is_valid_date($to_date_selected)) {
                $end_date = Carbon::parse($to_date_selected)->endOfDay();
            }

            $action_selected = $request->get('action');

            $number_of_lots_selected = $request->get('number_of_lots');

            $symbol_selected = $request->get('symbol');
            if ($symbol_selected) {
                $symbol_selected = explode(', ', $symbol_selected);
            }

            $mt_accounts_list = $mt_accounts_list->pluck('login')->toArray();

            if ($trading_platform_selected == '1') {
                $platform = 'mt4';

                $conn = (new MT4Trade())->getConnectionName();
                $isPgsql = config("database.connections.{$conn}.driver") === 'pgsql';
                $reasonColumn = $isPgsql ? 'comment as reason' : 'reason';

                $mt_positions_obj = MT4Trade::query()
                    ->when($start_date, function ($query) use ($start_date) {
                        $query->whereDate('close_time', '>=', $start_date);
                    })
                    ->when($end_date, function ($query) use ($end_date) {
                        $query->whereDate('close_time', '<=', $end_date);
                    })
                    ->when($symbol_selected, function ($query) use ($symbol_selected) {
                        $query->whereIn('symbol', $symbol_selected);
                    })
                    ->when($action_selected, function ($query) use ($actions, $platform, $action_selected) {
                        $flipped_action = array_flip($actions[$platform]);
                        if (array_key_exists($action_selected, $flipped_action)) {
                            $query->where('action', $flipped_action[$action_selected]);
                        }
                    })
                    ->when($number_of_lots_selected, function ($query) use ($number_of_lots_selected) {
                        $query->where('volume', '>=', $number_of_lots_selected);
                    })
                    ->whereDate('close_time', '>', MetaTrader4Enum::OPENED_TRADE_DATE)
                    ->whereIntegerInRaw('login', $mt_accounts_list)
                    ->whereIn('action', array_keys($this->actions[$platform]))
                    ->with([
                        'account.mtAccount.mtGroup.tradingPlatform:id,name',
                        'account.mtAccount.mtGroup.currency:id,code',
                        'account.mtAccount.application.applicationClassification.classificationOption:id,display_name',
                        'account.mtAccount.application.appRelation.followerApplication.mainUser',
                        'account.mtAccount.application.appRelation.closerApplication.mainUser',
                    ])
                    ->select([
                        'volume',
                        'login',
                        'ticket',
                        'symbol',
                        'action',
                        'close_time',
                        'close_price',
                        'profit',
                        $reasonColumn,
                        'account_id',
                    ]);
            } else {
                $platform = 'mt5';
                $mt_positions_obj = MT5Deal::query()
                    ->when($start_date, function ($query) use ($start_date) {
                        $query->whereDate('time', '>=', $start_date);
                    })
                    ->when($end_date, function ($query) use ($end_date) {
                        $query->whereDate('time', '<=', $end_date);
                    })
                    ->when($symbol_selected, function ($query) use ($symbol_selected) {
                        $query->whereIn('symbol', $symbol_selected);
                    })
                    ->when($action_selected, function ($query) use ($actions, $platform, $action_selected) {
                        $flipped_action = array_flip($actions[$platform]);
                        if (array_key_exists($action_selected, $flipped_action)) {
                            $query->where('action', $flipped_action[$action_selected]);
                        }
                    })
                    ->when($number_of_lots_selected, function ($query) use ($number_of_lots_selected) {
                        $query->where('volume_closed', '>=', $number_of_lots_selected);
                    })
                    ->whereIntegerInRaw('login', $mt_accounts_list)
                    ->where('volume_closed', '>', 0)
                    ->where('entry', 1)
                    ->whereIn('action', array_keys($this->actions[$platform]))
                    ->with([
                        'account.mtAccount.mtGroup.tradingPlatform:id,name',
                        'account.mtAccount.mtGroup.currency:id,code',
                        'account.mtAccount.application.applicationClassification.classificationOption:id,display_name',
                        'account.mtAccount.application.appRelation.followerApplication.mainUser',
                        'account.mtAccount.application.appRelation.closerApplication.mainUser',
                    ])
                    ->select([
                        'deal',
                        'volume',
                        'login',
                        'position_id as ticket',
                        'symbol',
                        'action',
                        'time as close_time',
                        'price as close_price',
                        'profit',
                        'reason',
                        'volume_closed',
                        'account_id',
                    ]);
            }

            if ($export) {
                return $mt_positions_obj->latest('id');
            }

            $mt_positions_list = $mt_positions_obj->latest('id')->paginate();
        }

        $watch_lists = WatchList::query()->where('user_id', $user->id)->pluck('name', 'id')->toArray();

        $countries = Country::query()->pluck('name', 'id')->toArray();

        $classifications = ClassificationOption::getActiveClassificationOptions();

        $account_managers = Application::getActiveAccountManagersArray();

        return view('templates.crm.admin.report_analytic.closed_position', compact(
            'request',
            'platform',
            'watch_lists',
            'countries',
            'trading_platforms',
            'mt_positions_list',
            'mt_login_arr',
            'actions',
            'reasons',
            'classifications',
            'account_managers'
        ));
    }

    public function export(Request $request)
    {
        try {
            $trading_platform_selected = $request->get('trading_platform');

            if (!$trading_platform_selected && $request->get('login')) {
                $trading_platform_selected = MtAccount::query()
                    ->where('login', $request->get('login'))
                    ->whereHas('mtGroup', function ($q) {
                        $q->whereIn('account_type', ['real']);
                    })
                    ->with('mtGroup:id,trading_platform_id')
                    ->first()
                    ?->mtGroup
                    ?->trading_platform_id;
            }

            $query = $this->index(request: $request, export: true);

            $isMt4 = $trading_platform_selected == '1';

            ProcessDataExportJob::dispatch(
                exportType: $isMt4 ? 'mt4_close_positions' : 'mt5_close_positions',
                baseQuery: $query->toSql(),
                bindings: $query->getBindings(),
                filters: array_merge($request->all(), ['trading_platform' => $isMt4 ? '1' : '2']),
                user: auth()->user(),
                fileName: 'Closed Positions Report'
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
