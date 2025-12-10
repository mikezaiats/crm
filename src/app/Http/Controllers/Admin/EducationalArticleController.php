<?php

namespace App\Http\Controllers\Admin;

use App\Models\ErrorLog;
use App\Jobs\ProcessDataExportJob;
use Illuminate\Http\Request;
use App\Models\AffiliateWebsite;
use App\Models\EducationalArticle;
use App\Http\Controllers\Controller;
use Cviebrock\EloquentSluggable\Services\SlugService;
use Exception;

class EducationalArticleController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request, $export = 0)
    {
        $educational_rticles = EducationalArticle::query();

        if ($request->has('title')) {
            $title_selected = $request->get('title');
            $educational_rticles->title($title_selected);
        }
        if ($export) {
            return $educational_rticles;
        }
        $educational_rticles = $educational_rticles->latest('id')->paginate();

        $affiliateWebsiteArr = AffiliateWebsite::query()->pluck('site_name', 'id')->toArray();

        return view('templates.crm.admin.educational_article.index', compact('educational_rticles', 'request', 'affiliateWebsiteArr'));
    }

    public function create()
    {
        $all_websites = AffiliateWebsite::all();
        $experience_level = EducationalArticle::EXPERIENCE_LEVEL;

        return view('templates.crm.admin.educational_article.create', compact('all_websites', 'experience_level'));
    }

    public function store(Request $request)
    {
        $educational_rticles = $this->validate(request(), [
            'title' => 'required|string|max:191',
            'overview' => 'required|string|max:20000',
            'description' => 'required|string|max:4294967295',
            'experience_level' => 'required|string|max:191',
            'reding_time' => 'required|numeric',
            'outcome' => 'required|string|max:20000',
            'websites' => 'nullable|array',
        ]);

        $educational_rticles['slug'] = SlugService::createSlug(EducationalArticle::class, 'slug', $educational_rticles['title']);

        EducationalArticle::query()->create($educational_rticles);

        $request->session()->flash('success', trans('content.added_successfully'));

        return redirect()->route('educational-articles.index');
    }

    public function show($id, $locale = null)
    {
        if (!$locale) {
            $locale = locale();
        }

        $readonly = null;
        if (!$this->user->can('edit-educational_article')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $locale, $readonly);
    }

    public function edit($id, $locale = 'en', $readonly = null)
    {
        $educational_rticle = EducationalArticle::findOrFail($id);
        $experience_level = EducationalArticle::EXPERIENCE_LEVEL;

        $all_websites = AffiliateWebsite::all();

        $educational_rticle->translationObject($locale);
        $obj = new EducationalArticle();
        $translatable_fields = $obj->getTranslatable();

        return view('templates.crm.admin.educational_article.edit', compact('educational_rticle', 'all_websites', 'translatable_fields', 'experience_level', 'readonly'));
    }

    public function update(Request $request, $id)
    {
        $educational_rticle = EducationalArticle::findOrFail($id);

        $rules = [
            'title' => 'required|string|max:191',
            'overview' => 'required|string|max:20000',
            'description' => 'required|string|max:4294967295',
            'outcome' => 'required|string|max:20000',
        ];

        if ($request->get('locale') == config('app.default_locale')) {
            $rules['reding_time'] = 'required|numeric';
            $rules['experience_level'] = 'required|string|max:191';
            $rules['websites'] = 'nullable|array';
        }

        $this->validate(request(), $rules);

        $educational_rticle->title = $request->title;
        $educational_rticle->overview = $request->overview;
        $educational_rticle->description = $request->description;
        $educational_rticle->experience_level = $request->experience_level;
        $educational_rticle->reding_time = $request->reding_time;
        $educational_rticle->outcome = $request->outcome;
        $educational_rticle->websites = $request->websites;
        $educational_rticle->locale = $request->locale;
        $educational_rticle->save();

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->back();
    }

    public function destroy(Request $request, $id)
    {
        $educational_material = EducationalArticle::findOrFail($id);
        $educational_material->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }

    public function export(Request $request)
    {
        try {
            $query = $this->index(request: $request, export: true);

            ProcessDataExportJob::dispatch(
                exportType: 'educational_articles',
                baseQuery: $query->toSql(),
                bindings: $query->getBindings(),
                filters: $request->all(),
                user: auth()->user(),
                fileName: 'Educational Articles',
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
