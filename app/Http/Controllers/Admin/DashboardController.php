<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\AppParentRelation;
use App\Models\AppRelation;
use App\Models\AppType;
use App\Models\Complaint;
use App\Models\MtAccount;
use App\Models\MTSync\Real\MT4Trade;
use App\Models\MTSync\Real\MT5Deal;
use App\Models\MTSync\Real\MTRealAccount;
use App\Models\Order;
use App\Models\PromotionSlider;
use App\Models\Role;
use App\Models\TemporaryAssignedLead;
use App\Models\Ticket;
use App\Models\TradingPlatform;
use App\Models\Transaction;
use App\Models\TransactionType;
use App\Models\User;
use App\Models\UserPhone;
use App\Models\WhitelabelTransaction;
use App\Models\WhitelabelUser;
use Carbon\Carbon;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function dashboard()
    {
        $limit = 7;
        $user = $this->user;
        $application = $this->user->application;
        $user_role = $user->role->name;

        $view_data['user'] = $user;
        $view_data['application'] = $application;
        $view_data['app_strength'] = Application::getApplicationStrength($user);

        switch ($user_role) {
            case 'client':
            case 'whitelabel':
                $view_data['latest_orders'] = $application->orders()
                    ->whereHas('orderType', function ($o) {
                        $o->whereNotIn('key', Order::$hidden_orders);
                    })
                    ->withAggregate('orderType', 'name')
                    ->withAggregate('orderType', 'cancelable')
                    ->latest('id')->take(5)->get();

                $view_data['latest_transactions'] = $application
                    ->transaction()
                    ->whereDoesntHave('hidden')
                    ->withAggregate('transactionType', 'name')
                    ->withAggregate('transactionType', 'cancelable')
                    ->latest('id')->take(5)->get();

                $view_data['promotions_sliders'] = PromotionSlider::getTranslatedContent(PromotionSlider::getData(new PromotionSlider(), [
                    'where_json_contains' => ['countries' => ['all', $user->country_id], 'app_types' => [$application->app_type_id]],
                    'with_relations' => ['translations'],
                ]), session('locale'));

                // Remove slider if user has pending or approved order of the chosen type.
                $view_data['promotions_sliders'] = $view_data['promotions_sliders']->filter(function ($promotion_slider) use ($application) {
                    return !Order::query()->where('application_id', $application->id)
                        ->where('order_type_id', $promotion_slider->order_type_id)
                        ->whereIn('status', ['0', '1'])->exists();
                });

                $view_data['live_accounts'] = $application->mtAccount()
                    ->activeAccount()
                    ->whereHas('mtGroup', function ($g) {
                        $g->isRealAccount()->where('account_type', '!=', 'wallet');
                    })->with([
                        'mtGroup.tradingPlatform',
                        'mtGroup.currency',
                    ])->latest('id')->take(5)->get();

                $view_data['live_accounts_ids'] = $view_data['live_accounts']->pluck('id')->toArray();

                $view_data['demo_accounts'] = $application->mtAccount()
                    ->activeAccount()
                    ->whereHas('mtGroup', function ($g) {
                        $g->where('account_type', 'demo');
                    })->with([
                        'mtGroup.tradingPlatform',
                        'mtGroup.currency',
                    ])->latest('id')->take(5)->get();

                // check if account manager in vacation
                $account_manager = $user->getAccountManager();
                if ($account_manager) {
                    $temporary_account_manager = TemporaryAssignedLead::query()->where('from_id', $account_manager->application_id)
                        ->with(['delegatedApp.mainUser'])
                        ->activeVacation()
                        ->first();
                    if ($temporary_account_manager) {
                        $account_manager = $temporary_account_manager->delegatedApp->mainUser;
                    }
                }
                $view_data['account_manager'] = $account_manager;

                # get the phone matches the user's entity
                $view_data['account_manager_phone'] = UserPhone::query()
                    ->where('user_id', $account_manager?->id)
                    ->where('regulation_entity_id', $application?->affiliateWebsite?->regulation_entity_id)
                    ->pluck('phone')
                    ->first();

                # if not phone matches the user's entity , get the default one
                if (!$view_data['account_manager_phone']) {
                    $view_data['account_manager_phone'] = UserPhone::query()
                        ->where('user_id', $account_manager?->id)
                        ->where('default', 1)
                        ->pluck('phone')
                        ->first();
                }

                if (!$view_data['account_manager_phone']) {
                    $view_data['account_manager_phone'] = $account_manager?->phone ?? null;
                }

                return view('templates.crm.members.client-dashboard', $view_data);

                break;
            case 'agent':
            case 'agent-corporate':
            case 'referral':
            case 'affiliate':
            case 'hybrid':
                if (in_array($user->role->display_name, Role::$agent_cash_role_names)) {
                    if ($action = $this->actionBasedOnRole($user->role->display_name)) {
                        return $action;
                    }
                }

                $account_manager = $user->getAccountManager();
                $view_data['account_manager'] = $account_manager;

                $view_data['latest_orders'] = $application->orders()->with(['orderType'])->latest('id')->take($limit)->get();

                $view_data['live_accounts'] = $application->mtAccount()
                    ->activeAccount()
                    ->whereHas('mtGroup', function ($g) {
                        $g->isRealAccount()->where('account_type', '!=', 'wallet');
                    })->with([
                        'mtGroup.tradingPlatform',
                        'mtGroup.currency',
                    ])->latest('id')->take($limit)->get();

                if ($user->can('approved-account')) {
                    // get my app relations
                    $my_child_relation_ids = AppParentRelation::query()->where('parent_app_id', $this->user->application_id)->pluck('child_app_ids')->first();
                    $my_child_relation_ids = json_decode($my_child_relation_ids, true);

                    $view_data['mt_accounts'] = MtAccount::query()->activeAccount()
                        ->whereHas('application', function ($application) use ($my_child_relation_ids) {
                            $application->whereIn('id', (array) $my_child_relation_ids);
                        })->pluck('id')->toArray();

                    $view_data['app_registered_count'] = Application::query()->whereIntegerInRaw('id', (array) $my_child_relation_ids)->count();

                    $view_data['mt_registered_count'] = MtAccount::query()->whereIntegerInRaw('application_id', (array) $my_child_relation_ids)->realAccounts()->count();

                    $view_data['deposits_count'] = Transaction::query()->whereIntegerInRaw('application_id', (array) $my_child_relation_ids)
                        ->whereHas('transactionType', function ($t) {
                            $t->key('deposit');
                        })
                        ->status(Transaction::STATUS_APPROVED)
                        ->count();

                    $view_data['withdrawals_count'] = Transaction::query()->whereIntegerInRaw('application_id', (array) $my_child_relation_ids)
                        ->whereHas('transactionType', function ($t) {
                            $t->key('withdrawal');
                        })
                        ->status(Transaction::STATUS_APPROVED)
                        ->count();

                    // Get total deposits for IB child
                    $view_data['total_deposits'] = Transaction::query()
                        ->whereIntegerInRaw('application_id', (array) $my_child_relation_ids)
                        ->select([DB::raw('SUM(rec_amount) as total_amount'), 'code'])
                        ->join('currencies', 'currencies.id', '=', 'transactions.rec_currency')
                        ->status(Transaction::STATUS_APPROVED)
                        ->whereHas('transactionType', function ($t) {
                            $t->key('deposit');
                        })
                        ->groupBy('rec_currency', 'code')
                        ->pluck('total_amount', 'code')
                        ->toArray();

                    // Get total withdrawals for IB child
                    $view_data['total_withdrawals'] = Transaction::query()
                        ->whereIntegerInRaw('application_id', (array) $my_child_relation_ids)
                        ->select([DB::raw('SUM(req_amount) as total_amount'), 'code'])
                        ->join('currencies', 'currencies.id', '=', 'transactions.rec_currency')
                        ->status(Transaction::STATUS_APPROVED)
                        ->whereHas('transactionType', function ($t) {
                            $t->key('withdrawal');
                        })
                        ->groupBy('rec_currency', 'code')
                        ->pluck('total_amount', 'code')
                        ->toArray();

                    $refund_amount = Transaction::query()
                        ->whereIntegerInRaw('application_id', (array) $my_child_relation_ids)
                        ->select([DB::raw('SUM(req_amount) as total_amount'), 'code'])
                        ->join('currencies', 'currencies.id', '=', 'transactions.rec_currency')
                        ->status(Transaction::STATUS_APPROVED)
                        ->whereHas('transactionType', function ($t) {
                            $t->key('re_fund');
                        })
                        ->groupBy('rec_currency', 'code')
                        ->pluck('total_amount', 'code')
                        ->toArray();

                    // Get net deposits for IB child
                    $view_data['net_deposits'] = [];
                    foreach ($view_data['total_deposits'] as $currency => $value) {
                        $view_data['net_deposits'][$currency] =
                            isset($view_data['total_withdrawals'][$currency]) ?
                            ($view_data['total_deposits'][$currency] + ($refund_amount[$currency] ?? 0)) - $view_data['total_withdrawals'][$currency] :
                            $view_data['total_deposits'][$currency];
                    }

                    foreach ($view_data['total_withdrawals'] as $currency => $value) {
                        if (!isset($view_data['total_deposits'][$currency])) {
                            $view_data['net_deposits'][$currency] = ($refund_amount[$currency] ?? 0) - $view_data['total_withdrawals'][$currency];
                        }
                    }

                    // Get total deposits for IB child for the current month
                    $view_data['total_deposits_mtd'] = Transaction::query()
                        ->whereIntegerInRaw('application_id', (array) $my_child_relation_ids)
                        ->select([DB::raw('SUM(rec_amount) as total_amount'), 'code'])
                        ->join('currencies', 'currencies.id', '=', 'transactions.rec_currency')
                        ->status(Transaction::STATUS_APPROVED)
                        ->whereHas('transactionType', function ($t) {
                            $t->key('deposit');
                        })
                        ->whereMonth('transactions.created_at', now()->month)
                        ->whereYear('transactions.created_at', now()->year)
                        ->groupBy('rec_currency', 'code')
                        ->pluck('total_amount', 'code')
                        ->toArray();

                    // Get total withdrawals for IB child for the current month
                    $view_data['total_withdrawals_mtd'] = Transaction::query()
                        ->whereIntegerInRaw('application_id', (array) $my_child_relation_ids)
                        ->select([DB::raw('SUM(req_amount) as total_amount'), 'code'])
                        ->join('currencies', 'currencies.id', '=', 'transactions.rec_currency')
                        ->status(Transaction::STATUS_APPROVED)
                        ->whereHas('transactionType', function ($t) {
                            $t->key('withdrawal');
                        })
                        ->whereMonth('transactions.created_at', now()->month)
                        ->whereYear('transactions.created_at', now()->year)
                        ->groupBy('rec_currency', 'code')
                        ->pluck('total_amount', 'code')
                        ->toArray();

                    // Get net deposits for IB child
                    $view_data['net_deposits_mtd'] = [];

                    $refund_amount = Transaction::query()
                        ->whereIntegerInRaw('application_id', (array) $my_child_relation_ids)
                        ->select([DB::raw('SUM(req_amount) as total_amount'), 'code'])
                        ->join('currencies', 'currencies.id', '=', 'transactions.rec_currency')
                        ->status(Transaction::STATUS_APPROVED)
                        ->whereHas('transactionType', function ($t) {
                            $t->key('re_fund');
                        })
                        ->whereMonth('transactions.created_at', now()->month)
                        ->whereYear('transactions.created_at', now()->year)
                        ->groupBy('rec_currency', 'code')
                        ->pluck('total_amount', 'code')
                        ->toArray();

                    foreach ($view_data['total_deposits_mtd'] as $currency => $value) {
                        $view_data['net_deposits_mtd'][$currency] =
                            isset($view_data['total_withdrawals_mtd'][$currency]) ?
                            ($view_data['total_deposits_mtd'][$currency] + ($refund_amount[$currency] ?? 0)) - $view_data['total_withdrawals_mtd'][$currency] :
                            $view_data['total_deposits_mtd'][$currency];
                    }

                    foreach ($view_data['total_withdrawals_mtd'] as $currency => $value) {
                        if (!isset($view_data['total_deposits_mtd'][$currency])) {
                            $view_data['net_deposits_mtd'][$currency] = ($refund_amount[$currency] ?? 0) - $view_data['total_withdrawals_mtd'][$currency];
                        }
                    }
                }

                return view('templates.crm.members.agent-dashboard', $view_data);

                break;
            default:
                if ($action = $this->actionBasedOnRole($user_role)) {
                    return $action;
                }

                $chart_count = 0;

                if ($user->can('view-manage_application')) {
                    if (auth()->user()->role->hasSettingsValue('has_assigned_childrens')) {
                        $view_data['assigned_apps'] = Application::query()
                        ->whereHas('appRelation', function ($a) use ($user) {
                            $a->where('follower_app_id', $user->application_id)
                                ->orWhere('closer_app_id', $user->application_id)
                                ->orWhere('parent_app_id', $user->application_id);
                        })
                        ->with([
                            'mainUser.country:id,name',
                            'appType:id,display_name',
                        ])
                        ->latest('id')
                        ->take($limit)
                        ->get();
                    } else {
                        $view_data['last_users_arr'] = Application::query()->userApplications()
                        ->with([
                            'mainUser.country:id,name',
                            'appType:id,display_name',
                            'affiliateWebsite:id,name',
                        ])
                        ->latest('id')
                        ->limit($limit)
                        ->get();
                    }

                    $chart_count++;
                }

                if ($this->user->can('view-manage_ticket')) {
                    $view_data['latest_tickets'] = Ticket::query()->whereHas('user.application', function ($q) {
                        $q->userApplications();
                    })
                    ->with([
                        'user:id,application_id,first_name,last_name',
                        'subject:id,subject'
                    ])
                    ->latest('id')
                    ->limit($limit)
                    ->get();
                }

                if ($this->user->can('view-manage_complaint')) {
                    $view_data['latest_complaints'] = Complaint::query()->whereHas('user.application', function ($q) {
                        $q->userApplications();
                    })
                    ->with([
                        'user:id,application_id,first_name,last_name',
                        'subject:id,subject'
                    ])
                    ->latest('id')
                    ->limit($limit)
                    ->get();
                }

                if ($this->user->can('view-manage_transaction')) {
                    $view_data['transactions'] = Transaction::query()
                        ->whereHas('application', function ($a) {
                            $a->userApplications();
                        })
                        ->when(!in_array($user->role->name, Transaction::$following_roles), function ($q) use ($user) {
                            $q->whereHas('role', function ($q) use ($user) {
                                if (in_array($user->role->name, Transaction::$cross_entities_roles)) {
                                    $q->whereIn('name', Role::$mutual_jr_roles)->orWhere('name', $user->role->name);
                                } else {
                                    $q->where('name', $user->role->name);
                                }
                            });
                        })
                        ->with([
                            'user:id,first_name,last_name',
                            'reqCurrency:id,code',
                            'recCurrency:id,code',
                            'transactionType:id,name',
                        ])
                        ->latest('id')
                        ->limit($limit)
                        ->get();
                }

                if ($this->user->can('view-manage_order') || $this->user->can('view-order')) {
                    $view_data['orders'] = Order::query()
                    ->whereHas('application', function ($a) {
                        $a->userApplications();
                    })  ->when(
                        !in_array($user->role->name, Order::$following_roles),
                        function ($q) use ($user) {
                            $q->whereHas('role', function ($r) use ($user) {
                                $r->where('name', $user->role->name);
                            });
                        }
                    )
                    ->with([
                        'user:id,first_name,last_name',
                        'orderType:id,name',
                    ])
                        ->latest('id')
                        ->limit($limit)
                        ->get();
                }

                if ($this->user->can('access-whitelabel-account')) {
                    $whitelabel = WhitelabelUser::query()
                        ->where('user_id', $this->user?->id)
                        ->first()?->whitelabel;

                    $transactions = WhitelabelTransaction::query()
                        ->withAggregate('type', 'name')
                        ->withAggregate('tradingPlatform', 'name')
                        ->whereNotIn('status', [
                            WhitelabelTransaction::APPROVED_STATUS,
                            WhitelabelTransaction::REJECTED_STATUS,
                            WhitelabelTransaction::CANCELED_STATUS,
                        ])->whereBelongsTo($whitelabel)
                        ->latest('id')
                        ->limit($limit)->get();

                    $view_data['transactions'] = $transactions;
                }

                if ($user->canany(['view-manage_mt_account', 'view-mt_account'])) {
                    $chart_count++;
                }

                if ($this->user->can('view-user_login_log')) {
                    $chart_count++;
                }

                $view_data['chart_count'] = $chart_count;

                if ($this->user->can('view-vacation-requests')) {
                    $view_data['vacation_requests'] = Order::query()->with('user')->where('role_id', $this->user?->role?->id)
                        ->whereHas('orderType', function ($o) {
                            $o->where('key', 'vacation_request');
                        })
                        ->status('0')
                        ->latest('id')
                        ->get();
                }

                if ($user->can('view-expired_account_report')) {
                    $view_data['expired_accounts'] = User::query()->whereHas('userExtra', function ($u) {
                        $u->where('expiry_date', '<=', now()->addDays(7));
                    })->whereHas('application', function ($a) {
                        $a->userApplications();
                    })
                    ->with(['userExtra', 'application.appType'])
                    ->latest('id')
                    ->limit($limit)
                    ->get();
                }

                if ($user->can('lead-dashboard-widget-leads_report')) {
                    // get child
                    $child = AppParentRelation::query()->where('parent_app_id', $this->user->application_id)->pluck('child_app_ids')->first();
                    $child_ids = json_decode($child, true);

                    if (!$child) {
                        $view_data['total_volumes'] = $view_data['total_deposits'] = $view_data['active_retail_accounts'] =
                            $view_data['total_withdrawals'] = $view_data['number_of_first_deposits'] = $view_data['active_ibs'] =
                            $view_data['num_of_deposits'] = $view_data['total_accounts'] = $view_data['num_of_withdrawals'] = 0;

                        return view('templates.crm.admin.dashboard.index', $view_data);
                    }

                    $deposit = TransactionType::query()->whereIn('key', ['deposit', 'deposit_correction'])->pluck('id')->toArray();
                    $withdraw = TransactionType::query()->whereIn('key', ['withdrawal', 'withdrawal_correction'])->pluck('id')->toArray();

                    $deposits = implode(',', (array) $deposit);
                    $withdraws = implode(',', (array) $withdraw);

                    // transaction summary
                    $view_data['widget_data'] = Transaction::select(
                        DB::raw("SUM(CASE WHEN transaction_type_id in ($deposits) THEN usd_amount ELSE 0 END) AS total_deposits"),
                        DB::raw("SUM(CASE WHEN transaction_type_id in ($withdraws) THEN usd_amount ELSE 0 END) AS total_withdrawals"),
                        DB::raw("COUNT(DISTINCT(CASE WHEN transaction_type_id in ($deposits) THEN application_id END)) as number_of_first_deposits"),
                        DB::raw("SUM(CASE WHEN transaction_type_id in ($deposits) THEN 1 ELSE 0 END) AS num_of_deposits"),
                        DB::raw("SUM(CASE WHEN transaction_type_id in ($withdraws) THEN 1 ELSE 0 END) AS num_of_withdrawals"),
                    )->where('status', Transaction::STATUS_APPROVED)
                        ->whereIntegerInRaw('application_id', $child_ids ?? [])
                        ->first();

                    // number of agents
                    $ibs = DB::table('applications')
                        ->select('applications.id')
                        ->whereIntegerInRaw('applications.id', $child_ids ?? [])
                        ->join('app_types', function ($t) {
                            $t->on('applications.app_type_id', '=', 'app_types.id')
                                ->whereIn('app_types.name', AppType::$partnerAppTypes);
                        })->pluck('applications.id')
                        ->toArray();

                    // get ib child
                    $ib_child = DB::table('app_parent_relations')->whereIntegerInRaw('parent_app_id', $ibs)->pluck('child_app_ids')->toArray();

                    $all_child = [];
                    foreach ($ib_child as $item) {
                        $all_child = $all_child + json_decode($item, true);
                    }

                    $mt_real_accounts = MTRealAccount::query()
                        ->whereHas('mt5Deals', function ($d) {
                            $d->whereNot('symbol', '')->where('time', '>=', now()->subDays(90));
                        })->orWhereHas('mt4Trades', function ($t) {
                            $t->whereNot('symbol', '')->where('open_time', '>=', now()->subDays(90));
                        })
                        ->pluck('mt_account_id')
                        ->toArray();

                    // clients deposited in last 90 days
                    $active_clients_under_ib = Application::query()->whereIntegerInRaw('id', $child_ids ?? [])
                        ->where(function ($query) use ($deposits, $mt_real_accounts) {
                            $query->whereHas('transaction', function ($t) use ($deposits) {
                                $t->whereDate('created_at', '>=', now()->subDays(90))
                                    ->where('transaction_type_id', $deposits)
                                    ->where('status', Transaction::STATUS_APPROVED);
                            })->orWhereHas('mtAccount', function ($u) use ($mt_real_accounts) {
                                $u->whereIntegerInRaw('id', $mt_real_accounts ?? []);
                            });
                        })
                        ->pluck('id')->toArray();

                    // number of active ibs
                    $view_data['active_ibs'] = AppRelation::select(DB::raw('COUNT(DISTINCT(parent_app_id)) as active_ibs'))
                        ->whereHas('parentApplication.mainUser.role', function ($role) {
                            $role->whereIn('name', Role::$agent_roles);
                        })
                        ->whereIntegerInRaw('child_app_id', $active_clients_under_ib)
                        ->whereNotNull('parent_app_id')
                        ->first()->active_ibs ?? 0;

                    $view_data['total_accounts'] = $child_ids ? count($child_ids) : 0;

                    $view_data['active_retail_accounts'] = Application::query()->whereIntegerInRaw('id', $child_ids ?? [])
                        ->whereHas('appType', function ($t) {
                            $t->where('name', AppType::INDIVIDUAL);
                        })->where(function ($query) use ($deposit, $mt_real_accounts) {
                            $query->whereHas('transaction', function ($t) use ($deposit) {
                                $t->where('status', Transaction::STATUS_APPROVED)
                                    ->whereIn('transaction_type_id', $deposit)
                                    ->whereDate('created_at', '>=', now()->subDays(90));
                            })->orWhereHas('mtAccount', function ($m) use ($mt_real_accounts) {
                                $m->whereIntegerInRaw('id', $mt_real_accounts ?? []);
                            });
                        })->count();

                    // get related mt accounts and group them based on tradingPlatform
                    $mt_accounts = MtAccount::query()
                        ->activeAccount()
                        ->with('mtGroup.tradingPlatform')
                        ->whereHas('mtGroup')
                        ->whereIntegerInRaw('application_id', $child_ids ?? [])
                        ->get()
                        ->mapToGroups(function ($item) {
                            return [$item->mtGroup->tradingPlatform->id => $item->login];
                        });

                    $mt4_total_volumes = !$mt_accounts->isEmpty() && $mt_accounts->has(TradingPlatform::PLATFORM_MT4)
                        ? MT4Trade::getTotalVolumes($mt_accounts[TradingPlatform::PLATFORM_MT4])
                        : 0;

                    $mt5_total_volumes = !$mt_accounts->isEmpty() && $mt_accounts->has(TradingPlatform::PLATFORM_MT5)
                        ? MT5Deal::getTotalVolumes($mt_accounts[TradingPlatform::PLATFORM_MT5])
                        : 0;

                    $view_data['total_volumes'] = $mt4_total_volumes + $mt5_total_volumes;
                    $view_data['total_deposits'] = $view_data['widget_data']->total_deposits;
                    $view_data['total_withdrawals'] = $view_data['widget_data']->total_withdrawals;
                    $view_data['number_of_first_deposits'] = $view_data['widget_data']->number_of_first_deposits;
                    $view_data['num_of_deposits'] = $view_data['widget_data']->num_of_deposits ?? 0;
                    $view_data['num_of_withdrawals'] = $view_data['widget_data']->num_of_withdrawals ?? 0;
                }

                return view('templates.crm.admin.dashboard.index', $view_data);

                break;
        }
    }

    public function getMapData()
    {
        $map_data = Application::applicationMapData();

        return response()->json($map_data);
    }

    public function loginLog()
    {
        $user = $this->user;
        if ($user->application_id) {
            $login_log = $user->application->userLoginLog()->with(['user'])->latest('id')->paginate();
        } else {
            $login_log = $user->userLoginLog()->latest('id')->with(['user'])->paginate();
        }

        return view('templates.crm.members.login-log', compact('login_log', 'user'));
    }

    public function minForGuarantee()
    {
        return view('templates.crm.members.min-for-guarantee');
    }

    public function acquisitionKpi()
    {
        $date = request()->month ?? date('Y-m');
        $carbonDate = Carbon::parse($date);
        $month = $carbonDate->format('m');
        $year = $carbonDate->format('Y');

        $acquisitions = Application::departmentMembersList(['persian-acquisition']);

        $registered_app = Application::registrationsPerAcquisition(array_keys($acquisitions), $date);

        foreach (array_keys($acquisitions) as $acquisition) {
            $all_child = AppParentRelation::query()
                ->whereIntegerInRaw('parent_app_id', [$acquisition])
                ->get()
                ->groupBy('parent_app_id')
                ->map(function ($item) {
                    return $item->pluck('child_app_ids')->first();
                });

            $child = $all_child[$acquisition] ?? null;
            $child = json_decode((string) $child, true) ?? [];

            $direct_apps = Application::query()
                ->whereHas('user', function ($q) {
                    $q->whereHas('role', function ($q) {
                        $q->whereIn('name', Role::$client_roles);
                    });
                })
                ->whereIntegerInRaw('id', $child)
                ->active()
                ->pluck('id');

            $first_time_deposits[$acquisitions[$acquisition]['full_name']] = Transaction::firstDepositsCount($direct_apps, $year, $month);
            $first_time_deposits_amount[$acquisitions[$acquisition]['full_name']] = Transaction::getFirstDeposits($direct_apps, $year, $month);
            $deposits = $first_time_deposits[$acquisitions[$acquisition]['full_name']] ?? 0;
            $registrations = $registered_app[$acquisitions[$acquisition]['full_name']] ?? 0;
            $conversion_rate[$acquisitions[$acquisition]['full_name']] = $registrations ? ($deposits / $registrations) * 100 : 0;
        }

        $data = [];
        foreach ($acquisitions as $acquisition) {
            $data[$acquisition['id']]['name'] = $acquisition['full_name'];
            $data[$acquisition['id']]['registered_app'] = $registered_app[$acquisition['full_name']] ?? 0;
            $data[$acquisition['id']]['first_time_deposits'] = $first_time_deposits[$acquisition['full_name']] ?? 0;
            $data[$acquisition['id']]['first_time_deposits_amount'] = $first_time_deposits_amount[$acquisition['full_name']] ?? 0;
            $data[$acquisition['id']]['conversion_rate'] = $conversion_rate[$acquisition['full_name']] ?? 0;
        }

        return [
            'view' => view('templates.crm.admin.dashboard.partials.kpis.acquisition-kpi-index', compact('data'))->render(),
        ];
    }

    public function retentionKpi()
    {
        $date = request()->month ?? date('Y-m');

        $retentions = Application::departmentMembersList(['persian-retention']);
        $total_deposits = Transaction::retentionTransaction(array_keys($retentions), ['deposit', 'deposit_correction'], $date);
        $total_withdrawals = Transaction::retentionTransaction(array_keys($retentions), ['withdrawal', 'withdrawal_correction'], $date);
        $total_refunds = Transaction::retentionTransaction(array_keys($retentions), ['re_fund'], $date);

        $net_deposits = [];
        foreach ($retentions as $retention) {
            $deposits = $total_deposits[$retention['full_name']] ?? 0;
            $withdrawals = $total_withdrawals[$retention['full_name']] ?? 0;
            $refunds = $total_refunds[$retention['full_name']] ?? 0;
            $net_deposits[$retention['full_name']] = ($deposits + $refunds) - $withdrawals;
        }

        $active_clients = $inactive_clients = [];

        $date = Carbon::parse($date);

        $month = $date->month;
        $year = $date->year;

        $date_sub_three_months = $date->copy()->subMonths(3);

        $year_sub_three_months = $date_sub_three_months->year;
        $month_sub_three_months = $date_sub_three_months->month;

        $retentionIds = array_keys($retentions);

        $child_app_ids = AppParentRelation::query()
            ->whereIntegerInRaw('parent_app_id', $retentionIds)
            ->get()->groupBy('parent_app_id')
            ->map(function ($item) {
                return json_decode($item->pluck('child_app_ids')->first(), true) ?? [];
            });

        $all_direct_apps = Application::query()
            ->whereHas('user', function ($q) {
                $q->whereHas('role', function ($q) {
                    $q->whereIn('name', Role::$client_roles);
                });
            })
            ->whereIntegerInRaw('id', $child_app_ids->flatten(1))
            ->active()
            ->get();

        $all_apps_having_deposits = Application::query()
            ->whereIntegerInRaw('id', $all_direct_apps->pluck('id')->toArray())
            ->where(function ($query) use ($month_sub_three_months, $year_sub_three_months, $month, $year) {
                return $query->whereHas('approvedDeposits', function ($deposits) use ($month_sub_three_months, $year_sub_three_months, $month, $year) {
                    $deposits
                        ->whereYear('created_at', '>=', $year_sub_three_months)
                        ->whereMonth('created_at', '>=', $month_sub_three_months)
                        ->whereYear('created_at', '<=', $year)
                        ->whereMonth('created_at', '<=', $month);
                })->orWhere(function ($q) use ($year_sub_three_months, $month_sub_three_months, $year, $month) {
                    $q->lastTradeBetween($year_sub_three_months, $month_sub_three_months, $year, $month);
                });
            })
            ->toBase()
            ->get();

        foreach ($retentionIds as $retention) {
            $child = $child_app_ids[$retention] ?? [];

            $direct_apps = $all_direct_apps->whereIn('id', $child)->pluck('id')->toArray();

            $apps_having_deposits = $all_apps_having_deposits->whereIn('id', $direct_apps)->count();

            $active_clients[$retention] = $apps_having_deposits;
            $inactive_clients[$retention] = count($direct_apps) - $apps_having_deposits;
        }

        $data = [];
        foreach ($retentions as $retention) {
            $data[$retention['id']]['name'] = $retention['full_name'];
            $data[$retention['id']]['deposits'] = $total_deposits[$retention['full_name']] ?? 0;
            $data[$retention['id']]['withdrawals'] = $total_withdrawals[$retention['full_name']] ?? 0;
            $data[$retention['id']]['net_deposits'] = $net_deposits[$retention['full_name']] ?? 0;
            $data[$retention['id']]['active_clients'] = $active_clients[$retention['id']] ?? 0;
            $data[$retention['id']]['inactive_clients'] = $inactive_clients[$retention['id']] ?? 0;
        }

        return [
            'view' => view('templates.crm.admin.dashboard.partials.kpis.retention-kpi-index', compact('data'))->render(),
        ];
    }

    private function actionBasedOnRole($role)
    {
        if (array_key_exists($role, Role::$default_dashboard_route)) {
            $targeted_route = Role::$default_dashboard_route[$role];
            $targeted_class = $targeted_route['class'];
            $targeted_class = "App\Http\Controllers\Admin\\$targeted_class";

            if (class_exists($targeted_class)) {
                $targeted_function = $targeted_route['function'];

                return App::call("$targeted_class@$targeted_function");
            }
        }

        return false;
    }
}
