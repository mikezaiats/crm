<?php

namespace App\Http\Controllers\Admin;

use App\Models\ErrorLog;
use Illuminate\Support\Str;
use App\Jobs\ProcessDataExportJob;
use Illuminate\Http\Request;
use App\Models\ProductCategory;
use App\Models\AffiliateWebsite;
use App\Http\Controllers\Controller;
use Exception;

class ProductCategoryController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request, $export = 0)
    {
        $product_categories = ProductCategory::query();

        if ($request->has('name')) {
            $product_categories->name($request->get('name'));
        }
        if ($export) {
            return $product_categories;
        }
        $product_categories = $product_categories->latest('id')->with(['parent'])->paginate();

        $affiliateWebsiteArr = AffiliateWebsite::query()->pluck('site_name', 'id')->toArray();

        return view('templates.crm.admin.product_category.index', compact('product_categories', 'request', 'affiliateWebsiteArr'));
    }

    public function create()
    {
        $parent_categories = ProductCategory::all();

        $all_websites = AffiliateWebsite::all();

        $cat_count = ProductCategory::count();

        $product_cat = new ProductCategory();
        $available_themes = $product_cat->available_themes;

        return view('templates.crm.admin.product_category.create', compact('parent_categories', 'available_themes', 'cat_count', 'all_websites'));
    }

    public function store(Request $request)
    {
        $product_cat = new ProductCategory();
        $available_themes = $product_cat->available_themes;

        $product_category = $this->validate(request(), [
            'name' => 'required|string|max:191',
            'slug' => 'required|unique:product_categories,slug,NULL,id,deleted_at,NULL',
            'description' => 'nullable|string|max:5000',
            'parent_category_id' => 'nullable|integer|exists:product_categories,id,deleted_at,NULL',
            'bg_banner' => 'required|file|image|mimes:jpeg,png,jpg,gif|max:3072',
            'thumbnail' => 'nullable|file|image|mimes:jpeg,png,jpg,gif|max:3072',
            'featured' => 'required|in:0,1',
            'order' => 'nullable|numeric|unique:product_categories,order,NULL,id,deleted_at,NULL',
            'bg_icon' => 'nullable|required_if:featured,1|file|image|mimes:jpeg,png,jpg,gif|max:3072',
            'theme' => 'nullable|required_if:featured,1|in:' . implode(',', (array) $available_themes),
            'notes' => 'nullable|string|max:10000',
            'body_content' => 'nullable|string|max:2500',
            'footer_content' => 'nullable|string|max:2500',
        ]);

        if ($request->hasFile('bg_icon')) {
            $file = $request->file('bg_icon');
            $file_name = file_upload('/storage/uploads/', $file);
            $product_category['bg_icon'] = $file_name;
        }

        if ($request->hasFile('bg_banner')) {
            $file = $request->file('bg_banner');

            $file_name = file_upload('/storage/uploads/', $file);

            $product_category['bg_banner'] = $file_name;
        }

        if ($request->hasFile('thumbnail')) {
            $file = $request->file('thumbnail');
            $file_name = file_upload('/storage/uploads/', $file);

            $product_category['thumbnail'] = $file_name;
        }

        $product_category['slug'] = Str::slug($product_category['slug'], '-');
        $product_category['websites'] = ($request['websites'] ? json_encode($request['websites']) : json_encode([]));
        $product_category['featured'] = $request->featured;
        $product_category['order'] = $request->order ?? 0;
        $product_category['body_content'] = $request->body_content ?? null;
        $product_category['footer_content'] = $request->footer_content ?? null;

        ProductCategory::query()->create($product_category);

        $request->session()->flash('success', trans('content.added_successfully'));

        return redirect()->route('product-categories.index');
    }

    public function show($id, $locale = null)
    {
        if (!$locale) {
            $locale = locale();
        }

        $readonly = null;
        if (!$this->user->can('edit-product_category')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $locale, $readonly);
    }

    public function edit($id, $locale = 'en', $readonly = null)
    {
        $product_category = ProductCategory::findOrFail($id);
        $parent_categories = ProductCategory::all();
        $product_category->translationObject($locale);
        $all_websites = AffiliateWebsite::all();
        $enabled_websites = json_decode($product_category->websites);
        $obj = new ProductCategory();
        $translatable_fields = $obj->getTranslatable();
        $cat_count = ProductCategory::count();

        return view('templates.crm.admin.product_category.edit', compact('product_category', 'cat_count', 'parent_categories', 'all_websites', 'enabled_websites', 'translatable_fields', 'readonly'));
    }

    public function update(Request $request, $id)
    {
        $product_category = ProductCategory::findOrFail($id);

        $rules = [
            'name' => 'required|string|max:191',
            'description' => 'nullable|string|max:5000',
            'body_content' => 'nullable|string|max:5000',
            'footer_content' => 'nullable|string|max:5000',
        ];
        if ($request->get('locale') == config('app.default_locale')) {
            $rules = [
                'slug' => 'required|unique:product_categories,slug,' . $id . ',id,deleted_at,NULL',
                'parent_category_id' => 'nullable|integer|exists:product_categories,id,deleted_at,NULL',
                'bg_banner' => 'nullable|file|image|mimes:jpeg,png,jpg,gif|max:3072',
                'thumbnail' => 'nullable|file|image|mimes:jpeg,png,jpg,gif|max:3072',
                'featured' => 'required|in:0,1',
                'order' => 'nullable|numeric|unique:product_categories,order,' . $id . ',id,deleted_at,NULL',
                'bg_icon' => 'nullable|file|image|mimes:jpeg,png,jpg,gif|max:3072',
                'theme' => 'nullable|in:' . implode(',', (array) $product_category->available_themes),
                'notes' => 'nullable|string|max:10000',
            ];
        }
        $this->validate(request(), $rules);

        if ($request->hasFile('bg_icon')) {
            $file = $request->file('bg_icon');

            $file_name = file_upload('/storage/uploads/', $file);

            $product_category['bg_icon'] = $file_name;
        }

        if ($request->hasFile('bg_banner')) {
            $file = $request->file('bg_banner');
            $file_name = file_upload('/storage/uploads/', $file);

            $product_category['bg_banner'] = $file_name;
        }

        if ($request->hasFile('thumbnail')) {
            $file = $request->file('thumbnail');
            $file_name = file_upload('/storage/uploads/', $file);

            $product_category['thumbnail'] = $file_name;
        }

        $product_category->name = $request->get('name');
        $product_category->slug = Str::slug($request->get('slug'), '-');
        $product_category->description = $request->get('description');
        $product_category->parent_category_id = $request->get('parent_category_id');
        $product_category->websites = ($request['websites'] ? json_encode($request['websites']) : json_encode([]));
        $product_category->locale = $request->get('locale');
        $product_category->featured = $request->featured;
        $product_category->order = $request->order ?? 0;
        $product_category->theme = $request->theme;
        $product_category->notes = $request->notes;
        $product_category->body_content = $request->body_content;
        $product_category->footer_content = $request->footer_content;
        $product_category->save();

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->back();
    }

    public function destroy(Request $request, $id)
    {
        $product_category = ProductCategory::findOrFail($id);

        $product_category->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }

    public function export(Request $request)
    {
        try {
            $query = $this->index(request: $request, export: true);

            ProcessDataExportJob::dispatch(
                exportType: 'product_categories',
                baseQuery: $query->toSql(),
                bindings: $query->getBindings(),
                filters: $request->all(),
                user: auth()->user(),
                fileName: 'Product Categories',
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
