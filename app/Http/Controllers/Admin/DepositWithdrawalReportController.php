<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\IngotHelper;
use App\Http\Controllers\Controller;
use App\Jobs\ProcessDataExportJob;
use App\Models\Application;
use App\Models\Country;
use App\Models\Currency;
use App\Models\ErrorLog;
use App\Models\PaymentGateway;
use App\Models\RegulationEntity;
use App\Models\Role;
use App\Models\Transaction;
use App\Models\TransactionType;
use Illuminate\Http\Request;
use Throwable;

class DepositWithdrawalReportController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request, $export = 0)
    {
        $user = $this->user;

        $app_roles = Role::query()->whereIn('id', Role::authorizedRoles($user))->pluck('display_name', 'id')->toArray();

        $regulation_entities = RegulationEntity::query()->pluck('name', 'id')->toArray();

        $countries = Country::query()->pluck('name', 'id')->toArray();

        $currencies = Currency::query()->pluck('code', 'id')->toArray();

        $payment_methods = PaymentGateway::query()->pluck('name', 'id')->toArray();

        $included_types = [
            'deposit', 'withdrawal',
            'deposit_correction', 'withdrawal_correction',
            'whitelabel_deposit', 'whitelabel_withdrawal',
        ];

        $transaction_types = TransactionType::query()->whereIn('key', $included_types)->pluck('name', 'id')->toArray();

        $account_managers = Application::getActiveAccountManagersArray();

        $transactions = Transaction::query()
        ->whereHas('application', function ($a) {
            $a->userApplications();
        })
        ->whereHas('transactionType', function ($t) use ($included_types) {
            $t->whereIn('key', $included_types);
        });

        if ($request->has('user')) {
            $name = $request->get('user');
            $transactions->whereHas('user', function ($u) use ($name) {
                $u->name($name);
            });
        }

        if ($request->has('regulation_entity')) {
            $regulation_entity = $request->get('regulation_entity');
            $transactions->whereHas('application.affiliateWebsite.regulationEntity', function ($a) use ($regulation_entity) {
                $a->where('id', $regulation_entity);
            });
        }

        if ($request->has('country')) {
            $id = $request->get('country');
            $transactions->whereHas('user', function ($u) use ($id) {
                $u->where('country_id', $id);
            });
        }

        if ($request->has('currency')) {
            $currency = $request->get('currency');
            $transactions->where('req_currency', $currency);
            $transactions->orWhere('rec_currency', $currency);
        }

        if ($request->has('payment_gateway')) {
            $payment_gateway = $request->get('payment_gateway');
            $transactions->whereHas('paymentGateway', function ($u) use ($payment_gateway) {
                $u->where('id', $payment_gateway);
            });
        }

        if ($request->has('from_date') && is_valid_date($request->get('from_date'))) {
            $from_date = $request->get('from_date');
            $transactions->whereDate('created_at', '>=', $from_date);
        }

        if ($request->has('to_date') && is_valid_date($request->get('to_date'))) {
            $to_date = $request->get('to_date');
            $transactions->whereDate('created_at', '<=', $to_date);
        }

        if ($request->has('retention_manager')) {
            $retention_managers_selected = $request->get('retention_manager');
            $account_manager_ids = IngotHelper::checkAccountManagerFilter($retention_managers_selected);

            $transactions->whereHas('application.appRelation', function ($a) use ($account_manager_ids) {
                $a->whereIn('follower_app_id', $account_manager_ids);
            });
        }

        if ($request->has('acquisition_manager')) {
            $acquisition_managers_selected = $request->get('acquisition_manager');
            $account_manager_ids = IngotHelper::checkAccountManagerFilter($acquisition_managers_selected);

            $transactions->whereHas('application.appRelation', function ($a) use ($account_manager_ids) {
                $a->whereIn('closer_app_id', $account_manager_ids);
            });
        }

        if ($request->has('transaction_type')) {
            $transactions->whereHas('transactionType', function ($query) use ($request) {
                $query->where('transaction_type_id', $request->get('transaction_type'));
            });
        }

        if ($request->has('referral')) {
            $transactions->whereHas('application', function ($q) use ($request) {
                $q->referral($request->get('referral'));
            });
        }

        $transactions = $transactions
            ->status(Transaction::STATUS_APPROVED)
            ->with([
                'user.country:id,name',
                'application.appRelation.followerApplication.mainUser',
                'application.appRelation.closerApplication.mainUser',
                'application.appRelation.parentApplication.mainUser',
                'recCurrency:id,code',
                'transactionType:id,name',
                'paymentGateway:id,name',
            ])
            ->latest('id');

        if ($export) {
            return $transactions->with([
                'application.mainAppWallet',
            ]);
        }

        $transactions = $transactions->paginate();

        return view('templates.crm.admin.report_analytic.deposit_and_withdrawal', compact(
            'transactions',
            'app_roles',
            'regulation_entities',
            'countries',
            'request',
            'currencies',
            'payment_methods',
            'account_managers',
            'transaction_types'
        ));
    }

    public function show(Request $request)
    {
        abort(404);
    }

    public function export(Request $request)
    {
        try {
            $query = $this->index(request: $request, export: true);

            ProcessDataExportJob::dispatch(
                exportType: 'deposit_withdrawals',
                baseQuery: $query->toSql(),
                bindings: $query->getBindings(),
                filters: $request->all(),
                user: auth()->user(),
                fileName: 'Deposit & Withdrawals Report',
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
}
