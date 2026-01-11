<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Models\MaterialCategory;
use App\Models\MarketingMaterial;
use App\Models\MaterialDimension;
use App\Http\Controllers\Controller;

class MarketingMaterialController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request)
    {
        $data = MarketingMaterial::query();

        if ($request->has('material_category_id')) {
            $data->category($request->get('material_category_id'));
        }
        if ($request->has('material_dimension_id')) {
            $data->dimension($request->get('material_dimension_id'));
        }

        $data = $data->latest('id')->with(['category:id,name', 'dimension'])->paginate();

        $categories = MaterialCategory::query()->pluck('name', 'id')->toArray();
        $dimensions = MaterialDimension::query()->get()->pluck('full_dimension', 'id')->toArray();

        return view('templates.crm.admin.marketing_material.index', compact('data', 'request', 'categories', 'dimensions'));
    }

    public function create()
    {
        $categories = MaterialCategory::query()->pluck('name', 'id')->toArray();
        $dimensions = MaterialDimension::query()->get()->pluck('full_dimension', 'id')->toArray();

        return view('templates.crm.admin.marketing_material.create', compact('categories', 'dimensions'));
    }

    public function store(Request $request)
    {
        $marketing_material = $this->validate(request(), [
            'file' => 'required|file|image|mimes:jpeg,png,jpg,gif|max:8192',
            'material_category_id' => 'required|exists:material_categories,id',
            'material_dimension_id' => 'required|exists:material_dimensions,id',
        ]);

        if ($request->hasFile('file')) {
            $file = $request->file('file');

            $file_name = file_upload('storage/marketing-materials', $file);

            $marketing_material['file'] = $file_name;
        }

        MarketingMaterial::query()->create($marketing_material);
        $request->session()->flash('success', trans('content.added_successfully'));

        return redirect()->route('marketing-materials.index');
    }

    public function show($id, $locale = null)
    {
        if (!$locale) {
            $locale = locale();
        }

        $readonly = null;
        if (!$this->user->can('edit-marketing_material')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $locale, $readonly);
    }

    public function edit($id, $locale = 'en', $readonly = null)
    {
        $data = MarketingMaterial::findOrFail($id);
        $data->translationObject($locale);

        $obj = new MarketingMaterial();
        $translatable_fields = $obj->getTranslatable();

        $categories = MaterialCategory::query()->pluck('name', 'id')->toArray();
        $dimensions = MaterialDimension::query()->get()->pluck('full_dimension', 'id')->toArray();

        return view('templates.crm.admin.marketing_material.edit', compact('data', 'readonly', 'translatable_fields', 'categories', 'dimensions'));
    }

    public function update(Request $request, $id)
    {
        $data = MarketingMaterial::findOrFail($id);

        $rules = ['file' => 'nullable|file|image|mimes:jpeg,png,jpg,gif|max:8192',];
        if ($request->get('locale') == config('app.fallback_locale')) {
            $rules += [
                'material_category_id' => 'required|exists:material_categories,id',
                'material_dimension_id' => 'required|exists:material_dimensions,id',
            ];
        }
        $this->validate(request(), $rules);

        if ($request->hasFile('file')) {
            $file = $request->file('file');

            $file_name = file_upload('storage/marketing-materials', $file);

            $data->file = $file_name;
        }

        $data->material_category_id = $request->get('material_category_id');
        $data->material_dimension_id = $request->get('material_dimension_id');
        $data->locale = $request->get('locale');
        $data->save();

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->back();
    }

    public function destroy($id)
    {
        $data = MarketingMaterial::findOrFail($id);
        $data->delete();
        session()->flash('success', trans('content.deleted_successfully'));
    }
}
