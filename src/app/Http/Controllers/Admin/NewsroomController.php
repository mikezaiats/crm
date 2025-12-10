<?php

namespace App\Http\Controllers\Admin;

use App\Models\ErrorLog;
use App\Models\Newsroom;
use App\Jobs\ProcessDataExportJob;
use Illuminate\Http\Request;
use App\Models\AffiliateWebsite;
use App\Http\Controllers\Controller;
use Cviebrock\EloquentSluggable\Services\SlugService;
use Exception;

class NewsroomController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request, $export = 0)
    {
        $newsrooms = Newsroom::query();

        if ($request->has('title')) {
            $newsrooms->title($request->get('title'));
        }

        if ($request->has('category')) {
            $newsrooms->category($request->get('category'));
        }

        if ($request->has('article_date')) {
            $newsrooms->articleDate($request->get('article_date'));
        }

        if ($export) {
            return $newsrooms;
        }

        $newsrooms = $newsrooms->latest('id')->paginate();

        $affiliateWebsiteArr = AffiliateWebsite::query()->pluck('site_name', 'id')->toArray();

        return view('templates.crm.admin.newsroom.index', compact('request', 'newsrooms', 'affiliateWebsiteArr'));
    }

    public function create()
    {
        $all_websites = AffiliateWebsite::all();

        return view('templates.crm.admin.newsroom.create', compact('all_websites'));
    }

    public function store(Request $request)
    {
        $newsrooms = $this->validate(request(), [
            'title' => 'required|string|max:191',
            'description' => 'required|string|max:25000',
            'thumbnail' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'websites' => 'nullable',
            'article_date' => 'required|date',
        ]);

        $newsrooms['slug'] = SlugService::createSlug(Newsroom::class, 'slug', $newsrooms['title']);
        $newsrooms['websites'] = ($request['websites'] ? json_encode($request['websites']) : json_encode([]));

        if ($request->hasFile('thumbnail')) {
            $file = $request->file('thumbnail');
            $file_name = file_upload('/storage/newsroom', $file);
            $newsrooms['thumbnail'] = $file_name;
        }

        Newsroom::query()->create($newsrooms);

        $request->session()->flash('success', trans('content.added_successfully'));

        return redirect()->route('newsroom.index');
    }

    public function show($id, $locale = null)
    {
        if (!$locale) {
            $locale = locale();
        }

        $readonly = null;
        if (!$this->user->can('edit-newsroom')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $locale, $readonly);
    }

    public function edit($id, $locale = 'en', $readonly = null)
    {
        $all_websites = AffiliateWebsite::all();
        $newsroom = Newsroom::findOrFail($id);
        $all_websites = AffiliateWebsite::all();
        $newsroom->translationObject($locale);
        $enabled_websites = json_decode($newsroom->websites);
        $obj = new Newsroom();
        $translatable_fields = $obj->getTranslatable();

        return view('templates.crm.admin.newsroom.edit', compact('readonly', 'obj', 'newsroom', 'translatable_fields', 'all_websites', 'enabled_websites'));
    }

    public function update(Request $request, $id)
    {
        $newsroom = Newsroom::findOrFail($id);

        $rules = [
            'title' => 'required|string|max:191',
            'description' => 'required|string',
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ];

        if ($request->get('locale') == config('app.default_locale')) {
            $rules = [
                'websites' => 'nullable',
                'article_date' => 'required|date',
            ];
        }

        $this->validate(request(), $rules);

        if ($request->hasFile('thumbnail')) {
            $file = $request->file('thumbnail');
            $file_name = file_upload('/storage/newsroom', $file);
            $newsroom['thumbnail'] = $file_name;
        }

        $newsroom->title = $request->title;
        $newsroom->description = $request->description;
        $newsroom->article_date = $request->article_date;
        $newsroom->locale = $request->get('locale');
        $newsroom->websites = ($request['websites'] ? json_encode($request['websites']) : json_encode([]));
        $newsroom->save();
        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->back();
    }

    public function destroy(Request $request, $id)
    {
        $newsroom = Newsroom::findOrFail($id);
        $newsroom->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }

    public function export(Request $request)
    {
        try {
            $query = $this->index(request: $request, export: true);

            ProcessDataExportJob::dispatch(
                exportType: 'newsrooms',
                baseQuery: $query->toSql(),
                bindings: $query->getBindings(),
                filters: $request->all(),
                user: auth()->user(),
                fileName: 'Newsroom',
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
