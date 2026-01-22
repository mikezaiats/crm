<?php

namespace App\Http\Controllers\Admin;

use App\Models\Gender;
use App\Models\ErrorLog;
use App\Jobs\ProcessDataExportJob;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Exception;

class GenderController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request, $export = 0)
    {
        $genders = Gender::query();

        if ($request->has('name')) {
            $genders->name($request->get('name'));
        }

        if ($export) {
            return $genders;
        }

        $genders = $genders->latest('id')->paginate();

        return view('templates.crm.admin.gender.index', compact('genders', 'request'));
    }

    public function create()
    {
        return view('templates.crm.admin.gender.create');
    }

    public function store(Request $request)
    {
        $gender = $this->validate($request, [
            'name' => 'required|max:191|unique:genders,name,NULL,id,deleted_at,NULL',
        ]);

        Gender::query()->create($gender);

        $request->session()->flash('success', trans('content.added_successfully'));

        return redirect()->route('genders.index');
    }

    public function show($id, $locale = null)
    {
        if (!$locale) {
            $locale = locale();
        }

        $readonly = null;

        $gender = Gender::findOrFail($id);

        if (!$this->user->can('edit-gender')) {
            $readonly = 'disabled';
        }

        return $this->edit($gender, $readonly, $locale);
    }

    public function edit($gender, $readonly, $locale = 'en')
    {
        $translatable_fields = $gender->getTranslatable();
        $gender->translationObject($locale);

        return view('templates.crm.admin.gender.edit', compact('gender', 'readonly', 'translatable_fields'));
    }

    public function update(Request $request, $id)
    {
        $gender = Gender::findOrFail($id);

        $rules = [
            'name' => 'required|max:191|unique:genders,name,'.$id.',id,deleted_at,NULL',
        ];

        if ($request->get('locale') == config('app.fallback_locale')) {
            $rules['name'] .= '|required';
        }

        $this->validate($request, $rules);

        $gender->name = $request->name;
        $gender->locale = $request->get('locale');
        $gender->save();

        return redirect()->back()->with('success', trans('content.updated_successfully'));
    }

    public function destroy($id)
    {
        $gender = Gender::findOrFail($id);
        $gender->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }

    public function export(Request $request)
    {
        try {
            $query = $this->index(request: $request, export: true);

            ProcessDataExportJob::dispatch(
                exportType: 'genders',
                baseQuery: $query->toSql(),
                bindings: $query->getBindings(),
                filters: $request->all(),
                user: auth()->user(),
                fileName: 'Genders',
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
