<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Jobs\ProcessDataExportJob;
use App\Models\AffiliateWebsite;
use App\Models\Country;
use App\Models\ErrorLog;
use App\Models\Language;
use App\Models\Seminar;
use App\Models\SeminarUser;
use App\Models\Timezone;
use Exception;
use Illuminate\Http\Request;

class SeminarController extends Controller
{
    public function index(Request $request)
    {
        $seminars = Seminar::query();

        if ($request->has('name')) {
            $seminars->where('name', 'like', '%' . $request->get('name') . '%');
        }

        if ($request->has('start_from')) {
            $seminars->startFrom($request->get('start_from'));
        }

        if ($request->has('start_to')) {
            $seminars->startTo($request->get('start_to'));
        }

        $seminars = $seminars->with('seminarUsers')
            ->withAggregate('affiliateWebsite', 'name')
            ->withAggregate('language', 'abbreviation')
            ->withCount('seminarUsers')->latest('id')->paginate();

        return view('templates.crm.admin.seminar.index', compact('seminars', 'request'));
    }

    public function create()
    {
        $websites = AffiliateWebsite::query()->pluck('site_name', 'id')->toArray();

        $languages = Language::query()->whereJsonLength('websites', '>', 0)->pluck('name', 'id')->toArray();

        $time_zones = Timezone::query()->pluck('name', 'id')->toArray();

        return view('templates.crm.admin.seminar.create', compact('websites', 'languages', 'time_zones'));
    }

    public function store(Request $request)
    {
        $rules = [
            'name' => 'required|string|max:191',
            'affiliate_website_id' => 'required|numeric|exists:affiliate_websites,id,deleted_at,NULL',
            'language_id' => 'required|numeric|exists:languages,id,deleted_at,NULL',
            'start_time' => 'required|date|after:' . now()->subMinutes(20),
            'end_time' => 'required|date|after:start_time',
            'location' => 'required|string',
            'timezone_id' => 'required',
            'link' => 'nullable|url|string|max:191',
            'agenda' => 'nullable|string|max:50000',
            'has_qr' => 'nullable|in:0,1',
        ];

        $seminar = $this->validate(request(), $rules);

        Seminar::query()->create($seminar);

        $request->session()->flash('success', trans('content.created_successfully'));

        return redirect(route('seminars.index'));
    }

    public function show($id, $locale = null)
    {
        $seminar = Seminar::with(['seminarUsers'])->findOrFail($id);

        if (!$locale) {
            $locale = locale();
        }

        $readonly = null;
        if (!auth()->user()?->can('edit-seminar')) {
            $readonly = 'disabled';
        }

        return $this->edit($seminar, $locale, $readonly);
    }

    public function edit($seminar, $locale = 'en', $readonly = null)
    {
        $websites = AffiliateWebsite::query()->pluck('site_name', 'id')->toArray();

        $languages = Language::query()->whereJsonLength('websites', '>', 0)->pluck('name', 'id')->toArray();

        $time_zones = Timezone::query()->pluck('name', 'id')->toArray();

        $seminar->translationObject($locale);
        $translatable_fields = $seminar->getTranslatable();

        return view('templates.crm.admin.seminar.edit', compact(
            'seminar',
            'readonly',
            'websites',
            'languages',
            'time_zones',
            'translatable_fields'
        ));
    }

    public function update(Request $request, $id)
    {
        $seminar = Seminar::findOrFail($id);

        $rules = [
            'name' => 'required|string|max:191',
            'location' => 'required|string',
            'agenda' => 'nullable|string',
        ];

        if ($request->get('locale') == config('app.default_locale')) {
            $rules = [
                'name' => 'required|string|max:191',
                'start_time' => 'required|date',
                'end_time' => 'required|date|after:start_time',
                'affiliate_website_id' => 'required|numeric|exists:affiliate_websites,id,deleted_at,NULL',
                'language_id' => 'required|numeric|exists:languages,id,deleted_at,NULL',
                'location' => 'required|string',
                'timezone_id' => 'required',
                'link' => 'nullable|url|string|max:191',
                'agenda' => 'nullable|string',
                'has_qr' => 'nullable|in:0,1',
            ];
        }
        $this->validate(request(), $rules);

        $seminar->name = $request->get('name');
        $seminar->agenda = $request->get('agenda');
        $seminar->location = $request->get('location');
        $seminar->locale = $request->get('locale');
        $seminar->start_time = $request->get('start_time');
        $seminar->end_time = $request->get('end_time');
        $seminar->affiliate_website_id = $request->affiliate_website_id;
        $seminar->language_id = $request->language_id;
        $seminar->timezone_id = $request->get('timezone_id');
        $seminar->has_qr = $request->get('has_qr');
        $seminar->link = $request->get('link');
        $seminar->save();

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->route('seminars.index');
    }

    public function destroy($id)
    {
        $seminar = Seminar::findOrFail($id);
        $seminar->delete();

        return session()->flash('deleted', trans('content.deleted_successfully'));
    }

    public function seminarUsers(Request $request, $id, $export = 0)
    {
        $seminar_users = SeminarUser::query()->with('country')->where('seminar_id', $id);

        $countries = Country::getCountries()->pluck('name', 'id')->toArray();

        if ($request->has('name')) {
            $seminar_users->userName($request->get('name'));
        }

        if ($request->has('email')) {
            $seminar_users->email($request->get('email'));
        }

        if ($request->has('mobile')) {
            $seminar_users->mobile($request->get('mobile'));
        }

        if ($request->has('country_ids')) {
            $seminar_users->country($request->get('country_ids'));
        }

        if ($request->has('from_date') && is_valid_date($request->get('from_date'))) {
            $seminar_users->scopeRegisterFromDate($request->get('from_date'));
        }

        if ($request->has('to_date') && is_valid_date($request->get('to_date'))) {
            $seminar_users->scopeRegisterToDate($request->get('to_date'));
        }

        if ($request->has('source')) {
            $seminar_users->source($request->get('source'));
        }

        if ($request->has('attend')) {
            $seminar_users->attend($request->get('attend'));
        }

        $seminar_users = $seminar_users->latest('id');

        if ($export) {
            return $seminar_users;
        }

        $seminar_users = $seminar_users->paginate();

        return view('templates.crm.admin.seminar.users', compact(
            'id',
            'seminar_users',
            'request',
            'countries'
        ));
    }

    public function export(Request $request, $seminar_id)
    {
        try {
            $query = $this->seminarUsers(request: $request, export: true);

            ProcessDataExportJob::dispatch(
                exportType: 'seminar_users',
                baseQuery: $query->toSql(),
                bindings: $query->getBindings(),
                filters: array_merge($request->all(), ['id' => $seminar_id]),
                user: auth()->user(),
                fileName: 'Seminar Users Data',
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
