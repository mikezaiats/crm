<?php

namespace App\Http\Controllers\Admin;

use App\Models\ErrorLog;
use App\Jobs\ProcessDataExportJob;
use Illuminate\Http\Request;
use App\Models\AffiliateWebsite;
use App\Models\EducationalMaterial;
use App\Http\Controllers\Controller;
use App\Models\EducationalMaterialCategory;
use Cviebrock\EloquentSluggable\Services\SlugService;
use Exception;

class EducationalMaterialController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request, $export = 0)
    {
        $educational_materials = EducationalMaterial::query();

        $material_categories = EducationalMaterialCategory::pluck('name', 'id')->toArray();

        if ($request->has('title')) {
            $educational_materials->title($request->get('title'));
        }

        if ($request->has('category')) {
            $educational_materials->category($request->get('category'));
        }
        if ($export) {
            return $educational_materials;
        }

        $educational_materials = $educational_materials->withAggregate('educationalMaterialCategory', 'name')->latest('id')->paginate();

        $affiliateWebsiteArr = AffiliateWebsite::query()->pluck('site_name', 'id')->toArray();

        return view('templates.crm.admin.educational_material.index', compact('educational_materials', 'material_categories', 'request', 'affiliateWebsiteArr'));
    }

    public function create()
    {
        $all_websites = AffiliateWebsite::all();
        $material_categories = EducationalMaterialCategory::all();

        return view('templates.crm.admin.educational_material.create', compact('material_categories', 'all_websites'));
    }

    public function store(Request $request)
    {
        $educational_materials = $this->validate(request(), [
            'educational_material_category_id' => 'required|exists:educational_material_categories,id,deleted_at,NULL',
            'title' => 'required|string|max:191',
            'description' => 'required|string|max:25000',
            'link' => 'required|string|max:191',
            'thumbnail' => 'required|file|image|mimes:jpeg,png,jpg,gif|max:1024',
            'websites' => 'nullable|array',
        ]);

        $video_id = $this->getYoutubeVideoId($educational_materials['link']);
        if (!$video_id) {
            return back()->withErrors(['link' => [trans('content.add_valid_embed_url')]]);
        }

        $educational_materials['link'] = $video_id;
        $educational_materials['slug'] = SlugService::createSlug(EducationalMaterial::class, 'slug', $educational_materials['title']);

        if ($request->hasFile('thumbnail')) {
            $file = $request->file('thumbnail');
            $file_name = file_upload('/storage/educational', $file);
            $educational_materials['thumbnail'] = $file_name;
        }

        EducationalMaterial::query()->create($educational_materials);

        $request->session()->flash('success', trans('content.added_successfully'));

        return redirect()->route('educational-materials.index');
    }

    public function show($id, $locale = null)
    {
        if (!$locale) {
            $locale = locale();
        }

        $readonly = null;
        if (!$this->user->can('edit-educational_material')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $locale, $readonly);
    }

    public function edit($id, $locale = 'en', $readonly = null)
    {
        $educational_material = EducationalMaterial::findOrFail($id);
        $material_categories = EducationalMaterialCategory::all();

        $all_websites = AffiliateWebsite::all();

        $educational_material->translationObject($locale);
        $obj = new EducationalMaterial();
        $translatable_fields = $obj->getTranslatable();

        return view('templates.crm.admin.educational_material.edit', compact('educational_material', 'material_categories', 'all_websites', 'translatable_fields', 'readonly'));
    }

    public function update(Request $request, $id)
    {
        $educational_material = EducationalMaterial::findOrFail($id);

        $rules = [
            'title' => 'required|string|max:191',
            'description' => 'required|string|max:25000',
            'thumbnail' => 'nullable|file|image|mimes:jpeg,png,jpg,gif|max:1024',
            'link' => 'required|string|max:191',
            'educational_material_category_id' => 'nullable|exists:educational_material_categories,id,deleted_at,NULL',
            'websites' => 'nullable|array',
        ];

        if ($request->get('locale') == config('app.default_locale')) {
            $rules['educational_material_category_id'] .= '|required';
            $rules['websites'] .= '|required';
        }

        $this->validate(request(), $rules);

        $video_id = $this->getYoutubeVideoId($request->link);
        if (!$video_id) {
            return back()->withErrors(['link' => [trans('content.add_valid_embed_url')]]);
        }

        if ($request->hasFile('thumbnail')) {
            $file = $request->file('thumbnail');
            $file_name = file_upload('/storage/educational', $file);
            $educational_material['thumbnail'] = $file_name;
        }

        $educational_material->title = $request->title;
        $educational_material->description = $request->description;
        $educational_material->link = $video_id;
        $educational_material->educational_material_category_id = $request->educational_material_category_id;
        $educational_material->websites = $request->get('websites') ?? [];
        $educational_material->locale = $request->get('locale');
        $educational_material->save();

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->back();
    }

    public function destroy(Request $request, $id)
    {
        $educational_material = EducationalMaterial::findOrFail($id);
        $educational_material->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }

    public function export(Request $request)
    {
        try {
            $query = $this->index(request: $request, export: true);

            ProcessDataExportJob::dispatch(
                exportType: 'educational_materials',
                baseQuery: $query->toSql(),
                bindings: $query->getBindings(),
                filters: $request->all(),
                user: auth()->user(),
                fileName: 'Educational Material',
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

    private function getYoutubeVideoId($video_id)
    {
        if (filter_var($video_id, FILTER_VALIDATE_URL) !== false) {
            // http://www.youtube.com/v/abcxyz123
            if (strpos($video_id, '/v/') !== false) {
                [, $video_id] = explode('/v/', $video_id);
            } else {
                // http://www.youtube.com/watch?v=abcxyz123
                $video_query = parse_url($video_id, PHP_URL_QUERY);
                parse_str($video_query, $video_params);
                $video_id = $video_params['v'];
            }
        }

        $headers = get_headers("https://www.youtube.com/oembed?url=http://www.youtube.com/watch?v=$video_id");

        if (strpos($headers[0], '200')) {
            return $video_id;
        }
    }
}
