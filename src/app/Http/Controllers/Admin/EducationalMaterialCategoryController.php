<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EducationalMaterialCategory;
use Cviebrock\EloquentSluggable\Services\SlugService;
use Illuminate\Http\Request;

class EducationalMaterialCategoryController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request)
    {
        $educational_categories = EducationalMaterialCategory::query();

        $name_selected = $request->get('name');
        if (!empty($name_selected)) {
            $educational_categories->where('name', 'like', '%'.$name_selected.'%');
        }

        $educational_categories = $educational_categories->latest('id')->paginate();

        return view('templates.crm.admin.educational_material_category.index', compact('educational_categories', 'request'));
    }

    public function create()
    {
        return view('templates.crm.admin.educational_material_category.create');
    }

    public function store(Request $request)
    {
        $educational_category = $this->validate(request(), [
            'name' => 'required|string|max:191',
        ]);

        $educational_category['slug'] = SlugService::createSlug(EducationalMaterialCategory::class, 'slug', $educational_category['name']);

        EducationalMaterialCategory::query()->create($educational_category);

        $request->session()->flash('success', trans('content.added_successfully'));

        return redirect()->route('educational-material-categories.index');
    }

    public function show($id, $locale = null)
    {
        if (!$locale) {
            $locale = locale();
        }

        $readonly = null;
        if (!$this->user->can('edit-educational_material_category')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $locale, $readonly);
    }

    public function edit($id, $locale = 'en', $readonly = null)
    {
        $educational_category = EducationalMaterialCategory::findOrFail($id);

        $educational_category->translationObject($locale);
        $obj = new EducationalMaterialCategory();
        $translatable_fields = $obj->getTranslatable();

        return view('templates.crm.admin.educational_material_category.edit', compact('educational_category', 'translatable_fields', 'readonly'));
    }

    public function update(Request $request, $id)
    {
        $educational_category = EducationalMaterialCategory::findOrFail($id);

        $this->validate(request(), [
            'name' => 'required|string|max:191',
        ]);

        $educational_category->name = $request->name;
        $educational_category->locale = $request->get('locale');
        $educational_category->save();

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->back();
    }

    public function destroy(Request $request, $id)
    {
        $educational_category = EducationalMaterialCategory::findOrFail($id);
        $educational_category->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }
}
