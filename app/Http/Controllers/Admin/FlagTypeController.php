<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Jobs\ProcessDataExportJob;
use App\Models\AppRelation;
use App\Models\ErrorLog;
use App\Models\FlagType;
use App\Models\User;
use App\Providers\AppServiceProvider;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class FlagTypeController extends Controller
{
    public function index(Request $request, $export = 0)
    {
        $flag_types = FlagType::query()->hasAccess();

        if ($request->has('title')) {
            $flag_types->title($request->get('title'));
        }

        if ($request->has('comment')) {
            $flag_types->comment($request->get('comment'));
        }

        $flag_types->with([
            'commentable',
            'commenter'
        ]);

        if ($export) {
            return $flag_types;
        }

        $flag_types = $flag_types->latest('id')->paginate();

        return view('templates.crm.admin.flag-type.index', compact('flag_types', 'request'));
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'model_id' => 'required|numeric',
            'title' => 'required|string|max:191',
            'model_type' => 'required|string|max:191',
            'description' => 'required|string|max:1000',
            'flag_attachment' => 'nullable|file|mimes:jpeg,bmp,png,pdf,xlsx,xls|max:8192',
            'color' => ['required', Rule::in(array_keys(FlagType::COLORS))],
            'all_client' => 'nullable|boolean',
        ]);

        $flag_type['comment'] = $request->get('description');
        $flag_type['model_id'] = $request->get('model_id');
        $flag_type['model_type'] = $request->get('model_type');
        $flag_type['title'] = $request->get('title');
        $flag_type['color'] = $request->get('color');
        $flag_type['all_client'] = $request->get('all_client') ?? 0;
        $flag_type['admin_user_id'] = auth()->user()?->id;

        if ($flag_type['all_client']) {
            $apps = AppRelation::query()->where('parent_app_id', $flag_type['model_id'])->pluck('child_app_id')->toArray();

            foreach ($apps as $app) {
                FlagType::query()->updateOrCreate([
                    'model_id' => $app,
                    'model_type' => $flag_type['model_type'],
                    'title' => $flag_type['title'],
                    'color' => $flag_type['color'],
                    'comment' => $flag_type['comment'],
                    'admin_user_id' => $flag_type['admin_user_id'],
                    'all_client' => $flag_type['all_client'],
                ], [
                    'color' => $flag_type['color'],
                ]);
            }
        }

        if ($request->hasFile('flag_attachment')) {
            $file = $request->file('flag_attachment');
            $file_name = file_upload('/storage/flag-type', $file);
            $flag_type['attachment'] = $file_name;
        }

        FlagType::query()->create($flag_type);

        $request->session()->flash('success', trans('content.added_successfully'));

        return redirect()->back();
    }

    public function show($id)
    {
        $readonly = null;
        if (!auth()->user()?->can('edit-flag_type')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $readonly);
    }

    public function edit($id, $readonly = null)
    {
        $flag_type = FlagType::findOrFail($id);

        $referrer = AppServiceProvider::getRefererUrl(request());

        $user = User::query()->where('application_id', $flag_type->model_id)->first();

        return view('templates.crm.admin.flag-type.edit', compact('flag_type', 'referrer', 'readonly', 'user'));
    }

    public function update(Request $request, $id)
    {
        $flag_type = FlagType::findOrFail($id);

        $this->validate($request, [
            'comment' => 'required|string|max:1000',
            'title' => 'required|string|max:191',
            'attachment' => 'nullable|file|mimes:jpeg,bmp,png,pdf|max:8192',
            'color' => ['required', Rule::in(array_keys(FlagType::COLORS))],
            'all_client' => 'nullable|boolean',
        ]);

        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $file_name = file_upload('/storage/flag-type', $file);
            $flag_type->attachment = $file_name;
        }

        $apps = AppRelation::query()->where('parent_app_id', $flag_type->model_id)->pluck('child_app_id')->toArray();

        if ($request->all_client == 1) {
            foreach ($apps as $app) {
                FlagType::query()->updateOrCreate([
                    'model_id' => $app,
                    'title' => $request->title,
                    'color' => $request->color,
                    'comment' => $request->comment,
                    'all_client' => $request->all_client,
                ], [
                    'color' => $request->color,
                    'admin_user_id' => auth()->user()?->id,
                    'model_type' => 'App\Models\Application',
                ]);
            }
        } else {
            $flag_type->title = $request->title;
            $flag_type->comment = $request->comment;
            $flag_type->color = $request->color;
            $flag_type->admin_user_id = auth()->user()?->id;
            $flag_type->save();
        }

        session()->flash('success', trans('content.updated_successfully'));

        if ($request->referrer) {
            return redirect()->to($request->referrer);
        } else {
            return redirect()->back();
        }
    }

    public function destroy(Request $request, $id)
    {
        $flag_type = FlagType::findOrFail($id);

        if (auth()->user()->id == $flag_type->admin_user_id) {
            $flag_type->delete();

            session()->flash('success', trans('content.deleted_successfully'));
        } else {
            session()->flash('fail', trans('content.request_failed'));
        }
    }

    public function showFlagtypetHistory($id)
    {
        $flag_type = FlagType::with('flagTypeLogs')->with([
            'flagTypeLogs.commenter'
        ])->findOrFail($id);

        return view('templates.crm.admin.flag-type.history', compact('flag_type'));
    }

    public function export(Request $request)
    {
        try {
            $query = $this->index(request: $request, export: true);

            ProcessDataExportJob::dispatch(
                exportType: 'flag_types',
                baseQuery: $query->toSql(),
                bindings: $query->getBindings(),
                filters: $request->all(),
                user: auth()->user(),
                fileName: 'Flag Type',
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
