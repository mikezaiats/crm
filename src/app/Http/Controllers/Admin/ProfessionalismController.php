<?php

namespace App\Http\Controllers\Admin;

use App\Models\ErrorLog;
use Illuminate\Support\Str;
use App\Jobs\ProcessDataExportJob;
use Illuminate\Http\Request;
use App\Models\Professionalism;
use App\Http\Controllers\Controller;
use Exception;

class ProfessionalismController extends Controller
{
    public function index(Request $request, $export = 0)
    {
        $professionalisms = Professionalism::query();

        if ($request->has('name')) {
            $professionalisms->name($request->get('name'));
        }

        if ($request->has('key')) {
            $professionalisms->key($request->get('key'));
        }

        if ($export) {
            return $professionalisms;
        }

        $professionalisms = $professionalisms->latest('id')->paginate();

        return view('templates.crm.admin.professionalism.index', compact('professionalisms', 'request'));
    }

    public function create()
    {
        return view('templates.crm.admin.professionalism.create');
    }

    public function store(Request $request)
    {
        $professionalism = $this->validate($request, [
            'name' => 'required|max:191|string|unique:professionalisms,name,NULL,id,deleted_at,NULL',
        ]);

        $professionalism['key'] = Str::slug($professionalism['name'], '_');

        Professionalism::query()->create($professionalism);

        $request->session()->flash('success', trans('content.created_successfully'));

        return redirect()->route('professionalisms.index');
    }

    public function show($id, $locale = null)
    {
        if (!$locale) {
            $locale = locale();
        }

        $professionalism = Professionalism::findOrFail($id);

        $readonly = null;
        if (!auth()->user()?->can('edit-professionalism')) {
            $readonly = 'disabled';
        }

        return $this->edit($professionalism, $readonly, $locale);
    }

    public function edit($professionalism, $readonly, $locale = 'en')
    {
        $translatable_fields = $professionalism->getTranslatable();
        $professionalism->translationObject($locale);

        return view('templates.crm.admin.professionalism.edit', compact('professionalism', 'translatable_fields', 'readonly'));
    }

    public function update(Request $request, $id)
    {
        $professionalism = Professionalism::findOrFail($id);

        $rules = [
            'name' => 'required|max:191|string|unique:professionalisms,name,'.$id.',id,deleted_at,NULL',
            'key' => 'nullable|max:191|string|unique:professionalisms,key,'.$id.',id,deleted_at,NULL',
        ];

        if ($request->get('locale') == config('app.fallback_locale')) {
            $rules['key'] .= '|required';
        }

        $this->validate($request, $rules);

        $professionalism->name = $request->name;
        $professionalism->key = $request->key;
        $professionalism->locale = $request->get('locale');
        $professionalism->save();

        return back()->with('success', trans('content.updated_successfully'));
    }

    public function destroy($id)
    {
        $professionalism = Professionalism::findOrFail($id);
        $professionalism->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }

    public function export(Request $request)
    {
        try {
            $query = $this->index(request: $request, export: true);

            ProcessDataExportJob::dispatch(
                exportType: 'professionalisms',
                baseQuery: $query->toSql(),
                bindings: $query->getBindings(),
                filters: $request->all(),
                user: auth()->user(),
                fileName: 'Professionalisms',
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
