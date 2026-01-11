<?php

namespace App\Http\Controllers\Admin;

use App\Models\ErrorLog;
use App\Jobs\ProcessDataExportJob;
use Illuminate\Http\Request;
use App\Models\MaritalStatus;
use App\Http\Controllers\Controller;
use Exception;

class MaritalStatusController extends Controller
{
    public function index(Request $request, $export = 0)
    {
        $statuses = MaritalStatus::query();

        if ($request->has('status')) {
            $statuses->status($request->get('status'));
        }

        if ($export) {
            return $statuses;
        }

        $statuses = $statuses->latest('id')->paginate();

        return view('templates.crm.admin.marital_status.index', compact('statuses', 'request'));
    }

    public function create()
    {
        return view('templates.crm.admin.marital_status.create');
    }

    public function store(Request $request)
    {
        $status = $this->validate($request, [
            'status' => 'required|max:191|unique:marital_statuses,status,NULL,id,deleted_at,NULL',
        ]);

        MaritalStatus::query()->create($status);
        $request->session()->flash('success', trans('content.created_successfully'));

        return redirect()->route('marital-statuses.index');
    }

    public function show($id, $locale = null)
    {
        if (!$locale) {
            $locale = locale();
        }

        $status = MaritalStatus::findOrFail($id);

        $readonly = null;
        if (!auth()->user()?->can('edit-marital_status')) {
            $readonly = 'disabled';
        }

        return $this->edit($status, $readonly, $locale);
    }

    public function edit($status, $readonly, $locale = 'en')
    {
        $translatable_fields = $status->getTranslatable();
        $status->translationObject($locale);

        return view('templates.crm.admin.marital_status.edit', compact('status', 'readonly', 'translatable_fields'));
    }

    public function update(Request $request, $id)
    {
        $status = MaritalStatus::findOrFail($id);

        $rules = [
            'status' => 'max:191|unique:marital_statuses,status,'.$id.',id,deleted_at,NULL',
        ];

        $this->validate($request, $rules);

        $status->status = $request->status;
        $status->locale = $request->get('locale');
        $status->save();

        return back()->with('success', trans('content.updated_successfully'));
    }

    public function destroy($id)
    {
        $status = MaritalStatus::findOrFail($id);
        $status->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }

    public function export(Request $request)
    {
        try {
            $query = $this->index(request: $request, export: true);

            ProcessDataExportJob::dispatch(
                exportType: 'marital_statuses',
                baseQuery: $query->toSql(),
                bindings: $query->getBindings(),
                filters: $request->all(),
                user: auth()->user(),
                fileName: 'Marital Statuses',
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
