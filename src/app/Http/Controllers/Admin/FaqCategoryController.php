<?php

namespace App\Http\Controllers\Admin;

use App\Models\FaqCategory;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Cviebrock\EloquentSluggable\Services\SlugService;

class FaqCategoryController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request)
    {
        $faq_categories = FaqCategory::query();

        $name_selected = $request->get('name');
        if (!empty($name_selected)) {
            $faq_categories->where('name', 'like', '%'.$name_selected.'%');
        }

        $faq_categories = $faq_categories->orderBy('order_cat')->paginate();

        return view('templates.crm.admin.faq_category.index', compact('faq_categories', 'request'));
    }

    public function sortFaqs(Request $request)
    {
        $i = 1;
        foreach ($request->order as $o) {
            FaqCategory::query()->where('id', $o)->update([
                'order_cat' => $i++,
            ]);
        }

        return redirect()->back();
    }

    public function create()
    {
        return view('templates.crm.admin.faq_category.create');
    }

    public function store(Request $request)
    {
        $faq_categories = $this->validate(request(), [
            'name' => 'required|string|max:191|unique:faq_categories,name,NULL,id,deleted_at,NULL',
        ]);

        $faq_category = FaqCategory::query()->create([
            'name' => $request->get('name'),
            'slug' => SlugService::createSlug(FaqCategory::class, 'slug', $faq_categories['name'])
        ]);

        $faq_category->order_cat = $faq_category->id;
        $faq_category->save();

        $request->session()->flash('success', trans('content.added_successfully'));

        return redirect()->route('faq-categories.index');
    }

    public function show($id, $locale = null)
    {
        if (!$locale) {
            $locale = locale();
        }

        $readonly = null;
        if (!$this->user->can('edit-faq_category')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $locale, $readonly);
    }

    public function edit($id, $locale = 'en', $readonly = null)
    {
        $faq_category = FaqCategory::findOrFail($id);

        $enabled_websites = json_decode($faq_category->websites);
        $faq_category->translationObject($locale);
        $obj = new FaqCategory();
        $translatable_fields = $obj->getTranslatable();

        return view('templates.crm.admin.faq_category.edit', compact('faq_category', 'enabled_websites', 'translatable_fields', 'readonly'));
    }

    public function update(Request $request, $id)
    {
        $faq_category = FaqCategory::findOrFail($id);

        $this->validate(request(), [
            'name' => 'required|string|max:191|unique:faq_categories,name,'.$id.',id,deleted_at,NULL',
        ]);

        $faq_category->name = $request->name;
        $faq_category->locale = $request->get('locale');
        $faq_category->save();

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->back();
    }

    public function destroy(Request $request, $id)
    {
        $faq_categories = FaqCategory::findOrFail($id);
        $faq_categories->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }
}
