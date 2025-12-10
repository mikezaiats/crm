<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\IngotHelper;
use App\Http\Controllers\Controller;
use App\Jobs\ProcessDataExportJob;
use App\Models\Application;
use App\Models\AppWallet;
use App\Models\DailyAppWallet;
use App\Models\ClassificationOption;
use App\Models\Country;
use App\Models\Currency;
use App\Models\ErrorLog;
use App\Models\MtGroup;
use App\Models\RegulationEntity;
use App\Models\Role;
use App\Models\Transaction;
use Exception;
use Illuminate\Http\Request;

class WalletReportController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request, $export = 0)
    {
        $mt_groups = $countries = $currencies = $classifications = $account_managers = $entities = [];

        $user = $this->user;

        $is_admin = !in_array($user->role->name, Role::$client_roles);

        $app_wallets = AppWallet::query();

        $app_wallets->whereHas('application', function ($a) use ($request) {
            $a->userApplications();

            if ($request->filled('app_id')) {
                $a->identifierId($request->get('app_id'));
            }

            if ($request->filled('to_app_date') && is_valid_date($request->get('to_app_date'))) {
                $a->whereDate('created_at', '<=', $request->get('to_app_date'));
            }

            if ($request->filled('from_app_date') && is_valid_date($request->get('from_app_date'))) {
                $a->whereDate('created_at', '>=', $request->get('from_app_date'));
            }

            if ($request->filled('account_manager')) {
                $account_managers_ids = IngotHelper::checkAccountManagerFilter($request->get('account_manager'));
                $a->whereHas('appRelation', function ($r) use ($account_managers_ids) {
                    $r->whereIn('parent_app_id', $account_managers_ids)
                        ->orWhereIn('closer_app_id', $account_managers_ids)
                        ->orWhereIn('follower_app_id', $account_managers_ids);
                });
            }

            if ($request->filled('app_classification')) {
                $a->appClassification($request->get('app_classification'));
            }

            if ($request->filled('entity')) {
                $a->affiliateWebsite($request->get('entity'));
            }

            if ($request->filled('active_only')) {
                $a->active();
            }

            if ($request->filled('login')) {
                $a->whereHas('mtAccount', function ($m) use ($request) {
                    $m->login($request->get('login'));
                });
            }

            if ($request->filled('group')) {
                $a->whereHas('mtAccount.mtGroup', function ($g) use ($request) {
                    $g->groupIds($request->get('group'));
                });
            }

            if ($request->filled('first_deposit_from') || $request->filled('first_deposit_to')) {
                $date_from = $request->get('first_deposit_from') ?? '1970-01-01';
                $date_to = $request->get('first_deposit_to') ?? now();

                $a->whereHas('oldestApprovedDeposit', function ($f) use ($date_from, $date_to) {
                    $f->whereBetween('created_at', [$date_from, $date_to]);
                });
            }

            if ($request->filled('has_deposited')) {
                $a->hasDeposit();
            }
        });

        if ($request->filled('has_balance')) {
            if ($request->filled('wallet_at')) {
                $app_wallets->whereHas('walletDailiesAt', function ($daily) use ($request) {
                    $daily->whereDate('created_at', $request->get('wallet_at'))->where('balance', '>', 0);
                });
            } else {
                $app_wallets->where('balance', '>', 0);
            }
        }

        if ($request->filled('name')) {
            $app_wallets->name($request->get('name'));
        }

        if ($request->filled('email')) {
            $app_wallets->email($request->get('email'));
        }

        if ($request->filled('currency')) {
            $app_wallets->currency($request->get('currency'));
        }

        if ($request->filled('wallet_at') && is_valid_date($request->get('wallet_at'))) {
            $app_wallets->whereDate('created_at', '<', $request->get('wallet_at'));
        }

        if ($request->filled('country')) {
            $app_wallets->country($request->get('country'));
        }

        // Eager load relationships
        $app_wallets->with([
            'currency:code,id',
            'application.firstDeposit:rec_amount,application_id',
            'application.referral:id,name',
            'application.mainUser.country:id,name',
            'application.mainUser.application.company',
            'application.mainUser.application.appType',
            'application.appRelation.followerApplication.mainUser',
            'application.appRelation.parentApplication.mainUser',
            'application.appRelation.closerApplication.mainUser',
            'application.applicationClassification.classificationOption:display_name,id',
            'application.affiliateWebsite.regulationEntity',
        ]);

        if ($request->filled('wallet_at') && is_valid_date($request->get('wallet_at'))) {
            $app_wallets->with(['walletDailiesAt' => function ($daily) use ($request) {
                $daily->whereDate('created_at', '=', $request->get('wallet_at'))->with('currency:id,code');
            }]);
        }

        $app_wallets = $app_wallets->latest('id');

        if ($export) {
            return $app_wallets;
        }

        $app_wallets = $app_wallets->paginate();

        if ($is_admin) {
            $countries = Country::getCountries(true);

            $currencies = Currency::getWalletableCurrenciesBasedWebsite();

            $classifications = ClassificationOption::getActiveClassificationOptions();

            $account_managers = Application::getActiveAccountManagersArray();

            $entities = RegulationEntity::getRegulationEntities();

            $mt_groups = MtGroup::getGroupsListByRole();
        }

        $app_ids = $app_wallets->pluck('application_id');

        $total_transactions = Transaction::getTotalTransactions($app_ids);

        $view = $is_admin ? 'templates.crm.admin.report_analytic.ingot_wallet' : 'templates.crm.members.ingot_wallet';

        return view($view, compact(
            'app_wallets',
            'request',
            'mt_groups',
            'total_transactions',
            'countries',
            'currencies',
            'is_admin',
            'classifications',
            'entities',
            'account_managers',
        ));
    }

    public function show($id)
    {
        abort(404);
    }

    public function getDailyBalance($id)
    {
        $daily_balances = DailyAppWallet::query()
            ->where('app_wallet_id', $id)
            ->withAggregate('currency', 'code')
            ->latest('created_at')
            ->paginate();

        return view('templates.crm.admin.report_analytic.ingot_wallet_daily', compact(
            'daily_balances',
        ));
    }

    public function export(Request $request)
    {
        try {
            $query = $this->index(request: $request, export: true);

            ProcessDataExportJob::dispatch(
                exportType: 'app_wallets',
                baseQuery: $query->toSql(),
                bindings: $query->getBindings(),
                filters: $request->all(),
                user: auth()->user(),
                fileName: 'Wallet Transactions Report'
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
