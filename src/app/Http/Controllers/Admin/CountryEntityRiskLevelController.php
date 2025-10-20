<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AffiliateWebsite;
use App\Models\Country;
use App\Models\CountryEntityRiskLevel;
use Illuminate\Http\Request;

class CountryEntityRiskLevelController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request, $export = 0)
    {
        $levels = CountryEntityRiskLevel::RISK_RATING;
        $websites = AffiliateWebsite::query()->pluck('site_name', 'id')->toArray();
        $countries = Country::query()->pluck('name', 'id')->toArray();

        $data = CountryEntityRiskLevel::query();

        if ($request->has('country_id')) {
            $data->where('country_id', $request->get('country_id'));
        }

        if ($request->has('affiliate_website_id')) {
            $data->where('affiliate_website_id', $request->get('affiliate_website_id'));
        }

        if ($request->has('risk_level')) {
            $data->where('risk_level', $request->get('risk_level'));
        }

        $data = $data->withAggregate('country', 'name')->withAggregate('affiliateWebsite', 'name')->latest('id')->paginate();

        return view('templates.crm.admin.country-entity-risk-level.index', compact('data', 'levels', 'websites', 'countries', 'request'));
    }

    public function create()
    {
        $levels = CountryEntityRiskLevel::RISK_RATING;
        $websites = AffiliateWebsite::query()->pluck('site_name', 'id')->toArray();
        $countries = Country::query()->pluck('name', 'id')->toArray();

        return view('templates.crm.admin.country-entity-risk-level.create', compact('levels', 'websites', 'countries'));
    }

    public function store(Request $request)
    {
        $data = $this->validate(request(), [
            'country_id' => 'required|exists:countries,id,deleted_at,NULL',
            'affiliate_website_id' => 'required|exists:affiliate_websites,id,deleted_at,NULL',
            'risk_level' => 'required|in:' . implode(',', array_keys(CountryEntityRiskLevel::RISK_RATING)),
        ]);

        $item = CountryEntityRiskLevel::query()->where('country_id', $data['country_id'])->where('affiliate_website_id', $data['affiliate_website_id'])->first();
        if ($item) {
            return redirect()->back()->withErrors(['country_id' => __('content.already_exists')])->withInput();
        }
        CountryEntityRiskLevel::query()->create($data);

        $request->session()->flash('success', trans('content.added_successfully'));

        return redirect()->route('country-entity-risk-levels.index');
    }

    public function show($id)
    {
        $readonly = null;
        if (!$this->user->can('edit-country_entity_risk_level')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $readonly);
    }

    public function edit($id, $readonly = null)
    {
        $data = CountryEntityRiskLevel::findOrFail($id);

        $levels = CountryEntityRiskLevel::RISK_RATING;
        $websites = AffiliateWebsite::query()->pluck('site_name', 'id')->toArray();
        $countries = Country::query()->pluck('name', 'id')->toArray();

        return view('templates.crm.admin.country-entity-risk-level.edit', compact('data', 'readonly', 'websites', 'countries', 'levels'));
    }

    public function update(Request $request, $id)
    {
        $data = CountryEntityRiskLevel::findOrFail($id);

        $this->validate(request(), [
            'risk_level' => 'required|in:' . implode(',', array_keys(CountryEntityRiskLevel::RISK_RATING)),
        ]);

        $data->risk_level = $request->get('risk_level');
        $data->save();

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->route('country-entity-risk-levels.index');
    }

    public function destroy(Request $request, $id)
    {
        $data = CountryEntityRiskLevel::findOrFail($id)->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }
}
