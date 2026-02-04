<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Jobs\ProcessDataExportJob;
use App\Libraries\Manaf\LookupCountries;
use App\Models\AffiliateWebsite;
use App\Models\Country;
use App\Models\ErrorLog;
use App\Models\Timezone;
use Exception;
use Illuminate\Http\Request;

class CountryController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request, $export = 0)
    {
        $countries = Country::query();

        if ($request->has('name')) {
            $countries->name($request->get('name'));
        }

        if ($request->has('country_code')) {
            $countries->countryCode($request->get('country_code'));
        }

        if ($request->has('region')) {
            $countries->region($request->get('region'));
        }

        if ($request->has('no_provinces')) {
            $countries->doesntHave('provinces');
        }

        if ($request->has('otp_type')) {
            $countries->otpType($request->get('otp_type'));
        }

        if ($export) {
            return $countries;
        }

        $countries = $countries
            ->withAggregate('timezone', 'name')
            ->withCount('provinces')
            ->withCount('userCitizenships')
            ->withCount('userCountries')
            ->latest('id')
            ->paginate();

        $affiliateWebsiteArr = AffiliateWebsite::getActiveAffiliateWebsites();

        $otpChannels = Country::$otpChannels;

        return view('templates.crm.admin.country.index', compact('countries', 'request', 'affiliateWebsiteArr', 'otpChannels'));
    }

    public function create()
    {
        $regions = Country::REGIONS;

        $time_zones = Timezone::query()->pluck('name', 'id')->toArray();

        $all_websites = AffiliateWebsite::all();

        $all_channels = Country::$otpChannels;

        return view('templates.crm.admin.country.create', compact(
            'regions',
            'all_websites',
            'time_zones',
            'all_channels'
        ));
    }

    public function store(Request $request)
    {
        $data = $this->validate(request(), [
            'name' => 'required|string|max:191|unique:countries,name,NULL,id,deleted_at,NULL',
            'nationality' => 'required|string|max:191|unique:countries,nationality,NULL,id,deleted_at,NULL',
            'country_code' => 'required|string|max:2',
            'iso_country_code' => 'required|string|max:3',
            'phone_code' => 'required',
            'region' => 'required|string|max:191',
            'mt_region' => 'nullable',
            'websites' => 'nullable|array',
            'nationalities_websites' => 'nullable|array',
            'timezone_id' => 'required',
            'country_number' => 'required',
            'sms_sender_name' => 'required|in:0,1',
            'otp_verification_channels' => 'nullable|array',
        ]);

        $country = Country::query()->create($data);

        $this->integrationWithManaf(class: LookupCountries::class, object: $country, method: 'insert');

        $request->session()->flash('success', trans('content.added_successfully'));

        return redirect()->route('countries.index');
    }

    public function show($id, $locale = null)
    {
        if (!$locale) {
            $locale = locale();
        }

        $readonly = null;
        if (!$this->user->can('edit-country')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $locale, $readonly);
    }

    public function edit($id, $locale = 'en', $readonly = null)
    {
        $country = Country::findOrFail($id);

        $time_zones = Timezone::query()->pluck('name', 'id')->toArray();

        $country->translationObject($locale);
        $obj = new Country();

        $translatable_fields = $obj->getTranslatable();
        $regions = Country::REGIONS;

        $all_websites = AffiliateWebsite::all();

        $all_channels = Country::$otpChannels;

        return view('templates.crm.admin.country.edit', compact(
            'country',
            'translatable_fields',
            'regions',
            'readonly',
            'all_websites',
            'time_zones',
            'all_channels'
        ));
    }

    public function update(Request $request, $id)
    {
        $country = Country::findOrFail($id);

        $rules = [
            'name' => 'required|string|max:191|unique:countries,name,' . $id . ',id,deleted_at,NULL',
            'nationality' => 'required|string|max:191',
        ];

        if ($request->get('locale') == config('app.fallback_locale')) {
            $rules['country_code'] = 'required|string|max:2';
            $rules['iso_country_code'] = 'required|string|max:3';
            $rules['phone_code'] = 'required';
            $rules['region'] = 'required|string|max:191';
            $rules['mt_region'] = 'nullable';
            $rules['websites'] = 'nullable|array';
            $rules['nationalities_websites'] = 'nullable|array';
            $rules['timezone_id'] = 'required';
            $rules['country_number'] = 'required';
            $rules['sms_sender_name'] = 'required|in:0,1';
            $rules['otp_verification_channels'] = 'nullable|array';
        }

        $this->validate(request(), $rules);

        $country->name = $request->get('name');
        $country->nationality = $request->get('nationality');
        $country->country_code = $request->get('country_code');
        $country->iso_country_code = $request->get('iso_country_code');
        $country->phone_code = $request->get('phone_code');
        $country->locale = $request->get('locale');
        $country->region = $request->get('region');
        $country->mt_region = $request->get('mt_region');
        $country->websites = $request->get('websites');
        $country->nationalities_websites = $request->get('nationalities_websites');
        $country->otp_verification_channels = $request->get('otp_verification_channels');
        $country->timezone_id = $request->get('timezone_id');
        $country->country_number = $request->get('country_number');
        $country->sms_sender_name = $request->get('sms_sender_name');
        $country->save();

        $this->integrationWithManaf(class: LookupCountries::class, object: $country, method: 'update');

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->back();
    }

    public function export(Request $request)
    {
        try {
            $query = $this->index(request: $request, export: true);

            ProcessDataExportJob::dispatch(
                exportType: 'countries',
                baseQuery: $query->toSql(),
                bindings: $query->getBindings(),
                filters: $request->all(),
                user: auth()->user(),
                fileName: 'Countries',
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
        $country = Country::findOrFail($id)->delete();

        $this->integrationWithManaf(class: LookupCountries::class, object: $country, method: 'delete');

        session()->flash('success', trans('content.deleted_successfully'));
    }
}
