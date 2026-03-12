<?php

namespace App\Http\Controllers\Admin;

use App\Enums\MetaTrader4Enum;
use App\Helpers\IngotHelper;
use App\Http\Controllers\Controller;
use App\Jobs\ProcessDataExportJob;
use App\Models\Application;
use App\Models\ClassificationOption;
use App\Models\Country;
use App\Models\ErrorLog;
use App\Models\MtAccount;
use App\Models\MTSync\Real\MT4Trade as MT4_POSITIONS;
use App\Models\MTSync\Real\MT5Position;
use App\Models\TradingPlatform;
use App\Models\WatchList;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;

class OpenPositionReportController extends Controller
{
    private $user;

    private $actions;

    private $platform;

    public function __construct()
    {
        $this->user = auth()->user();

        $this->actions = [
            'mt4' => MetaTrader4Enum::TRADE_DEAL_ACTION,
            'mt5' => MetaTrader4Enum::TRADE_DEAL_ACTION,
        ];
    }

    public function index(Request $request, $export = 0)
    {
        $user = $this->user;
        $application_id = $user->application_id;

        $mt_login_arr = $mt_positions_obj = $mt_positions_list = [];
        $platform = $start_date = $end_date = null;

        $actions = $this->actions;

        $trading_platforms = TradingPlatform::query()->pluck('name', 'id')->toArray();

        $trading_platform_selected = $request->get('trading_platform');
        $login_selected = $request->get('login');

        // check the there is a filtered data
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

            if ($request->has('account_type')) {
                $client_type = $request->get('account_type');
                $mt_accounts_list->whereHas('application', function ($m) use ($client_type) {
                    $m->appClassification($client_type);
                });
            }

            $city_selected = $request->get('city');
            if (!empty($city_selected)) {
                $mt_accounts_list->whereHas('application.user', function ($u) use ($city_selected) {
                    $u->where('city', 'like', '%' . $city_selected . '%');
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

            $mt_accounts_list = $mt_accounts_list->with([
                'mtGroup.tradingPlatform:id,name',
                'mtGroup.currency:id,code',
                'application.applicationClassification.classificationOption:id,display_name',
                'application.appRelation.followerApplication.mainUser',
                'application.appRelation.closerApplication.mainUser',
            ])
            ->get();

            foreach ($mt_accounts_list as $mt_account) {
                $mt_login_arr[$mt_account->mtGroup->tradingPlatform->name][$mt_account->login] = [
                    'CURRENCY' => $mt_account->mtGroup->currency->code,
                    'ACCOUNT_TYPE' => $mt_account->application?->applicationClassification?->classificationOption?->display_name,
                    'ACCOUNT_MANAGER_FOLLOWER' => $mt_account->application?->getAppRetentionManagerName(),
                    'ACCOUNT_MANAGER_CLOSER' => $mt_account->application?->getAppAcquisitionManagerName(),
                ];
            }

            foreach ($mt_login_arr as $platform => $mt_accounts) {
                $mt_accounts_arr = array_keys($mt_accounts);
                $where_condition = [];

                if ($platform == 'mt4') {
                    $where_condition['select_arr'] = [
                        'volume',
                        'login',
                        'ticket',
                        'symbol',
                        'action',
                        'open_time',
                        'open_price',
                        'profit',
                    ];

                    $where_condition['where_arr'] = [
                        ['close_time', MetaTrader4Enum::OPENED_TRADE_DATE],
                    ];

                    if ($start_date) {
                        $where_condition['where_arr'][] = ['open_time', '>=', $start_date];
                    }
                    if ($end_date) {
                        $where_condition['where_arr'][] = ['open_time', '<=', $end_date];
                    }

                    $where_condition['where_in_arr'] = [
                        'login' => $mt_accounts_arr,
                        'action' => array_keys($this->actions[$platform]),
                    ];

                    if ($symbol_selected) {
                        $where_condition['where_like_arr']['symbol'] = $symbol_selected;
                    }

                    if ($action_selected) {
                        $flipped_action = array_flip($actions[$platform]);
                        if (array_key_exists($action_selected, $flipped_action)) {
                            $where_condition['where_arr'][] = [
                                'action', $flipped_action[$action_selected],
                            ];
                        }
                    }

                    if ($number_of_lots_selected) {
                        $where_condition['where_arr'][] = [
                            'volume', '>=',  $number_of_lots_selected,
                        ];
                    }

                    try {
                        $mt_positions_obj = MT4_POSITIONS::getTransactions($where_condition);
                    } catch (Exception $e) {
                    }
                } else {
                    $conn = (new MT5Position())->getConnectionName();
                    $isPgsql = config("database.connections.{$conn}.driver") === 'pgsql';
                    $positionColumn = $isPgsql ? 'position_id' : 'position';

                    $where_condition['select_arr'] = [
                        'volume',
                        'login',
                        "{$positionColumn} as ticket",
                        'symbol',
                        'action',
                        'time_created as open_time',
                        'open_price as open_price',
                        'profit as profit',
                    ];

                    if ($start_date) {
                        $where_condition['where_arr'][] = ['time_created', '>=', $start_date];
                    }

                    if ($end_date) {
                        $where_condition['where_arr'][] = ['time_created', '<=', $end_date];
                    }

                    $where_condition['where_in_arr'] = [
                        'login' => $mt_accounts_arr,
                        'action' => array_keys($this->actions[$platform]),
                    ];

                    if ($symbol_selected) {
                        $where_condition['where_like_arr']['symbol'] = $symbol_selected;
                    }

                    if ($action_selected) {
                        $flipped_action = array_flip($actions[$platform]);
                        if (array_key_exists($action_selected, $flipped_action)) {
                            $where_condition['where_arr'][] = [
                                'action', $flipped_action[$action_selected],
                            ];
                        }
                    }

                    if ($number_of_lots_selected) {
                        $where_condition['where_arr'][] = [
                            'volume', '>=', $number_of_lots_selected,
                        ];
                    }

                    try {
                        $mt_positions_obj = MT5Position::getPositions($where_condition);
                    } catch (Exception $e) {
                    }
                }

                $this->platform = $platform;

                if ($export) {
                    return [
                        'data' => $mt_positions_obj,
                        'login_arr' => $mt_login_arr,
                        'actions' => $this->actions,
                        'platform' => $this->platform,
                    ];
                }

                $mt_positions_list = $mt_positions_obj->latest('id')->paginate();
            }
        }

        $watch_lists = WatchList::query()->where('user_id', $user->id)->pluck('name', 'id')->toArray();

        $countries = Country::query()->pluck('name', 'id')->toArray();

        $classifications = ClassificationOption::getActiveClassificationOptions();

        $account_managers = Application::getActiveAccountManagersArray();

        return view('templates.crm.admin.report_analytic.open_position', compact(
            'request',
            'platform',
            'watch_lists',
            'countries',
            'trading_platforms',
            'mt_positions_list',
            'mt_login_arr',
            'actions',
            'classifications',
            'account_managers'
        ));
    }

    public function export(Request $request)
    {
        try {
            $result = $this->index(request: $request, export: true);

            $isMt4 = ($result['platform'] ?? null) === 'mt4';

            ProcessDataExportJob::dispatch(
                exportType: $isMt4 ? 'mt4_open_positions' : 'mt5_open_positions',
                baseQuery: $result['data']->toSql(),
                bindings: $result['data']->getBindings(),
                filters: array_merge($request->all(), ['trading_platform' => $isMt4 ? '1' : '2']),
                user: auth()->user(),
                fileName: 'Open Positions Report'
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
