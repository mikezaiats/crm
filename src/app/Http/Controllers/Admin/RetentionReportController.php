<?php

namespace App\Http\Controllers\Admin;

use Exception;
use App\Models\Role;
use App\Models\AppType;
use App\Models\MtGroup;
use App\Models\ErrorLog;
use App\Models\Application;
use App\Models\SalesTarget;
use App\Models\Transaction;
use App\Helpers\IngotHelper;
use Illuminate\Http\Request;
use App\Models\TradingPlatform;
use App\Models\AppParentRelation;
use App\Jobs\ProcessDataExportJob;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\MTSync\Real\MTRealAccount;

class RetentionReportController extends Controller
{
    /**
     * @param $app_ids
     * @param $month
     * @param $year
     * @param $dose_not_have_transactions
     * @return mixed[]
     */
    public static function getTransactions($app_ids, $month = null, $year = null, $dose_not_have_transactions = false)
    {
        $deposits = DB::table('transaction_types')->whereIn('key', ['deposit', 'deposit_correction'])->pluck('id')->toArray();

        $query = DB::table('applications')
            ->select('applications.id')
            ->selectRaw('COUNT(transactions.application_id) trans')
            ->leftJoin('transactions', function ($join) use ($month, $year, $deposits) {
                $join->on('applications.id', '=', 'transactions.application_id')
                    ->whereIntegerInRaw('transactions.transaction_type_id', $deposits)
                    ->whereNull('transactions.deleted_at')
                    ->whereIn(DB::raw('MONTH(transactions.created_at)'), (array) $month)
                    ->whereYear('transactions.created_at', '=', $year);
            })
            ->whereIntegerInRaw('applications.id', $app_ids)
            ->whereNull('applications.deleted_at')
            ->groupBy('applications.id');

        if ($dose_not_have_transactions) {
            $query->havingRaw('COUNT(transactions.application_id) = 0');
        } else {
            $query->havingRaw('COUNT(transactions.application_id) > 0');
        }

        return $query->pluck('id')->toArray();
    }

    /**
     * @param $logins
     * @param $month
     * @param $year
     * @param $not_having_trades
     * @param $include_previous_month
     * @param $pre_month
     * @param $pre_year
     * @return mixed[]
     */
    public static function getTradesMT4($logins, $month, $year, $not_having_trades = false, $include_previous_month = false, $pre_month = false, $pre_year = false): array
    {
        $date_periods = self::getDatePeriods($include_previous_month, $month, $year, $pre_year, $pre_month);
        $from = $date_periods['from'];
        $to = $date_periods['to'];

        $query = MTRealAccount::query()
            ->where('trading_platform', 'mt4')
            ->select('accounts.login as login')
            ->distinct()
            ->leftJoin('mt4_trades as trades', function ($join) use ($from, $to) {
                $join->on('accounts.id', '=', 'trades.account_id');
            })
            ->whereIntegerInRaw('action', ['0', '1'])
            ->whereBetween('trades.open_time', [$from, $to])
            ->whereIntegerInRaw('accounts.login', $logins)
            ->groupBy('accounts.login');

        if ($not_having_trades) {
            $query->havingRaw('COUNT(trades.ticket) = 0');
        } else {
            $query->havingRaw('COUNT(trades.ticket) > 0');
        }

        return $query->pluck('login')->toArray();
    }

    /**
     * @param $logins
     * @param $month
     * @param $year
     * @param $not_having_trades
     * @param $include_previous_month
     * @param $pre_month
     * @param $pre_year
     * @return mixed[]
     */
    public static function getTradesMT5($logins, $month, $year, $not_having_trades = false, $include_previous_month = false, $pre_month = false, $pre_year = false): array
    {
        $date_periods = self::getDatePeriods($include_previous_month, $month, $year, $pre_year, $pre_month);
        $from = $date_periods['from'];
        $to = $date_periods['to'];

        $query = MTRealAccount::query()
            ->where('trading_platform', 'mt5')
            ->select('accounts.login')
            ->distinct()
            ->leftJoin('mt5_deals as deals', function ($join) use ($logins, $from, $to) {
                $join->on('accounts.id', '=', 'deals.account_id');
            })
            ->whereBetween('deals.time', [$from, $to])
            ->whereIntegerInRaw('accounts.login', $logins)
            ->groupBy('accounts.login');

        if ($not_having_trades) {
            $query->havingRaw('COUNT(deals.deal) = 0');
        } else {
            $query->havingRaw('COUNT(deals.deal) > 0');
        }

        return $query->pluck('login')->toArray();
    }

