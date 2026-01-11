<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\IngotHelper;
use App\Http\Controllers\Controller;
use App\Jobs\ProcessDataExportJob;
use App\Models\Application;
use App\Models\AppType;
use App\Models\RegulationEntity;
use App\Models\Transaction;
use Illuminate\Http\Request;

class ClientRetentionReportController extends Controller
{
    public function index(Request $request, $export = 0)
    {
        $applications = Application::query()->active()->userApplications();

        if ($request->has('app_id')) {
            $app_id = $request->app_id;
            $applications->where('id', $app_id);
        }

        if ($request->has('regulation_entity')) {
            $entity_id = $request->regulation_entity;
            $applications->whereHas('affiliateWebsite.regulationEntity', function ($q) use ($entity_id) {
                $q->whereId($entity_id);
            });
        }

        if ($request->has('total_deposits')) {
            $amount = $request->total_deposits;
            $applications->totalTransactionsGreaterThan($amount, [Transaction::DEPOSIT, Transaction::DEPOSIT_CORRECTION]);
        }

        if ($request->has('total_withdraws')) {
            $amount = $request->total_withdraws;
            $applications->totalTransactionsGreaterThan($amount, [Transaction::WITHDRAW, Transaction::WITHDRAWAL_CORRECTION]);
        }

        if ($request->has('last_deposit_date')) {
            $last_deposit_date = $request->last_deposit_date;
            $applications->whereHas('lastDeposit', function ($l) use ($last_deposit_date) {
                $l->where('created_at', '>=', $last_deposit_date);
            });
        }

        if ($request->has('account_manager')) {
            $account_managers_ids = IngotHelper::checkAccountManagerFilter($request->account_manager);

            $applications->whereHas('appRelation', function ($c) use ($account_managers_ids) {
                $c->whereIn('parent_app_id', $account_managers_ids)
                    ->orWhereIn('follower_app_id', $account_managers_ids)
                    ->orWhereIn('closer_app_id', $account_managers_ids);
            });
        }

        $applications
            ->whereHas('appType', function ($a) {
                $a->where('name', AppType::INDIVIDUAL);
            })
            ->with([
                'affiliateWebsite.regulationEntity',
                'lastDeposit.paymentGateway',
                'lastWithdrawal.paymentGateway',
                'lastDeposit.recCurrency',
                'lastWithdrawal.recCurrency',
                'mainUser.application.appType',
                'mainAppWallet.currency',
                'mtAccount.mtGroup.tradingPlatform',
            ])->withSum([
                'approvedTransactions as sum_of_deposit_transactions' => fn ($query) => $query->whereHas('transactionType', function ($q) {
                    $q->keys([Transaction::DEPOSIT, Transaction::DEPOSIT_CORRECTION]);
                }),
                'approvedTransactions as sum_of_withdraw_transactions' => fn ($query) => $query->whereHas('transactionType', function ($q) {
                    $q->keys([Transaction::WITHDRAW, Transaction::WITHDRAWAL_CORRECTION]);
                }),
            ], 'rec_amount')
            ->withAggregate('mtAccount', 'login')
            ->withAggregate('latestLogin', 'created_at')
            ->withCount('userLoginLog')
            ->withCount('tickets');

        if ($export) {
            return $applications;
        }

        $applications = $applications->latest('id')->paginate();

        $entities = RegulationEntity::query()->pluck('name', 'id')->toArray();

        $account_managers = Application::getActiveAccountManagersArray();

        return view('templates.crm.admin.report_analytic.client_retention', compact(
            'applications',
            'entities',
            'request',
            'account_managers'
        ));
    }

    public function export(Request $request)
    {
        $query = $this->index(request: $request, export: true);

        ProcessDataExportJob::dispatch(
            exportType: 'client_retentions',
            baseQuery: $query->toSql(),
            bindings: $query->getBindings(),
            filters: $request->all(),
            user: auth()->user(),
            fileName: 'Client Retention'
        );

        session()->flash('info', __('content.export_send_by_mail'));

        return redirect()->back();
    }
}
