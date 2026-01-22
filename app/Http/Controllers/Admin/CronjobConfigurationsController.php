<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Jobs\ProcessDataExportJob;
use App\Models\CronjobConfiguration;
use App\Models\ErrorLog;
use Exception;
use Illuminate\Http\Request;

class CronjobConfigurationsController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request, $export = 0)
    {
        $cronjobs = CronjobConfiguration::query();

        if ($request->has('name')) {
            $cronjobs->name($request->get('name'));
        }

        if ($request->has('command')) {
            $cronjobs->command($request->get('command'));
        }

        if ($export) {
            return $cronjobs;
        }

        $cronjobs = $cronjobs->latest('id')->paginate();

        return view('templates.crm.admin.cronjob-configurations.index', compact('cronjobs', 'request'));
    }

    public function create()
    {
        return view('templates.crm.admin.cronjob-configurations.create');
    }

    public function store(Request $request)
    {
        $data = $this->validate($request, [
            'name' => 'required|max:255',
            'command' => 'required|max:255',
            'is_active' => 'required|boolean',
            'description' => 'required|max:255',
        ]);

        CronjobConfiguration::query()->create($data);

        $request->session()->flash('success', trans('content.added_successfully'));

        return redirect()->route('cronjob-configurations.index');
    }

    public function show($id)
    {
        $readonly = null;
        if (!$this->user->can('edit-cronjob_configuration')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $readonly);
    }

    public function edit($id, $readonly = null)
    {
        $cronjob = CronjobConfiguration::findOrFail($id);

        $readonly = null;
        if (!$this->user->can('edit-cronjob_configuration')) {
            $readonly = 'disabled';
        }

        return view('templates.crm.admin.cronjob-configurations.edit', compact('cronjob', 'readonly'));
    }

    public function update(Request $request, $id)
    {
        $cronjob = CronjobConfiguration::findOrFail($id);

        $this->validate($request, [
            'name' => 'required|max:255',
            'command' => 'required|max:255',
            'description' => 'required|max:255',
            'is_active' => 'required|boolean',
        ]);

        $cronjob->name = $request->get('name');
        $cronjob->command = $request->get('command');
        $cronjob->description = $request->get('description');
        $cronjob->is_active = $request->get('is_active');
        $cronjob->save();

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->route('cronjob-configurations.index');
    }

    public function destroy($id)
    {
        $cronjob = CronjobConfiguration::findOrFail($id);

        $cronjob->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }

    public function export(Request $request)
    {
        try {
            $query = $this->index(request: $request, export: true);

            ProcessDataExportJob::dispatch(
                exportType: 'cronjob_configurations',
                baseQuery: $query->toSql(),
                bindings: $query->getBindings(),
                filters: $request->all(),
                user: auth()->user(),
                fileName: 'Cronjob Configurations'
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
