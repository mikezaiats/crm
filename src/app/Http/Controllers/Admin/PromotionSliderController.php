<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Jobs\ProcessDataExportJob;
use App\Models\AffiliateWebsite;
use App\Models\AppType;
use App\Models\Country;
use App\Models\ErrorLog;
use App\Models\OrderType;
use App\Models\PromotionSlider;
use App\Repositories\Interfaces\CountryRepositoryInterface;
use Exception;
use Illuminate\Http\Request;

class PromotionSliderController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request, $export = 0)
    {
        $sliders = PromotionSlider::query();
        $countries = Country::getCountries()->pluck('name', 'id')->toArray();
        $app_types = AppType::query()->whereIn('name', AppType::$registrable)->pluck('display_name', 'id')->toArray();

        if ($request->has('title')) {
            $sliders->title($request->get('title'));
        }

        if ($request->has('countries')) {
            $sliders->countries($request->get('countries'));
        }

        if ($request->has('app_types')) {
            $sliders->appTypes($request->get('app_types'));
        }

        if ($export) {
            return $sliders;
        }

        $sliders = $sliders->latest('id')->paginate();

        return view('templates.crm.admin.promotion_slider.index', compact('sliders', 'request', 'countries', 'app_types'));
    }

    public function create()
    {
        $all_websites = AffiliateWebsite::all();

        $region_countries = resolve(CountryRepositoryInterface::class)->getAllCountriesGroupedByRegion();

        $app_types = AppType::query()->whereIn('name', AppType::$registrable)->pluck('display_name', 'id')->toArray();

        $order_types = OrderType::query()->get()->pluck('name', 'id')->toArray();

        return view('templates.crm.admin.promotion_slider.create', compact('all_websites', 'region_countries', 'app_types', 'order_types'));
    }

    public function store(Request $request)
    {
        $slider = $this->validate(request(), [
            'attachment' => 'required|file|image|mimes:jpeg,png,jpg,gif|max:8192',
            'title' => 'nullable|string|max:191|',
            'description' => 'nullable|string|max:500',
            'link' => 'nullable|string:191',
            'websites' => 'nullable',
            'alignment' => 'required',
            'countries' => 'nullable',
            'app_types' => 'required|array',
            'app_types.*' => 'required|integer',
            'order_type_id' => 'nullable|integer'
        ]);

        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');

            $file_name = file_upload('/storage/sliders/', $file);

            $slider['attachment'] = $file_name;
        }

        PromotionSlider::query()->create($slider);

        $request->session()->flash('success', trans('content.added_successfully'));

        return redirect()->route('promotion-sliders.index');
    }

    public function show($id, $locale = null)
    {
        if (!$locale) {
            $locale = locale();
        }

        $readonly = null;
        if (!$this->user->can('edit-promotion_slider')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $locale, $readonly);
    }

    public function edit($id, $locale = 'en', $readonly = null)
    {
        $slider = PromotionSlider::findOrFail($id);

        $region_countries = resolve(CountryRepositoryInterface::class)->getAllCountriesGroupedByRegion();

        $all_websites = AffiliateWebsite::all();

        $app_types = AppType::query()->whereIn('name', AppType::$registrable)->pluck('display_name', 'id')->toArray();

        $order_types = OrderType::query()->get()->pluck('name', 'id')->toArray();

        $slider->translationObject($locale);

        $obj = new PromotionSlider();

        $translatable_fields = $obj->getTranslatable();

        return view('templates.crm.admin.promotion_slider.edit', compact('slider', 'all_websites', 'translatable_fields', 'readonly', 'region_countries', 'app_types', 'order_types'));
    }

    public function update(Request $request, $id)
    {
        $sliders = PromotionSlider::findOrFail($id);

        if ($request->get('locale') == config('app.fallback_locale')) {
            $rules = [
                'attachment' => 'nullable|file|image|mimes:jpeg,png,jpg,gif|max:3072',
                'title' => 'nullable|string|max:191',
                'description' => 'nullable|string|max:500',
                'link' => 'nullable|string:191',
                'websites' => 'nullable',
                'alignment' => 'required',
                'countries' => 'nullable',
                'app_types' => 'required|array',
                'app_types.*' => 'required|integer',
                'order_type_id' => 'nullable|integer'
            ];
        } else {
            $rules = [
                'attachment' => 'nullable|file|image|mimes:jpeg,png,jpg,gif|max:8192',
                'title' => 'nullable|string|max:191',
                'description' => 'nullable|string|max:500',
            ];
        }
        $this->validate(request(), $rules);

        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');

            $file_name = file_upload('/storage/sliders/', $file);

            $sliders['attachment'] = $file_name;
        }

        $sliders->title = $request->get('title');
        $sliders->description = $request->get('description');
        $sliders->link = $request->get('link');
        $sliders->alignment = $request->get('alignment');
        $sliders->websites = $request->get('websites');
        $sliders->countries = $request->get('countries') ?? [];
        $sliders->app_types = $request->get('app_types');
        $sliders->locale = $request->get('locale');
        $sliders->order_type_id = $request->get('order_type_id');
        $sliders->save();

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->back();
    }

    public function export(Request $request)
    {
        $data = $this->index($request, 1);

        try {
            $query = $this->index(request: $request, export: true);

            ProcessDataExportJob::dispatch(
                exportType: 'promotion_sliders',
                baseQuery: $query->toSql(),
                bindings: $query->getBindings(),
                filters: $request->all(),
                user: auth()->user(),
                fileName: 'Promotion Sliders',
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
        $sliders = PromotionSlider::findOrFail($id);
        $sliders->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }
}
