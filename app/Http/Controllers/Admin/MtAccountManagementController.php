<?php

namespace App\Http\Controllers\Admin;

use App\Enums\MetaTrader4Enum;
use App\Enums\MetaTrader5Enum;
use App\Http\Controllers\Controller;
use App\Jobs\ProcessDataExportJob;
use App\Mail\CreditRequest;
use App\Models\Application;
use App\Models\AppType;
use App\Models\ClassificationOption;
use App\Models\Currency;
use App\Models\ErrorLog;
use App\Models\MtAccount;
use App\Models\MtGroup;
use App\Models\MtGroupAllocation;
use App\Models\MTSync\Demo\MTDemoAccount;
use App\Models\MTSync\Real\MT4Trade;
use App\Models\MTSync\Real\MTRealAccount;
use App\Models\Role;
use App\Models\TradingPlatform;
use App\Models\Transaction;
use App\Models\TransactionType;
use App\Models\WatchList;
use App\Repositories\Interfaces\AppTypeRepositoryInterface;
use App\Repositories\Interfaces\CountryRepositoryInterface;
use App\Repositories\Interfaces\RegulationEntityRepositoryInterface;
use App\Repositories\Interfaces\TradingPlatformRepositoryInterface;
use App\Repositories\Interfaces\TradingServerRepositoryInterface;
use Carbon\Carbon;
use DateTime;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Throwable;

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
        $platform = $mt_account->mtGroup->tradingPlatform->name;

        $account_info_obj = $mt_account->isReal()
            ? $mt_account->metaTraderRealAccount
            : $mt_account->metaTraderDemoAccount;

        abort_if(!$account_info_obj, 404);

        $is_client = auth()->user()->can('access-user-account');
        $isMt5 = $account_info_obj->isMt5();

        $isAgentAccount = in_array($account_type, $mt_account->mtGroup::AGENT_ACCOUNT_TYPES ?? []);
        $isTradeableAccount = !in_array($account_type, $mt_account->mtGroup::AGENT_ACCOUNT_TYPES ?? []);

        // Parallel data fetching using cached/batch queries
        $summaryData = $this->fetchAccountSummaryData(
            $account_info_obj,
            $isMt5,
            $isTradeableAccount
        );

        $this->assignAccountProperties($account_info_obj, $summaryData, $isAgentAccount);

        return view('templates.crm.admin.mt_account_management.account_summary', compact(
            'platform',
            'account_type',
            'mt_account',
            'account_info_obj'
        ));
    }

    private function fetchAccountSummaryData($accountInfo, bool $isMt5, bool $isTradeableAccount): array
    {
        $date30 = now()->subDays(28)->toDateString();
        $date7 = now()->subDays(5)->toDateString();

        $equityBatch = $accountInfo->historicalEquityBatch([$date30, $date7]);

        $profitSummary = $isMt5
            ? $accountInfo->mt5ProfitSummary(['all'])
            : $accountInfo->mt4ProfitSummary(['all']);

        $summary = [
            'thirty_days_equity' => (float) ($equityBatch[$date30]->equity ?? 0),
            'seven_days_equity' => (float) ($equityBatch[$date7]->equity ?? 0),
            'profit_summary' => $profitSummary,
            'last_credit' => $accountInfo->lastCreditDateCalculated(),
            'total_deposits' => (float) ($accountInfo->totalDepositsCalculated() ?? 0),
            'total_withdraws' => abs((float) ($accountInfo->totalWithdrawsCalculated() ?? 0)),
        ];

        if (!$isTradeableAccount) {
            $summary = array_merge($summary, [
                'commission_summary' => null,
                'trades_summary' => null,
                'transaction_summary' => null,
                'expert_obj' => null,
                'highest_profit' => null,
                'highest_loss' => null,
            ]);

            return $summary;
        }

        $summary = array_merge($summary, $isMt5 ? [
            'commission_summary' => $accountInfo->mt5CommissionSummary(['all']),
            'trades_summary' => $accountInfo->mt5AccountTradesSummary(['all']),
            'transaction_summary' => $accountInfo->mt5clientTransactionSummary(['all']),
        ] : [
            'commission_summary' => $accountInfo->mt4CommissionSummary(['all']),
            'trades_summary' => $accountInfo->mt4AccountTradesSummary(['all']),
            'transaction_summary' => $accountInfo->mt4clientTransactionSummary(),
        ]);

        $summary['expert_obj'] = $accountInfo->mtProfitExpert();
        $summary['highest_profit'] = $accountInfo->highestProfitableTrade();
        $summary['highest_loss'] = $accountInfo->accountHighestLosingTrade();

        return $summary;
    }

    private function assignAccountProperties(&$account_info_obj, array $data, bool $isAgentAccount): void
    {
        $current_equity = $account_info_obj->equity ?? 0;
        $transaction = $data['transaction_summary'];
        $trades = $data['trades_summary'];
        $commission = $data['commission_summary'];
        $profit = $data['profit_summary'];

        // Deposits & Withdrawals
        $account_info_obj->total_deposits = $data['total_deposits'];
        $account_info_obj->total_withdraws = $data['total_withdraws'];
        $account_info_obj->thirty_days_deposits = $transaction?->thirty_days_deposits ?? 0;
        $account_info_obj->seven_days_deposits = $transaction?->seven_days_deposits ?? 0;
        $account_info_obj->thirty_days_withdraws = abs($transaction?->thirty_days_withdraws ?? 0);
        $account_info_obj->seven_days_withdraws = abs($transaction?->seven_days_withdraws ?? 0);

        // Margin level
        $account_info_obj->margin_level = ($account_info_obj->margin ?? 0) > 0
            ? ($current_equity / $account_info_obj->margin) * 100
            : 0;

        // Commissions
        $account_info_obj->total_commission = $commission?->total_commissions ?? null;
        $account_info_obj->thirty_days_commission = $commission?->thirty_days_commissions ?? null;
        $account_info_obj->seven_days_commission = $commission?->seven_days_commissions ?? null;

        // Trades summary
        $account_info_obj->total_trades_count = $trades?->total_trades_count ?? null;
        $account_info_obj->thirty_days_trades_count = $trades?->thirty_days_trades_count ?? null;
        $account_info_obj->seven_days_trades_count = $trades?->seven_days_trades_count ?? null;

        $totalTrades = $trades?->total_trades_count ?? 0;
        $winningCount = $trades?->total_wining_trades_count ?? 0;
        $losingCount = $trades?->total_losing_trades_count ?? 0;

        $account_info_obj->winning_trades_count = $winningCount;
        $account_info_obj->winning_trades_percentage = $totalTrades > 0 ? ($winningCount / $totalTrades) * 100 : 0;
        $account_info_obj->losing_trades_count = $losingCount;
        $account_info_obj->losing_trades_percentage = $totalTrades > 0 ? ($losingCount / $totalTrades) * 100 : 0;

        $account_info_obj->average_profit_per_profitable_trades = $trades?->avg_profitable_trades ?? null;
        $account_info_obj->average_loss_per_losing_trades = $trades?->avg_losing_trades ?? null;
        $account_info_obj->total_traded_open_lots = $trades?->total_open_trades_vol ?? null;
        $account_info_obj->total_traded_closed_lots = $trades?->total_closed_trades_vol ?? null;

        $last_trade_date = $account_info_obj->last_traded_date_calculated;
        if (isset($last_trade_date)) {
            $last_trade_date = date('Y-m-d', strtotime($last_trade_date));
        }
        $_0_days_date = new DateTime(date('Y-m-d'));
        $last_trade_day = new DateTime($last_trade_date);
        $last_trade_day = $last_trade_day->diff($_0_days_date)->format('%d');

        $account_info_obj->last_trade_date = $last_trade_date;
        $account_info_obj->last_trade_day = $last_trade_day;

        // last credit date
        if ($data['last_credit']) {
            $account_info_obj->last_credit_day = Carbon::parse($data['last_credit'])->diffInDays(now());
        }

        // Profits
        $account_info_obj->total_profit = $profit->total_profit ?? 0;
        $account_info_obj->thirty_days_profit = $profit->thirty_days_profit ?? 0;
        $account_info_obj->seven_days_profit = $profit->seven_days_profit ?? 0;

        // Profitability ratios
        $account_info_obj->profitability_ratio = $this->calculateProfitabilityRatio(
            $current_equity,
            $data['total_deposits'],
            $data['total_withdraws']
        );
        $account_info_obj->thirty_profitability_ratio = $this->calculateProfitabilityRatio(
            $current_equity,
            $transaction?->thirty_days_deposits ?? 0,
            abs($transaction?->thirty_days_withdraws ?? 0)
        );
        $account_info_obj->seven_profitability_ratio = $this->calculateProfitabilityRatio(
            $current_equity,
            $transaction?->seven_days_deposits ?? 0,
            abs($transaction?->seven_days_withdraws ?? 0)
        );

        // Equity growth
        $thirtyDaysEquity = $data['thirty_days_equity'];
        $sevenDaysEquity = $data['seven_days_equity'];
        $account_info_obj->thirty_days_equity_growth = $thirtyDaysEquity != 0
            ? (($current_equity - $thirtyDaysEquity) / abs($thirtyDaysEquity)) * 100
            : 0;
        $account_info_obj->seven_days_equity_growth = $sevenDaysEquity != 0
            ? (($current_equity - $sevenDaysEquity) / abs($sevenDaysEquity)) * 100
            : 0;

        // Expert data
        $account_info_obj->total_profit_expert = $data['expert_obj']?->total_profit ?? 0;
        $account_info_obj->total_volume_expert = $data['expert_obj']?->total_volume ?? 0;

        // Highest trades
        $account_info_obj->highest_profit_value = $data['highest_profit']?->profit ?? null;
        $account_info_obj->highest_profit_symbol = $data['highest_profit']?->symbol ?? null;

        $account_info_obj->highest_losing_trade = $data['highest_loss']?->profit ?? null;
        $account_info_obj->highest_losing_symbol = $data['highest_loss']?->symbol ?? null;

        if ($account_info_obj->last_mt_access) {
            $lastAccess = Carbon::parse($account_info_obj->last_mt_access);
            $account_info_obj->last_mt_access = $lastAccess->toDateString();
            $account_info_obj->last_mt_access_in_days = round($lastAccess->diffInDays(now()));
        }
    }

    private function calculateProfitabilityRatio(float $equity, float $deposits, float $withdraws): float
    {
        if ($equity <= 0) {
            return 0;
        }
        $netDeposit = $deposits - $withdraws;

        return $netDeposit != 0 ? (($equity / $netDeposit) - 1) * 100 : 0;
    }

    public function accountTransactions(Request $request, $login_id, $export = 0)
    {
        $mt_account = MtAccount::query()->where('id', $login_id)
            ->with(['mtGroup.currency', 'mtGroup.tradingPlatform'])
            ->firstOrFail();

        $login = $mt_account->login;

        $account_type = $mt_account->mtGroup?->account_type;
        $platform = $mt_account->mtGroup?->tradingPlatform?->name;

        abort_if(!$account_type || !Application::isMyApplication($mt_account->application_id), 403);

        $metaTraderRelation = $mt_account->isReal() ? $mt_account->metaTraderRealAccount : $mt_account->metaTraderDemoAccount;

        $query = null;

        switch (strtoupper($platform)) {
            case 'MT4':
                $query = $metaTraderRelation?->mt4Trades()
                    ->select(['ticket', 'open_time as time', 'comment', 'profit'])
                    ->where('action', '6');

                break;
            case 'MT5':
                $query = $metaTraderRelation?->mt5Deals()
                    ->select(['deal', 'deal as ticket', 'time', 'comment', 'profit'])
                    ->where('action', '2');

                break;
        }

        if ($request->ajax()) {
            $sortableColumns = ['ticket', 'time', 'comment', 'profit'];

            return $this->dataTableJsonResponse($request, $query, $sortableColumns);
        }

        if ($export) {
            return $query?->latest('time')->get()->map(fn ($t) => (object) $t->toArray()) ?? collect();
        }

        return view('templates.crm.admin.mt_account_management.transactions', compact('platform', 'login', 'request', 'account_type', 'mt_account'));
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

    public function accountPositions(Request $request, $login_id, $export = 0)
    {
        $mt_account = MtAccount::query()->where('id', $login_id)
            ->with(['mtGroup.currency', 'mtGroup.tradingPlatform'])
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

        if ($platform == 'mt5') {
            $query = $metaTraderRelation?->mt5Positions()
                ->select(['position_id as ticket', 'symbol', 'action', 'volume', 'reason', 'open_price', 'time_created', 'profit']);
        } else {
            $conn = (new MT4Trade())->getConnectionName();
            $isPgsql = config("database.connections.{$conn}.driver") === 'pgsql';
            $reasonColumn = $isPgsql ? 'comment as reason' : 'reason';

            $query = $metaTraderRelation?->mt4OpenPosition()
                ->select(['ticket', 'symbol', 'action', 'volume', $reasonColumn, 'swaps', 'open_price', 'open_time as time_created', 'profit']);
        }

        if ($request->ajax()) {
            $sortableColumns = ['ticket', 'symbol', 'action', 'volume', 'reason', 'swaps', 'open_price', 'time_created', 'profit'];

            return $this->dataTableJsonResponse($request, $query, $sortableColumns, function ($position) use ($actions, $reasons) {
                return [
                    'ticket' => $position->ticket,
                    'symbol' => $position->symbol,
                    'action' => $actions[$position->action] ?? $position->action,
                    'volume' => $position->volume,
                    'reason' => $reasons[$position->reason] ?? $position->reason,
                    'swaps' => $position->swaps ?? '',
                    'open_price' => $position->open_price,
                    'time_created' => $position->time_created,
                    'profit' => $position->profit,
                ];
            });
        }

        if ($export) {
            return [
                'platform' => $platform,
                'data' => $query?->get()->map(fn ($p) => (object) $p->toArray()) ?? collect(),
            ];
        }

        return view('templates.crm.admin.mt_account_management.positions', compact('account_type', 'mt_account', 'request'));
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

    public function accountOrders(Request $request, $login_id, $export = 0)
    {
        $mt_account = MtAccount::query()->where('id', $login_id)
            ->with(['mtGroup.tradingPlatform'])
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

        $query = $metaTraderRelation?->mt5Orders();

        if ($request->ajax()) {
            $sortableColumns = ['order', 'symbol', 'reason', 'time_setup', 'type', 'volume_initial', 'order_price', 'current_price', 'state'];

            return $this->dataTableJsonResponse($request, $query, $sortableColumns, function ($order) use ($reasons, $types, $states) {
                return [
                    'order' => $order->order,
                    'symbol' => $order->symbol,
                    'reason' => $reasons[$order->reason] ?? $order->reason,
                    'time_setup' => $order->time_setup,
                    'type' => $types[$order->type] ?? '-',
                    'volume_initial' => $order->volume_initial ?: '-',
                    'order_price' => $order->order_price,
                    'current_price' => $order->current_price,
                    'state' => $states[$order->state] ?? '-',
                ];
            });
        }

        if ($export) {
            return $query;
        }

        return view('templates.crm.admin.mt_account_management.orders', compact('platform', 'login', 'account_type', 'mt_account', 'request'));
    }

    public function exportOrders(Request $request, $login_id)
    {
        $mt_account = MtAccount::query()
            ->where('id', $login_id)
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

    public function accountOrdersHistory(Request $request, $login_id, $export = 0)
    {
        $mt_account = MtAccount::query()->where('id', $login_id)
            ->with([
                'mtGroup.currency',
                'mtGroup.tradingPlatform',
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

        if ($request->ajax()) {
            $query = $metaTraderRelation?->mt5OrderHistory();
            $sortableColumns = ['order', 'symbol', 'reason', 'time_setup', 'type', 'volume_initial', 'order_price', 'current_price', 'state'];

            return $this->dataTableJsonResponse($request, $query, $sortableColumns, function ($item) use ($reasons, $types, $states) {
                return [
                    'order' => $item->order,
                    'symbol' => $item->symbol,
                    'reason' => $reasons[$item->reason] ?? '-',
                    'time_setup' => $item->time_setup,
                    'type' => $types[$item->type] ?? '-',
                    'volume_initial' => $item->volume_initial ?? '-',
                    'order_price' => $item->order_price,
                    'current_price' => $item->current_price,
                    'state' => $states[$item->state] ?? '',
                ];
            });
        }

        if ($export) {
            return $metaTraderRelation?->mt5OrderHistory();
        }

        $orders = [];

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

        $metaTraderRelation = $mt_account->isReal()
            ? $mt_account->metaTraderRealAccount
            : $mt_account->metaTraderDemoAccount;

        $positions = [];

        if ($platform == 'mt5') {
            $reasons = MetaTrader5Enum::REASON;
            $actions = MetaTrader5Enum::DEAL_ACTION;
            $entry_flags = MetaTrader5Enum::ENTRY_FLAGS;

            $query = $metaTraderRelation?->mt5Deals()
                ->when(!empty($from_date), function ($q) use ($from_date) {
                    $q->where('time', '>=', $from_date);
                })
                ->when(!empty($to_date), function ($q) use ($to_date) {
                    $q->where('time', '<', $to_date);
                })
                ->when($type_selected != '' && isset($actions[$type_selected]), function ($q) use ($type_selected) {
                    $q->where('action', $type_selected)->where('entry', '0');
                })
                ->when(!empty($symbol_selected), function ($q) use ($symbol_selected) {
                    $q->where('symbol', $symbol_selected);
                });

            if ($request->ajax()) {
                $mt5SortableColumns = [null, 'time', 'deal', 'position_id', 'symbol', 'action', 'entry', 'volume', 'price', 'price_sl', 'price_tp', 'reason', 'commission', 'storage', 'profit', 'comment', null];
                $fmt2 = static fn ($v) => number_format((float) $v, 2, '.', '');

                return $this->dataTableJsonResponse($request, $query, $mt5SortableColumns, function ($deal) use ($actions, $reasons, $entry_flags, $fmt2) {
                    return [
                        'time' => $deal->time,
                        'deal' => $deal->deal,
                        'position_id' => (string) ($deal->position_id ?? '0'),
                        'symbol' => $deal->symbol,
                        'action' => $actions[$deal->action] ?? $deal->action,
                        'raw_action' => $deal->action,
                        'entry' => $entry_flags[$deal->entry] ?? $deal->entry,
                        'volume' => $deal->volume,
                        'price' => $fmt2($deal->price ?? 0),
                        'price_sl' => $fmt2($deal->price_sl ?? 0),
                        'price_tp' => $fmt2($deal->price_tp ?? 0),
                        'reason' => $reasons[$deal->reason] ?? $deal->reason,
                        'commission' => $fmt2($deal->commission ?? 0),
                        'storage' => $deal->storage,
                        'profit' => $fmt2($deal->profit ?? 0),
                        'comment' => $deal->comment,
                        'is_transaction' => (($deal->position_id ?? '0') == '0'),
                    ];
                });
            }

            if ($export) {
                $history_data = $query?->get() ?? collect();

                $history = [
                    'transaction' => [],
                    'trades' => [],
                ];

                $fmt2 = static fn ($v) => number_format((float) $v, 2, '.', '');
                $entryLabel = static fn ($entry) => $entry_flags[$entry] ?? $entry;

                foreach ($history_data as $deal) {
                    $dealId = (string) ($deal['deal'] ?? '');
                    if ($dealId === '') {
                        continue;
                    }

                    $positionId = (string) ($deal['position_id'] ?? '0');
                    $isTransaction = ($positionId === '0');

                    $item = [
                        'deal' => $deal['deal'] ?? null,
                        'time' => $deal['time'] ?? null,
                        'position_id' => $positionId,
                        'action' => $deal['action'] ?? null,
                        'price_sl' => $fmt2($deal['price_sl'] ?? 0),
                        'price_tp' => $fmt2($deal['price_tp'] ?? 0),
                        'entry' => $entryLabel($deal['entry'] ?? null),
                        'profit' => $fmt2($deal['profit'] ?? 0),
                        'comment' => $deal['comment'] ?? null,
                    ];

                    if ($isTransaction) {
                        $item['deal_type'] = 'transaction';
                        $history['transaction'][$dealId] = $item;

                        continue;
                    }

                    $item['deal_type'] = 'trades';
                    $item['volume'] = $deal['volume'] ?? null;
                    $item['symbol'] = $deal['symbol'] ?? null;
                    $item['price'] = $fmt2($deal['price'] ?? 0);
                    $item['reason'] = $deal['reason'] ?? null;
                    $item['storage'] = $deal['storage'] ?? null;
                    $item['commission'] = $fmt2($deal['commission'] ?? 0);

                    $history['trades'][$dealId] = $item;
                    $positions[$positionId][$dealId] = $item;
                }

                return [
                    'data' => collect($history),
                    'platform' => $platform,
                ];
            }

            $history = ['transaction' => [], 'trades' => []];
        } else {
            $reasons = MetaTrader4Enum::REASON;
            $actions = MetaTrader4Enum::DEAL_ACTION;

            $conn = (new MT4Trade())->getConnectionName();
            $isPgsql = config("database.connections.{$conn}.driver") === 'pgsql';
            $reasonRawColumn = $isPgsql ? 'comment' : 'reason';

            $query = $metaTraderRelation?->mt4Trades()
                ->when(!empty($from_date), function ($q) use ($from_date) {
                    $q->where('open_time', '>=', $from_date);
                })
                ->when(!empty($to_date), function ($q) use ($to_date) {
                    $q->where('open_time', '<', $to_date);
                })->when($type_selected != '' && isset($actions[$type_selected]), function ($q) use ($type_selected) {
                    $q->where('action', $type_selected);
                })->when(!empty($symbol_selected), function ($q) use ($symbol_selected) {
                    $q->where('symbol', $symbol_selected);
                });

            if ($request->ajax()) {
                $mt4SortableColumns = ['ticket', 'open_time', 'action', 'symbol', 'volume', 'open_price', 'sl_price', 'tp_price', 'close_time', 'close_price', $reasonRawColumn, 'commission', 'swaps', 'profit', 'comment'];

                return $this->dataTableJsonResponse($request, $query, $mt4SortableColumns, function ($trade) use ($actions, $reasons, $reasonRawColumn) {
                    $reasonValue = $trade->{$reasonRawColumn};

                    return [
                        'ticket' => $trade->ticket,
                        'open_time' => $trade->open_time,
                        'action' => $actions[$trade->action] ?? $trade->action,
                        'raw_action' => $trade->action,
                        'symbol' => $trade->symbol,
                        'volume' => $trade->volume,
                        'open_price' => $trade->open_price,
                        'sl_price' => $trade->sl_price,
                        'tp_price' => $trade->tp_price,
                        'close_time' => $trade->close_time,
                        'close_price' => $trade->close_price,
                        'reason' => $reasons[$reasonValue] ?? $reasonValue,
                        'commission' => $trade->commission,
                        'swaps' => $trade->swaps,
                        'profit' => $trade->profit,
                        'comment' => $trade->comment,
                    ];
                });
            }

            if ($export) {
                return [
                    'data' => collect($query?->get() ?? []),
                    'platform' => $platform,
                ];
            }

            $history = collect();
        }

        return view('templates.crm.admin.mt_account_management.' . $platform . '_trades', compact(
            'platform',
            'login',
            'account_type',
            'mt_account',
            'history',
            'positions',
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
        } catch (Throwable $e) {
        }

        return back()->with('info', trans('content.request_was_sent_for_review'));
    }

    public function accountHistoryPositionDeals(Request $request, $login_id, $position_id): JsonResponse
    {
        $mt_account = MtAccount::query()->where('id', $login_id)
            ->with(['mtGroup.tradingPlatform'])
            ->firstOrFail();

        abort_if(!Application::isMyApplication($mt_account->application_id), 403);

        $platform = $mt_account->mtGroup->tradingPlatform->name;
        abort_if($platform != 'mt5', 404);

        $metaTraderRelation = $mt_account->isReal()
            ? $mt_account->metaTraderRealAccount
            : $mt_account->metaTraderDemoAccount;

        $actions = MetaTrader5Enum::DEAL_ACTION;
        $entry_flags = MetaTrader5Enum::ENTRY_FLAGS;
        $fmt2 = static fn ($v) => number_format((float) $v, 2, '.', '');

        $deals = $metaTraderRelation?->mt5Deals()
            ->where('position_id', $position_id)
            ->get()
            ->map(function ($deal) use ($actions, $entry_flags, $fmt2) {
                return [
                    'deal' => $deal->deal,
                    'time' => $deal->time,
                    'action' => $actions[$deal->action] ?? $deal->action,
                    'volume' => $deal->volume,
                    'commission' => $fmt2($deal->commission ?? 0),
                    'entry' => $entry_flags[$deal->entry] ?? $deal->entry,
                    'profit' => $fmt2($deal->profit ?? 0),
                    'comment' => $deal->comment,
                ];
            }) ?? collect();

        return response()->json(['data' => $deals]);
    }

    private function dataTableJsonResponse(Request $request, $query, array $sortableColumns, ?callable $transform = null): JsonResponse
    {
        if (!$query) {
            return response()->json([
                'draw' => (int) $request->input('draw'),
                'recordsTotal' => 0,
                'recordsFiltered' => 0,
                'data' => [],
            ]);
        }

        $totalRecords = (clone $query)->count();

        $orderColumnIdx = (int) $request->input('order.0.column', 0);
        $orderDir = $request->input('order.0.dir', 'desc');
        $orderColumn = $sortableColumns[$orderColumnIdx] ?? null;

        if ($orderColumn) {
            $query->orderBy($orderColumn, $orderDir);
        }

        $start = (int) $request->input('start', 0);
        $length = min((int) $request->input('length', 50), 100);
        $data = $query->offset($start)->limit($length)->get();

        if ($transform) {
            $data = $data->map($transform);
        }

        return response()->json([
            'draw' => (int) $request->input('draw'),
            'recordsTotal' => $totalRecords,
            'recordsFiltered' => $totalRecords,
            'data' => $data,
        ]);
    }
}
