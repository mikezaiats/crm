<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Jobs\ProcessDataExportJob;
use App\Models\AffiliateWebsite;
use App\Models\ErrorLog;
use App\Models\MtGroup;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use App\Repositories\Interfaces\CountryRepositoryInterface;
use Exception;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request, $export = 0)
    {
        $roles = Role::query();

        if ($request->has('name')) {
            $roles->name($request->get('name'));
        }

        if ($request->has('display_name')) {
            $roles->displayName($request->get('display_name'));
        }

        if ($request->has('notification_email')) {
            $roles->notificationEmail($request->get('notification_email'));
        }

        if ($request->has('permission')) {
            $roles->permission($request->get('permission'));
        }

        if ($request->has('data_encryption')) {
            $roles->dataEncryption($request->get('data_encryption'));
        }

        if ($request->has('has_authorized_regions')) {
            $roles->hasAuthorizedRegions();
        }

        $roles->withCount('users')->withCount('activeUsers') ->latest('id');

        if ($export) {
            return $roles;
        }

        $roles = $roles->paginate();

        $permissions = Permission::query()->pluck('name', 'permission')->toArray();

        return view('templates.crm.admin.role.index', compact('roles', 'request', 'permissions'));
    }

    public function create()
    {
        $all_permissions = Permission::all();

        $permission_arr = [];
        foreach ($all_permissions as $permission) {
            $permission_arr[$permission->table][$permission->permission] = $permission->description ?? null;
        }

        $all_countries = resolve(CountryRepositoryInterface::class)->getAllCountriesGroupedByRegion();

        $all_groups = MtGroup::getGroupsAllocationBased();

        $settings = Role::ROLE_SETTINGS;

        $roles = Role::query()->orderBy('name')->get();

        $all_websites = AffiliateWebsite::all();

        $account_managers = User::getAllAccountManagerUsers();

        return view('templates.crm.admin.role.create', compact(
            'permission_arr',
            'all_countries',
            'settings',
            'roles',
            'all_websites',
            'all_groups',
            'account_managers',
        ));
    }

    public function clone(Request $request, $id)
    {
        $role = Role::findOrFail($id);

        $attributes = $role->getAttributes();
        unset($attributes['id'], $attributes['created_at'], $attributes['updated_at'], $attributes['deleted_at']);

        $attributes['display_name'] = 'Cloned ' . $role->display_name;
        $attributes['website_ids'] = $role->website_ids;
        $attributes['ip_addresses'] = $role->ip_addresses;
        $attributes['managed_roles'] = $role->managed_roles;

        Role::query()->create((array) $attributes);

        $request->session()->flash('success', trans('content.added_successfully'));

        return redirect()->route('roles.index');
    }

    public function store(Request $request)
    {
        $role = $this->validate(request(), [
            'name' => 'required|string|max:191',
            'display_name' => 'required|string|max:191',
            'ip_addresses' => 'nullable|string',
            'is_department' => 'required|in:0,1',
            'is_manager' => 'required|in:0,1',
            'registrable' => 'required|in:0,1',
            'department_email' => 'nullable|email|max:191',
            'authorized_regions' => 'nullable|array',
            'managed_roles' => 'nullable|array',
            'authorized_ams' => 'nullable|array',
            'website_ids' => 'nullable|array',
        ]);

        $role['permissions'] = json_encode($request['permissions'] ?? []);
        $role['is_department'] = $request['is_department'] ?? 0;

        $ip_addresses = [];
        if (!blank($request->get('ip_addresses'))) {
            $ip_addresses = explode(',', str_replace(' ', '', $request->get('ip_addresses'))) ?? [];
        }
        $role['ip_addresses'] = $ip_addresses;
        $role['is_manager'] = $request['is_manager'] ?? 0;
        $role['registrable'] = $request['registrable'] ?? 0;
        $role['authorized_regions'] = json_encode($request['authorized_regions'] ?? []);
        $role['authorized_roles'] = json_encode($request['authorized_roles'] ?? []);
        $role['settings'] = json_encode($request['settings'] ?? []);
        $role['website_ids'] = $request->get('website_ids') ?? [];
        $role['managed_roles'] = $request->get('managed_roles') ?? [];
        $role['authorized_ams'] = $request->get('authorized_ams') ?? [];

        Role::query()->create($role);

        $request->session()->flash('success', trans('content.added_successfully'));

        return redirect()->route('roles.index');
    }

    public function show($id, $locale = null)
    {
        if (!$locale) {
            $locale = locale();
        }

        $readonly = null;
        if (!$this->user->can('edit-role')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $locale, $readonly);
    }

    public function edit($id, $locale = 'en', $readonly = null)
    {
        $role = Role::findOrFail($id);

        $role->translationObject($locale);
        $role_permissions = json_decode($role->permissions);
        $role_settings = json_decode($role->settings);
        $authorized_roles = json_decode($role->authorized_roles);

        $all_permissions = Permission::all();

        $permission_arr = [];
        foreach ($all_permissions as $permission) {
            $permission_arr[$permission->table][$permission->permission] = $permission->description ?? null;
        }

        $enabled_countries = json_decode($role->authorized_regions);

        $obj = new Role();
        $translatable_fields = $obj->getTranslatable();

        $all_countries = resolve(CountryRepositoryInterface::class)->getAllCountriesGroupedByRegion();

        $all_groups = MtGroup::getGroupsAllocationBased();

        $settings = Role::ROLE_SETTINGS;

        $roles = Role::query()->orderBy('name')->get();

        $all_websites = AffiliateWebsite::all();

        $account_managers = User::getAllAccountManagerUsers();

        return view('templates.crm.admin.role.edit', compact(
            'role',
            'roles',
            'permission_arr',
            'role_permissions',
            'role_settings',
            'authorized_roles',
            'enabled_countries',
            'translatable_fields',
            'all_countries',
            'all_groups',
            'settings',
            'readonly',
            'all_websites',
            'account_managers'
        ));
    }

    public function update(Request $request, $id)
    {
        $role = Role::with(['users'])->findOrFail($id);

        $rules = [
            'display_name' => 'required|string|max:191',
            'ip_addresses' => 'nullable|string',
        ];

        if ($request->get('locale') == config('app.fallback_locale')) {
            $rules['name'] = 'required|string|max:191';
            $rules['department_email'] = 'nullable|email';
            $rules['settings'] = 'nullable';
            $rules['authorized_regions'] = 'nullable|array';
            $rules['website_ids'] = 'nullable|array';
            $rules['managed_roles'] = 'nullable|array';
            $rules['authorized_ams'] = 'nullable|array';
            $rules['is_department'] = 'required|in:0,1';
            $rules['is_manager'] = 'required|in:0,1';
            $rules['registrable'] = 'required|in:0,1';
        }

        $this->validate(request(), $rules);

        $role_settings = $request->get('settings');
        $role->name = $request->get('name');
        $role->display_name = $request->get('display_name');
        $role->is_department = $request->get('is_department') ?? 0;

        $ip_addresses = [];
        if (!blank($request->get('ip_addresses'))) {
            $ip_addresses = explode(',', str_replace(' ', '', $request->get('ip_addresses'))) ?? [];
        }
        $role->ip_addresses = $ip_addresses;
        $role->is_manager = $request->get('is_manager') ?? 0;
        $role->registrable = $request->get('registrable') ?? 0;
        $role->department_email = $request->get('department_email');
        $role->permissions = json_encode($request->get('permissions') ?? []);
        $role->settings = json_encode($role_settings ?? []);
        $role->locale = $request->get('locale');
        $role->website_ids = $request->get('website_ids') ?? [];
        $role->authorized_roles = json_encode($request->get('authorized_roles') ?? []);
        $role->managed_roles = $request->get('managed_roles') ?? [];
        $role->authorized_ams = $request->get('authorized_ams') ?? [];

        if (is_array($role_settings) && in_array('has_authorized_regions', $role_settings)) {
            $authorized_regions = $request->get('authorized_regions');
        }
        $role->authorized_regions = $authorized_regions ?? [];

        $role->save();

        foreach ($role->users as $user) {
            cache()->forget('permissions_for_user_' . $user->id);
        }

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->back();
    }

    public function destroy(Request $request, $id)
    {
        $role = Role::withCount('users')->findOrFail($id);

        if ($role->users_count == 0) {
            $role->delete();

            session()->flash('success', trans('content.deleted_successfully'));
        } else {
            session()->flash('fail', trans('content.request_failed'));
        }
    }

    public function export(Request $request)
    {
        try {
            $query = $this->index(request: $request, export: true);

            ProcessDataExportJob::dispatch(
                exportType: 'roles',
                baseQuery: $query->toSql(),
                bindings: $query->getBindings(),
                filters: $request->all(),
                user: auth()->user(),
                fileName: 'Roles Data',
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
