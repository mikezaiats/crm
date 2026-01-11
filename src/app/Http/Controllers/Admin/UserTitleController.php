<?php

namespace App\Http\Controllers\Admin;

use App\Models\ErrorLog;
use App\Models\UserTitle;
use App\Jobs\ProcessDataExportJob;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Exception;

class UserTitleController extends Controller
{
    public function index(Request $request, $export = 0)
    {
        $titles = UserTitle::query();

        if ($request->has('name')) {
            $titles->name($request->get('name'));
        }

        if ($export) {
            return $titles;
        }

        $titles = $titles->latest('id')->paginate();

        return view('templates.crm.admin.user_title.index', compact('titles', 'request'));
    }

    public function create()
    {
        return view('templates.crm.admin.user_title.create');
    }

    public function store(Request $request)
    {
        $title = $this->validate($request, [
            'name' => 'required|max:191|unique:user_titles,name,NULL,id,deleted_at,NULL',
        ]);

        UserTitle::query()->create($title);
        $request->session()->flash('success', trans('content.added_successfully'));

        return redirect()->route('user-titles.index');
    }

    public function show($id, $locale = null)
    {
        if (!$locale) {
            $locale = locale();
        }

        $title = UserTitle::findOrFail($id);
        $readonly = null;

        if (!auth()->user()?->can('edit-user_title')) {
            $readonly = 'disabled';
        }

        return $this->edit($title, $readonly, $locale);
    }

    public function edit(UserTitle $title, $readonly, $locale = 'en')
    {
        $translatable_fields = $title->getTranslatable();
        $title->translationObject($locale);

        return view('templates.crm.admin.user_title.edit', compact('translatable_fields', 'title', 'readonly'));
    }

    public function update(Request $request, $id)
    {
        $title = UserTitle::findOrFail($id);

        $rules = [
            'name' => 'required|max:191|unique:user_titles,name,'.$id.',id,deleted_at,NULL',
        ];

        $this->validate($request, $rules);

        $title->name = $request->name;
        $title->locale = $request->get('locale');
        $title->save();

        $request->session()->flash('success', trans('content.updated_successfully'));

        return back();
    }

    public function destroy($id)
    {
        $title = UserTitle::findOrFail($id);

        $title->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }

    public function export(Request $request)
    {
        try {
            $query = $this->index(request: $request, export: true);

            ProcessDataExportJob::dispatch(
                exportType: 'user_titles',
                baseQuery: $query->toSql(),
                bindings: $query->getBindings(),
                filters: $request->all(),
                user: auth()->user(),
                fileName: 'User Titles',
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
