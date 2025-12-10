<?php

namespace App\Http\Controllers\Admin;

use DateTime;
use Exception;
use Throwable;
use Carbon\Carbon;
use App\Models\Role;
use App\Models\AppType;
use App\Models\MtGroup;
use App\Models\Currency;
use App\Models\ErrorLog;
use App\Models\MtAccount;
use App\Models\WatchList;
use App\Mail\CreditRequest;
use App\Models\Application;
use App\Models\Transaction;
use Illuminate\Http\Request;
use App\Enums\MetaTrader4Enum;
use App\Enums\MetaTrader5Enum;
use App\Models\TradingPlatform;
use App\Models\TransactionType;
use App\Models\MtGroupAllocation;
use App\Jobs\ProcessDataExportJob;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\MTSync\Real\MT4Trade;
use Illuminate\Support\Facades\Mail;

use App\Models\MTSync\Demo\MTDemoAccount;
use App\Models\MTSync\Real\MTRealAccount;

use App\Models\ClassificationOption;
use App\Repositories\Interfaces\AppTypeRepositoryInterface;
use App\Repositories\Interfaces\CountryRepositoryInterface;
use App\Repositories\Interfaces\TradingServerRepositoryInterface;
use App\Repositories\Interfaces\TradingPlatformRepositoryInterface;
use App\Repositories\Interfaces\RegulationEntityRepositoryInterface;