    /**
     * @param $include_previous_month
     * @param $month
     * @param $year
     * @param $pre_year
     * @param $pre_month
     * @return array
     */
    public static function getDatePeriods($include_previous_month, $month, $year, $pre_year, $pre_month): array
    {
        if ($include_previous_month) {
            if (is_array($month)) {
                $from = date('Y-m-d 00:00:00', strtotime("$pre_year-$pre_month[0]-01"));
                $to = date('Y-m-t 00:00:00', strtotime("$year-$month[2]-01"));
            } else {
                $from = date('Y-m-d 00:00:00', strtotime("$pre_year-$pre_month-01"));
                $to = date('Y-m-t 00:00:00', strtotime("$year-$month-01"));
            }
        } else {
            if (is_array($month)) {
                $from = date('Y-m-d 00:00:00', strtotime("$year-$month[0]-01"));
                $to = date('Y-m-t 00:00:00', strtotime("$year-$month[2]-01"));
            } else {
                $from = date('Y-m-d 00:00:00', strtotime("$year-$month-01"));
                $to = date('Y-m-t 00:00:00', strtotime("$year-$month-01"));
            }
        }

        return [
            'from' => $from,
            'to' => $to,
        ];
    }

    public function index(Request $request, $export = 0)
    {
        $mt_accounts = $account_logins = [];

        $applications = Application::query()->userApplications()->whereHas('mtAccount', function ($a) {
            $a->activeAccount()->whereHas('mtGroup', function ($g) {
                $g->whereIn('account_type', MtGroup::LIVE_ACCOUNT_TYPES);
            });
        });

        $name_selected = $request->get('user');
        if (!empty($name_selected)) {
            $applications->name($name_selected);
        }

        $phone_selected = $request->get('phone');
        if (!empty($phone_selected)) {
            $applications->phone($phone_selected);
        }

        $app_type_selected = $request->get('app_type_id');
        if (!empty($app_type_selected)) {
            $applications->where('app_type_id', $app_type_selected);
        }

        $app_login_selected = $request->get('login');
        if (!empty($app_login_selected)) {
            $applications->whereHas('mtAccount', function ($a) use ($app_login_selected) {
                $a->where('login', $app_login_selected);
            });
        }

        if ($request->account_manager) {
            $account_managers_ids = IngotHelper::checkAccountManagerFilter($request->get('account_manager'));

            $applications->whereHas('appRelation', function ($a) use ($account_managers_ids) {
                $a->whereIn('parent_app_id', $account_managers_ids)
                    ->orWhereIn('follower_app_id', $account_managers_ids)
                    ->orWhereIn('closer_app_id', $account_managers_ids);
            });
        }

        if ($request->trading_platform) {
            $applications->whereHas('mtAccount.mtGroup', function ($a) use ($request) {
                $a->where('trading_platform_id', $request->trading_platform);
            });
        }

        $applications = $applications->with([
            'mtAccount.metaTraderRealAccount',
            'mainUser',
            'appType',
            'appRelation.followerApplication.mainUser',
            'appRelation.closerApplication.mainUser',
            'mainAppWallet.currency',
            'lastDeposit',
            'lastWithdrawal',
            'latestLogin',
            'realMtAccount',
            'mtAccount.metaTraderRealAccount.mt4Trades',
            'mtAccount.metaTraderRealAccount.mt5Positions',
        ]);

        if ($export) {
            return $applications;
        }

        $applications = $applications->latest('id')->paginate();

        foreach ($applications as $application) {
            $account_logins[$application->id] = [
                'application' => $application,
            ];

            $app_mt_accounts = $application->mtAccount;

            foreach ($app_mt_accounts as &$mtAccount) {
                if ($mtAccount->isMt5()) {
                    $mtAccount['instruments'] = $mtAccount?->metaTraderRealAccount?->mt5Positions?->pluck('symbol')->toArray() ?? null;
                } else {
                    $mtAccount['instruments'] = $mtAccount?->metaTraderRealAccount?->mt4Trades->pluck('symbol')->toArray() ?? null;
                }
                $account_logins[$application->id]['logins'][$mtAccount->login] = $mtAccount;
            }
        }

        $trading_platforms = TradingPlatform::query()->pluck('name', 'id')->toArray();

        $account_managers = Application::getActiveAccountManagersArray();

        $account_logins = $account_logins instanceof Collection ? $account_logins : Collection::make($account_logins);

        $app_types = AppType::query()->whereIn('name', AppType::$registrable)->pluck('display_name', 'id')->toArray();

        return view('templates.crm.admin.report_analytic.retention', compact(
            'request',
            'app_types',
            'trading_platforms',
            'mt_accounts',
            'account_logins',
            'applications',
            'account_managers'
        ));
    }

