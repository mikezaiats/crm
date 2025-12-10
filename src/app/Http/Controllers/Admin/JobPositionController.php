<?php

namespace App\Http\Controllers\Admin;

use App\Models\ErrorLog;
use App\Models\JobPosition;
use App\Jobs\ProcessDataExportJob;
use Illuminate\Http\Request;
use App\Libraries\Manaf\LookupJobs;
use App\Http\Controllers\Controller;
use Exception;

class JobPositionController extends Controller
{
    public function index(Request $request, $export = 0)
    {
        $jobPositions = JobPosition::query();

        if ($request->has('name')) {
            $jobPositions->name($request->get('name'));
        }

        if ($export) {
            return $jobPositions;
        }

        $jobPositions = $jobPositions->latest('id')->paginate();

        return view('templates.crm.admin.job_position.index', compact('jobPositions', 'request'));
    }

    public function create()
    {
        return view('templates.crm.admin.job_position.create');
    }

    public function store(Request $request)
    {
        $name = $this->validate($request, [
            'name' => 'required|max:191|unique:job_positions,name,NULL,id,deleted_at,NULL',
        ]);

        $job = JobPosition::query()->create($name);

        $this->integrationWithManaf(class: LookupJobs::class, object: $job, method: 'insert');

        $request->session()->flash('success', trans('content.created_successfully'));

        return redirect()->route('job-positions.index');
    }

    public function show($id, $locale = null)
    {
        if (!$locale) {
            $locale = locale();
        }

        $jobPosition = JobPosition::findOrFail($id);

        $readonly = null;
        if (!auth()->user()?->can('edit-job_position')) {
            $readonly = 'disabled';
        }

        return $this->edit($jobPosition, $readonly, $locale);
    }

    public function edit($jobPosition, $readonly, $locale = 'en')
    {
        $translatable_fields = $jobPosition->getTranslatable();
        $jobPosition->translationObject($locale);

        return view('templates.crm.admin.job_position.edit', compact('jobPosition', 'translatable_fields', 'readonly'));
    }

    public function update(Request $request, $id)
    {
        $jobPosition = JobPosition::findOrFail($id);

        $rules = [
            'name' => 'max:191|unique:job_positions,name,'.$id.',id,deleted_at,NULL',
        ];

        $this->validate($request, $rules);

        $jobPosition->name = $request->name;
        $jobPosition->locale = $request->get('locale');
        $jobPosition->save();

        $this->integrationWithManaf(class: LookupJobs::class, object: $jobPosition, method: 'update');

        return back()->with('success', trans('content.updated_successfully'));
    }

    public function destroy($id)
    {
        $jobPosition = JobPosition::findOrFail($id);
        $jobPosition->delete();

        $this->integrationWithManaf(class: LookupJobs::class, object: $jobPosition, method: 'delete');

        session()->flash('success', trans('content.deleted_successfully'));
    }

    public function export(Request $request)
    {
        try {
            $query = $this->index(request: $request, export: true);

            ProcessDataExportJob::dispatch(
                exportType: 'job_positions',
                baseQuery: $query->toSql(),
                bindings: $query->getBindings(),
                filters: $request->all(),
                user: auth()->user(),
                fileName: 'Job Positions',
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
