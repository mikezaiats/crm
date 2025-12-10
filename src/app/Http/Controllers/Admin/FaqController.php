<?php

namespace App\Http\Controllers\Admin;

use Exception;
use App\Models\Faq;
use App\Models\ErrorLog;
use App\Models\FaqCategory;
use App\Jobs\ProcessDataExportJob;
use Illuminate\Http\Request;
use App\Models\AffiliateWebsite;
use App\Http\Controllers\Controller;
use Cviebrock\EloquentSluggable\Services\SlugService;

class FaqController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request, $export = 0, $language = null)
    {
        $faqs = Faq::query();

        if ($request->has('question')) {
            $faqs->question($request->get('question'));
        }

        if ($request->has('entity')) {
            $faqs->affiliateWebsites($request->get('entity'));
        }

        if ($request->has('category')) {
            $faqs->category($request->get('category'));
        }

        $faqs->with(['faqCategory:id,name'])
            ->translated($language ?? locale())
            ->latest('id');

        if ($export) {
            return $faqs;
        }

        $faqs = $faqs->paginate();

        $affiliate_websites = AffiliateWebsite::query()->pluck('site_name', 'id')->toArray();

        $faq_categories = FaqCategory::query()->pluck('name', 'id')->toArray();

        return view('templates.crm.admin.faq.index', compact('faqs', 'request', 'affiliate_websites', 'faq_categories'));
    }

    public function create()
    {
        $all_websites = AffiliateWebsite::all();

        $faq_categories = FaqCategory::all();

        return view('templates.crm.admin.faq.create', compact('all_websites', 'faq_categories'));
    }

    public function store(Request $request)
    {
        $faq = $this->validate(request(), [
            'question' => 'required|string|max:191',
            'answer' => 'required|string',
            'websites' => 'nullable',
            'faq_category_id' => 'nullable|numeric|exists:faq_categories,id,deleted_at,NULL',
            'featured' => 'required|in:0,1',
        ]);

        $faq['websites'] = $request->get('websites') ?? [];
        $faq['slug'] = SlugService::createSlug(Faq::class, 'slug', $faq['question']);

        Faq::query()->create($faq);

        $request->session()->flash('success', trans('content.added_successfully'));

        return redirect()->route('faqs.index');
    }

    public function show($id, $locale = null)
    {
        if (!$locale) {
            $locale = locale();
        }

        $readonly = null;
        if (!$this->user->can('edit-faq')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $locale, $readonly);
    }

    public function edit($id, $locale = 'en', $readonly = null)
    {
        $faq = Faq::findOrFail($id);

        $faq_categories = FaqCategory::all();

        $all_websites = AffiliateWebsite::all();

        $faq->translationObject($locale);
        $obj = new Faq();
        $translatable_fields = $obj->getTranslatable();

        return view('templates.crm.admin.faq.edit', compact('faq', 'all_websites', 'translatable_fields', 'faq_categories', 'readonly'));
    }

    public function update(Request $request, $id)
    {
        $faq = Faq::findOrFail($id);

        $rules = [
            'question' => 'required|string|max:191',
            'answer' => 'required|string',
        ];
        if ($request->get('locale') == config('app.default_locale')) {
            $rules['websites'] = 'nullable';
            $rules['faq_category_id'] = 'nullable|numeric|exists:faq_categories,id,deleted_at,NULL';
            $rules['featured'] = 'required|in:0,1';
        }
        $this->validate(request(), $rules);

        $faq->question = $request->question;
        $faq->answer = $request->answer;
        $faq->faq_category_id = $request->faq_category_id;
        $faq->featured = $request->featured;
        $faq->websites = $request->get('websites') ?? [];
        $faq->locale = $request->get('locale');
        $faq->save();

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->back();
    }

    public function destroy(Request $request, $id)
    {
        $faq = Faq::findOrFail($id);
        $faq->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }

    public function export(Request $request)
    {
        try {
            $query = $this->index(request: $request, export: true);

            ProcessDataExportJob::dispatch(
                exportType: 'faq_sheets',
                baseQuery: $query->toSql(),
                bindings: $query->getBindings(),
                filters: $request->all(),
                user: auth()->user(),
                fileName: 'Faqs'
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
