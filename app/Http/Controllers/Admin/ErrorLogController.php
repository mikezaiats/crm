<?php

namespace App\Http\Controllers\Admin;

use Exception;
use App\Models\ErrorLog;
use App\Jobs\ProcessDataExportJob;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ErrorLogController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request, $export = 0)
    {
        $statuses = ErrorLog::$statuses;

        $errors = ErrorLog::query();

        if ($request->has('name')) {
            $name = $request->get('name');
            $errors->whereHas('user', function ($u) use ($name) {
                $u->name($name);
            });
        }

        if ($request->has('model')) {
            $errors->tableName($request->get('model'));
        }

        if ($request->has('error')) {
            $errors->error($request->get('error'));
        }

        if ($request->has('status')) {
            $errors->status($request->get('status'));
        }
        if ($export) {
            return $errors;
        }
        $errors = $errors->with(['user'])->latest('id')->paginate();

        return view('templates.crm.admin.error.index', compact('errors', 'statuses', 'request'));
    }

    public function show($id)
    {
        $readonly = null;
        if (!$this->user->can('edit-error_log')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $readonly);
    }

    public function edit($id, $readonly = null)
    {
        $error = ErrorLog::findOrFail($id);
        $error->request == '[]' ? $error->request = null : $error->request;

        return view('templates.crm.admin.error.edit', compact('error', 'readonly'));
    }

    public function update(Request $request, $id)
    {
        $error = ErrorLog::findOrFail($id);

        $this->validate(request(), [
            'status' => 'required',
            'comment' => 'required',
        ]);

        $error->status = $request->get('status');
        $error->comment = $request->get('comment');
        $error->save();

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->route('error-logs.index');
    }

    public function destroy(Request $request, $id)
    {
        $error = ErrorLog::findOrFail($id);
        $error->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }

    public function destroyAll(Request $request)
    {
        ErrorLog::query()->where('id', '>', 0)->forceDelete();

        session()->flash('success', trans('content.deleted_successfully'));
    }

    public function export(Request $request)
    {
        try {
            $query = $this->index(request: $request, export: true);

            ProcessDataExportJob::dispatch(
                exportType: 'error_logs',
                baseQuery: $query->toSql(),
                bindings: $query->getBindings(),
                filters: $request->all(),
                user: auth()->user(),
                fileName: 'Error Log',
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
