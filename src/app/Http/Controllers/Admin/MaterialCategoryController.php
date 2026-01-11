<?php

namespace App\Http\Controllers\Admin;

use App\Models\ErrorLog;
use App\Jobs\ProcessDataExportJob;
use Illuminate\Http\Request;
use App\Models\MaterialCategory;
use App\Http\Controllers\Controller;
use Exception;

class MaterialCategoryController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request, $export = 0)
    {
        $data = MaterialCategory::query();

        if ($request->has('name')) {
            $data->name($request->get('name'));
        }

        if ($export) {
            return $data;
        }

        $data = $data->latest('id')->paginate();

        return view('templates.crm.admin.material_category.index', compact('data', 'request'));
    }

    public function create()
    {
        return view('templates.crm.admin.material_category.create');
    }

    public function store(Request $request)
    {
        $material_category = $this->validate(request(), [
            'name' => 'required|string|max:191|unique:material_categories,name,NULL,id,deleted_at,NULL',
        ]);

        MaterialCategory::query()->create($material_category);
        $request->session()->flash('success', trans('content.added_successfully'));

        return redirect()->route('material-categories.index');
    }

    public function show($id, $locale = null)
    {
        if (!$locale) {
            $locale = locale();
        }

        $readonly = null;
        if (!$this->user->can('edit-material_category')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $locale, $readonly);
    }

    public function edit($id, $locale = 'en', $readonly = null)
    {
        $data = MaterialCategory::findOrFail($id);

        $data->translationObject($locale);

        $obj = new MaterialCategory();
        $translatable_fields = $obj->getTranslatable();

        return view('templates.crm.admin.material_category.edit', compact('data', 'translatable_fields', 'readonly'));
    }

    public function update(Request $request, $id)
    {
        $data = MaterialCategory::findOrFail($id);

        $this->validate(request(), [
            'name' => 'required|string|max:191|unique:material_categories,name,' . $id . ',id,deleted_at,NULL',
        ]);

        $data->name = $request->get('name');
        $data->locale = $request->get('locale');
        $data->save();

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->back();
    }

    public function destroy(Request $request, $id)
    {
        $data = MaterialCategory::findOrFail($id);
        $data->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }

    public function export(Request $request)
    {
        try {
            $query = $this->index(request: $request, export: true);

            ProcessDataExportJob::dispatch(
                exportType: 'material_categories',
                baseQuery: $query->toSql(),
                bindings: $query->getBindings(),
                filters: $request->all(),
                user: auth()->user(),
                fileName: 'Material Categories',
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
