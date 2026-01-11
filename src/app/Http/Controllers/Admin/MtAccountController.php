<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\LeadsAssignHelper;
use App\Helpers\MailHelper;
use App\Http\Controllers\Controller;
use App\Libraries\Manaf\Customers;
use App\Mail\MembersChangeLeverage;
use App\Models\Application;
use App\Models\AppType;
use App\Models\AppWallet;
use App\Models\Cellxpert\Account;
use App\Models\CoveringSymbol;
use App\Models\MtAccount;
use App\Models\MtGroup;
use App\Models\Order;
use App\Models\OrderType;
use App\Models\Role;
use App\Models\Symbol;
use App\Models\User;
use App\Providers\AppServiceProvider;
use App\Rules\UniqueMtAccount;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class MtAccountController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request)
    {
        $user = $this->user;

        $types = MtAccount::TYPES;

        $logins_data = [];

        $mt_accounts = MtAccount::query();

        $mt_accounts->whereHas('application', function ($a) {
            $a->userApplications();
        });

        if ($request->has('name')) {
            $name = $request->get('name');
            $mt_accounts->whereHas('application', function ($a) use ($name) {
                $a->whereHas('user', function ($u) use ($name) {
                    $u->name($name);
                })->orWhereHas('company', function ($c) use ($name) {
                    $c->name($name);
                });
            });
        }

        if ($request->has('login')) {
            $mt_accounts->login($request->get('login'));
        }

        if ($request->has('group')) {
            $group_selected = $request->get('group');
            $mt_accounts->whereHas('mtGroup', function ($q) use ($group_selected) {
                $q->name($group_selected);
            });
        }

        if ($request->has('mt_type')) {
            $type = $request->get('mt_type');
            $mt_accounts->whereHas('mtGroup', function ($q) use ($type) {
                $q->type($type);
            });
        }

        $mt_accounts = $mt_accounts->latest('id')->with([
            'mtGroup:id,name',
            'application.user',
        ])->paginate();

        return view('templates.crm.admin.mt_account.index', compact('types', 'request', 'mt_accounts'));
    }

    public function create(Request $request)
    {
        $selected_app_id = $request->get('app_id');

        $referrer = AppServiceProvider::getRefererUrl($request);

        $applications = Application::getAllUsers($selected_app_id)->get();

        $mt_groups = MtGroup::query()
            ->withAggregate('currency', 'code')
            ->withAggregate('tradingPlatform', 'name')
            ->withAggregate('tradingServer', 'display_name')
            ->get();

        return view('templates.crm.admin.mt_account.create', compact('applications', 'mt_groups', 'selected_app_id', 'referrer'));
    }

    public function store(Request $request)
    {
        $application_ids = Application::appIds();

        $mt_account = $this->validate(request(), [
            'login' => ['required', 'integer', new UniqueMtAccount($request->mt_group_id)],
            'mt_group_id' => 'required|numeric|exists:mt_groups,id,deleted_at,NULL',
            'application_id' => 'required|numeric|in:' . implode(',', (array) $application_ids),
        ]);

        // change application type
        $application_id = $mt_account['application_id'];
        $mt_group_id = $mt_account['mt_group_id'];

        $this->changeAppType($application_id, $mt_group_id);

        $mt_account['send_reports'] = ($request->send_reports == null ? 0 : 1);
        $mt_account = MtAccount::query()->create($mt_account);

        # assign lead to retention
        $application = Application::query()->where('id', $application_id)->with(['mainUser'])->first();
        LeadsAssignHelper::autoAssignRetention(
            $application_id,
            $application->mainUser->country_id,
            $application->app_type_id,
            $application->mainUser->citizenship_id,
            $application->mainUser->pref_lang
        );

        if ($application->isEligibleForManaf()) {
            $this->integrationWithManaf(
                class: Customers::class,
                object: $mt_account,
                method: 'addspecificaccounttypesbyaccountnumber',
                determine_by_method: true
            );
        }

        // handle cellxpert account
        $mt_account->loadMissing('application.appRelation');
        if ($mt_account->application?->appRelation?->parent_app_id) {
            $mt_account->application->appRelation->loadMissing('parentApplication.cellxpertApplication');
            if ($mt_account->application->appRelation->parentApplication?->cellxpertApplication) {
                Account::createMtAccount($mt_account);
            }
        }

        $request->session()->flash('success', trans('content.added_successfully'));

        return $request->referrer ? redirect()->to($request->referrer) : redirect()->route('mt-accounts.index');
    }

    public function show($id)
    {
        $readonly = null;
        if (!$this->user->can('edit-mt_account')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $readonly);
    }

    public function edit($id, $readonly = null)
    {
        $mt_account = MtAccount::query()->with([
            'application.mainUser',
            'mtGroup' => function ($s) {
                $s->select('id', 'name', 'trading_server_id', 'account_type');
            },
            'coveringMtAccounts',
            'coveringSymbols'
        ])->findOrFail($id);

        abort_if(!Application::isMyApplication($mt_account->application_id), 403);

        $referrer = AppServiceProvider::getRefererUrl(request());

        $covering_mt_account_ids = $selected_excluded_symbols = $selcted_fifty_covered_symbols = [];

        $has_covering = in_array($mt_account->mtGroup?->account_type, ['real']);

        if ($has_covering) {
            if ($mt_account->coveringMtAccounts) {
                $covering_mt_account_ids = $mt_account->coveringMtAccounts?->pluck('login', 'id')->toArray() ?? [];
            }

            if ($mt_account->coveringSymbols?->excluded_symbol_ids) {
                $selected_excluded_symbols = Symbol::query()
                    ->whereIn('id', json_decode($mt_account->coveringSymbols->excluded_symbol_ids))
                    ->pluck('name', 'id')
                    ->toArray();
            }

            if ($mt_account->coveringSymbols?->fifty_covered_symbol_ids) {
                $selcted_fifty_covered_symbols = Symbol::query()
                ->whereIn('id', json_decode($mt_account->coveringSymbols->fifty_covered_symbol_ids))
                ->pluck('name', 'id')
                ->toArray();
            }
        }

        return view('templates.crm.admin.mt_account.edit', compact(
            'mt_account',
            'referrer',
            'readonly',
            'covering_mt_account_ids',
            'has_covering',
            'selected_excluded_symbols',
            'selcted_fifty_covered_symbols'
        ));
    }

    public function update(Request $request, $id)
    {
        $mt_account = MtAccount::findOrFail($id);

        abort_if(!Application::isMyApplication($mt_account->application_id), 403);

        $this->validate(request(), [
            'covered_mt_accounts' => 'nullable|array',
            'covered_mt_accounts.*' => 'numeric|exists:mt_accounts,id,deleted_at,NULL',
            'fifty_covered_symbol_ids' => 'nullable|array',
            'fifty_covered_symbol_ids.*' => 'numeric|exists:symbols,id,deleted_at,NULL',
            'excluded_symbol_ids' => 'nullable|array',
            'excluded_symbol_ids.*' => 'numeric|exists:symbols,id,deleted_at,NULL',
        ]);

        if ($request->has('covered_mt_accounts')) {
            $mt_account->coveringMtAccounts()->sync($request->covered_mt_accounts);
        }

        if ($request->has('excluded_symbol_ids') || $request->has('fifty_covered_symbol_ids')) {
            if (!$coveringAccountSymbol = $mt_account->coveringSymbols) {
                $coveringAccountSymbol = new CoveringSymbol();
                $coveringAccountSymbol->covering_mt_account_id = $id;
            }
            if ($request->get('fifty_covered_symbol_ids')) {
                $coveringAccountSymbol->fifty_covered_symbol_ids = json_encode($request->get('fifty_covered_symbol_ids'));
            }

            if ($request->get('excluded_symbol_ids')) {
                $coveringAccountSymbol->excluded_symbol_ids = json_encode($request->get('excluded_symbol_ids'));
            }

            $coveringAccountSymbol->save();
        }

        $mt_account->save();

        // change application type
        $this->changeAppType($mt_account->application_id, $mt_account['mt_group_id']);

        // handle cellxpert account
        $mt_account->loadMissing('application.appRelation');
        if ($mt_account->application?->appRelation?->parent_app_id) {
            $mt_account->application->appRelation->loadMissing('parentApplication.cellxpertApplication');
            if ($mt_account->application->appRelation->parentApplication?->cellxpertApplication) {
                Account::updateMtAccount($mt_account);
            }
        }

        $request->session()->flash('success', trans('content.updated_successfully'));

        return $request->referrer ? redirect()->to($request->referrer) : redirect()->route('mt-accounts.index');
    }

    public function destroy(Request $request, $id)
    {
        $mt_account = MtAccount::findOrFail($id);

        abort_if(!Application::isMyApplication($mt_account->application_id), 403);

        $mt_account->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }

    public function hide(Request $request, $id)
    {
        $mt_account = MtAccount::findOrFail($id);

        abort_if(!Application::isMyApplication($mt_account->application_id), 403);

        $mt_account->hidden = (int) !$mt_account->hidden;
        $mt_account->disabled_at = $mt_account->hidden ? now() : null;
        $mt_account->save();

        $request->session()->flash('success', trans('content.successfully'));
    }

    public function changeAppType($application_id, $mt_group_id)
    {
        // get current application details
        $user_application = Application::findOrFail($application_id);

        $app_type = $user_application->appType->name;
        $affWebsiteName = $user_application->affiliateWebsite->name ?? null;

        // get group details
        $account_group = MtGroup::find($mt_group_id);
        $group_type = $account_group->account_type;
        $group_currency_id = $account_group->currency_id;

        $active_app = false;
        if ($app_type == 'demo' && $group_type == 'real') {
            // convert the app type to individual
            $app_type_id = AppType::query()->where('name', 'individual')->value('id');

            Application::query()->where('id', $application_id)->update(['app_type_id' => $app_type_id]);
            $active_app = true;
        }

        // convert app to agent if agent group added
        if (!in_array($app_type, AppType::$partnerAppTypes) && in_array($group_type, MtGroup::AGENT_ACCOUNT_TYPES)) {
            // edit the app type to agent
            $app_type_id = AppType::query()->where('name', 'agent')->value('id');

            // edit the profile strength
            $profile_strength = Application::prepareProfileStrength($app_type, $user_application->mainUser);
            $user_application->profile_strength = json_encode($profile_strength);
            $user_application->app_type_id = $app_type_id;
            $user_application->save();

            // edit the user role to agent
            $role_id = Role::query()->where('name', 'agent')->value('id');
            User::query()->where('application_id', $application_id)->update(['role_id' => $role_id]);
            $active_app = true;
        }

        $hasWalletConfig = site_config('ingot_wallet', $affWebsiteName);
        if ($active_app && $hasWalletConfig && $hasWalletConfig == 'yes') {
            $newUserAppWallet = $user_application->appWallet()->exists();
            if (!$newUserAppWallet) {
                // create wallet
                AppWallet::query()->create([
                    'application_id' => $application_id,
                    'currency_id' => $group_currency_id,
                ]);
            }
        }
    }

    public function requestSwapFree(Request $request, $id)
    {
        $mt_account = MtAccount::query()->where('id', $id)->firstOrFail();

        abort_if(!Application::isMyApplication($mt_account->application_id), 403);

        return view('templates.crm.admin.mt_account.swap_free', compact(
            'mt_account'
        ));
    }

    public function storeRequestSwapFree(Request $request, $id)
    {
        $mt_account = MtAccount::query()->where('id', $id)->with([
            'application.mainUser'
        ])->firstOrFail();

        abort_if(!Application::isMyApplication($mt_account->application_id), 403);

        $orderTypeId = OrderType::query()->where('key', 'swap_free')->value('id');

        $role = Role::assigneeBasedWorkflow('order', 'swap_free', $mt_account->application->affiliate_website_id);

        $order = Order::query()->updateOrCreate([
            'application_id' => $mt_account->application_id,
            'order_type_id' => $orderTypeId,
            'mt_account_id' => $mt_account->id,
            'status' => (string) Order::STATUS_PENDING,
        ], [
            'user_id' => $mt_account->application->mainUser->id,
            'role_id' => $role->id,
            'ip_address' => ip_address(),
            'executed_by' => auth()->user()?->id,
        ]);

        if ($order->wasRecentlyCreated) {
            $request->session()->flash('info', trans('content.request_was_sent_for_review'));

            MailHelper::sendOrderNotification($order);
        } else {
            $request->session()->flash('info', trans('content.order_updated_successfully'));
        }

        return redirect()->route('manage-applications.show', [$mt_account->application_id, 'trading-accounts']);
    }

    public function requestChangeLeverage(Request $request, $id)
    {
        $leverage = $current_leverage = $current_equity = null;

        $mt_account = MtAccount::query()->where('id', $id)->with(['mtGroup:id,leverages'])->firstOrFail();

        abort_if(!Application::isMyApplication($mt_account->application_id), 403);

        $leverages = (array) $mt_account->mtGroup->leverages;

        try {
            $equity = MtAccount::getMtAvailableEquityWithCurrency($mt_account->id);
            $current_equity = $equity['balance'] ?? null;
            $current_leverage = MtAccount::getMtAvailableLeverage($mt_account) ?? null;
        } catch (Exception $e) {
        }

        abort_if(!$current_equity, 403);

        return view('templates.crm.admin.mt_account.change_leverage', compact(
            'mt_account',
            'leverages',
            'current_leverage',
            'current_equity',
        ));
    }

    public function storeRequestChangeLeverage(Request $request, $id)
    {
        $mt_account = MtAccount::query()->where('id', $id)->with([
            'mtGroup',
            'application.mainUser'
        ])->firstOrFail();

        abort_if(!Application::isMyApplication($mt_account->application_id), 403);

        $this->validate(request(), [
            'leverage' => 'required|numeric',
        ]);

        $leverage = $request->get('leverage');

        $orderTypeId = OrderType::query()->where('key', 'update_account_leverage')->value('id');

        $role = Role::assigneeBasedWorkflow('order', 'update_account_leverage', $mt_account->application->affiliate_website_id);

        $order = Order::query()->updateOrCreate([
            'application_id' => $mt_account->application_id,
            'order_type_id' => $orderTypeId,
            'mt_account_id' => $mt_account->id,
            'status' => (string) Order::STATUS_PENDING,
        ], [
            'user_id' => $mt_account->application->mainUser->id,
            'role_id' => $role->id,
            'ip_address' => ip_address(),
            'executed_by' => auth()->user()?->id,
            'extra_data' => [
                'leverage' => $leverage,
            ],
        ]);

        if ($order->wasRecentlyCreated) {
            try {
                // send a notification email
                $roleEmail = $role->department_email;
                if ($roleEmail) {
                    Mail::to($roleEmail)->send(new MembersChangeLeverage());
                }
            } catch (Exception $e) {
            }

            $request->session()->flash('info', trans('content.request_was_sent_for_review'));
        } else {
            $request->session()->flash('info', trans('content.order_updated_successfully'));
        }

        return redirect()->route('manage-applications.show', [$mt_account->application_id, 'trading-accounts']);
    }
}
