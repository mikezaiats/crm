<?php

namespace App\Http\Controllers\Admin;

use Exception;
use App\Models\ErrorLog;
use App\Models\Permission;
use Illuminate\Http\Request;
use App\Jobs\ProcessDataExportJob;
use App\Http\Controllers\Controller;

class PermissionController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request, $export = 0)
    {
        $permissions = Permission::query();

        if ($request->has('table')) {
            $permissions->table($request->get('table'));
        }

        if ($request->has('permission')) {
            $permissions->permission($request->get('permission'));
        }

        $permissions = $permissions->latest('id');

        if ($export) {
            return $permissions;
        }

        $permissions = $permissions->paginate();

        $tables = Permission::query()->distinct('table')->pluck('table')->toArray();

        return view('templates.crm.admin.permission.index', compact('permissions', 'tables', 'request'));
    }

    public function export(Request $request)
    {
        try {
            $query = $this->index(request: $request, export: true);

            ProcessDataExportJob::dispatch(
                exportType: 'permissions',
                baseQuery: $query->toSql(),
                bindings: $query->getBindings(),
                filters: $request->all(),
                user: auth()->user(),
                fileName: 'Permissions Report'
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

    public function create()
    {
        $tables = [];
        $models_config = config('adminroutes.config');
        foreach ($models_config as $config) {
            $tables[] = $config['table'];
        }

        return view('templates.crm.admin.permission.create', compact('tables'));
    }

    public function store(Request $request)
    {
        $permission = $this->validate(request(), [
            'permission' => 'required|unique:permissions,permission,NULL,id,deleted_at,NULL',
            'name' => 'required|string|max:191',
            'table' => 'nullable|string|max:191',
            'description' => 'nullable|string|max:5000',
        ]);

        Permission::query()->create($permission);

        $request->session()->flash('success', trans('content.added_successfully'));

        return redirect()->route('permissions.index');
    }

    public function show($id)
    {
        $readonly = null;
        if (!$this->user->can('edit-permission')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $readonly);
    }

    public function edit($id, $readonly = null)
    {
        $permission = Permission::findOrFail($id);

        $tables = [];
        $models_config = config('adminroutes.config');
        foreach ($models_config as $config) {
            $tables[] = $config['table'];
        }

        return view('templates.crm.admin.permission.edit', compact('permission', 'tables', 'readonly'));
    }

    public function update(Request $request, $id)
    {
        $permission = Permission::findOrFail($id);

        $rules = [
            'permission' => 'required|unique:permissions,permission,'.$id.',id,deleted_at,NULL',
            'name' => 'required|string|max:191',
            'table' => 'nullable|string|max:191',
            'description' => 'nullable|string|max:5000',
        ];

        $this->validate(request(), $rules);

        $permission->permission = $request->get('permission');
        $permission->name = $request->get('name');
        $permission->table = $request->get('table');
        $permission->description = $request->get('description');
        $permission->save();

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->route('permissions.index');
    }

    public function destroy(Request $request, $id)
    {
        $permission = Permission::findOrFail($id);

        $permission->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }
}
