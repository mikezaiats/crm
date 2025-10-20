<?php

namespace App\Http\Controllers\Admin;

use App\Enums\MetaTrader4Enum;
use App\Enums\MetaTrader5Enum;
use App\Exports\ClosePositionExport;
use App\Helpers\IngotHelper;
use App\Http\Controllers\Controller;
use App\Jobs\ExportDataToExcelJob;
use App\Models\Application;
use App\Models\ClassificationOption;
use App\Models\Country;
use App\Models\ErrorLog;
use App\Models\MtAccount;
use App\Models\MTSync\Real\MT4Trade;
use App\Models\MTSync\Real\MT5Deal;
use App\Models\TradingPlatform;
use App\Models\WatchList;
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
        $platform = null;

        $actions = $this->actions;

        $reasons = $this->reasons;

        $watch_lists = WatchList::query()->where('user_id', $user->id)->pluck('name', 'id')->toArray();

        $countries = Country::query()->pluck('name', 'id')->toArray();

        $trading_platforms = TradingPlatform::query()->pluck('name', 'id')->toArray();

        $trading_platform_selected = $request->get('trading_platform');

        $login_selected = $request->get('login');

        $classifications = ClassificationOption::getActiveClassificationOptions();

        $account_managers = Application::getActiveAccountManagersArray();

        // check the there is a filteted data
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
                $mt_accounts_list->whereHas('application', function ($a) use ($country_selected) {
                    $a->whereHas('user', function ($u) use ($country_selected) {
                        $u->whereHas('country', function ($c) use ($country_selected) {
                            $c->where('id', $country_selected);
                        });
                    });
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

            if ($request->has('account_type')) {
                $client_type = $request->get('account_type');
                $mt_accounts_list->whereHas('application', function ($m) use ($client_type) {
                    $m->AppClassification($client_type);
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
            $startDate = $from_date_selected ? $from_date_selected . ' 00:00:00' : '1970-01-01 00:00:00';

            $to_date_selected = $request->get('to_date');
            $endDate = $to_date_selected ?? date('Y-m-d') . ' 23:59:59';

            $action_selected = $request->get('action');

            $number_of_lots_selected = $request->get('number_of_lots');

            $symbol_selected = $request->get('symbol');
            if ($symbol_selected) {
                $symbol_selected = explode(', ', $symbol_selected);
            }

            if ($trading_platform_selected == '1') {
                $platform = 'mt4';
                $mt_positions_obj = MT4Trade::query()
                    ->with([
                        'account.mtAccount.mtGroup.tradingPlatform:id,name',
                        'account.mtAccount.mtGroup.currency:id,code',
                        'account.mtAccount.application.applicationClassification.classificationOption:id,display_name',
                        'account.mtAccount.application.appRelation.followerApplication.mainUser',
                        'account.mtAccount.application.appRelation.closerApplication.mainUser',
                    ])
                    ->whereDate('close_time', '>=', $startDate)
                    ->whereDate('close_time', '<=', $endDate)
                    ->whereDate('close_time', '>', MetaTrader4Enum::OPENED_TRADE_DATE)
                    ->whereNot('symbol', '')
                    ->whereIntegerInRaw('login', $mt_accounts_list->pluck('login')->toArray())
                    ->whereIn('action', array_keys($this->actions[$platform]))
                    ->when($symbol_selected, function ($query) use ($symbol_selected) {
                        $query->where('symbol', 'LIKE', $symbol_selected);
                    })->when($action_selected, function ($query) use ($actions, $platform, $action_selected) {
                        $fliped_action = array_flip($actions[$platform]);
                        if (array_key_exists($action_selected, $fliped_action)) {
                            $query->where('action', $fliped_action[$action_selected]);
                        }
                    })->when($number_of_lots_selected, function ($query) use ($platform, $number_of_lots_selected) {
                        $query->where('volume', '>=', $number_of_lots_selected);
                    })->select([
                        'volume',
                        'login',
                        'ticket',
                        'symbol',
                        'action',
                        'close_time',
                        'close_price',
                        'profit',
                        'reason',
                        'account_id',
                    ]);
            } else {
                $platform = 'mt5';
                $mt_positions_obj = MT5Deal::query()
                    ->with([
                        'account.mtAccount.mtGroup.tradingPlatform:id,name',
                        'account.mtAccount.mtGroup.currency:id,code',
                        'account.mtAccount.application.applicationClassification.classificationOption:id,display_name',
                        'account.mtAccount.application.appRelation.followerApplication.mainUser',
                        'account.mtAccount.application.appRelation.closerApplication.mainUser',
                    ])
                    ->whereDate('time', '>=', $startDate)
                    ->whereDate('time', '<=', $endDate)
                    ->where('volume_closed', '>', 0)
                    ->where('entry', 1)
                    ->whereIntegerInRaw('login', $mt_accounts_list->pluck('login')->toArray())
                    ->whereIn('action', array_keys($this->actions[$platform]))
                    ->when($symbol_selected, function ($query) use ($symbol_selected) {
                        $query->where('symbol', 'LIKE', $symbol_selected);
                    })
                    ->when($action_selected, function ($query) use ($actions, $platform, $action_selected) {
                        $fliped_action = array_flip($actions[$platform]);
                        if (array_key_exists($action_selected, $fliped_action)) {
                            $query->where('action', $fliped_action[$action_selected]);
                        }
                    })
                    ->when($number_of_lots_selected, function ($query) use ($platform, $number_of_lots_selected) {
                        $query->where('volume_closed', '>=', $number_of_lots_selected);
                    })
                    ->select([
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

            $mt_positions_list = $mt_positions_obj->latest('id')->paginate();

            if ($export) {
                return [
                    'data' => $mt_positions_obj,
                    'login_arr' => $mt_login_arr,
                    'actions' => $this->actions,
                    'platform' => $platform,
                    'reasons' => $this->reasons,
                ];
            }
        }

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
            ExportDataToExcelJob::dispatch(
                ClosePositionExport::class,
                get_class($this),
                'index',
                $request->all(),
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
