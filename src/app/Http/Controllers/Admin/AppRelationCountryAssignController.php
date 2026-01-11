<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\AppRelationCountryAssign;
use App\Models\AppType;
use App\Models\Country;
use App\Models\Language;
use App\Models\MtGroup;
use App\Models\Referral;
use App\Models\RegulationEntity;
use App\Models\Role;
use Illuminate\Http\Request;

class AppRelationCountryAssignController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request)
    {
        $appRelations = AppRelationCountryAssign::query();

        if ($request->has('entity_id')) {
            $appRelations->entityId($request->get('entity_id'));
        }

        if ($request->has('assign_role')) {
            $appRelations->role($request->get('assign_role'));
        }

        if ($request->has('country_id')) {
            $appRelations->countryId($request->get('country_id'));
        }

        if ($request->has('citizenship_id')) {
            $appRelations->citizenId($request->get('citizenship_id'));
        }

        if ($request->has('lead_source')) {
            $appRelations->leadSourceId($request->get('lead_source'));
        }

        if ($request->has('referral')) {
            $appRelations->referralExists($request->get('referral'));
        }

        $appRelations = $appRelations->with([
            'parentApp.mainUser',
        ])
        ->latest('id')
        ->paginate();

        $countries = Country::query()->pluck('country_code', 'id')->toArray();

        $entities = RegulationEntity::query()->pluck('name', 'id')->toArray();

        $languages = Language::query()->pluck('name', 'id')->toArray();

        $account_managers = Application::getAllAccountManagerApplications()->pluck('full_name', 'application_id')->toArray();

        $app_types = AppType::query()->whereIn('name', AppType::$registrable)->pluck('display_name', 'id')->toArray();

        $lead_sources = Referral::query()->pluck('name', 'id')->toArray();

        return view('templates.crm.admin.app_relation_country_assign.index', compact(
            'languages',
            'appRelations',
            'countries',
            'account_managers',
            'entities',
            'app_types',
            'lead_sources',
            'request',
        ));
    }

    public function create()
    {
        $countries = Country::query()->pluck('name', 'id')->toArray();

        $languages = Language::query()->whereJsonLength('websites', '>', 0)->pluck('name', 'id')->toArray();

        $citizenships = Country::query()->pluck('nationality', 'id')->toArray();

        $app_types = AppType::query()->whereIn('name', AppType::$registrable)->pluck('display_name', 'id')->toArray();

        $entities = RegulationEntity::query()->pluck('name', 'id')->toArray();

        $mt_groups = MtGroup::query()->where('account_type', 'real')->with(['mtAccount', 'currency', 'tradingPlatform'])->get();

        $applications = Application::getAllActiveApplications();

        $parent_app_ids = $applications->whereHas('user', function ($u) {
            $u->whereHas('role', function ($r) {
                $r->whereIn('name', array_merge(Role::$agent_roles, Role::$account_manager_roles, Role::$referral_roles, Role::$customer_services));
            });
        })->get();

        $account_manager_ids = $applications->whereHas('user', function ($u) {
            $u->whereHas('role', function ($r) {
                $r->whereIn('name', array_merge(Role::$account_manager_roles, Role::$customer_services));
            });
        })->get();

        $assign_roles = AppRelationCountryAssign::$assign_roles;

        $relation_types = AppRelationCountryAssign::$relation_types;

        $lead_sources = Referral::query()->pluck('name', 'id')->toArray();

        return view('templates.crm.admin.app_relation_country_assign.create', compact(
            'languages',
            'countries',
            'parent_app_ids',
            'assign_roles',
            'account_manager_ids',
            'mt_groups',
            'citizenships',
            'entities',
            'app_types',
            'relation_types',
            'lead_sources'
        ));
    }

    public function store(Request $request)
    {
        $appRelation = $this->validate(request(), [
            'country_ids' => 'required|array',
            'country_ids.*' => 'required|numeric|exists:countries,id,deleted_at,NULL',
            'referral_ids' => 'required|array',
            'referral_ids.*' => 'required|numeric|exists:referrals,id,deleted_at,NULL',
            'assign_role' => 'required',
            'citizenship_ids' => 'required|array',
            'citizenship_ids.*' => 'required|numeric|exists:countries,id,deleted_at,NULL',
            'language_ids' => 'required|array',
            'language_ids.*' => 'required|numeric|exists:languages,id,deleted_at,NULL',
            'mt_group_ids' => 'nullable|array',
            'mt_group_ids.*' => 'nullable|numeric|exists:mt_groups,id,deleted_at,NULL',
            'app_type_ids' => 'required|array',
            'app_type_ids.*' => 'required|numeric|exists:app_types,id,deleted_at,NULL',
            'application_ids' => 'nullable|array',
            'application_ids.*' => 'nullable|numeric|exists:applications,id,deleted_at,NULL',
            'parent_app_id' => 'nullable|numeric|exists:applications,id,deleted_at,NULL',
            'entities' => 'required|array',
            'entities.*' => 'required|numeric|exists:regulation_entities,id,deleted_at,NULL',
            'relation_type' => 'required|string|in:' . implode(',', array_keys(AppRelationCountryAssign::$relation_types)),
        ]);

        AppRelationCountryAssign::query()->create($appRelation);

        $request->session()->flash('success', trans('content.added_successfully'));

        return redirect()->route('app-relation-country-assigns.index');
    }

    public function show($id)
    {
        $readonly = null;
        if (!$this->user->can('edit-app_relation_country_assign')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $readonly);
    }

    public function edit($id, $readonly = null)
    {
        $appRelation = AppRelationCountryAssign::findOrFail($id);

        $countries = Country::query()->pluck('name', 'id')->toArray();

        $languages = Language::query()->whereJsonLength('websites', '>', 0)->pluck('name', 'id')->toArray();

        $citizenships = Country::query()->pluck('nationality', 'id')->toArray();

        $app_types = AppType::query()->whereIn('name', AppType::$registrable)->pluck('display_name', 'id')->toArray();

        $mt_groups = MtGroup::query()->where('account_type', 'real')->with(['mtAccount', 'currency', 'tradingPlatform'])->get();

        $applications = Application::getAllActiveApplications();

        $entities = RegulationEntity::query()->pluck('name', 'id')->toArray();

        $parent_app_ids = $applications->whereHas('user', function ($u) {
            $u->whereHas('role', function ($r) {
                $r->whereIn('name', array_merge(Role::$agent_roles, Role::$account_manager_roles, Role::$referral_roles, Role::$customer_services));
            });
        })->get();

        $account_manager_ids = $applications->whereHas('user', function ($u) {
            $u->whereHas('role', function ($r) {
                $r->whereIn('name', array_merge(Role::$account_manager_roles, Role::$customer_services));
            });
        })->get();

        $assign_roles = AppRelationCountryAssign::$assign_roles;

        $relation_types = AppRelationCountryAssign::$relation_types;

        $lead_sources = Referral::query()->pluck('name', 'id')->toArray();

        return view('templates.crm.admin.app_relation_country_assign.edit', compact(
            'languages',
            'countries',
            'mt_groups',
            'appRelation',
            'assign_roles',
            'parent_app_ids',
            'account_manager_ids',
            'readonly',
            'entities',
            'citizenships',
            'app_types',
            'relation_types',
            'lead_sources'
        ));
    }

    public function update(Request $request, $id)
    {
        $appRelation = AppRelationCountryAssign::findOrFail($id);

        $validation = $this->validate(request(), [
            'country_ids' => 'required|array',
            'country_ids.*' => 'required|numeric|exists:countries,id,deleted_at,NULL',
            'referral_ids' => 'required|array',
            'referral_ids.*' => 'required|numeric|exists:referrals,id,deleted_at,NULL',
            'citizenship_ids' => 'required|array',
            'assign_role' => 'required',
            'citizenship_ids.*' => 'required|numeric|exists:countries,id,deleted_at,NULL',
            'mt_group_ids' => 'nullable|array',
            'mt_group_ids.*' => 'nullable|numeric|exists:mt_groups,id,deleted_at,NULL',
            'app_type_ids' => 'required|array',
            'app_type_ids.*' => 'required|numeric|exists:app_types,id,deleted_at,NULL',
            'application_ids' => 'nullable|array',
            'application_ids.*' => 'nullable|numeric|exists:applications,id,deleted_at,NULL',
            'parent_app_id' => 'nullable|numeric|exists:applications,id,deleted_at,NULL',
            'entities' => 'required|array',
            'entities.*' => 'required|numeric|exists:regulation_entities,id,deleted_at,NULL',
            'language_ids' => 'required|array',
            'language_ids.*' => 'required|numeric|exists:languages,id,deleted_at,NULL',
            'relation_type' => 'required|string|in:' . implode(',', array_keys(AppRelationCountryAssign::$relation_types)),
        ]);

        $appRelation->application_ids = $validation['application_ids'] ?? null;
        $appRelation->mt_group_ids = $validation['mt_group_ids'] ?? null;
        $appRelation->app_type_ids = $validation['app_type_ids'] ?? null;
        $appRelation->entities = $validation['entities'] ?? null;
        $appRelation->country_ids = $validation['country_ids'];
        $appRelation->referral_ids = $validation['referral_ids'];
        $appRelation->citizenship_ids = $validation['citizenship_ids'];
        $appRelation->language_ids = $validation['language_ids'];
        $appRelation->assign_role = $validation['assign_role'];
        $appRelation->parent_app_id = $validation['parent_app_id'];
        $appRelation->relation_type = $validation['relation_type'];
        $appRelation->save();

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->route('app-relation-country-assigns.index');
    }

    public function destroy(Request $request, $id)
    {
        $appRelation = AppRelationCountryAssign::findOrFail($id);
        $appRelation->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }
}