class MtAccountManagementController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request, $export = 0)
    {
        $user = $this->user;

        $types = MtAccount::TYPES;

        $app_statuses_filter = Application::APP_STATUSES_CRM_FILTER;

        $list_mt_ids = $mt_account_watch_lists = $allocation_names = [];

        $has_demo_filter = !$request->has('mt_type') || ($request->has('mt_type') && in_array('demo', $request->get('mt_type')));

        $mt_accounts = MtAccount::query()
            ->whereHas('application', function ($a) {
                $a->userApplications();
            });

        if ($request->has('app_id')) {
            $mt_accounts->where('application_id', $request->get('app_id'));
        }

        $name_selected = $request->get('name');
        if (!empty($name_selected)) {
            $mt_accounts->whereHas('application', function ($q) use ($name_selected) {
                $q->whereHas('user', function ($u) use ($name_selected) {
                    $u->name($name_selected);
                })->orWhereHas('company', function ($c) use ($name_selected) {
                    $c->name($name_selected);
                });
            });
        }

        $regulation_entity_selected = $request->get('regulation_entity');
        if (!empty($regulation_entity_selected)) {
            $mt_accounts->whereHas('application.affiliateWebsite.regulationEntity', function ($r) use ($regulation_entity_selected) {
                $r->where('id', $regulation_entity_selected);
            });
        }

        $group_entity_selected = $request->get('group_entity');
        if (!empty($group_entity_selected)) {
            $mt_accounts->whereHas('mtGroup.affiliateWebsite.regulationEntity', function ($r) use ($group_entity_selected) {
                $r->where('id', $group_entity_selected);
            });
        }

        $email_selected = $request->get('email');
        if (!empty($email_selected)) {
            $mt_accounts->whereHas('application.user', function ($u) use ($email_selected) {
                $u->where('email', 'like', '%' . $email_selected . '%');
            });
        }

        $selected_app_type = $request->get('app_type');
        if ($selected_app_type) {
            $mt_accounts->whereHas('application.appType', function ($t) use ($selected_app_type) {
                $t->where('id', $selected_app_type);
            });
        }

        $login_selected = $request->get('login');
        if (!empty($login_selected)) {
            $login_selected = array_map('trim', explode(',', $login_selected));
            $mt_accounts->whereIn('login', $login_selected);
        }

        $group_selected = $request->get('group');
        if (!empty($group_selected)) {
            $mt_accounts->whereHas('mtGroup', function ($q) use ($group_selected) {
                $q->where('name', (string) $group_selected);
            });
        }

        if ($request->has('group_id')) {
            $mt_accounts->whereHas('mtGroup', function ($q) use ($request) {
                $q->where('id', (int) $request->get('group_id'));
            });
        }

        if ($user->can('view-mt_group_allocation')) {
            $allocation_names = MtGroupAllocation::pluck('name', 'id')->toArray();
            $allocation_selected = $request->get('allocation');
            if (!empty($allocation_selected)) {
                $mt_accounts->whereHas('mtGroup.mtGroupAllocation', function ($g) use ($allocation_selected) {
                    $g->where('id', $allocation_selected);
                });
            }
        }

        $account_manager_selected = $request->get('account_manager');
        if (!empty($account_manager_selected)) {
            $mt_accounts->whereHas('application.appRelation', function ($p) use ($account_manager_selected) {
                $p->whereIntegerInRaw('parent_app_id', (array) $account_manager_selected)
                    ->orWhereIntegerInRaw('follower_app_id', (array) $account_manager_selected)
                    ->orWhereIntegerInRaw('closer_app_id', (array) $account_manager_selected);
            });
        }

        $sales_manager_selected = $request->get('sales_manager');
        if (!empty($sales_manager_selected)) {
            $mt_accounts->whereHas('application.appRelation.closerApplication.appRelation.closerApplication', function ($p) use ($sales_manager_selected) {
                $p->whereIntegerInRaw('closer_app_id', (array) $sales_manager_selected);
            });
        }

        $referral_selected = $request->get('referral');
        if (!empty($referral_selected)) {
            $mt_accounts->whereHas('application', function ($a) use ($referral_selected) {
                $a->referral($referral_selected);
            });
        }

        $mt_type_selected = $request->get('mt_type');
        if (!empty($mt_type_selected)) {
            match ($mt_type_selected) {
                'my_accounts' => $mt_accounts->where('application_id', $user->application_id),

                default => $mt_accounts->whereHas(
                    'mtGroup',
                    function ($q) use ($mt_type_selected) {
                        $q->whereIn('account_type', (array) $mt_type_selected);
                    }
                ),
            };
        }

        if ($user->can('create-watch_list')) {
            $mt_account_watch_lists = WatchList::query()->where('user_id', $user->id)->pluck('name', 'id')->toArray();

            $watch_list_id = $request->get('watch_list_id');
            if (!empty($watch_list_id)) {
                $user_watch_list_ids = array_keys($mt_account_watch_lists);
                $mt_accounts->whereHas('watchListMtAccounts', function ($l) use ($watch_list_id, $user_watch_list_ids) {
                    $l->where('watch_list_id', $watch_list_id)->whereIn('watch_list_id', $user_watch_list_ids);
                });
            }
        }

        $platform_selected = $request->get('trading_platform');
        if ($platform_selected) {
            $mt_accounts->whereHas('mtGroup', function ($p) use ($request) {
                $p->where('trading_platform_id', $request->get('trading_platform'));
            });
        }

        if ($request->has('trading_server')) {
            $mt_accounts->whereHas('mtGroup', function ($s) use ($request) {
                $s->where('trading_server_id', $request->get('trading_server'));
            });
        }

        $currency_selected = $request->get('currency');
        if ($currency_selected) {
            $mt_accounts->whereHas('mtGroup.currency', function ($c) use ($currency_selected) {
                $c->where('code', $currency_selected);
            });
        }

        $from_date_selected = $request->get('from_date');
        if (!empty($from_date_selected)) {
            $mt_accounts->whereDate('created_at', '>=', $from_date_selected);
        }

        $to_date_selected = $request->get('to_date');
        if (!empty($to_date_selected)) {
            $mt_accounts->whereDate('created_at', '<=', $to_date_selected);
        }

        if ($request->hasAny(['country', 'city', 'address', 'citizenship'])) {
            $mt_accounts->where(function ($location) use ($request) {
                $queryMethod = $request->has('location_op_or') ? 'orWhereHas' : 'whereHas';

                if ($request->has('country')) {
                    $location->$queryMethod('application', function ($a) use ($request) {
                        $a->countryIds($request->get('country'));
                    });
                }

                if ($request->has('city')) {
                    $location->$queryMethod('application', function ($a) use ($request) {
                        $a->whereHas('user', function ($u) use ($request) {
                            $u->city($request->get('city'));
                        });
                    });
                }

                if ($request->has('address')) {
                    $location->$queryMethod('application', function ($c) use ($request) {
                        $c->whereHas('user', function ($u) use ($request) {
                            $u->address($request->get('address'));
                        });
                    });
                }

                if ($request->has('citizenship')) {
                    $location->$queryMethod('application', function ($c) use ($request) {
                        $c->citizenshipIds($request->get('citizenship'));
                    });
                }
            });
        }

        if ($request->has('has_open_positions')) {
            $mt_accounts->hasOpenPositions($has_demo_filter);
        }

        $has_not_traded = $request->get('has_not_traded');
        if ($has_not_traded) {
            $mt_accounts->notTraded();
        }

        if ($request->has('has_traded')) {
            $traded_from = $request->get('traded_from');
            $traded_to = $request->get('traded_to');
            $mt_accounts->traded($traded_from, $traded_to);
        }

        if ($request->has('has_equity')) {
            $realMtAccountIds = $demoMtAccountIds = [];

            $realMtAccountIds = MTRealAccount::query()
                ->select(['mt_account_id'])
                ->toBase()
                ->where('equity', '>', 0)
                ->pluck('mt_account_id')
                ->toArray();

            if ($has_demo_filter) {
                $demoMtAccountIds = MTDemoAccount::query()
                    ->select(['mt_account_id'])
                    ->toBase()
                    ->where('equity', '>', 0)
                    ->pluck('mt_account_id')
                    ->toArray();
            }

            $mtAccountIds = array_filter(array_merge($realMtAccountIds, $demoMtAccountIds));

            $mt_accounts->whereIntegerInRaw('id', $mtAccountIds);
        }

        if ($request->has('not_synced') && $request->get('not_synced') == '1') {
            $demoAccounts = $realAccounts = [];

            $realAccounts = MTRealAccount::query()->pluck('mt_account_id')->toArray();

            if ($has_demo_filter) {
                $demoAccounts = MTDemoAccount::query()->pluck('mt_account_id')->toArray();
            }

            $meta_account_ids = array_filter(array_merge($realAccounts, $demoAccounts));
            $mt_accounts->whereIntegerNotInRaw('id', $meta_account_ids);
        }

        if ($request->has('has_deposited')) {
            $mt_accounts->whereHas('application', function ($app) {
                $app->hasDeposit();
            });
        }

        if ($request->has('has_not_deposited')) {
            $mt_accounts->whereHas('application', function ($app) {
                $app->hasNotDeposit();
            });
        }

        if ($request->has('has_withdrawal')) {
            $mt_accounts->whereHas('application', function ($app) {
                $app->hasWithdrawn();
            });
        }

        if ($request->has('has_not_withdrawal')) {
            $mt_accounts->whereHas('application', function ($app) {
                $app->hasNotWithdrawn();
            });
        }

        if ($request->has('account_type')) {
            $mt_accounts->whereHas('application', function ($app) use ($request) {
                $app->appClassification($request->get('account_type'));
            });
        }

        # mt accounts that has users under cellxpert
        if ($request->has('cellxpert_system')) {
            $cx_sys = $request->get('cellxpert_system');
            $mt_accounts->whereHas('application', function ($app) use ($cx_sys) {
                if ($cx_sys == '1') {
                    $app->whereHas('cellxpertApplication');
                } elseif ($cx_sys == '-1') {
                    $app->where(function ($c) {
                        $c->whereHas('appType', function ($t) {
                            $t->whereIn('name', AppType::$partnerAppTypes);
                        })->whereDoesntHave('cellxpertApplication');
                    });
                }
            });
        }

        # mt accounts that has users with status
        if ($request->has('application_status')) {
            $app_status = $request->get('application_status');
            $mt_accounts->whereHas('application', function ($app) use ($app_status) {
                if ($app_status == 'disabled') {
                    $app->disabled();
                } elseif ($app_status == 'archived') {
                    $app->archived();
                } elseif ($app_status == 'active') {
                    $app->whereDoesntHave('disabledApplication')->whereDoesntHave('archivedApplication');
                }
            });
        }

        # mt accounts status
        if ($request->has('metatrader_status')) {
            $mt_status = $request->get('metatrader_status');
            if ($mt_status == 'active') {
                $mt_accounts->activeAccount();
            } elseif ($mt_status == 'disabled') {
                $mt_accounts->disabledAccount();
            }
        }

        # mt accounts that has profile status
        if ($request->get('profile_status')) {
            $profile_status = $request->get('profile_status');
            if (!empty($app_statuses_filter) && array_key_exists($profile_status, $app_statuses_filter)) {
                $filter = $app_statuses_filter[$profile_status];
                $mt_accounts->whereHas('application', function ($app) use ($filter) {
                    $app->where($filter);
                });
            }
        }

        if ($request->has('referral_source')) {
            $mt_accounts->whereHas('application', function ($app) use ($request) {
                $app->referralSource($request->get('referral_source'));
            });
        }

        $mt_accounts->with([
            'mtGroup.currency:id,code',
            'mtGroup.tradingServer:trading_servers.id,display_name',
            'mtGroup.tradingPlatform:id,name',
            'application.appType',
            'application.appRelation.closerApplication.mainUser',
            'application.appRelation.followerApplication.mainUser',
            'application.appRelation.parentApplication.mainUser',
            'application.appRelation.closerApplication.appRelation.closerApplication.mainUser',
            'application.mainUser.country',
            'application.mainUser.userCitizenship',
            'application.mainUser.application.appType',
        ]);

        rescue(function () use ($mt_accounts) {
            $mt_accounts->with([
                'metaTraderRealAccount.lastMt5TradedDeal',
                'metaTraderRealAccount.lastMt4TradedTrade',
            ]);
        }, report: true);

        if ($has_demo_filter) {
            $mt_accounts->with([
                'metaTraderDemoAccount.lastMt5TradedDeal',
                'metaTraderDemoAccount.lastMt4TradedTrade',
            ]);
        }

        $mt_accounts->latest('id');

        if ($export) {
            $mt_accounts->with([
                'mtGroup.offerAccountType:id,account_name',
                'application.referral:id,name',
                'application.affiliateWebsite.regulationEntity:id,name',
                'application.appRelation.parentApplication.cellxpertApplication:id,application_id,affiliate_id',
                'application.disabledApplication' => function ($disabled) {
                    $disabled->select('id', 'application_id');
                },
                'application.mainAppWallet' => function ($disabled) {
                    $disabled->select('id', 'app_wallets.application_id', 'balance');
                },
                'application.mainUser.userExtra:user_id,documents_verification',
            ]);

            if ($request->has('export_mt_data')) {
                $mt_accounts->with([
                    'metaTraderRealAccount.mtUser:id,account_id,country',
                ]);
            }

            if ($has_demo_filter) {
                $mt_accounts->with([
                    'metaTraderDemoAccount.mtUser:id,account_id,country',
                ]);
            }

            return $mt_accounts;
        }

        $trading_platforms = resolve(TradingPlatformRepositoryInterface::class)->getAllPluckNameAndId();

        $trading_servers = resolve(TradingServerRepositoryInterface::class)->getAllPluckNameAndId();

        $app_types = resolve(AppTypeRepositoryInterface::class)->getAllRegistrableTypes();

        $countries = resolve(CountryRepositoryInterface::class)->getAllCountriesPluckNameAndId();

        $citizenships = resolve(CountryRepositoryInterface::class)->getAllCitizenshipsPluckNameAndId();

        $regulation_entities = resolve(RegulationEntityRepositoryInterface::class)->getAllActivePluckNameAndId();

        $classifications = ClassificationOption::query()->translated()->get()->pluck('display_name', 'id');

        $account_manager = Application::getAllAccountManagerApplications()
            ->select(DB::raw("CONCAT(first_name,' ',last_name) AS name"), 'application_id')
            ->orderBy('name', 'ASC')
            ->isCloserOrFollower()
            ->get()
            ->pluck('name', 'application_id')
            ->toArray();

        $mt_accounts = $mt_accounts->paginate();

        return view('templates.crm.admin.mt_account_management.index', compact(
            'types',
            'regulation_entities',
            'request',
            'mt_accounts',
            'mt_account_watch_lists',
            'list_mt_ids',
            'trading_platforms',
            'trading_servers',
            'account_manager',
            'countries',
            'citizenships',
            'app_types',
            'allocation_names',
            'app_statuses_filter',
            'classifications',
        ));
    }

    public function export(Request $request)
    {
        try {
            $query = $this->index(request: $request, export: true);

            ProcessDataExportJob::dispatch(
                exportType: 'mt_accounts',
                baseQuery: $query->toSql(),
                bindings: $query->getBindings(),
                filters: $request->all(),
                user: auth()->user(),
                fileName: 'Metatrader Accounts'
            );

            session()->flash('info', __('content.export_send_by_mail'));
        } catch (Throwable $e) {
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

    public function create(Request $request)
    {
        abort(404);
    }

    public function store(Request $request)
    {
        abort(404);
    }

    public function edit(Request $request, $id)
    {
        abort(404);
    }

    public function update(Request $request, $id)
    {
        abort(404);
    }

    public function show()
    {
        abort(404);
    }

    public function destroy(Request $request, $id)
    {
        $mt_account = MtAccount::findOrFail($id);

        abort_if(!Application::isMyApplication($mt_account->application_id), 403);

        $mt_account->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }

    public function accountSummary(Request $request, $login_id)
    {
        $mt_account = MtAccount::query()
            ->where('id', $login_id)
            ->with([
                'mtGroup.currency',
                'mtGroup.tradingPlatform',
                'metaTraderRealAccount',
                'metaTraderDemoAccount'
            ])
            ->firstOrFail();

        abort_if(!Application::isMyApplication($mt_account->application_id), 403);

        $account_type = $mt_account->mtGroup?->account_type;
        $mt_account->login;
        $platform = $mt_account->mtGroup->tradingPlatform->name;

        $transaction_summary_obj = null;
        $thirty_dats_equity = $seven_dats_equity = 0;

        $_30_days_date = date('Y-m-d', strtotime('today - 28 days'));
        $_7_days_date = date('Y-m-d', strtotime('today - 5 days'));
        $_0_days_date = new DateTime(date('Y-m-d'));

        $account_info_obj = $mt_account->isReal() ? $mt_account->metaTraderRealAccount : $mt_account->metaTraderDemoAccount;

        abort_if(!$account_info_obj, 404);

        $is_client = auth()->user()->can('access-user-account');

        // get last access date for the mt account
        $last_access_date = $account_info_obj->last_mt_access;

        // get last trade date for the mt account
        $last_trade_date = $account_info_obj->last_traded_date_calculated;

        $thirty_days_equity_growth_obj = $account_info_obj->historicalEquity($_30_days_date);
        if ($thirty_days_equity_growth_obj) {
            $thirty_dats_equity = $thirty_days_equity_growth_obj->equity;
        }

        $seven_days_equity_growth_obj = $account_info_obj->historicalEquity($_7_days_date);
        if ($seven_days_equity_growth_obj) {
            $seven_dats_equity = $seven_days_equity_growth_obj->equity;
        }

        if (!in_array($mt_account->mtGroup?->account_type, ['demo'])) {
            if ($account_info_obj->isMt5()) {
                $commission_summary_obj = $account_info_obj->mt5CommissionSummary(['all']);
                $trades_summery_obj = $account_info_obj->mt5AccountTradesSummary(['all']);
                $transaction_summary_obj = $account_info_obj->mt5clientTransactionSummary(['all']);

                if (!$is_client) {
                    $traded_lots_by_time_obj = $account_info_obj->mt5TradedLotsByTime(['all']);
                }
            } else {
                $commission_summary_obj = $account_info_obj->mt4CommissionSummary(['all']);
                $trades_summery_obj = $account_info_obj->mt4AccountTradesSummary(['all']);
                $transaction_summary_obj = $account_info_obj->mt4clientTransactionSummary(['all']);

                if (!$is_client) {
                    $traded_lots_by_time_obj = $account_info_obj->mt4TradedLotsByTime(['all']);
                }
            }

            $total_trades_expert_obj = $account_info_obj->mtProfitExpert();
            $highest_profitable_trade_obj = $account_info_obj->highestProfitableTrade();
            $highest_losing_trade_obj = $account_info_obj->accountHighestLosingTrade();
        }

        if ($account_info_obj->isMt5()) {
            $profit_summary = $account_info_obj->mt5ProfitSummary(['all']);
        } else {
            $profit_summary = $account_info_obj->mt4ProfitSummary(['all']);
        }

        $last_credit_date_obj = $account_info_obj->lastCreditDateCalculated();

        // transactions
        $total_deposits = $account_info_obj->totalDepositsCalculated() ?? 0;
        $total_withdraws = abs($account_info_obj?->totalWithdrawsCalculated()) ?? 0;

        $thirty_days_deposits = $transaction_summary_obj->thirty_days_deposits ?? 0;
        $seven_days_deposits = $transaction_summary_obj->seven_days_deposits ?? 0;
        $thirty_days_withdraws = abs($transaction_summary_obj?->thirty_days_withdraws ?? 0);
        $seven_days_withdraws = abs($transaction_summary_obj?->seven_days_withdraws ?? 0);

        $current_equity = $account_info_obj->equity;

        // open and closed traded vol by time
        if (isset($traded_lots_by_time_obj)) {
            $account_info_obj->OPEN_TRADED_LOTS_SHIFT_1 = $traded_lots_by_time_obj->OPEN_TRADED_LOTS_SHIFT_1;
            $account_info_obj->OPEN_TRADED_COUNT_SHIFT_1 = $traded_lots_by_time_obj->OPEN_TRADED_COUNT_SHIFT_1;
            $account_info_obj->OPEN_TRADED_LOTS_SHIFT_2 = $traded_lots_by_time_obj->OPEN_TRADED_LOTS_SHIFT_2;
            $account_info_obj->OPEN_TRADED_COUNT_SHIFT_2 = $traded_lots_by_time_obj->OPEN_TRADED_COUNT_SHIFT_2;
            $account_info_obj->OPEN_TRADED_LOTS_SHIFT_3 = $traded_lots_by_time_obj->OPEN_TRADED_LOTS_SHIFT_3;
            $account_info_obj->OPEN_TRADED_COUNT_SHIFT_3 = $traded_lots_by_time_obj->OPEN_TRADED_COUNT_SHIFT_3;

            $account_info_obj->CLOSE_TRADED_LOTS_SHIFT_1 = $traded_lots_by_time_obj->CLOSE_TRADED_LOTS_SHIFT_1;
            $account_info_obj->CLOSE_TRADED_COUNT_SHIFT_1 = $traded_lots_by_time_obj->CLOSE_TRADED_COUNT_SHIFT_1;
            $account_info_obj->CLOSE_TRADED_LOTS_SHIFT_2 = $traded_lots_by_time_obj->CLOSE_TRADED_LOTS_SHIFT_2;
            $account_info_obj->CLOSE_TRADED_COUNT_SHIFT_2 = $traded_lots_by_time_obj->CLOSE_TRADED_COUNT_SHIFT_2;
            $account_info_obj->CLOSE_TRADED_LOTS_SHIFT_3 = $traded_lots_by_time_obj->CLOSE_TRADED_LOTS_SHIFT_3;
            $account_info_obj->CLOSE_TRADED_COUNT_SHIFT_3 = $traded_lots_by_time_obj->CLOSE_TRADED_COUNT_SHIFT_3;
        }

        // deposits
        $account_info_obj->TOTAL_DEPOSITS = $total_deposits;
        $account_info_obj->THIRTY_DAYS_DEPOSITS = $thirty_days_deposits;
        $account_info_obj->SEVEN_DAYS_DEPOSITS = $seven_days_deposits;

        // withdraws
        $account_info_obj->TOTAL_WITHDRAWS = $total_withdraws;
        $account_info_obj->THIRTY_DAYS_WITHDRAWS = $thirty_days_withdraws;
        $account_info_obj->SEVEN_DAYS_WITHDRAWS = $seven_days_withdraws;

        // get margin level
        $margin_level = 0;
        if (isset($account_info_obj->margin) && $account_info_obj->margin > 0) {
            $margin_level = ($current_equity / $account_info_obj->margin) * 100;
        }
        $account_info_obj->margin_level = $margin_level;

        // commissions summary
        if (isset($commission_summary_obj->total_commissions)) {
            $account_info_obj->TOTAL_COMMISSION = $commission_summary_obj->total_commissions;
        }
        if (isset($commission_summary_obj->thirty_days_commissions)) {
            $account_info_obj->THIRTY_DAYS_COMMISSION = $commission_summary_obj->thirty_days_commissions;
        }
        if (isset($commission_summary_obj->seven_days_commissions)) {
            $account_info_obj->SEVEN_DAYS_COMMISSION = $commission_summary_obj->seven_days_commissions;
        }

        // trades summary
        if (isset($trades_summery_obj->total_trades_count)) {
            $account_info_obj->TOTAL_TRADES_COUNT = $trades_summery_obj->total_trades_count;
        }
        if (isset($trades_summery_obj->thirty_days_trades_count)) {
            $account_info_obj->THIRTY_DAYS_TRADES_COUNT = $trades_summery_obj->thirty_days_trades_count;
        }
        if (isset($trades_summery_obj->seven_days_trades_count)) {
            $account_info_obj->SEVEN_DAYS_TRADES_COUNT = $trades_summery_obj->seven_days_trades_count;
        }
        if (isset($trades_summery_obj->total_wining_trades_count)) {
            $wining_trades_count = $trades_summery_obj->total_wining_trades_count;
            $account_info_obj->WINNING_TRADES_COUNT = $wining_trades_count;
            if (isset($trades_summery_obj->total_trades_count) && $wining_trades_count > 0) {
                $account_info_obj->WINNING_TRADES_PERCENTAGE = ($wining_trades_count / $trades_summery_obj->total_trades_count) * 100;
            }
        }

        if (isset($trades_summery_obj->total_losing_trades_count)) {
            $losing_trades_count = $trades_summery_obj->total_losing_trades_count;
            $account_info_obj->LOSING_TRADES_COUNT = $losing_trades_count;
            if (isset($trades_summery_obj->total_trades_count) && $losing_trades_count > 0) {
                $account_info_obj->LOSING_TRADES_PERCENTAGE = ($losing_trades_count / $trades_summery_obj->total_trades_count) * 100;
            }
        }
        if (isset($trades_summery_obj->avg_profitable_trades)) {
            $account_info_obj->AVERAGE_PROFIT_PER_PROFITABLE_TRADES = $trades_summery_obj->avg_profitable_trades;
        }
        if (isset($trades_summery_obj->avg_losing_trades)) {
            $account_info_obj->AVERAGE_LOSS_PER_LOSING_TRADES = $trades_summery_obj->avg_losing_trades;
        }
        if (isset($trades_summery_obj->total_open_trades_vol)) {
            $account_info_obj->TOTAL_TRADED_OPEN_LOTS = $trades_summery_obj->total_open_trades_vol;
        }
        if (isset($trades_summery_obj->total_closed_trades_vol)) {
            $account_info_obj->TOTAL_TRADED_CLOSED_LOTS = $trades_summery_obj->total_closed_trades_vol;
        }

        // profits summary
        $account_info_obj->TOTAL_PROFIT = $profit_summary->total_profit;
        $account_info_obj->THIRTY_DAYS_PROFIT = $profit_summary->thirty_days_profit;
        $account_info_obj->SEVEN_DAYS_PROFIT = $profit_summary->seven_days_profit;

        // Profitability Ratio
        $profitability_ratio = 0;
        if (isset($current_equity) && $current_equity > 0 && isset($total_deposits, $total_withdraws)) {
            $net_deposit = $total_deposits - $total_withdraws;
            if ($net_deposit != 0) {
                $profitability_ratio = (($current_equity / $net_deposit) - 1) * 100;
            }
        }

        // 30 days Profitability Ratio
        $_30_profitability_ratio = 0;
        if (isset($current_equity, $thirty_dats_equity) && $thirty_dats_equity > 0 && isset($thirty_days_deposits, $thirty_days_withdraws)) {
            $_30_net_deposit = $thirty_days_deposits - $thirty_days_withdraws;
            if ($_30_net_deposit != 0) {
                $_30_profitability_ratio = ((($current_equity - $_30_net_deposit) / $thirty_dats_equity) - 1) * 100;
            }
        }

        // 7 days Profitability Ratio
        $_7_profitability_ratio = 0;
        if (isset($current_equity, $seven_dats_equity) && $seven_dats_equity > 0 && isset($seven_days_deposits, $seven_days_withdraws)) {
            $_7_net_deposit = $seven_days_deposits - $seven_days_withdraws;
            if ($_7_net_deposit != 0) {
                $_7_profitability_ratio = ((($current_equity - $_7_net_deposit) / $seven_dats_equity) - 1) * 100;
            }
        }

        $account_info_obj->PROFITABILITY_RATIO = $profitability_ratio;
        $account_info_obj->THIRTY_PROFITABILITY_RATIO = $_30_profitability_ratio;
        $account_info_obj->SEVEN_PROFITABILITY_RATIO = $_7_profitability_ratio;

        // total expert profit and volume
        $total_profit_expert = $total_volume_expert = 0;
        if (isset($total_trades_expert_obj)) {
            $total_profit_expert = $total_trades_expert_obj->total_profit;
            $total_volume_expert = $total_trades_expert_obj->total_volume;
        }
        $account_info_obj->TOTAL_PROFIT_EXPERT = $total_profit_expert;
        $account_info_obj->TOTAL_VOLUME_EXPERT = $total_volume_expert;

        // 30 days equity growth
        $_30_days_equity_growth = 0;
        if (isset($thirty_days_equity_growth_obj, $current_equity) && $current_equity > 0) {
            $thirty_days_equity = $thirty_days_equity_growth_obj->EQUITY;
            if ($thirty_days_equity != 0) {
                $_30_days_equity_growth = ($current_equity / $thirty_days_equity) - 1;
            }
        }
        $account_info_obj->THIRTY_DAYS_EQUITY_GROWTH = $_30_days_equity_growth;

        // 7 days equity growth
        $_7_days_equity_growth = 0;
        if (isset($seven_days_equity_growth_obj, $current_equity) && $current_equity > 0) {
            $seven_days_equity = $seven_days_equity_growth_obj->EQUITY;
            if ($seven_days_equity != 0) {
                $_7_days_equity_growth = ($current_equity / $seven_days_equity) - 1;
            }
        }
        $account_info_obj->SEVEN_DAYS_EQUITY_GROWTH = $_7_days_equity_growth;

        // Highest Profitable Trade
        if (isset($highest_profitable_trade_obj->profit, $highest_profitable_trade_obj->symbol)) {
            $account_info_obj->HIGHEST_PROFITABLE_TRADE = $highest_profitable_trade_obj->profit;
            $account_info_obj->HIGHEST_PROFITABLE_SYMBOL = $highest_profitable_trade_obj->symbol;
        }

        // Highest losing Trade
        if (isset($highest_losing_trade_obj->profit, $highest_losing_trade_obj->symbol)) {
            $account_info_obj->HIGHEST_LOSING_TRADE = $highest_losing_trade_obj->profit;
            $account_info_obj->HIGHEST_LOSING_SYMBOL = $highest_losing_trade_obj->symbol;
        }

        // Last Trade Date
        if (isset($last_trade_date)) {
            $last_trade_date = date('Y-m-d', strtotime($last_trade_date));
        }
        $last_trade_day = new DateTime($last_trade_date);
        $last_trade_day = $last_trade_day->diff($_0_days_date)->format('%d');
        $account_info_obj->LAST_TRADE_DATE = $last_trade_date;
        $account_info_obj->LAST_TRADE_DAY = $last_trade_day;

        // last credit date
        if (isset($last_credit_date_obj)) {
            $last_credit_date_obj = Carbon::parse($last_credit_date_obj);
            $account_info_obj->LAST_CREDIT_DAY = $last_credit_date_obj->diffInDays(now());
        }

        // Last Access Date
        if (isset($last_access_date)) {
            $last_access_date = Carbon::parse($last_access_date);
            $account_info_obj->last_mt_access = date('Y-m-d', strtotime($last_access_date));
            $account_info_obj->last_mt_access_in_days = $last_access_date->diffInDays(Carbon::now());
        }

        $path = $is_client ? 'templates.crm.members.mt-advanced-report' : 'templates.crm.admin.mt_account_management.account_summary';

        return view($path, compact('platform', 'account_type', 'mt_account', 'account_info_obj'));
    }

    public function accountTransactions(Request $request, $login_id, $export = 0)
    {
        $mt_account = MtAccount::query()->where('id', $login_id)
            ->with([
                'mtGroup.currency',
                'mtGroup.tradingPlatform',
                'metaTraderRealAccount.mt5Deals',
                'metaTraderRealAccount.mt4Trades',
                'metaTraderDemoAccount.mt5Deals',
                'metaTraderDemoAccount.mt4Trades',
            ])
            ->firstOrFail();

        $login = $mt_account->login;

        $account_type = $mt_account->mtGroup?->account_type;
        $platform = $mt_account->mtGroup?->tradingPlatform?->name;

        abort_if(!$account_type || !Application::isMyApplication($mt_account->application_id), 403);

        $transactions = collect();

        $metaTraderRelation = $mt_account->isReal() ? $mt_account->metaTraderRealAccount : $mt_account->metaTraderDemoAccount;

        switch (strtoupper($platform)) {
            case 'MT4':
                $transactions = $metaTraderRelation?->mt4Trades()
                    ->select([
                        'ticket',
                        'open_time as time',
                        'comment',
                        'profit',
                    ])->where('action', '6')
                    ->latest('time')
                    ->get();

                break;
            case 'MT5':
                $transactions = $metaTraderRelation?->mt5Deals()
                    ->select([
                        'deal as ticket',
                        'time',
                        'comment',
                        'profit',
                    ])->where('action', '2')
                    ->latest('time')
                    ->get();

                break;
        }

        if ($export) {
            return $transactions;
        }

        return view('templates.crm.admin.mt_account_management.transactions', compact('platform', 'login', 'request', 'account_type', 'mt_account', 'transactions'));
    }

    public function exportTransactions(Request $request, $login_id)
    {
        $mt_account = MtAccount::query()->where('id', $login_id)->firstOrFail();

        abort_if(!Application::isMyApplication($mt_account->application_id), 403);

        $login = $mt_account->login;

        try {
            $collection = $this->accountTransactions(request: $request, login_id: $login_id, export: true);

            ProcessDataExportJob::dispatch(
                exportType: 'mt_account_transactions',
                filters: array_merge($request->all(), ['login_id' => $login_id]),
                user: auth()->user(),
                fileName: 'Transactions for #' . $login,
                collectionData: $collection,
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

    public function accountPositions(Request $request, $login_id, $export = 0)
    {
        $mt_account = MtAccount::query()->where('id', $login_id)
            ->with([
                'mtGroup.currency',
                'mtGroup.tradingPlatform',
                'metaTraderRealAccount.mt5Positions',
                'metaTraderDemoAccount.mt5Positions',
            ])
            ->firstOrFail();

        $platform = $mt_account->mtGroup->tradingPlatform->name;
        $account_type = $mt_account->mtGroup?->account_type;

        abort_if(!Application::isMyApplication($mt_account->application_id), 403);

        if ($platform == 'mt5') {
            $reasons = MetaTrader5Enum::REASON;
            $actions = MetaTrader5Enum::DEAL_ACTION;
        } else {
            $reasons = MetaTrader4Enum::REASON;
            $actions = MetaTrader4Enum::DEAL_ACTION;
        }

        $metaTraderRelation = $mt_account->isReal() ? $mt_account->metaTraderRealAccount : $mt_account->metaTraderDemoAccount;

        $positions = collect();

        if ($platform == 'mt5') {
            $positions = $metaTraderRelation?->mt5Positions()
                ->select([
                    'position',
                    'symbol',
                    'action',
                    'volume',
                    'reason',
                    'open_price',
                    'time_created',
                    'profit',
                ])
                ->get();
        } else {
            $positions = $metaTraderRelation?->mt4OpenPosition()
                ->select([
                    'ticket as position',
                    'symbol',
                    'action',
                    'volume',
                    'reason',
                    'swaps',
                    'open_price',
                    'open_time as time_created',
                    'profit',
                ])
                ->get();
        }

        if ($export) {
            return [
                'platform' => $platform,
                'data' => $positions,
            ];
        }

        return view('templates.crm.admin.mt_account_management.positions', compact('account_type', 'mt_account', 'request', 'actions', 'reasons', 'positions'));
    }

    public function exportPositions(Request $request, $login_id)
    {
        $mt_account = MtAccount::query()->where('id', $login_id)->firstOrFail();

        abort_if(!Application::isMyApplication($mt_account->application_id), 403);

        $login = $mt_account->login;

        try {
            $collection = $this->accountPositions(request: $request, login_id: $login_id, export: true);

            ProcessDataExportJob::dispatch(
                exportType: 'mt_account_positions',
                filters: array_merge($request->all(), ['login_id' => $login_id, 'platform' => $collection['platform'] ?? 'mt5']),
                user: auth()->user(),
                fileName: 'Positions for #' . $login,
                collectionData: $collection['data'] ?? $collection,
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

    public function accountOrders(Request $request, $login_id, $export = 0)
    {
        $mt_account = MtAccount::query()->where('id', $login_id)->with([
            'mtGroup.tradingPlatform',
            'metaTraderRealAccount.mt5Orders',
            'metaTraderDemoAccount.mt5Orders',
        ])->firstOrFail();

        $account_type = $mt_account->mtGroup?->account_type;

        $login = $mt_account->login;
        $platform = $mt_account->mtGroup->tradingPlatform->name;

        abort_if(!Application::isMyApplication($mt_account->application_id), 403);

        $reasons = $types = $states = [];
        if ($platform == 'mt5') {
            $reasons = MetaTrader5Enum::REASON;
            $types = MetaTrader5Enum::ORDER_TYPES;
            $states = MetaTrader5Enum::STATES;
        } else {
            abort(404);
        }

        $metaTraderRelation = $mt_account->isReal() ? $mt_account->metaTraderRealAccount : $mt_account->metaTraderDemoAccount;

        $orders = $metaTraderRelation?->mt5Orders ?? [];

        if ($export) {
            return $metaTraderRelation?->mt5Orders();
        }

        return view('templates.crm.admin.mt_account_management.orders', compact('platform', 'login', 'account_type', 'mt_account', 'orders', 'request', 'reasons', 'types', 'states'));
    }

    public function exportOrders(Request $request, $login_id)
    {
        $mt_account = MtAccount::query()->where('id', $login_id)
            ->with(['mtGroup.tradingPlatform'])
            ->firstOrFail();

        abort_if(!Application::isMyApplication($mt_account->application_id), 403);

        $platform = $mt_account->mtGroup->tradingPlatform->name;
        $login = $mt_account->login;

        abort_if($platform != 'mt5', 404);

        try {
            $query = $this->accountOrders(request: $request, login_id: $login_id, export: true);

            ProcessDataExportJob::dispatch(
                exportType: 'mt_account_orders',
                baseQuery: $query->toSql(),
                bindings: $query->getBindings(),
                filters: array_merge($request->all(), ['login_id' => $login_id,]),
                user: auth()->user(),
                fileName: 'Orders for #' . $login,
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

    public function accountOrdersHistory(Request $request, $login_id, $export = 0)
    {
        $mt_account = MtAccount::query()->where('id', $login_id)
            ->with([
                'mtGroup.currency',
                'mtGroup.tradingPlatform',
                'metaTraderRealAccount.mt5OrderHistory',
                'metaTraderDemoAccount.mt5OrderHistory',
            ])
            ->firstOrFail();

        $account_type = $mt_account->mtGroup?->account_type;

        $login = $mt_account->login;

        $platform = $mt_account->mtGroup->tradingPlatform->name;

        abort_if(!Application::isMyApplication($mt_account->application_id), 403);

        $reasons = $types = $states = [];
        if ($platform == 'mt5') {
            $reasons = MetaTrader5Enum::REASON;
            $types = MetaTrader5Enum::ORDER_TYPES;
            $states = MetaTrader5Enum::STATES;
        } else {
            abort(404);
        }

        $metaTraderRelation = $mt_account->isReal() ? $mt_account->metaTraderRealAccount : $mt_account->metaTraderDemoAccount;

        $orders = $metaTraderRelation?->mt5OrderHistory ?? [];

        if ($export) {
            return $metaTraderRelation?->mt5OrderHistory();
        }

        return view('templates.crm.admin.mt_account_management.orders_history', compact('platform', 'login', 'account_type', 'mt_account', 'orders', 'request', 'reasons', 'types', 'states'));
    }

    public function exportOrderHistory(Request $request, $login_id)
    {
        $mt_account = MtAccount::query()->where('id', $login_id)
            ->with(['mtGroup.tradingPlatform'])
            ->firstOrFail();

        abort_if(!Application::isMyApplication($mt_account->application_id), 403);

        $platform = $mt_account->mtGroup->tradingPlatform->name;
        $login = $mt_account->login;

        abort_if($platform != 'mt5', 404);

        try {
            $query = $this->accountOrdersHistory(request: $request, login_id: $login_id, export: true);

            ProcessDataExportJob::dispatch(
                exportType: 'mt_account_order_histories',
                baseQuery: $query->toSql(),
                bindings: $query->getBindings(),
                filters: array_merge($request->all(), [$login_id]),
                user: auth()->user(),
                fileName: 'Order History for #' . $login,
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

    public function accountCommissions(Request $request, $login_id, $export = 0)
    {
        $mt_account = MtAccount::query()
            ->where('id', $login_id)
            ->with(['mtGroup.currency', 'mtGroup.tradingPlatform'])
            ->firstOrFail();

        $account_type = $mt_account->mtGroup?->account_type;

        $login = $mt_account->login;
        $platform = $mt_account->mtGroup->tradingPlatform->name;

        abort_if(!Application::isMyApplication($mt_account->application_id), 403);

        $agent_rebates = $user_records = $user_names = [];

        if ($platform == 'mt4') {
            $agent_fl_records = MT4Trade::getAgentFirstLevelRebate($login, $request);
            $agent_ml_records = MT4Trade::getAgentMultiLevelRebate($login, $request);
            $agent_rebates = array_merge($agent_fl_records, $agent_ml_records);
        } else {
            abort(403);
        }

        if (count($agent_rebates)) {
            $user_list = array_column($agent_rebates, 'login');
            $agent_list = array_column($agent_rebates, 'agent_account');
            $logins_list = array_unique(array_merge($user_list, $agent_list));

            $user_names = DB::table('users')->select(DB::raw('CONCAT(first_name," ",last_name) as name'), 'login')
                ->join('applications', function ($a) {
                    $a->on('users.application_id', '=', 'applications.id')->whereNull('applications.deleted_at');
                })
                ->join('mt_accounts', function ($m) {
                    $m->on('mt_accounts.application_id', '=', 'applications.id')->whereNull('mt_accounts.deleted_at');
                })
                ->whereIn('mt_accounts.login', array_unique($logins_list))
                ->whereNull('users.deleted_at')
                ->pluck('name', 'login')
                ->toArray();

            foreach ($agent_rebates as &$r) {
                $login = $r['login'];
                $agent_account = $r['agent_account'];
                $r['user_name'] = array_key_exists($login, $user_names) ? $user_names[$login] : '-';
                $r['agent_profile'] = array_key_exists($agent_account, $user_names) ? $user_names[$agent_account] : '-';
            }
        }

        if ($export) {
            return collect($agent_rebates);
        }

        return view('templates.crm.admin.mt_account_management.account_comom_rebates', compact(
            'platform',
            'login',
            'account_type',
            'mt_account',
            'request',
            'agent_rebates',
        ));
    }

    public function exportCommissions(Request $request, $login_id)
    {
        $mt_account = MtAccount::query()->where('id', $login_id)->firstOrFail();

        abort_if(!Application::isMyApplication($mt_account->application_id), 403);

        $login = $mt_account->login;

        try {
            $collection = $this->accountCommissions(request: $request, login_id: $login_id, export: true);

            ProcessDataExportJob::dispatch(
                exportType: 'mt_account_commissions',
                filters: array_merge($request->all(), ['login_id' => $login_id]),
                user: auth()->user(),
                fileName: 'Account Rebates & Commissions for #' . $login,
                collectionData: $collection,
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

    public function accountHistory(Request $request, $login_id, $export = 0)
    {
        $mt_account = MtAccount::query()->where('id', $login_id)
            ->with(['mtGroup.currency', 'mtGroup.tradingPlatform'])
            ->firstOrFail();

        $account_type = $mt_account->mtGroup?->account_type;

        $login = $mt_account->login;
        $platform = $mt_account->mtGroup->tradingPlatform->name;

        abort_if(!Application::isMyApplication($mt_account->application_id), 403);

        $from_date = $request->get('from_date');
        $to_date = $request->get('to_date');
        $type_selected = $request->get('type');
        $symbol_selected = $request->get('symbol');

        $metaTraderRelation = $mt_account->isReal() ? $mt_account->metaTraderRealAccount : $mt_account->metaTraderDemoAccount;

        if ($platform == 'mt5') {
            $reasons = MetaTrader5Enum::REASON;
            $actions = MetaTrader5Enum::DEAL_ACTION;
            $entry_flags = MetaTrader5Enum::ENTRY_FLAGS;

            $history_data = $metaTraderRelation?->mt5Deals()
                ->when(!empty($from_date), function ($q) use ($from_date) {
                    $q->where('time', '>=', $from_date);
                })
                ->when(!empty($to_date), function ($q) use ($to_date) {
                    $q->where('time', '<', $to_date);
                })->when($type_selected != '' && isset($actions[$type_selected]), function ($q) use ($type_selected) {
                    $q->where('action', $type_selected)->where('entry', '0');
                })->when(!empty($symbol_selected), function ($q) use ($symbol_selected) {
                    $q->where('symbol', $symbol_selected);
                })
                ->whereIn('action', ['0', '1', '2', '3', '5'])
                ->whereNot('comment', 'like', '#')
                ->latest('deal')
                ->get();

            $history = [];
            foreach ($history_data as $deal) {
                if ($deal['position_id'] == '0') {
                    $history['transaction'][$deal['deal']]['deal_type'] = 'transaction';
                    $history['transaction'][$deal['deal']]['deal'] = $deal['deal'];
                    $history['transaction'][$deal['deal']]['action'] = $deal['action'];
                    $history['transaction'][$deal['deal']]['entry'] = $entry_flags[$deal['entry']];
                    $history['transaction'][$deal['deal']]['profit'] = $deal['profit'];
                    $history['transaction'][$deal['deal']]['time'] = $deal['time'];
                    $history['transaction'][$deal['deal']]['comment'] = $deal['comment'];
                } else {
                    $history['trades'][$deal['position_id']][$deal['deal']]['deal_type'] = 'trades';
                    $history['trades'][$deal['position_id']][$deal['deal']]['deal'] = $deal['deal'];
                    $history['trades'][$deal['position_id']][$deal['deal']]['position_id'] = $deal['position_id'];
                    $history['trades'][$deal['position_id']][$deal['deal']]['action'] = $deal['action'];
                    $history['trades'][$deal['position_id']][$deal['deal']]['volume'] = $deal['volume'];
                    $history['trades'][$deal['position_id']][$deal['deal']]['symbol'] = $deal['symbol'];
                    $history['trades'][$deal['position_id']][$deal['deal']]['price'] = $deal['price'];
                    $history['trades'][$deal['position_id']][$deal['deal']]['price_sl'] = $deal['price_sl'];
                    $history['trades'][$deal['position_id']][$deal['deal']]['price_tp'] = $deal['price_tp'];
                    $history['trades'][$deal['position_id']][$deal['deal']]['reason'] = $deal['reason'];
                    $history['trades'][$deal['position_id']][$deal['deal']]['storage'] = $deal['storage'];
                    $history['trades'][$deal['position_id']][$deal['deal']]['entry'] = $entry_flags[$deal['entry']];
                    $history['trades'][$deal['position_id']][$deal['deal']]['profit'] = $deal['profit'];
                    $history['trades'][$deal['position_id']][$deal['deal']]['commission'] = $deal['commission'];
                    $history['trades'][$deal['position_id']][$deal['deal']]['time'] = $deal['time'];
                    $history['trades'][$deal['position_id']][$deal['deal']]['comment'] = $deal['comment'];
                }
            }
        } else {
            $reasons = MetaTrader4Enum::REASON;
            $actions = MetaTrader4Enum::DEAL_ACTION;

            $history = $metaTraderRelation?->mt4Trades()
                ->when(!empty($from_date), function ($q) use ($from_date) {
                    $q->where('open_time', '>=', $from_date);
                })
                ->when(!empty($to_date), function ($q) use ($to_date) {
                    $q->where('open_time', '<', $to_date);
                })->when($type_selected != '' && isset($actions[$type_selected]), function ($q) use ($type_selected) {
                    $q->where('action', $type_selected);
                })->when(!empty($symbol_selected), function ($q) use ($symbol_selected) {
                    $q->where('symbol', $symbol_selected);
                })
                ->whereNot('comment', 'like', '#')
                ->latest('ticket')
                ->get();
        }

        if ($export) {
            return [
                'data' => collect($history),
                'platform' => $platform,
            ];
        }

        return view('templates.crm.admin.mt_account_management.' . $platform . '_trades', compact(
            'platform',
            'login',
            'account_type',
            'mt_account',
            'history',
            'request',
            'actions',
            'reasons'
        ));
    }

    public function exportHistory(Request $request, $login_id)
    {
        $mt_account = MtAccount::query()->where('id', $login_id)->firstOrFail();

        abort_if(!Application::isMyApplication($mt_account->application_id), 403);

        $login = $mt_account->login;

        try {
            $collection = $this->accountHistory(request: $request, login_id: $login_id, export: true);

            ProcessDataExportJob::dispatch(
                exportType: 'mt_account_histories',
                filters: array_merge($request->all(), ['login_id' => $login_id, 'platform' => $collection['platform'] ?? 'mt5']),
                user: auth()->user(),
                fileName: 'MT Account History for #' . $login,
                collectionData: $collection['data'] ?? $collection,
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

    public function getMyTradingGroups(Request $request)
    {
        $trading_platform = $request->get('trading_platform');

        $available_groups = MtGroup::getMyMtGroups($trading_platform);

        return response(['groups' => $available_groups]);
    }

    public function getAccountPlatform(Request $request)
    {
        $platform_name = null;

        $mt_account_id = $request->get('mt_account_id');

        $mt_account = MtAccount::query()->where('id', $mt_account_id)
            ->with(['mtGroup.tradingPlatform'])
            ->firstOrFail();

        if ($mt_account) {
            $platform_name = $mt_account->mtGroup->tradingPlatform->name;
        }

        return response(['platform_name' => $platform_name]);
    }

    public function showCreditRequestForm()
    {
        $trading_platforms = TradingPlatform::getUserAvailablePlatforms();

        return view('templates.crm.admin.mt_account_management.credit_request', compact('trading_platforms'));
    }

    public function storeCreditRequestForm(Request $request)
    {
        $mt_accounts = MtAccount::query()
            ->whereHas('application', function ($a) {
                $a->userApplications();
            })->whereHas('mtGroup', function ($g) {
                $g->whereIn('account_type', MtGroup::LIVE_ACCOUNT_TYPES);
            })->activeAccount()->pluck('login')->toArray();

        $this->validate(request(), [
            'trading_platform' => 'required|numeric|exists:trading_platforms,id,deleted_at,NULL',
            'rec_account' => 'required|numeric|exists:mt_accounts,login,deleted_at,NULL|in:' . implode(',', (array) $mt_accounts),
            'amount' => 'required|numeric|min:1',
        ]);

        $account = MtAccount::query()->where('login', $request->rec_account)->with([
            'mtGroup.tradingPlatform',
            'mtGroup.currency',
        ])->first();

        if ($account->mtGroup->tradingPlatform->id != $request->trading_platform) {
            return back()->with('fail', trans('content.check_account_platform'));
        }

        $credit_request = TransactionType::query()->where('key', 'request_credit')->first();
        if (!$credit_request) {
            return back()->with('fail', trans('content.request_failed'));
        }

        $currency_id = $account->mtGroup->currency->id;
        $application = $account->application;
        $user = $account->application->mainUser;

        $assignedRole = Role::assigneeBasedWorkflow(
            category: 'transaction',
            type: $credit_request->name,
            affiliate_website_id: $application->affiliate_website_id,
        );

        $transaction = Transaction::query()->create([
            'application_id' => $application->id,
            'account_manager_id' => $user->application?->getAccountManager()?->id,
            'user_id' => $user->id,
            'transaction_type_id' => $credit_request->id,
            'req_amount' => $request->amount,
            'req_currency' => Currency::query()->where('code', 'USD')->value('id'),
            'rec_currency' => $currency_id,
            'role_id' => $assignedRole->id,
            'executed_by' => auth()->id ?? null,
            'exchange_rate' => 1,
            'ip_address' => ip_address(),
            'rec_mt_account_id' => $account->id,
            'status' => Transaction::STATUS_PENDING,
        ]);

        try {
            // succeed transfer
            $notification_emails = Role::query()
                ->whereIn('name', ['jr-dealing', 'hedging'])
                ->whereNotNull('department_email')
                ->pluck('department_email')
                ->toArray();

            if ($notification_emails) {
                Mail::to($notification_emails)->send(new CreditRequest($transaction));
            }
        } catch (Exception $e) {
        }

        return back()->with('info', trans('content.request_was_sent_for_review'));
    }
}