    public function getRetentionKpi(Request $request)
    {
        if ($request->quarter && $request->quarter != 'all') {
            $months = match ($request->quarter) {
                '1' => [1, 2, 3],
                '2' => [4, 5, 6],
                '3' => [7, 8, 9],
                '4' => [10, 11, 12],
                default => null,
            };
            $previous_quarter_months = [
                1 => [10, 11, 12],
                2 => [1, 2, 3],
                3 => [4, 5, 6],
                4 => [7, 8, 9],
            ];
            $selected_month = $months;
            $selected_year_of_month = date('Y', (strtotime($request->period)));
            $pre_selected_month = $previous_quarter_months[$request->quarter];
            $pre_selected_year_of_month = $request->quarter == 1 ? $selected_year_of_month - 1 : $selected_year_of_month;
        } else {
            $selected_month = date('m', (strtotime($request->period)));
            $selected_year_of_month = date('Y', (strtotime($request->period)));
            $pre_selected_month = date('m', strtotime('-1 month', strtotime($request->period)));
            $pre_selected_year_of_month = date('Y', strtotime('-1 month', strtotime($request->period)));
        }

        # get all retentions
        $retentions = Application::query()->userApplications()
            ->whereHas('user', function ($q) {
                $q->whereHas('role', function ($q) {
                    $q->whereIn('name', [
                        'jr-retention-telesales',
                        'sr-retention-telesales',
                        'acquisition-telesales',
                    ]);
                });
            })->active()
            ->pluck('id');

        # get total deposits and total follow up for each retention
        $total_deposits = Transaction::getTotalDeposits($retentions, $selected_year_of_month, $selected_month);

        $all_child = AppParentRelation::query()->whereIntegerInRaw('parent_app_id', $retentions)->get()->groupBy('parent_app_id')->map(function ($item) {
            return $item->pluck('child_app_ids')->first();
        });

        $names = Application::query()->whereIntegerInRaw('id', array_values($retentions->toArray()))->with('mainUser')->get()->mapWithKeys(function ($item) {
            return [$item->id => $item->mainUser->first_name . ' ' . $item->mainUser->last_name];
        });

        $data = [];
        foreach ($retentions as $retention) {
            $child = json_decode($all_child[$retention] ?? null, true) ?? [];

            $direct_apps = Application::query()->whereHas('user', function ($q) {
                $q->whereHas('role', function ($q) {
                    $q->whereIn('name', Role::$client_roles);
                });
            })
            ->whereIntegerInRaw('id', $child)
            ->active()
            ->pluck('id');

            $first_deposits = Transaction::getFirstDeposits($direct_apps, $selected_year_of_month, $selected_month);
            $redeposits = Transaction::getReDeposits($direct_apps, $selected_year_of_month, $selected_month);

            $mt4_accounts_list = DB::table('mt_accounts')
                ->select('mt_accounts.application_id', 'mt_accounts.login')
                ->whereIntegerInRaw('application_id', $direct_apps)
                ->join('mt_groups', function ($join) {
                    $join->on('mt_accounts.mt_group_id', '=', 'mt_groups.id')
                    ->where('mt_groups.trading_platform_id', 1)
                    ->where('mt_groups.account_type', 'real')
                    ->where('mt_groups.deleted_at', null);
                })->where('mt_accounts.deleted_at', null)
                ->pluck('application_id', 'login')
                ->toArray();

            $mt5_accounts_list = DB::table('mt_accounts')
                ->select('mt_accounts.application_id', 'mt_accounts.login')
                ->whereIntegerInRaw('application_id', $direct_apps)
                ->join('mt_groups', function ($join) {
                    $join->on('mt_accounts.mt_group_id', '=', 'mt_groups.id')
                        ->where('mt_groups.trading_platform_id', 2)
                        ->where('mt_groups.account_type', 'real')
                        ->where('mt_groups.deleted_at', null);
                })->where('mt_accounts.deleted_at', null)
                ->pluck('application_id', 'login')
                ->toArray();

            if ($mt4_accounts_list || $mt5_accounts_list) {
                $inactive_to_active = $this->getInactiveToActive($child, $selected_month, $selected_year_of_month, $pre_selected_month, $pre_selected_year_of_month);
            } else {
                $growth_rate = null ;
                $inactive_to_active = null ;
            }

            $app = Application::query()->where('id', $retention)->with('mainUser')->first();

            if ($app->targets?->total_deposits) {
                $deposits_target = number_format($app->targets->total_deposits) ;
            } else {
                if ($app->mainUser->role->name == 'sr-retention-telesales') {
                    $deposits_target = number_format(SalesTarget::DEFAULT_TOTAL_DEPOSITS_SR_TARGET);
                } else {
                    $deposits_target = number_format(SalesTarget::DEFAULT_TOTAL_DEPOSITS_JR_TARGET);
                }
            }
            ## Prepare the array of data
            $data[$retention]['name'] = $names[$retention];
            $data[$retention]['inactive_to_active'] = $inactive_to_active;
            $data[$retention]['growth_rate'] = $growth_rate ?? 0;
            $data[$retention]['total_deposits'] = (isset($total_deposits[$retention]) ? number_format($total_deposits[$retention]->deposits, 2) : 0) . " $ / $deposits_target $" ;
            $data[$retention]['first_deposits'] = number_format($first_deposits, 2);
            $data[$retention]['redeposits'] = number_format($redeposits, 2);
        }

        $view = view('templates.crm.admin.dashboard.partials.retention_kpi_index', compact('data'))->render();

        return response()->json([
            'view' => $view,
            'message' => 'success',
        ]);
    }

