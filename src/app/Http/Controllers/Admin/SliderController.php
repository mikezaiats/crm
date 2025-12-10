<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Jobs\ProcessDataExportJob;
use App\Models\AffiliateWebsite;
use App\Models\ErrorLog;
use App\Models\Slider;
use App\Repositories\Interfaces\CountryRepositoryInterface;
use Exception;
use Illuminate\Http\Request;

class SliderController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request, $export = 0)
    {
        $sliders = Slider::query();

        if ($request->has('title')) {
            $sliders->title($request->get('title'));
        }

        if ($export) {
            return $sliders;
        }

        $sliders = $sliders->latest('id')->paginate();

        $affiliateWebsiteArr = AffiliateWebsite::query()->pluck('site_name', 'id')->toArray();

        return view('templates.crm.admin.slider.index', compact('sliders', 'request', 'affiliateWebsiteArr'));
    }

    public function create()
    {
        $all_websites = AffiliateWebsite::all();

        $all_countries = resolve(CountryRepositoryInterface::class)->getAllCountriesGroupedByRegion();

        return view('templates.crm.admin.slider.create', compact('all_websites', 'all_countries'));
    }

    public function store(Request $request)
    {
        $slider = $this->validate(request(), [
            'attachment' => 'required|file|image|mimes:jpeg,png,jpg,gif|max:8192',
            'title' => 'nullable|string|max:191|',
            'description' => 'nullable|string|max:500',
            'link' => 'nullable',
            'websites' => 'nullable',
            'countries' => 'nullable|array',
            'allow_reg_buttons' => 'required',
            'alignment' => 'required',
        ]);

        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');

            $file_name = file_upload('storage/sliders', $file);

            $slider['attachment'] = $file_name;
        }

        $slider['websites'] = ($request['websites'] ? json_encode($request['websites']) : json_encode([]));
        Slider::query()->create($slider);

        $request->session()->flash('success', trans('content.added_successfully'));

        return redirect()->route('sliders.index');
    }

    public function show($id, $locale = null)
    {
        if (!$locale) {
            $locale = locale();
        }

        $readonly = null;
        if (!$this->user->can('edit-slider')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $locale, $readonly);
    }

    public function edit($id, $locale = 'en', $readonly = null)
    {
        $slider = Slider::findOrFail($id);

        $all_websites = AffiliateWebsite::all();

        $all_countries = resolve(CountryRepositoryInterface::class)->getAllCountriesGroupedByRegion();

        $enabled_websites = json_decode($slider->websites);

        $slider->translationObject($locale);
        $obj = new Slider();
        $translatable_fields = $obj->getTranslatable();

        return view('templates.crm.admin.slider.edit', compact('slider', 'all_websites', 'all_countries', 'enabled_websites', 'translatable_fields', 'readonly'));
    }

    public function update(Request $request, $id)
    {
        $sliders = Slider::findOrFail($id);

        $rules = [
            'attachment' => 'nullable|file|image|mimes:jpeg,png,jpg,gif|max:8192',
            'title' => 'nullable|string|max:191',
            'description' => 'nullable|string|max:500',
        ];

        if ($request->get('locale') == config('app.default_locale')) {
            $rules = [
                'link' => 'nullable',
                'websites' => 'nullable',
                'countries' => 'nullable|array',
                'allow_reg_buttons' => 'required',
                'alignment' => 'required',
            ];
        }

        $this->validate(request(), $rules);

        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');

            $file_name = file_upload('storage/sliders', $file);

            $sliders['attachment'] = $file_name;
        }

        $sliders->title = $request->get('title');
        $sliders->description = $request->get('description');
        $sliders->link = $request->get('link');
        $sliders->allow_reg_buttons = $request->get('allow_reg_buttons');
        $sliders->alignment = $request->get('alignment');
        $sliders->websites = ($request['websites'] ? json_encode($request['websites']) : json_encode([]));
        $sliders->countries = $request->get('countries');
        $sliders->locale = $request->get('locale');
        $sliders->save();

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->back();
    }

    public function export(Request $request)
    {
        try {
            $query = $this->index(request: $request, export: true);

            ProcessDataExportJob::dispatch(
                exportType: 'sliders',
                baseQuery: $query->toSql(),
                bindings: $query->getBindings(),
                filters: $request->all(),
                user: auth()->user(),
                fileName: 'Sliders Reports',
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

    public function destroy(Request $request, $id)
    {
        $sliders = Slider::findOrFail($id);
        $sliders->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }
}
