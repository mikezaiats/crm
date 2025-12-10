<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Jobs\ProcessDataExportJob;
use App\Models\Application;
use App\Models\ErrorLog;
use App\Models\Role;
use Illuminate\Http\Request;
use Exception;

class SalesSummaryController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request, $export = 0)
    {
        $sort_options = [
            'trading_accounts' => 'Trading Accounts',
            'assigned_applications' => 'Assigned Apps',
            'assigned_applications_individuals' => 'Assigned Apps Individuals',
            'assigned_applications_agents' => 'Assigned Apps Agents',
            'total_deposits_transactions' => 'Total Deposits',
            'total_withdrawals_transactions' => 'Total Withdrawals',
            'ftd_count' => 'FTD Count',
            'ftd_sum' => 'FTD Sum',
        ];

        $applications = Application::query()
            ->userApplications()
            ->whereHas('mainUser.role', function ($r) {
                $r->whereIn('name', Role::$account_manager_roles);
            });

        if ($request->has('username')) {
            $name_selected = $request->get('username');
            $applications->whereHas('mainUser', function ($u) use ($name_selected) {
                $u->name($name_selected);
            });
        }

        if ($request->has('role')) {
            $role_selected = $request->get('role');
            $applications->whereHas('mainUser', function ($u) use ($role_selected) {
                $u->whereHas('role', function ($r) use ($role_selected) {
                    $r->where('id', $role_selected);
                });
            });
        }

        $from_date = $to_date = null ;

        if ($request->has('from_date') && is_valid_date($request->get('from_date'))) {
            $from_date = $request->get('from_date');
        }
        if ($request->has('to_date') && is_valid_date($request->get('to_date'))) {
            $to_date = $request->get('to_date');
        }

        $applications->with([
            'mainUser',
            'appRelation.closerApplication.mainUser',
        ])->addSelect([
            'trading_accounts' => function ($q) use ($from_date, $to_date) {
                $q->selectRaw('count(*)')
                    ->from('mt_accounts')
                    ->leftJoin('applications as child_app', 'child_app.id', '=', 'mt_accounts.application_id')
                    ->leftJoin('app_relations', 'app_relations.child_app_id', '=', 'child_app.id')
                    ->leftJoin('mt_groups', 'mt_accounts.mt_group_id', '=', 'mt_groups.id')
                    ->whereNull('mt_accounts.deleted_at')
                    ->whereNull('mt_groups.deleted_at')
                    ->when($from_date, function ($q) use ($from_date) {
                        $q->whereDate('mt_accounts.created_at', '>=', $from_date);
                    })
                    ->when($to_date, function ($q) use ($to_date) {
                        $q->whereDate('mt_accounts.created_at', '<=', $to_date);
                    })
                    ->where('account_type', '=', 'real')
                    ->whereRaw('follower_app_id = applications.id');
            },
            'mt_accounts' => function ($q) use ($from_date, $to_date) {
                $q->selectRaw('GROUP_CONCAT(mt_accounts.id) AS mt_account_ids')
                    ->from('mt_accounts')
                    ->leftJoin('applications as child_app', 'child_app.id', '=', 'mt_accounts.application_id')
                    ->leftJoin('app_relations', 'app_relations.child_app_id', '=', 'child_app.id')
                    ->leftJoin('mt_groups', 'mt_accounts.mt_group_id', '=', 'mt_groups.id')
                    ->whereNull('mt_accounts.deleted_at')
                    ->whereNull('mt_groups.deleted_at')
                    ->when($from_date, function ($q) use ($from_date) {
                        $q->whereDate('mt_accounts.created_at', '>=', $from_date);
                    })
                    ->when($to_date, function ($q) use ($to_date) {
                        $q->whereDate('mt_accounts.created_at', '<=', $to_date);
                    })
                    ->where('account_type', '=', 'real')
                    ->whereRaw('follower_app_id = applications.id');
            },
            'assigned_applications' => function ($q) use ($from_date, $to_date) {
                $q->selectRaw('count(*)')
                    ->from('applications as child_app')
                    ->leftJoin('app_relations', 'app_relations.child_app_id', '=', 'child_app.id')
                    ->whereNull('applications.deleted_at')
                    ->when($from_date, function ($q) use ($from_date) {
                        $q->whereDate('child_app.created_at', '>=', $from_date);
                    })
                    ->when($to_date, function ($q) use ($to_date) {
                        $q->whereDate('child_app.created_at', '<=', $to_date);
                    })
                    ->whereRaw('follower_app_id = applications.id');
            },
            'assigned_applications_individuals' => function ($q) use ($from_date, $to_date) {
                $q->selectRaw('count(*)')
                    ->from('applications as child_app')
                    ->leftJoin('app_relations', 'app_relations.child_app_id', '=', 'child_app.id')
                    ->leftJoin('app_types', 'app_types.id', 'child_app.app_type_id')
                    ->where('app_types.name', '=', 'individual')
                    ->whereNull('applications.deleted_at')
                    ->when($from_date, function ($q) use ($from_date) {
                        $q->whereDate('child_app.created_at', '>=', $from_date);
                    })
                    ->when($to_date, function ($q) use ($to_date) {
                        $q->whereDate('child_app.created_at', '<=', $to_date);
                    })
                    ->whereRaw('follower_app_id = applications.id');
            },
            'assigned_applications_agents' => function ($q) use ($from_date, $to_date) {
                $q->selectRaw('count(*)')
                    ->from('applications as child_app')
                    ->leftJoin('app_relations', 'app_relations.child_app_id', '=', 'child_app.id')
                    ->leftJoin('app_types', 'app_types.id', 'child_app.app_type_id')
                    ->where('app_types.name', '=', 'agent')
                    ->whereNull('applications.deleted_at')
                    ->when($from_date, function ($q) use ($from_date) {
                        $q->whereDate('child_app.created_at', '>=', $from_date);
                    })
                    ->when($to_date, function ($q) use ($to_date) {
                        $q->whereDate('child_app.created_at', '<=', $to_date);
                    })
                    ->whereRaw('follower_app_id = applications.id');
            },
            'total_deposits_amount' => function ($q) use ($from_date, $to_date) {
                $q->selectRaw('sum(usd_amount)')
                    ->from('transactions')
                    ->leftJoin('applications as child_app', 'child_app.id', '=', 'transactions.application_id')
                    ->leftJoin('app_relations', 'app_relations.child_app_id', '=', 'child_app.id')
                    ->leftJoin('transaction_types', 'transactions.transaction_type_id', '=', 'transaction_types.id')
                    ->when($from_date, function ($q) use ($from_date) {
                        $q->whereDate('transactions.created_at', '>=', $from_date);
                    })
                    ->when($to_date, function ($q) use ($to_date) {
                        $q->whereDate('transactions.created_at', '<=', $to_date);
                    })
                    ->whereNull('app_relations.deleted_at')
                    ->whereNull('child_app.deleted_at')
                    ->whereNull('transactions.deleted_at')
                    ->where('transactions.status', 1)
                    ->whereIn('transaction_types.key', ['deposit', 'deposit_correction'])
                    ->whereRaw('follower_app_id = applications.id');
            },
            'total_deposits_transactions' => function ($q) use ($from_date, $to_date) {
                $q->selectRaw('count(*)')
                    ->from('transactions')
                    ->leftJoin('applications as child_app', 'child_app.id', '=', 'transactions.application_id')
                    ->leftJoin('app_relations', 'app_relations.child_app_id', '=', 'child_app.id')
                    ->leftJoin('transaction_types', 'transactions.transaction_type_id', '=', 'transaction_types.id')
                    ->when($from_date, function ($q) use ($from_date) {
                        $q->whereDate('transactions.created_at', '>=', $from_date);
                    })
                    ->when($to_date, function ($q) use ($to_date) {
                        $q->whereDate('transactions.created_at', '<=', $to_date);
                    })
                    ->whereNull('app_relations.deleted_at')
                    ->whereNull('child_app.deleted_at')
                    ->whereNull('transactions.deleted_at')
                    ->where('transactions.status', 1)
                    ->whereIn('transaction_types.key', ['deposit', 'deposit_correction'])
                    ->whereRaw('follower_app_id = applications.id');
            },
            'total_withdrawals_amount' => function ($q) use ($from_date, $to_date) {
                $q->selectRaw('sum(usd_amount)')
                    ->from('transactions')
                    ->leftJoin('applications as child_app', 'child_app.id', '=', 'transactions.application_id')
                    ->leftJoin('app_relations', 'app_relations.child_app_id', '=', 'child_app.id')
                    ->leftJoin('transaction_types', 'transactions.transaction_type_id', '=', 'transaction_types.id')
                    ->whereNull('app_relations.deleted_at')
                    ->whereNull('child_app.deleted_at')
                    ->whereNull('transactions.deleted_at')
                    ->when($from_date, function ($q) use ($from_date) {
                        $q->whereDate('transactions.created_at', '>=', $from_date);
                    })
                    ->when($to_date, function ($q) use ($to_date) {
                        $q->whereDate('transactions.created_at', '<=', $to_date);
                    })
                    ->where('transactions.status', 1)
                    ->whereIn('transaction_types.key', ['withdrawal', 'withdrawal_correction'])
                    ->whereRaw('follower_app_id = applications.id');
            },
            'total_withdrawals_transactions' => function ($q) use ($from_date, $to_date) {
                $q->selectRaw('count(*)')
                    ->from('transactions')
                    ->leftJoin('applications as child_app', 'child_app.id', '=', 'transactions.application_id')
                    ->leftJoin('app_relations', 'app_relations.child_app_id', '=', 'child_app.id')
                    ->leftJoin('transaction_types', 'transactions.transaction_type_id', '=', 'transaction_types.id')
                    ->when($from_date, function ($q) use ($from_date) {
                        $q->whereDate('transactions.created_at', '>=', $from_date);
                    })
                    ->when($to_date, function ($q) use ($to_date) {
                        $q->whereDate('transactions.created_at', '<=', $to_date);
                    })
                    ->whereNull('app_relations.deleted_at')
                    ->whereNull('child_app.deleted_at')
                    ->whereNull('transactions.deleted_at')
                    ->where('transactions.status', 1)
                    ->whereIn('transaction_types.key', ['withdrawal', 'withdrawal_correction'])
                    ->whereRaw('follower_app_id = applications.id');
            },
            'used_payments' => function ($q) use ($from_date, $to_date) {
                $q->selectRaw('group_concat(distinct payment_gateways.name)')
                    ->from('transactions')
                    ->leftJoin('applications as child_app', 'child_app.id', '=', 'transactions.application_id')
                    ->leftJoin('app_relations', 'app_relations.child_app_id', '=', 'child_app.id')
                    ->join('payment_gateways', 'payment_gateways.id', '=', 'transactions.source')
                    ->whereNull('app_relations.deleted_at')
                    ->whereNull('child_app.deleted_at')
                    ->whereNull('transactions.deleted_at')
                    ->when($from_date, function ($q) use ($from_date) {
                        $q->whereDate('transactions.created_at', '>=', $from_date);
                    })
                    ->when($to_date, function ($q) use ($to_date) {
                        $q->whereDate('transactions.created_at', '<=', $to_date);
                    })
                    ->where('transactions.status', 1)
                    ->whereRaw('follower_app_id = applications.id')
                    ->orderByRaw('COUNT(*) desc');
            },
            'ftd_count' => function ($q) use ($from_date, $to_date) {
                $q->selectRaw('count(*)')
                    ->from(
                        function ($q) use ($from_date, $to_date) {
                            $q->selectRaw('application_id , MIN(transactions.created_at) AS first_deposit_date')
                                ->from('transactions')
                                ->leftJoin('applications as child_app', 'child_app.id', '=', 'transactions.application_id')
                                ->leftJoin('app_relations', 'app_relations.child_app_id', '=', 'child_app.id')
                                ->leftJoin('transaction_types', 'transactions.transaction_type_id', '=', 'transaction_types.id')
                                ->whereIn('transaction_types.key', ['deposit', 'deposit_correction'])
                                ->when($from_date, function ($q) use ($from_date) {
                                    $q->whereDate('transactions.created_at', '>=', $from_date);
                                })
                                ->when($to_date, function ($q) use ($to_date) {
                                    $q->whereDate('transactions.created_at', '<=', $to_date);
                                })
                                ->whereRaw('follower_app_id = applications.id')
                                ->whereNull('app_relations.deleted_at')
                                ->whereNull('child_app.deleted_at')
                                ->where('transactions.status', 1)
                                ->groupBy('application_id');
                        }
                    );
            },
            'ftd_sum' => function ($q) use ($from_date, $to_date) {
                $q->selectRaw('ROUND(SUM(usd_amount) ,2)')
                    ->from(
                        function ($q) use ($from_date, $to_date) {
                            $q->selectRaw('transactions.usd_amount as usd_amount, ROW_NUMBER() OVER (PARTITION BY transactions.application_id ORDER BY transactions.created_at) AS ranked_number')
                                ->from('transactions')
                                ->leftJoin('applications as child_app', 'child_app.id', '=', 'transactions.application_id')
                                ->leftJoin('app_relations', 'app_relations.child_app_id', '=', 'child_app.id')
                                ->leftJoin('transaction_types', 'transactions.transaction_type_id', '=', 'transaction_types.id')
                                ->whereIn('transaction_types.key', ['deposit', 'deposit_correction'])
                                ->when($from_date, function ($q) use ($from_date) {
                                    $q->whereDate('transactions.created_at', '>=', $from_date);
                                })
                                ->when($to_date, function ($q) use ($to_date) {
                                    $q->whereDate('transactions.created_at', '<=', $to_date);
                                })
                                ->whereRaw('follower_app_id = applications.id')
                                ->whereNull('app_relations.deleted_at')
                                ->whereNull('child_app.deleted_at')
                                ->where('transactions.status', 1);
                        }
                    )
                ->where('ranked_number', '1');
            },
        ]);

        if ($request->has('sort_by')) {
            $applications->orderBy($request->get('sort_by'), $request->get('direction', 'desc'));
        }

        if ($export) {
            return $applications ;
        }

        $applications = $applications->paginate();

        $roles = Role::query()->whereIn('name', Role::$account_manager_roles)->pluck('display_name', 'id');

        return view('templates.crm.admin.report_analytic.sales_summary', compact(
            'applications',
            'applications',
            'sort_options',
            'request',
            'roles',
        ));
    }

    public function export(Request $request)
    {
        try {
            $query = $this->index(request: $request, export: true);

            ProcessDataExportJob::dispatch(
                exportType: 'sales_summaries',
                baseQuery: $query->toSql(),
                bindings: $query->getBindings(),
                filters: $request->all(),
                user: auth()->user(),
                fileName: 'Sales Summary',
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