    public function export(Request $request)
    {
        try {
            $query = $this->index(request: $request, export: true);

            ProcessDataExportJob::dispatch(
                exportType: 'retentions',
                baseQuery: $query->toSql(),
                bindings: $query->getBindings(),
                filters: $request->all(),
                user: auth()->user(),
                fileName: 'Clients Summary Report',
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

    /**
     * @param $app
     * @param $month
     * @param $year
     * @return string
     */
    private function getInactiveToActive($app, $month, $year, $pre_month, $pre_year_of_month): string
    {
        $direct_apps_having_first_deposit = Application::query()->whereHas('oldestApprovedDeposit')->whereHas('user', function ($q) {
            $q->whereHas('role', function ($q) {
                $q->whereIn('name', Role::$client_roles);
            });
        })->whereIntegerInRaw('id', $app)
            ->active()
            ->pluck('id');

        $mt4_accounts_list_having_first_deposit = DB::table('mt_accounts')
            ->select('mt_accounts.application_id', 'mt_accounts.login')
            ->whereIntegerInRaw('application_id', $direct_apps_having_first_deposit)
            ->join('mt_groups', function ($join) {
                $join->on('mt_accounts.mt_group_id', '=', 'mt_groups.id')
                    ->where('mt_groups.trading_platform_id', 1)
                    ->where('mt_groups.account_type', 'real')
                    ->where('mt_groups.deleted_at', null);
            })->where('mt_accounts.deleted_at', null)
            ->pluck('application_id', 'login')
            ->toArray();

        $mt5_accounts_list_having_first_deposit = DB::table('mt_accounts')
            ->select('mt_accounts.application_id', 'mt_accounts.login')
            ->whereIntegerInRaw('application_id', $direct_apps_having_first_deposit)
            ->join('mt_groups', function ($join) {
                $join->on('mt_accounts.mt_group_id', '=', 'mt_groups.id')
                    ->where('mt_groups.trading_platform_id', 2)
                    ->where('mt_groups.account_type', 'real')
                    ->where('mt_groups.deleted_at', null);
            })->where('mt_accounts.deleted_at', null)
            ->pluck('application_id', 'login')
            ->toArray();

        $not_having_trans_previous_month = self::getTransactions($direct_apps_having_first_deposit, $pre_month, $pre_year_of_month, true);
        $not_having_mt4_trades_previous_month = self::getTradesMT4(array_keys($mt4_accounts_list_having_first_deposit), $pre_month, $pre_year_of_month, true);
        $not_having_mt5_trades_previous_month = self::getTradesMT5(array_keys($mt5_accounts_list_having_first_deposit), $pre_month, $pre_year_of_month, true);

        $having_trans_current_month_of_not_having_trans_previous = self::getTransactions($not_having_trans_previous_month, $month, $year);
        $having_trades_current_month_of_not_having_trades_previous_mt4 = self::getTradesMT4($not_having_mt4_trades_previous_month, $month, $year, false, true, $pre_month, $pre_year_of_month);
        $having_trades_current_month_of_not_having_trades_previous_mt5 = self::getTradesMT5($not_having_mt5_trades_previous_month, $month, $year, false, true, $pre_month, $pre_year_of_month);

        $apps_having_trades = $apps_not_having_trades = [];

        # get app ids for the lists
        foreach ($having_trades_current_month_of_not_having_trades_previous_mt4 as $mt4_login) {
            $apps_having_trades[$mt4_accounts_list_having_first_deposit[$mt4_login]] = $mt4_accounts_list_having_first_deposit[$mt4_login];
        }

        # get app ids for the lists
        foreach ($having_trades_current_month_of_not_having_trades_previous_mt5 as $mt5_login) {
            $apps_having_trades[$mt5_accounts_list_having_first_deposit[$mt5_login]] = $mt5_accounts_list_having_first_deposit[$mt5_login];
        }

        # get app ids for the lists
        foreach ($not_having_mt4_trades_previous_month as $mt4_login) {
            $apps_not_having_trades[$mt4_accounts_list_having_first_deposit[$mt4_login]] = $mt4_accounts_list_having_first_deposit[$mt4_login];
        }

        # get app ids for the lists
        foreach ($not_having_mt5_trades_previous_month as $mt5_login) {
            $apps_not_having_trades[$mt5_accounts_list_having_first_deposit[$mt5_login]] = $mt5_accounts_list_having_first_deposit[$mt5_login];
        }

        $apps_becomes_active = count(array_unique(array_merge($having_trans_current_month_of_not_having_trans_previous, $apps_having_trades)));
        $apps_inactive_previous = count(array_unique(array_merge($not_having_trans_previous_month, $apps_not_having_trades)));

        # Inactive To Active formula = (inactive clients becomes active / inactive clients in previous month) * 100
        $inactive_to_active_value = $apps_inactive_previous ? (($apps_becomes_active / $apps_inactive_previous)) * 100 : 0;

        return number_format($inactive_to_active_value, 2);
    }
}
