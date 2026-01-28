<?php

namespace App\Http\Controllers\Admin;

use App\Enums\MtGroupAllowLeverageOptions;
use App\Enums\MtGroupEnum;
use App\Helpers\CacheHelper;
use App\Http\Controllers\Controller;
use App\Jobs\ProcessDataExportJob;
use App\Jobs\TRActionHandleGroup;
use App\Models\Comment;
use App\Models\Currency;
use App\Models\ErrorLog;
use App\Models\GroupTag;
use App\Models\GroupTagCategory;
use App\Models\MtAccount;
use App\Models\MtGroup;
use App\Models\MtGroupAllocation;
use App\Models\OfferAccountType;
use App\Models\Order;
use App\Models\RegulationEntity;
use App\Models\TradingPlatform;
use App\Models\TradingServer;
use App\Repositories\Interfaces\CountryRepositoryInterface;
use App\Repositories\Interfaces\CurrencyRepositoryInterface;
use App\Repositories\Interfaces\RegulationEntityRepositoryInterface;
use App\Repositories\Interfaces\TradingPlatformRepositoryInterface;
use App\Repositories\Interfaces\TradingServerRepositoryInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;
use Throwable;

class MtGroupController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request, $export = 0)
    {
        $account_types = MtGroup::ACCOUNT_TYPES;

        $mtGroup = MtGroup::query();

        if ($request->has('mt_account_id')) {
            $mt_account_login_selected = $request->get('mt_account_id');

            if ($mt_account_login_selected == 'direct') {
                $mtGroup->whereNull('mt_account_id');
            } else {
                $mtGroup->where('mt_account_id', $mt_account_login_selected);
            }
        }

        if ($request->has('ib_code')) {
            $mtGroup->ibCode($request->get('ib_code'));
        }

        if ($request->has('group')) {
            $mtGroup->groupIds($request->get('group'));
        }

        if ($request->has('group_id')) {
            $mtGroup->groupId($request->get('group_id'));
        }

        if ($request->has('entity')) {
            if ($request->get('entity') == 'others') {
                $mtGroup->whereDoesntHave('affiliateWebsite');
            } else {
                $mtGroup->whereRelation('affiliateWebsite', 'regulation_entity_id', $request->get('entity'));
            }
        }

        if ($request->has('account_type')) {
            $mtGroup->type($request->get('account_type'));
        }

        if ($request->has('internal_account_id')) {
            $mtGroup->whereHas('offerAccountType', function ($q) use ($request) {
                $q->internalAccountId($request->get('internal_account_id'));
            });
        }

        if ($request->has('trading_platform')) {
            $mtGroup->tradingPlatform($request->get('trading_platform'));
        }

        if ($request->has('currency')) {
            $mtGroup->currencyId($request->get('currency'));
        }

        if ($request->has('allocation')) {
            $allocation = $request->get('allocation');
            if ($allocation == 'others') {
                $mtGroup->groupAllocation();
            } else {
                $mtGroup->whereHas('mtGroupAllocation', function ($a) use ($allocation) {
                    $a->where('id', $allocation);
                });
            }
        }

        if ($request->has('allow_change_leverage')) {
            $mtGroup->allowChangeLeverage($request->get('allow_change_leverage'));
        }

        if ($request->has('has_assigned_scenario')) {
            $mtGroup->whereHas('offerScenarios');
        }

        if ($request->has('allow_leverage_on_reg')) {
            $mtGroup->allowSelectLeverageOnReg($request->get('allow_leverage_on_reg'));
        }

        if ($request->has('cashback')) {
            $mtGroup->hasCashback($request->get('cashback'));
        }

        if ($request->has('free_risk')) {
            $mtGroup->firstFreeTrader($request->get('free_risk'));
        }

        if ($request->has('enabled_for')) {
            $mtGroup->enabledFor($request->get('enabled_for'));
        }

        if ($request->has('execution_type')) {
            $mtGroup->executionType($request->get('execution_type'));
        }

        if ($request->has('user_margin_call')) {
            $mtGroup->notifyMarginCall($request->get('user_margin_call'));
        }

        if ($request->has('display_name')) {
            $mtGroup->displayName($request->get('display_name'));
        }

        if ($request->has('name')) {
            $mtGroup->name($request->get('name'));
        }

        if ($request->has('stop_out_level')) {
            $mtGroup->stopOutLevel($request->get('stop_out_level'));
        }

        if ($request->has('group_tag_id')) {
            $tag_ids = $request->get('group_tag_id');
            $mtGroup->whereHas('groupTagCategory', function ($q) use ($tag_ids) {
                $q->whereIn('group_tag_id', $tag_ids);
            });
        }

        if ($request->has('country')) {
            $country_id = $request->get('country');
            $mtGroup->whereHas('offerAccountType', function ($c) use ($country_id) {
                $c->whereJsonContains('authorized_regions', ['all'])
                    ->orWhereJsonContains('authorized_regions', (string) $country_id);
            });
        }

        if ($request->has('allow_swap_free_request')) {
            $mtGroup->allowSwapFreeRequest($request->get('allow_swap_free_request'));
        }

        if ($request->has('default_on_register')) {
            $mtGroup->defaultOnRegister($request->get('default_on_register'));
        }

        if ($request->has('status')) {
            $mtGroup->status($request->get('status'));
        }

        if ($request->has('has_no_accounts')) {
            $mtGroup->hasNoAccounts($request->get('has_no_accounts'));
        }

        if ($request->has('has_ib_code')) {
            $mtGroup->hasIbCode($request->get('has_ib_code'));
        }

        if ($request->has('has_traction_group')) {
            $mtGroup->hasTractionReport();
        }

        if ($request->has('has_no_av_groups')) {
            $mtGroup->hasNoAvailableGroups($request->get('has_no_av_groups'));
        }

        if ($request->has('classification')) {
            $mtGroup->classification($request->get('classification'));
        }

        if ($request->has('trading_server_id')) {
            $mtGroup->where('trading_server_id', $request->get('trading_server_id'));
        }

        if ($request->has('has_covering_login')) {
            $mtGroup->whereNotNull('covering_login');
        }

        if ($request->has('covering_login')) {
            $mtGroup->where('covering_login', $request->get('covering_login'));
        }

        if ($request->has('internal_name')) {
            $internalName = $request->get('internal_name');
            $mtGroup->where('internal_name', 'like', "%$internalName%");
        }

        if ($request->has('has_group_type')) {
            $groupType = $request->get('has_group_type');
            $mtGroup->whereNotNull('mt_group_spec_id');
        }

        if ($request->has('incentive')) {
            $mtGroup->incentive($request->get('incentive'));
        }

        $mtGroup->with([
            'mtAccount:id,application_id,login',
            'affiliateWebsite.regulationEntity:id,name',
            'currency:id,code',
            'tradingPlatform:id,name',
            'tradingServer:id,display_name',
            'mtGroupAllocation:id,name',
        ])
            ->withCount('mtAccounts')
            ->withCount('appAvailableGroups')
            ->latest('id');

        if ($export) {
            $mtGroup->with([
                'groupTagCategory.groupTag:id,name',
            ]);

            return $mtGroup;
        }

        $mtGroup->with([
            'offerAccountType:id,internal_account_name',
        ]);

        $mtGroup = $mtGroup->paginate();

        $account_names = OfferAccountType::query()->pluck('internal_account_name', 'id')->toArray();

        $allocation_names = MtGroupAllocation::query()->pluck('name', 'id')->toArray();

        $tags = GroupTag::query()->pluck('name', 'id')->toArray();

        $tradingServers = resolve(TradingServerRepositoryInterface::class)->getAllPluckNameAndId();

        $trading_platforms = resolve(TradingPlatformRepositoryInterface::class)->getAllPluckNameAndId();

        $countries = resolve(CountryRepositoryInterface::class)->getAllCountriesPluckNameAndId();

        $currencies = resolve(CurrencyRepositoryInterface::class)->getAllTranslatedWalletable();

        $regulation_entities = resolve(RegulationEntityRepositoryInterface::class)->getAllActivePluckNameAndId();

        $changeLeverageOptions = MtGroupAllowLeverageOptions::cases();

        $mt_agent_ids = MtAccount::query()
        ->whereHas('mtGroup', function ($q) {
            $q->whereIn('account_type', MtGroup::AGENT_ACCOUNT_TYPES);
        })
        ->with([
            'mtGroup.tradingServer:id,display_name',
        ])
        ->get()
        ->map(function ($account) {
            return [
                'login' => $account->login,
                'login_id' => $account->id,
                'trading_server_name' => $account->mtGroup->tradingServer->display_name ?? null,
            ];
        })->toArray();

        $statuses = MtGroupEnum::toSelectArray();

        $enabled_for_statues = MtGroup::$enabled_for;

        $classifications = MtGroup::$classifications;

        return view('templates.crm.admin.mt_group.index', compact(
            'mtGroup',
            'trading_platforms',
            'mt_agent_ids',
            'account_types',
            'account_names',
            'currencies',
            'request',
            'allocation_names',
            'tags',
            'classifications',
            'countries',
            'regulation_entities',
            'tradingServers',
            'changeLeverageOptions',
            'statuses',
            'enabled_for_statues'
        ));
    }

    public function create()
    {
        $platform_types = TradingPlatform::query()->pluck('name', 'id')->toArray();

        $account_types = MtGroup::ACCOUNT_TYPES;

        $execution_types = MtGroup::EXECUTION_TYPES;

        $currencies = Currency::getCurrencies();

        $tags = GroupTag::all();

        $mt_accounts = MtAccount::query()->whereHas('mtGroup', function ($q) {
            $q->whereIn('account_type', ['agent', 'cash', 'whitelabel']);
        })->whereHas('application', function ($a) {
            $a->approved('2');
        })->with(['application.mainUser'])->get();

        $specs = OfferAccountType::all();

        $groupAllocations = MtGroupAllocation::get();

        $leverages = MtGroup::$leverages;

        $balances = MtGroup::$balances;

        $regulation_entities = RegulationEntity::query()->whereHas('affiliateWebsite')->withAggregate('affiliateWebsite', 'id')->get();

        $tradingServers = TradingServer::query()->active()->with(['tradingPlatform'])->get();

        $changeLeverageOptions = MtGroupAllowLeverageOptions::cases();

        $statuses = MtGroupEnum::toSelectArray();

        $classifications = MtGroup::$classifications;

        $enabled_for_statues = MtGroup::$enabled_for;

        return view('templates.crm.admin.mt_group.create', compact(
            'classifications',
            'mt_accounts',
            'platform_types',
            'account_types',
            'currencies',
            'specs',
            'groupAllocations',
            'execution_types',
            'leverages',
            'balances',
            'tags',
            'regulation_entities',
            'tradingServers',
            'changeLeverageOptions',
            'statuses',
            'enabled_for_statues'
        ));
    }

    public function store(Request $request)
    {
        $account_types = MtGroup::ACCOUNT_TYPES;
        $execution_types = MtGroup::EXECUTION_TYPES;

        $account_type = $request->get('account_type');
        $tradingServerId = $request->get('trading_server_id');

        $rules = [
            'name' => [
                'required',
                'string',
                'max:191',
                Rule::unique('mt_groups')->where(function ($query) use ($tradingServerId) {
                    return $query->where('trading_server_id', $tradingServerId)->whereNull('deleted_at');
                })
            ],
            'trading_platform_id' => [
                'required',
                'integer',
                'exists:trading_platforms,id,deleted_at,NULL',
                Rule::in(TradingServer::query()->where('id', $tradingServerId)->pluck('trading_platform_id')->toArray()),
            ],
            'trading_server_id' => [
                'required',
                'integer',
                'exists:trading_servers,id,deleted_at,NULL',
                function ($attribute, $value, $fail) use ($account_type, $tradingServerId) {
                    $tradingServerType = TradingServer::query()->where('id', $tradingServerId)->pluck('type')->first();
                    $types = (array) $account_type;
                    if ($tradingServerType == 'real') {
                        $types = MtGroup::LIVE_ACCOUNT_TYPES;
                    }

                    if (!in_array($tradingServerType, $types)) {
                        $fail(__('validation.invalid_trading_server_type_error'));
                    }
                },
            ],
            'affiliate_website_id' => 'required|integer|exists:affiliate_websites,id,deleted_at,NULL',
            'account_type' => 'required|in:' . implode(',', (array) $account_types),
            'currency_id' => 'required|numeric|exists:currencies,id,deleted_at,NULL',
            'mt_account_id' => 'nullable|integer|exists:mt_accounts,id,deleted_at,NULL',
            'ib_code' => 'nullable|integer',
            'mt_group_spec_id' => 'nullable|integer|exists:offer_account_types,id,deleted_at,NULL',
            'mt_group_allocation_id' => 'nullable|integer|exists:mt_group_allocations,id,deleted_at,NULL',
            'display_name' => 'required|string|max:191',
            'internal_name' => 'nullable|string|max:191',
            'notify_margin_call' => ['nullable', 'boolean', Rule::requiredIf(!in_array($request->account_type, ['demo']))],
            'margin_level_type' => 'nullable|required_if:notify_margin_call,1',
            'margin_level' => ['nullable', Rule::requiredIf($request->notify_margin_call == 1 && $request->margin_level_type == 'percentage'), 'min:0', 'max:100'],
            'margin_level_fixed' => ['nullable', Rule::requiredIf($request->notify_margin_call == 1 && $request->margin_level_type == 'fixed')],
            'notify_big_deposit' => ['nullable', 'boolean', Rule::requiredIf(!in_array($request->account_type, ['demo']))],
            'default_leverage' => 'required|numeric|min:1',
            'allow_change_leverage' => ['required' , 'integer' , Rule::enum(MtGroupAllowLeverageOptions::class)],
            'allow_leverage_on_reg' => 'required|boolean',
            'enabled_for' => ['required', 'integer', 'in:' . implode(',', (array) array_keys(MtGroup::$enabled_for))],
            'incentive' => [
                'required',
                'boolean',
            ],
            'cashback' => [
                'nullable',
                'boolean',
                Rule::requiredIf(!in_array($request->account_type, ['demo']) && auth()->user()->can('change-group-settings'))
            ],
            'first_free_trader' => [
                'nullable',
                'boolean',
                Rule::requiredIf(!in_array($request->account_type, ['demo']) && auth()->user()->can('change-group-settings'))
            ],
            'zero_risk_free_cutoff_date' => [
                'nullable',
                'date',
                'date_format:Y-m-d',
                Rule::requiredIf($request->first_free_trader == 1)
            ],
            'disable_inactive' => ['nullable', 'boolean', Rule::requiredIf(!in_array($request->account_type, ['demo']))],
            'allow_swap_free_request' => ['nullable', 'boolean', Rule::requiredIf(!in_array($request->account_type, ['demo']))],
            'leverages' => [
                'nullable',
                'array',
                Rule::requiredIf(
                    in_array($request->integer('allow_change_leverage'), [
                        MtGroupAllowLeverageOptions::YES_INSTANT->value,
                        MtGroupAllowLeverageOptions::YES_REQUEST->value,
                    ]) ||
                    $request->allow_leverage_on_reg == 1
                ),
            ],
            'execution_type' => 'required|in:' . implode(',', (array) $execution_types),
            'upload_document' => 'nullable|required_if:execution_type,request',
            'group_tag_ids' => 'nullable|exists:group_tags,id,deleted_at,NULL',
            'sync_accounts' => 'required|boolean',
            'covering_login' => ['nullable', 'numeric'],
            'balances' => ['nullable', 'array', Rule::requiredIf($request->account_type == 'demo')],
            'default_on_register' => 'required|boolean',
            'default_balance' => ['nullable', 'numeric',  Rule::in(MtGroup::$balances)],
            'report_to_traction' => ['nullable', 'boolean', Rule::requiredIf(!in_array($request->account_type, ['demo']))],
            'limit_account_count' => ['required', Rule::in(['0', '1'])],
            'status' => ['required', Rule::in(array_keys(MtGroupEnum::toSelectArray()))],
            'classification' => 'required|in:' . implode(',', MtGroup::$classifications),
        ];

        $mtGroup = $this->validate(request(), $rules);

        $groupData['name'] = $mtGroup['name'];
        $groupData['trading_platform_id'] = $mtGroup['trading_platform_id'];
        $groupData['trading_server_id'] = $mtGroup['trading_server_id'];
        $groupData['account_type'] = $mtGroup['account_type'];
        $groupData['currency_id'] = $mtGroup['currency_id'];
        $groupData['mt_group_allocation_id'] = $mtGroup['mt_group_allocation_id'] ?? null;
        $groupData['ib_code'] = !empty($mtGroup['mt_account_id']) ? $mtGroup['ib_code'] : null;
        $groupData['mt_group_spec_id'] = $mtGroup['mt_group_spec_id'] ?? null;
        $groupData['mt_account_id'] = empty($mtGroup['mt_group_spec_id']) ? $mtGroup['mt_account_id'] : null;
        $groupData['display_name'] = $mtGroup['display_name'];
        $groupData['internal_name'] = $mtGroup['internal_name'];
        $groupData['notify_margin_call'] = $mtGroup['notify_margin_call'] ?? 0;
        $groupData['margin_level_type'] = $mtGroup['margin_level_type'] ?? null;

        $margin_level = null;
        if ($groupData['margin_level_type'] == 'percentage') {
            $margin_level = $request->get('margin_level');
        } elseif ($groupData['margin_level_type'] == 'fixed') {
            $margin_level = $request->get('margin_level_fixed');
        }
        $groupData['margin_level'] = $margin_level;
        $groupData['notify_big_deposit'] = $mtGroup['notify_big_deposit'] ?? 0;
        $groupData['execution_type'] = $mtGroup['execution_type'];
        $groupData['allow_change_leverage'] = $mtGroup['allow_change_leverage'];
        $groupData['allow_leverage_on_reg'] = $mtGroup['allow_leverage_on_reg'];
        $groupData['allow_swap_free_request'] = $mtGroup['allow_swap_free_request'] ?? '0';
        $groupData['enabled_for'] = $mtGroup['enabled_for'];

        $groupData['cashback'] = $mtGroup['cashback'] ?? '0';
        $groupData['first_free_trader'] = $mtGroup['first_free_trader'] ?? 0;
        $groupData['zero_risk_free_cutoff_date'] = $mtGroup['zero_risk_free_cutoff_date'] ?? null;
        $groupData['disable_inactive'] = $mtGroup['disable_inactive'] ?? 0;
        $groupData['leverages'] = $mtGroup['leverages'] ?? null;
        $groupData['balances'] = $mtGroup['balances'] ?? null;
        $groupData['default_leverage'] = $mtGroup['default_leverage'] ?? null;
        $groupData['affiliate_website_id'] = $mtGroup['affiliate_website_id'] ?? null;
        $groupData['covering_login'] = $mtGroup['covering_login'] ?? null;
        $groupData['default_balance'] = $mtGroup['default_balance'] ?? null;
        $groupData['default_on_register'] = $mtGroup['default_on_register'] ?? false;
        $groupData['upload_document'] = $mtGroup['upload_document'] ?? '0';
        $groupData['sync_accounts'] = $mtGroup['sync_accounts'];
        $groupData['report_to_traction'] = $mtGroup['report_to_traction'] ?? '0';
        $groupData['limit_account_count'] = $mtGroup['limit_account_count'] ?? '0';
        $groupData['status'] = $mtGroup['status'];
        $groupData['classification'] = $mtGroup['classification'];
        $groupData['incentive'] = $mtGroup['incentive'];

        $mtGroup = MtGroup::query()->create($groupData);

        // handle traction groups in their database
        dispatch(new TRActionHandleGroup($mtGroup));

        $group_tags = [];
        if ($request->group_tag_ids) {
            foreach ($request->group_tag_ids as $group_tag_id) {
                $group_tags[] = [
                    'group_id' => $mtGroup->id,
                    'group_tag_id' => $group_tag_id,
                ];
            }
            $mtGroup->groupTagCategory()->createMany($group_tags);
        }

        $request->session()->flash('success', trans('content.added_successfully'));

        return redirect()->route('mt-groups.index');
    }

    public function show($id)
    {
        $readonly = null;
        if (!$this->user->can('edit-mt_group')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $readonly);
    }

    public function edit($id, $readonly = null)
    {
        $mtGroup = MtGroup::query()->findOrFail($id);

        $tags = GroupTag::all();

        $specs = OfferAccountType::all();

        $groupAllocations = MtGroupAllocation::query()->pluck('name', 'id')->toArray();

        $platform_types = TradingPlatform::query()->pluck('name', 'id')->toArray();

        $account_types = MtGroup::ACCOUNT_TYPES;

        $execution_types = MtGroup::EXECUTION_TYPES;

        $currencies = Currency::getCurrencies();

        $group_tags = $mtGroup->groupTagCategory->pluck('group_tag_id')->toArray();

        $mt_accounts = MtAccount::query()->whereHas('mtGroup', function ($q) {
            $q->whereIn('account_type', ['agent', 'cash', 'whitelabel']);
        })->whereHas('application', function ($a) {
            $a->approved('2');
        })->with([
            'application.mainUser'
        ])->get();

        $leverages = MtGroup::$leverages;

        $balances = MtGroup::$balances;

        $activities = new Collection();
        if ($this->user->can('access-mt-groups-activity-logs') && config('activitylog.enabled')) {
            $mtGroup->loadMissing([
                'activities.causer:id,first_name,last_name',
            ]);
            $activities = $mtGroup->activities->sortByDesc('id');
        }

        $regulation_entities = RegulationEntity::query()->whereHas('affiliateWebsite')->withAggregate('affiliateWebsite', 'id')->get();

        $tradingServers = TradingServer::query()
            ->where(function ($query) use ($mtGroup) {
                $query->active();
                $query->orWhere('id', $mtGroup->trading_server_id);
            })
            ->get();

        $comments = $mtGroup->comments()->with(['commenter', 'commentLog']);
        if (in_array(auth()->user()?->role?->name, Comment::$following_roles)) {
            $comments = $comments->withTrashed();
        }

        $changeLeverageOptions = MtGroupAllowLeverageOptions::cases();

        $statuses = MtGroupEnum::toSelectArray();

        $enabled_for_statues = MtGroup::$enabled_for;

        $classifications = MtGroup::$classifications;

        return view('templates.crm.admin.mt_group.edit', compact(
            'classifications',
            'mtGroup',
            'mt_accounts',
            'platform_types',
            'account_types',
            'currencies',
            'specs',
            'groupAllocations',
            'readonly',
            'execution_types',
            'leverages',
            'balances',
            'tags',
            'group_tags',
            'activities',
            'regulation_entities',
            'tradingServers',
            'comments',
            'changeLeverageOptions',
            'statuses',
            'enabled_for_statues'
        ));
    }

    public function update(Request $request, $id)
    {
        $mtGroup = MtGroup::findOrFail($id);

        $account_types = MtGroup::ACCOUNT_TYPES;
        $execution_types = MtGroup::EXECUTION_TYPES;
        $account_type = $request->get('account_type');
        $trading_platform_id = $request->get('trading_platform_id');
        $tradingServerId = $request->integer('trading_server_id');

        $rules = [
            'name' => [
                'required',
                'string',
                'max:191',
                Rule::unique('mt_groups')->where(function ($query) use ($tradingServerId) {
                    return $query->where('trading_server_id', $tradingServerId)->whereNull('deleted_at');
                })
                ->ignore($mtGroup->id),
            ],
            'trading_platform_id' => [
                'required',
                'integer',
                'exists:trading_platforms,id,deleted_at,NULL',
                Rule::in(TradingServer::query()->where('id', $tradingServerId)->pluck('trading_platform_id')->toArray()),
            ],
            'trading_server_id' => [
                'required',
                'integer',
                'exists:trading_servers,id,deleted_at,NULL',
                function ($attribute, $value, $fail) use ($mtGroup, $tradingServerId) {
                    if (!auth()->user()->isAdmin() && $mtGroup->trading_server_id !== $tradingServerId && $mtGroup->mtAccounts?->count() > 0) {
                        $fail(__('content.mt_group_has_accounts_error'));
                    }
                },
                function ($attribute, $value, $fail) use ($account_type, $tradingServerId) {
                    $tradingServerType = TradingServer::query()->where('id', $tradingServerId)->pluck('type')->first();
                    $types = (array) $account_type;
                    if ($tradingServerType == 'real') {
                        $types = MtGroup::LIVE_ACCOUNT_TYPES;
                    }
                    if (!in_array($tradingServerType, $types)) {
                        $fail(__('validation.invalid_trading_server_type_error'));
                    }
                },
            ],
            'affiliate_website_id' => 'required|exists:affiliate_websites,id,deleted_at,NULL',
            'account_type' => 'required|in:' . implode(',', (array) $account_types),
            'mt_account_id' => 'nullable|integer|exists:mt_accounts,id,deleted_at,NULL',
            'currency_id' => 'required|numeric|exists:currencies,id,deleted_at,NULL',
            'ib_code' => 'nullable|integer',
            'mt_group_spec_id' => 'nullable|integer|exists:offer_account_types,id,deleted_at,NULL',
            'mt_group_allocation_id' => 'nullable|integer|exists:mt_group_allocations,id',
            'display_name' => 'required|string|max:191',
            'internal_name' => 'nullable|string|max:191',
            'notify_margin_call' => ['nullable', 'boolean', Rule::requiredIf(!in_array($request->account_type, ['demo']))],
            'margin_level_type' => 'nullable|required_if:notify_margin_call,1',
            'margin_level' => ['nullable', Rule::requiredIf($request->notify_margin_call == 1 && $request->margin_level_type == 'percentage'), 'min:0', 'max:100'],
            'margin_level_fixed' => ['nullable', Rule::requiredIf($request->notify_margin_call == 1 && $request->margin_level_type == 'fixed')],
            'notify_big_deposit' => ['nullable', 'boolean', Rule::requiredIf(!in_array($request->account_type, ['demo']))],
            'default_leverage' => 'required|numeric|min:1',
            'allow_change_leverage' => ['required' , 'integer' , Rule::enum(MtGroupAllowLeverageOptions::class)],
            'allow_swap_free_request' => ['nullable', 'boolean', Rule::requiredIf(!in_array($request->account_type, ['demo']))],
            'allow_leverage_on_reg' => 'required|boolean',
            'enabled_for' => ['required', 'integer', 'in:' . implode(',', (array) array_keys(MtGroup::$enabled_for))],
            'incentive' => [
                'required',
                'boolean',
            ],
            'cashback' => [
                'nullable',
                'boolean',
                Rule::requiredIf(!in_array($request->account_type, ['demo']) && auth()->user()->can('change-group-settings'))
            ],
            'first_free_trader' => [
                'nullable',
                'boolean',
                Rule::requiredIf(!in_array($request->account_type, ['demo']) && auth()->user()->can('change-group-settings'))
            ],
            'zero_risk_free_cutoff_date' => [
                'nullable',
                'date',
                'date_format:Y-m-d',
                Rule::requiredIf($request->first_free_trader == 1)
            ],
            'disable_inactive' => ['nullable', 'boolean', Rule::requiredIf(!in_array($request->account_type, ['demo']))],
            'leverages' => [
                'nullable',
                'array',
                Rule::requiredIf(
                    in_array($request->integer('allow_change_leverage'), [
                        MtGroupAllowLeverageOptions::YES_INSTANT->value,
                        MtGroupAllowLeverageOptions::YES_REQUEST->value,
                    ]) ||
                    $request->allow_leverage_on_reg == 1
                ),
            ],
            'execution_type' => 'required|in:' . implode(',', (array) $execution_types),
            'upload_document' => 'nullable|required_if:execution_type,request',
            'group_tag_ids' => 'nullable|exists:group_tags,id,deleted_at,NULL',
            'sync_accounts' => 'required|boolean',
            'covering_login' => ['nullable', 'numeric'],
            'balances' => ['nullable', 'array', Rule::requiredIf($request->account_type == 'demo')],
            'default_on_register' => 'required|boolean',
            'default_balance' => ['nullable', 'numeric',  Rule::in(MtGroup::$balances)],
            'report_to_traction' => ['required', 'boolean'],
            'limit_account_count' => ['required', Rule::in(['0', '1'])],
            'status' => ['required', Rule::in(array_keys(MtGroupEnum::toSelectArray()))],
            'classification' => 'required|in:' . implode(',', MtGroup::$classifications),
        ];

        $this->validate(request(), $rules);

        $mtGroup->name = $request->get('name');
        $mtGroup->display_name = $request->get('display_name');
        $mtGroup->internal_name = $request->get('internal_name');
        $mtGroup->trading_platform_id = $trading_platform_id;
        $mtGroup->trading_server_id = $tradingServerId;
        $mtGroup->account_type = $account_type;
        $mtGroup->currency_id = $request->get('currency_id');
        $mtGroup->mt_group_spec_id = $request->get('mt_group_spec_id') ?? null;
        $mtGroup->mt_account_id = empty($request->get('mt_group_spec_id')) ? $request->get('mt_account_id') : null;
        $mtGroup->ib_code = !empty($request->get('mt_account_id')) ? $request->get('ib_code') : null;
        $mtGroup->mt_group_allocation_id = $request->get('mt_group_allocation_id');
        $mtGroup->notify_margin_call = $request->get('notify_margin_call') ?? 0;
        $mtGroup->margin_level_type = $request->get('margin_level_type') ?? null;

        $margin_level = null;
        if ($mtGroup->notify_margin_call == 0) {
            $mtGroup->margin_level = null;
            $mtGroup->margin_level_type = null;
        } else {
            if ($mtGroup->margin_level_type == 'percentage') {
                $margin_level = $request->get('margin_level');
            } elseif ($mtGroup->margin_level_type == 'fixed') {
                $margin_level = $request->get('margin_level_fixed');
            }

            $mtGroup->margin_level = $margin_level;
        }

        $mtGroup->notify_big_deposit = $request->get('notify_big_deposit') ?? 0;
        $mtGroup->execution_type = $request->get('execution_type');

        if ($mtGroup->execution_type == 'instant') {
            $upload_document = '0';
        } else {
            $upload_document = $request->get('upload_document');
        }
        $mtGroup->upload_document = $upload_document;
        $mtGroup->allow_change_leverage = $request->get('allow_change_leverage');
        $mtGroup->allow_leverage_on_reg = $request->get('allow_leverage_on_reg');
        $mtGroup->allow_swap_free_request = $request->get('allow_swap_free_request') ?? '0';
        $mtGroup->enabled_for = $request->get('enabled_for');
        if ($request->has('cashback')) {
            $mtGroup->cashback = $request->get('cashback') ?? '0';
        }
        if ($request->has('first_free_trader')) {
            $mtGroup->first_free_trader = $request->get('first_free_trader') ?? 0;
            $mtGroup->zero_risk_free_cutoff_date = $request->get('first_free_trader')
                ? $request->get('zero_risk_free_cutoff_date')
                : null;
        }
        $mtGroup->disable_inactive = $request->get('disable_inactive') ?? 0;
        $mtGroup->leverages = $request->get('leverages');
        $mtGroup->balances = $request->get('balances');
        $mtGroup->default_leverage = $request->get('default_leverage');
        $mtGroup->affiliate_website_id = $request->get('affiliate_website_id');
        $mtGroup->covering_login = $request->get('covering_login') ?? null;
        $mtGroup->default_balance = $request->get('default_balance') ?? null;
        $mtGroup->default_on_register = $request->get('default_on_register') ?? null;
        $mtGroup->sync_accounts = $request->get('sync_accounts');
        $mtGroup->report_to_traction = $request->get('report_to_traction') ?? '0';
        $mtGroup->limit_account_count = $request->get('limit_account_count') ?? '0';
        $mtGroup->status = $request->get('status');
        $mtGroup->classification = $request->get('classification') ?? null;
        $mtGroup->incentive = $request->get('incentive') ? true : false;

        // handle traction groups in their database
        if ($mtGroup->getOriginal('report_to_traction') != $mtGroup->report_to_traction) {
            dispatch(new TRActionHandleGroup($mtGroup));
        }

        $mtGroup->save();

        resolve(CacheHelper::class)->flushTags([
            'legal_forms_cache'
        ]);

        $old_tags = $mtGroup->groupTagCategory->pluck('group_tag_id')->toArray();
        $new_tags = array_diff($request->group_tag_ids ?? [], $old_tags);
        $deleted_tags = array_diff($old_tags, $request->group_tag_ids ?? []);
        GroupTagCategory::query()->where('group_id', $mtGroup->id)->whereIn('group_tag_id', $deleted_tags)->delete();

        $group_tags = [];
        if ($request->group_tag_ids) {
            foreach ($new_tags as $group_tag_id) {
                $group_tags[] = [
                    'group_id' => $mtGroup->id,
                    'group_tag_id' => $group_tag_id,
                ];
            }
            $mtGroup->groupTagCategory()->createMany($group_tags);
        }

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->route('mt-groups.index');
    }

    public function destroy(Request $request, $id)
    {
        $mtGroup = MtGroup::findOrFail($id);

        if ($mtGroup->mtAccounts->count() == 0) {
            $mtGroup->delete();

            resolve(CacheHelper::class)->flushTags([
                'legal_forms_cache'
            ]);

            session()->flash('success', trans('content.deleted_successfully'));
        } else {
            // remove the group from traction database
            $mtGroup->report_to_traction = false;
            dispatch(new TRActionHandleGroup($mtGroup));

            $request->session()->flash('fail', trans('content.500_error_page'));
        }
    }

    public function export(Request $request)
    {
        try {
            $query = $this->index(request: $request, export: true);

            ProcessDataExportJob::dispatch(
                exportType: 'mt_groups',
                baseQuery: $query->toSql(),
                bindings: $query->getBindings(),
                filters: $request->all(),
                user: auth()->user(),
                fileName: 'MetaTrader Groups'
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

    public function getMtGroupsList(Request $request)
    {
        $selected_mt_groups = [];

        $platform = $request->get('trading_platform_id');
        $currency = $request->get('currency_id');

        $mt_groups = MtGroup::query();

        if ($request->get('order_id') && $order = Order::find($request->get('order_id'))) {
            $extra_data = $order?->extra_data;
            $selected_mt_groups = $extra_data['mt_group'] ?? null;
        }

        if ($platform) {
            $mt_groups->where('trading_platform_id', $platform);
        }

        if ($currency) {
            $mt_groups->where('currency_id', $currency);
        }

        $mt_groups = $mt_groups->whereNull('mt_account_id')
            ->where('account_type', 'real')
            ->pluck('name', 'id')
            ->toArray();

        return response([
            'selected_mt_groups' => $selected_mt_groups,
            'mt_groups' => $mt_groups,
        ]);
    }

    public function getMtGroupsListByAgent(Request $request)
    {
        $platform = $request->get('trading_platform_id');
        $agent_number = $request->get('agent_number');

        $available_mt_groups = MtGroup::query()
            ->active()
            ->where('trading_platform_id', $platform)
            ->whereHas('mtAccount', function ($q) use ($agent_number) {
                $q->where('login', $agent_number);
            })
            ->where('account_type', 'real')
            ->pluck('name', 'id')
            ->toArray();

        return response([
            'available_mt_groups' => $available_mt_groups,
        ]);
    }

    public function getMtGroupsListPerCurrency(Request $request)
    {
        $currency = $request->currency_id;
        $selected_mt_groups = null;

        if ($request->order_id && $order = Order::find($request->get('order_id'))) {
            $extra_data = $order?->extra_data;
            $selected_mt_groups = $extra_data['mt_group'] ?? null;
        }

        if ($currency) {
            $mt_groups = MtGroup::query()
                ->where('currency_id', $currency)
                ->where('account_type', 'real')
                ->with(['tradingPlatform'])
                ->get()->map(function ($item) {
                    return [
                        'id' => $item->id,
                        'name' => '(' . $item->tradingPlatform->name . ')' . ' ' . $item->name,
                    ];
                })->pluck('name', 'id')->toArray();

            return response([
                'selected_mt_groups' => $selected_mt_groups,
                'mt_groups' => $mt_groups,
            ]);
        }
    }

    public function clone(Request $request, $id)
    {
        $group = MtGroup::findOrFail($id);

        $attributes = $group->getAttributes();
        unset($attributes['id'], $attributes['created_at'], $attributes['updated_at'], $attributes['deleted_at']);

        $attributes['name'] = 'Cloned ' . $group->name;
        $attributes['display_name'] = 'Cloned ' . $group->display_name;

        MtGroup::query()->create((array) $attributes);

        $request->session()->flash('success', trans('content.added_successfully'));

        return redirect()->back();
    }
}
