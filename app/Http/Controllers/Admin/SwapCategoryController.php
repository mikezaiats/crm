<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AffiliateWebsite;
use App\Models\ProductCategory;
use App\Models\SwapCategory;
use Illuminate\Http\Request;

class SwapCategoryController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request)
    {
        $swap_category = SwapCategory::query();

        if ($request->has('name')) {
            $swap_category->name($request->get('name'));
        }

        $swap_category = $swap_category->latest('id')->paginate();

        return view('templates.crm.admin.swap_category.index', compact('swap_category', 'request'));
    }

    public function create()
    {
        $all_websites = AffiliateWebsite::all();

        $product_categories = ProductCategory::all();

        $swap_categories_types = SwapCategory::$SWAP_TYPES;

        $types = SwapCategory::$types;

        return view('templates.crm.admin.swap_category.create', compact(
            'all_websites',
            'product_categories',
            'swap_categories_types',
            'types'
        ));
    }

    public function store(Request $request)
    {
        $swapCategory = $this->validate(request(), [
            'name' => 'required|string|max:191|unique:swap_categories,name,NULL,id,deleted_at,NULL',
            'product_category_id' => 'required|exists:product_categories,id,deleted_at,NULL',
            'notes' => 'nullable|string|max:10000',
            'limit_notes' => 'nullable|string|max:10000',
            'swap_type' => 'required',
            'types' => 'required|array',
        ]);

        $swapCategory['websites'] = ($request['websites'] ? json_encode($request['websites']) : json_encode([]));
        $swapCategory['types'] = $request->input('types');

        SwapCategory::query()->create($swapCategory);

        $request->session()->flash('success', trans('content.added_successfully'));

        return redirect()->route('swap-categories.index');
    }

    public function show($id, $locale = null)
    {
        if (!$locale) {
            $locale = locale();
        }

        $readonly = null;
        if (!$this->user->can('edit-swap_category')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $locale, $readonly);
    }

    public function edit($id, $locale = 'en', $readonly = null)
    {
        $swapCategory = SwapCategory::findOrFail($id);

        $swapCategory->translationObject($locale);

        $all_websites = AffiliateWebsite::all();
        $enabled_websites = json_decode($swapCategory->websites);
        $product_categories = ProductCategory::getCategories();
        $obj = new SwapCategory();
        $translatable_fields = $obj->getTranslatable();
        $swap_categories_types = SwapCategory::$SWAP_TYPES;
        $types = SwapCategory::$types;
        $enabled_types = $swapCategory->types;

        return view('templates.crm.admin.swap_category.edit', compact(
            'swapCategory',
            'all_websites',
            'enabled_websites',
            'product_categories',
            'translatable_fields',
            'readonly',
            'swap_categories_types',
            'types',
            'enabled_types'
        ));
    }

    public function update(Request $request, $id)
    {
        $swapCategory = SwapCategory::findOrFail($id);

        $rules = [
            'name' => 'required|string|max:191|unique:swap_categories,name,'.$id.',id,deleted_at,NULL',
            'notes' => 'nullable|string|max:10000',
            'limit_notes' => 'nullable|string|max:10000',
        ];

        if ($request->get('locale') == config('app.fallback_locale')) {
            $rules['product_category_id'] = 'required|exists:product_categories,id,deleted_at,NULL';
            $rules['types'] = 'required|array';
            $rules['swap_type'] = 'required';
        }

        $this->validate(request(), $rules);

        $swapCategory->name = $request->get('name');
        $swapCategory->product_category_id = $request->get('product_category_id');
        $swapCategory->notes = $request->get('notes');
        $swapCategory->limit_notes = $request->get('limit_notes');
        $swapCategory->websites = ($request['websites'] ? json_encode($request['websites']) : json_encode([]));
        $swapCategory->types = $request->input('types');
        $swapCategory->locale = $request->get('locale');
        $swapCategory->swap_type = $request->get('swap_type');
        $swapCategory->save();

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->back();
    }

    public function destroy(Request $request, $id)
    {
        $swapCategory = SwapCategory::findOrFail($id);

        $swapCategory->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }
}
