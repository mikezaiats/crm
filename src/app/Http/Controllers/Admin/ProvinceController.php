<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Jobs\ProcessDataExportJob;
use App\Libraries\Manaf\LookupCities;
use App\Models\Country;
use App\Models\ErrorLog;
use App\Models\Province;
use Exception;
use Illuminate\Http\Request;

class ProvinceController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request, $export = 0)
    {
        $states = Province::query()->with(['country']);

        $states = $states->orderBy('country_id');

        if ($request->has('country_id')) {
            $states->country($request->get('country_id'));
        }

        if ($request->has('name')) {
            $states->name($request->get('name'));
        }
        if ($export) {
            return $states;
        }

        $states = $states->latest('id')->paginate();

        $states = Province::getTranslatedContent($states, session('locale'));

        $country = Country::getCountries(true)->pluck('name', 'id')->toArray();

        return view('templates.crm.admin.province.index', compact('states', 'request', 'country'));
    }

    public function create(Request $request)
    {
        $state_id_selected = $request->get('country_id');

        $countries = Country::getCountries(true)->pluck('name', 'id')->toArray();

        return view('templates.crm.admin.province.create', compact('countries', 'state_id_selected', 'request'));
    }

    public function store(Request $request)
    {
        $state = $this->validate(request(), [
            'country_id' => 'required|exists:countries,id,deleted_at,NULL',
            'name' => 'required|string|max:191',
            'iso' => 'required|unique:provinces,iso,NULL,id,deleted_at,NULL|max:19',
        ]);

        $province = Province::query()->create($state);

        $this->integrationWithManaf(class :LookupCities::class, object: $province, method: 'insert');

        $request->session()->flash('success', trans('content.added_successfully'));

        return redirect()->route('provinces.index', ['country_id' => $request->country_id]);
    }

    public function show($id, $locale = null)
    {
        if (!$locale) {
            $locale = locale();
        }

        $readonly = null;

        if (!$this->user->can('edit-payment_gateway_exception')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $readonly, $locale);
    }

    public function edit($id, $readonly, $locale)
    {
        $state = Province::findOrFail($id);
        $state->translationObject($locale);

        $countries = Country::getCountries(true);
        $countries = Country::getTranslatedContent($countries, $locale)->pluck('name', 'id')->toArray();

        return view('templates.crm.admin.province.edit', compact('countries', 'state', 'readonly'));
    }

    public function update(Request $request, $id)
    {
        $state = Province::findOrFail($id);

        $this->validate(request(), [
            'locale' => 'nullable',
            'country_id' => 'required|exists:countries,id,deleted_at,NULL',
            'name' => 'required|string|max:191',
        ]);

        $state->country_id = $request->country_id;
        $state->locale = $request->get('locale');
        $state->name = $request->name;
        $state->save();

        $this->integrationWithManaf(class :LookupCities::class, object: $state, method: 'update');

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->route('provinces.index', ['country_id' => $state->country_id]);
    }

    public function destroy(Request $request, $id)
    {
        $state = Province::findOrFail($id);

        $state->delete();

        $this->integrationWithManaf(class :LookupCities::class, object: $state, method: 'delete');

        session()->flash('success', trans('content.deleted_successfully'));
    }

    public function export(Request $request)
    {
        try {
            $query = $this->index(request: $request, export: true);

            ProcessDataExportJob::dispatch(
                exportType: 'provinces',
                baseQuery: $query->toSql(),
                bindings: $query->getBindings(),
                filters: $request->all(),
                user: auth()->user(),
                fileName: 'Province Report',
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

    public function getProvincesByCountryCode(Request $request)
    {
        $provinces = [];
        $post_code = null;

        $country = $request->get('country');

        if ($country) {
            $provinces = Province::query()
            ->whereHas('country', function ($c) use ($country) {
                $c->where('country_code', $country);
            })
            ->with(['translations'])
            ->get(['id as p_id', 'name']);

            $provinces = Province::getTranslatedContent($provinces, session('locale'))->keyBy('name')->sortBy('name');

            $post_code = Country::query()->where('country_code', $country)->value('phone_code') ?? null;
        }

        return response([
            'provinces' => $provinces,
            'post_code' => $post_code,
        ]);
    }
}
