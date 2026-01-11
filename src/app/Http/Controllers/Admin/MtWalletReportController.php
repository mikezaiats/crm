<?php

namespace App\Http\Controllers\Admin;

use Exception;
use App\Models\Role;
use App\Models\Country;
use App\Models\MtGroup;
use App\Models\Currency;
use App\Models\ErrorLog;
use App\Models\MtAccount;
use App\Models\WatchList;
use App\Models\Application;
use App\Models\Transaction;
use App\Helpers\IngotHelper;
use Illuminate\Http\Request;
use App\Models\OfferAccountType;
use App\Models\RegulationEntity;
use App\Jobs\ProcessDataExportJob;
use App\Http\Controllers\Controller;
use App\Models\ClassificationOption;
use App\Models\MTSync\Real\MTRealAccount;

class MtWalletReportController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request, $export = 0)
    {
        $user = $this->user;
        $role = $user->role->name;
        $application_id = $user->application_id;

        if (in_array($role, Role::$client_roles)) {
            $is_admin = false;
        } else {
            $is_admin = true;
        }

        $app_watch_lists = [];

        $mt_wallets = MtAccount::query()
            ->whereHas('mtGroup', function ($g) {
                $g->where('account_type', 'wallet');
            })
            ->whereHas('application', function ($a) {
                $a->userApplications();
            });

        if ($request->has('app_id')) {
            $mt_wallets->where('application_id', $request->get('app_id'));
        }

        if ($request->has('name')) {
            $mt_wallets->whereHas('application', function ($a) use ($request) {
                $a->name($request->get('name'));
            });
        }

        if ($request->has('email')) {
            $mt_wallets->whereHas('application', function ($a) use ($request) {
                $a->email($request->get('email'));
            });
        }

        if ($request->has('currency')) {
            $currency = $request->get('currency');
            $mt_wallets->whereHas('mtGroup', function ($c) use ($currency) {
                $c->whereIntegerInRaw('currency_id', $currency);
            });
        }

        if ($request->has('login')) {
            $mt_wallets->where('login', $request->get('login'));
        }

        if ($request->has('group')) {
            $mt_wallets->whereIntegerInRaw('mt_group_id', $request->get('group'));
        }

        if ($request->has('account_manager')) {
            $account_managers_ids = IngotHelper::checkAccountManagerFilter($request->get('account_manager'));

            $mt_wallets->whereHas('application', function ($a) use ($account_managers_ids) {
                $a->whereHas('appRelation', function ($r) use ($account_managers_ids) {
                    $r->whereIn('parent_app_id', $account_managers_ids)
                        ->orWhereIn('closer_app_id', $account_managers_ids)
                        ->orWhereIn('follower_app_id', $account_managers_ids);
                });
            });
        }

        $from_wallet_date_selected = $request->get('from_wallet_date');
        if (!empty($from_wallet_date_selected)) {
            $mt_wallets->whereDate('created_at', '>=', $from_wallet_date_selected);
        }

        $to_wallet_date_selected = $request->get('to_wallet_date');
        if (!empty($to_wallet_date_selected)) {
            $mt_wallets->whereDate('created_at', '<=', $to_wallet_date_selected);
        }

        $from_app_date_selected = $request->get('from_app_date');
        if (!empty($from_app_date_selected)) {
            $mt_wallets->whereHas('application', function ($a) use ($from_app_date_selected) {
                $a->whereDate('created_at', '>=', $from_app_date_selected);
            });
        }

        $to_app_date_selected = $request->get('to_app_date');
        if (!empty($to_app_date_selected)) {
            $mt_wallets->whereHas('application', function ($a) use ($from_app_date_selected) {
                $a->whereDate('created_at', '<=', $from_app_date_selected);
            });
        }

        if ($request->has('country')) {
            $mt_wallets->whereHas('application.mainUser', function ($c) use ($request) {
                $c->country($request->get('country'));
            });
        }

        if ($this->user->can('create-watch_list')) {
            $app_watch_lists = WatchList::query()->where('user_id', $this->user->id)->pluck('name', 'id')->toArray();

            $watch_list_id = $request->get('watch_list_id');
            if (!empty($watch_list_id)) {
                $user_watch_list_ids = array_keys($app_watch_lists);
                $mt_wallets->whereHas('application', function ($a) use ($watch_list_id, $user_watch_list_ids) {
                    $a->whereHas('watchListApplications', function ($l) use ($watch_list_id, $user_watch_list_ids) {
                        $l->where('watch_list_id', $watch_list_id)->whereIn('watch_list_id', $user_watch_list_ids);
                    });
                });
            }
        }

        if ($request->has('account_type')) {
            $mt_wallets->whereHas('mtGroup', function ($q) use ($request) {
                $q->whereIn('mt_group_spec_id', $request->get('account_type'));
            });
        }

        if ($request->has('app_classification')) {
            $mt_wallets->whereHas('application.applicationClassification', function ($q) use ($request) {
                $q->where('classification_option_id', $request->get('app_classification'));
            });
        }

        if ($request->has('entity')) {
            $mt_wallets->whereHas('application.affiliateWebsite', function ($q) use ($request) {
                $q->where('regulation_entity_id', $request->get('entity'));
            });
        }

        if ($request->has('has_balance')) {
            $mtRealAccounts = MTRealAccount::query()
                ->whereIntegerInRaw('mt_account_id', $mt_wallets->pluck('id')->toArray())
                ->where('balance', '>', 0)
                ->pluck('mt_account_id')
                ->toArray();

            $mt_wallets->whereIntegerInRaw('id', $mtRealAccounts);
        }

        if ($request->has('has_deposited')) {
            $mt_wallets->whereHas('application', function ($d) {
                $d->hasDeposit();
            });
        }

        if ($request->has('first_deposit_from')) {
            $date_from = $request->get('first_deposit_from');
            $mt_wallets->whereHas('application.oldestApprovedDeposit', function ($f) use ($date_from) {
                $f->whereDate('created_at', '>=', $date_from);
            });
        }

        if ($request->has('first_deposit_to')) {
            $date_to = $request->get('first_deposit_to');
            $mt_wallets->whereHas('application.oldestApprovedDeposit', function ($f) use ($date_to) {
                $f->whereDate('created_at', '<=', $date_to);
            });
        }

        if ($request->has('wallet_at')) {
            $mt_wallets->where('created_at', '<=', $request->get('wallet_at'));
        }

        $mt_wallets->with([
            'metaTraderRealAccount.latestMt5Daily' => function ($query) use ($request) {
                $query->whereDate('time', $request->get('wallet_at'));
            },
            'application.mainUser.country',
            'application.appRelation.closerApplication.mainUser',
            'application.appRelation.followerApplication.mainUser',
            'application.referral:id,name',
            'mtGroup.currency:id,code',
            'application.firstDeposit:rec_amount,application_id'
        ])->latest('id');

        if ($export) {
            return $mt_wallets;
        }

        $mt_wallets->with([
            'application.applicationClassification.classificationOption:id,display_name',
            'application.affiliateWebsite.regulationEntity',
        ]);

        $mt_wallets = $mt_wallets->paginate();

        $account_managers = $currencies = $countries = $entities = $classifications = $account_types = [];

        $mt_groups = MtGroup::getGroupsListByRole();

        if ($is_admin) {
            $account_managers = Application::getActiveAccountManagersArray();

            $currencies = Currency::getWalletableCurrenciesBasedWebsite();

            $countries = Country::getCountries(true);

            $entities = RegulationEntity::getRegulationEntities();

            $classifications = ClassificationOption::getActiveClassificationOptions();

            $account_types = OfferAccountType::with('affiliateWebsite.regulationEntity')->whereHas('affiliateWebsite.regulationEntity')->get();
        }

        $app_ids = $mt_wallets->pluck('application_id');
        $total_transactions = Transaction::getTotalTransactions($app_ids);

        return view('templates.crm.admin.report_analytic.mt_wallet', compact(
            'mt_wallets',
            'request',
            'app_watch_lists',
            'mt_groups',
            'countries',
            'currencies',
            'is_admin',
            'account_types',
            'classifications',
            'entities',
            'account_managers',
            'total_transactions'
        ));
    }

    public function export(Request $request)
    {
        try {
            $query = $this->index(request: $request, export: true);

            ProcessDataExportJob::dispatch(
                exportType: 'mt_wallet_reports',
                baseQuery: $query->toSql(),
                bindings: $query->getBindings(),
                filters: $request->all(),
                user: auth()->user(),
                fileName: 'Mt Wallet Report',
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

    public function getDailyBalance($id)
    {
        $account = MtAccount::query()->with([
            'metaTraderRealAccount.mt5Daily' => function ($query) {
                $query->latest('time');
            },
        ])->findOrFail($id);

        $daily_balances = $account->metaTraderRealAccount->mt5Daily;

        return view('templates.crm.admin.report_analytic.mt_wallet_daily', compact(
            'daily_balances',
        ));
    }
}
