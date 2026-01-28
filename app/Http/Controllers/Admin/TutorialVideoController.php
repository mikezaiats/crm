<?php

namespace App\Http\Controllers\Admin;

use App\Models\ErrorLog;
use App\Jobs\ProcessDataExportJob;
use Illuminate\Http\Request;
use App\Models\TutorialVideo;
use App\Models\AffiliateWebsite;
use App\Http\Controllers\Controller;
use App\Helpers\GetYoutubeVideoIdHelper;
use App\Rules\YouTubeUrl;
use Exception;

class TutorialVideoController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request, $export = 0)
    {
        $tutorial_videos = TutorialVideo::query();

        if ($request->has('title')) {
            $tutorial_videos->title($request->get('title'));
        }
        if ($export) {
            return $tutorial_videos;
        }
        $tutorial_videos = $tutorial_videos->latest('id')->paginate();

        return view('templates.crm.admin.tutorial_video.index', compact('tutorial_videos', 'request'));
    }

    public function create()
    {
        $all_websites = AffiliateWebsite::all();

        return view('templates.crm.admin.tutorial_video.create', compact('all_websites'));
    }

    public function store(Request $request)
    {
        $tutorial_videos = $this->validate(request(), [
            'title' => 'required|string|max:191',
            'key' => 'required|string|max:191',
            'thumbnail' => 'required|file|image|mimes:jpeg,png,jpg,gif|max:1024',
            'link' => ['required', 'url', 'max:191', new YouTubeUrl()],
            'websites' => 'nullable|array',
            'featured' => 'nullable',
        ]);

        if ($request->hasFile('thumbnail')) {
            $file = $request->file('thumbnail');
            $file_name = file_upload('/storage/platform-tutorials/', $file);

            $tutorial_videos['thumbnail'] = $file_name;
        }
        $video_id = GetYoutubeVideoIdHelper::getYoutubeVideoId($tutorial_videos['link']);
        if (!$video_id) {
            return back()->withErrors(['link' => [trans('content.add_valid_embed_url')]])->withInput();
        }
        $tutorial_videos['link'] = $video_id;
        $tutorial_videos['featured'] = $request->boolean('featured');

        TutorialVideo::query()->create($tutorial_videos);

        $request->session()->flash('success', trans('content.added_successfully'));

        return redirect()->route('tutorial-videos.index');
    }

    public function show($id, $locale = null)
    {
        if (!$locale) {
            $locale = locale();
        }

        $readonly = null;
        if (!$this->user->can('edit-tutorial_video')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $locale, $readonly);
    }

    public function edit($id, $locale = 'en', $readonly = null)
    {
        $tutorial_video = TutorialVideo::findOrFail($id);
        $all_websites = AffiliateWebsite::all();
        $tutorial_video->translationObject($locale);
        $obj = new TutorialVideo();
        $translatable_fields = $obj->getTranslatable();

        return view('templates.crm.admin.tutorial_video.edit', compact('tutorial_video', 'all_websites', 'translatable_fields', 'readonly'));
    }

    public function update(Request $request, $id)
    {
        $tutorial_video = TutorialVideo::findOrFail($id);

        $rules = [
            'title' => 'required|string|max:191',
            'link' => ['required', 'url', 'max:191', new YouTubeUrl()],
            'thumbnail' => 'nullable|file|image|mimes:jpeg,png,jpg,gif|max:1024',
            'featured' => 'nullable',
        ];

        if ($request->get('locale') == config('app.fallback_locale')) {
            $rules += [
                'key' => 'required|string|max:191',
                'websites' => 'nullable|array',
            ];
        }

        $this->validate(request(), $rules);

        $video_id = GetYoutubeVideoIdHelper::getYoutubeVideoId($request->link);
        if (!$video_id) {
            return back()->withErrors(['link' => [trans('content.add_valid_embed_url')]])->withInput();
        }

        if ($request->hasFile('thumbnail')) {
            $file = $request->file('thumbnail');
            $file_name = file_upload('/storage/platform-tutorials/', $file);

            $tutorial_video['thumbnail'] = $file_name;
        }

        $tutorial_video->title = $request->title;
        $tutorial_video->key = $request->key;
        $tutorial_video->featured = $request->boolean('featured');
        $tutorial_video->locale = $request->get('locale');
        $tutorial_video->websites = $request->get('websites') ?? [];
        $tutorial_video->link = $video_id;

        $tutorial_video->save();

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->back();
    }

    public function destroy(Request $request, $id)
    {
        $tutorial_video = TutorialVideo::findOrFail($id);
        $tutorial_video->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }

    public function export(Request $request)
    {
        try {
            $query = $this->index(request: $request, export: true);

            ProcessDataExportJob::dispatch(
                exportType: 'tutorial_videos',
                baseQuery: $query->toSql(),
                bindings: $query->getBindings(),
                filters: $request->all(),
                user: auth()->user(),
                fileName: 'Tutorial Videos',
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
