<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Jobs\ProcessDataExportJob;
use App\Models\Application;
use App\Models\ErrorLog;
use App\Models\Role;
use App\Models\Transaction;
use Exception;
use Illuminate\Http\Request;

class SalesDepositWithdrawalController extends Controller
{
    public function index(Request $request, $export = 0)
    {
        $from_date = $request->get('from_date');
        $to_date = $request->get('to_date');
        $app_id = $request->get('app_id');
        $username = $request->get('username');

        $account_managers = Application::query()
            ->userApplications()
            ->active()
            ->whereHas('user', function ($u) {
                $u->whereHas('role', function ($r) {
                    $r->whereIn('name', Role::$account_manager_roles);
                });
            })
            ->when($app_id, fn ($q) => $q->identifierId($app_id))
            ->when($username, fn ($u) => $u->name($username))
            ->withSum([
                'managedTransactions as total_deposits' =>
                function ($q) use ($from_date, $to_date) {
                    $q->whereHas('transactionType', fn ($t) => $t->whereIn('name', [Transaction::DEPOSIT, Transaction::DEPOSIT_CORRECTION]))
                        ->when($from_date, fn ($t) => $t->whereDate('created_at', '>=', $from_date))
                        ->when($to_date, fn ($t) => $t->whereDate('created_at', '<=', $to_date));
                },
                'managedTransactions as total_withdrawals' =>
                function ($q) use ($from_date, $to_date) {
                    $q->whereHas('transactionType', fn ($t) => $t->whereIn('name', [Transaction::WITHDRAW, Transaction::WITHDRAWAL_CORRECTION]))
                        ->when($from_date, fn ($t) => $t->whereDate('created_at', '>=', $from_date))
                        ->when($to_date, fn ($t) => $t->whereDate('created_at', '<=', $to_date));
                },
            ], 'usd_amount')
            ->withCount([
                'managedTransactions as number_of_withdrawals' =>
                function ($q) use ($from_date, $to_date) {
                    $q->whereHas('transactionType', fn ($t) => $t->whereIn('name', [Transaction::WITHDRAW, Transaction::WITHDRAWAL_CORRECTION]))
                        ->when($from_date, fn ($t) => $t->whereDate('created_at', '>=', $from_date))
                        ->when($to_date, fn ($t) => $t->whereDate('created_at', '<=', $to_date));
                },
                'managedTransactions as number_of_deposits' =>
                function ($q) use ($from_date, $to_date) {
                    $q->whereHas('transactionType', fn ($t) => $t->whereIn('name', [Transaction::DEPOSIT, Transaction::DEPOSIT_CORRECTION]))
                        ->when($from_date, fn ($t) => $t->whereDate('created_at', '>=', $from_date))
                        ->when($to_date, fn ($t) => $t->whereDate('created_at', '<=', $to_date));
                },
            ])->with([
                'mainUser',
            ]);

        if ($export) {
            return $account_managers;
        }

        $account_managers = $account_managers->paginate();

        return view('templates.crm.admin.report_analytic.sales_deposit_and_withdrawal', compact(
            'account_managers',
            'request',
        ));
    }

    public function export(Request $request)
    {
        try {
            $query = $this->index(request: $request, export: true);

            ProcessDataExportJob::dispatch(
                exportType: 'sales_deposit_withdrawals',
                baseQuery: $query->toSql(),
                bindings: $query->getBindings(),
                filters: $request->all(),
                user: auth()->user(),
                fileName: 'Sales Deposit Withdrawal Report',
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
