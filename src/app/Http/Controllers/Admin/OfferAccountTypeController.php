<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AffiliateWebsite;
use App\Models\Country;
use App\Models\Currency;
use App\Models\OfferAccountType;
use App\Models\ProductCategory;
use App\Models\TradingPlatform;
use App\Models\User;
use App\Repositories\Interfaces\CountryRepositoryInterface;
use Illuminate\Http\Request;

class OfferAccountTypeController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request)
    {
        $specs = OfferAccountType::query();

        if ($request->has('group_name')) {
            $specs->name($request->get('group_name'));
        }

        if ($request->has('group_type')) {
            $specs->type($request->get('group_type'));
        }

        if ($request->has('site_id')) {
            $specs->websiteId($request->get('site_id'));
        }

        if ($request->has('country_id')) {
            $specs->countryId($request->get('country_id'));
        }

        if ($request->has('internal_account_name')) {
            $specs->internalAccountName($request->get('internal_account_name'));
        }

        $specs = $specs->with('affiliateWebsite:id,site_name')->latest('id')->paginate();

        $currencies = Currency::query()->where('is_walletable', '1')->pluck('code', 'id')->toArray();

        $trading_platforms = TradingPlatform::query()->pluck('name', 'id')->toArray();

        $affiliate_websites = AffiliateWebsite::query()->pluck('site_name', 'id')->toArray();

        $all_countries = Country::getCountries(true)->toArray();

        $countries = array_column($all_countries, 'name', 'id');

        $country_codes = array_column($all_countries, 'country_code', 'id');

        return view('templates.crm.admin.mt_group_spec.index', compact(
            'specs',
            'currencies',
            'trading_platforms',
            'request',
            'affiliate_websites',
            'countries',
            'country_codes'
        ));
    }

    public function create()
    {
        $currencies = Currency::query()->where('is_walletable', '1')->get();

        $platform_types = TradingPlatform::query()->pluck('name', 'id')->toArray();

        $trading_platforms = TradingPlatform::all();

        $product_categories = ProductCategory::getData(new ProductCategory());

        $all_countries = resolve(CountryRepositoryInterface::class)->getAllCountriesGroupedByRegion();

        $all_websites = AffiliateWebsite::query()->pluck('name', 'id')->toArray();

        $classifications = OfferAccountType::$classifications;

        return view('templates.crm.admin.mt_group_spec.create', compact(
            'currencies',
            'platform_types',
            'product_categories',
            'trading_platforms',
            'all_countries',
            'all_websites',
            'classifications'
        ));
    }

    public function store(Request $request)
    {
        $rules = [
            'account_type' => 'nullable|string|max:191',
            'account_name' => 'required|string|max:191',
            'min_deposit' => 'required|numeric|min:0',
            'currencies' => 'required',
            'spread_type' => 'required|string|max:191',
            'trading_platform_ids' => 'required',
            'products' => 'required|string',
            'commissions' => 'nullable|string|max:191',
            'commissions_future' => 'nullable|string|max:191',
            'min_lot_size' => 'required|gt:0',
            'leverage' => 'required|string|max:191',
            'ea_allowed' => 'required|numeric',
            'hedg_allowed' => 'required|numeric',
            'change_leverage_allowed' => 'required|numeric',
            'neg_balance_protection' => 'required|numeric',
            'swap_free' => 'required|numeric',
            'stop_level' => 'required|numeric',
            'authorized_regions' => 'nullable|array',
            'affiliate_website_id' => 'required',
            'classification' => 'nullable',
            'featured' => 'required|numeric',
            'description' => 'nullable|string|max:10000',
            'brief' => 'nullable|string|max:10000',
            'offerable' => 'required|numeric',
            'internal_account_name' => 'nullable|string|max:191',
        ];

        $mt_group_spec = $this->validate(request(), $rules);
        $mt_group_spec['swap_free'] = $request['swap_free'];
        $mt_group_spec['offerable'] = $request['offerable'];
        $mt_group_spec['currencies'] = ($request['currencies'] ? json_encode($request['currencies']) : json_encode([]));
        $mt_group_spec['products'] = $request['products'];
        $mt_group_spec['trading_platform_ids'] = ($request['trading_platform_ids'] ? json_encode($request['trading_platform_ids']) : json_encode([]));
        $mt_group_spec['authorized_regions'] = $request->get('authorized_regions') ?? [];
        $mt_group_spec['affiliate_website_id'] = $request->get('affiliate_website_id') ?? null;
        $mt_group_spec['classification'] = $request->get('classification') ?? null;
        $mt_group_spec['featured'] = $request->get('featured');
        $mt_group_spec['description'] = $request->get('description');
        $mt_group_spec['brief'] = $request->get('brief');
        $mt_group_spec['internal_account_name'] = $request->get('internal_account_name') ?? $request->get('account_name');

        OfferAccountType::query()->create($mt_group_spec);

        $request->session()->flash('success', trans('content.added_successfully'));

        return redirect()->route('mt-group-specs.index');
    }

    public function show($id, $locale = null)
    {
        if (!$locale) {
            $locale = locale();
        }

        $readonly = null;
        if (!$this->user->can('edit-mt_group_spec')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $locale, $readonly);
    }

    public function edit($id, $locale = 'en', $readonly = null)
    {
        $mt_group_spec = OfferAccountType::findOrFail($id);

        $currencies = Currency::query()->where('is_walletable', '1')->get();

        $platform_types = TradingPlatform::query()->pluck('name', 'id')->toArray();

        $trading_platforms = TradingPlatform::all();

        $product_categories = ProductCategory::getData(new ProductCategory());

        $mt_group_spec->translationObject($locale);
        $obj = new OfferAccountType();
        $translatable_fields = $obj->getTranslatable();

        $all_countries = resolve(CountryRepositoryInterface::class)->getAllCountriesGroupedByRegion();

        $all_websites = AffiliateWebsite::query()->pluck('name', 'id')->toArray();

        return view(
            'templates.crm.admin.mt_group_spec.edit',
            compact(
                'currencies',
                'platform_types',
                'trading_platforms',
                'product_categories',
                'mt_group_spec',
                'translatable_fields',
                'readonly',
                'all_countries',
                'all_websites',
            )
        );
    }

    public function update(Request $request, $id)
    {
        $mt_group_spec = OfferAccountType::findOrFail($id);

        $rules = [
            'products' => 'required|string',
            'spread_type' => 'required|string|max:191',
            'description' => 'nullable|string|max:10000',
            'brief' => 'nullable|string|max:10000',
            'commissions_future' => 'nullable|string|max:191',
            'commissions' => 'nullable|string|max:191',
            'internal_account_name' => 'nullable|string|max:191',
        ];

        if ($request->get('locale') == config('app.default_locale')) {
            $rules['account_type'] = 'nullable|string|max:191';
            $rules['account_name'] = 'required|string|max:191';
            $rules['min_deposit'] = 'required|numeric|min:0';
            $rules['currencies'] = 'required';
            $rules['trading_platform_ids'] = 'required';
            $rules['min_lot_size'] = 'required|gt:0';
            $rules['leverage'] = 'required|string|max:191';
            $rules['ea_allowed'] = 'required|numeric';
            $rules['hedg_allowed'] = 'required|numeric';
            $rules['change_leverage_allowed'] = 'required|numeric';
            $rules['neg_balance_protection'] = 'required|numeric';
            $rules['swap_free'] = 'required|numeric';
            $rules['offerable'] = 'required|numeric';
            $rules['stop_level'] = 'required|numeric';
            $rules['authorized_regions'] = 'nullable|array';
            $rules['affiliate_website_id'] = 'nullable';
            $rules['classification'] = 'nullable';
            $rules['featured'] = 'required|numeric';
        }

        $this->validate(request(), $rules);

        $mt_group_spec->account_type = $request->get('account_type');
        $mt_group_spec->account_name = $request->get('account_name');
        $mt_group_spec->min_deposit = $request->get('min_deposit');
        $mt_group_spec->currencies = ($request['currencies'] ? json_encode($request['currencies']) : json_encode([]));
        $mt_group_spec->spread_type = $request->get('spread_type');
        $mt_group_spec->trading_platform_ids = ($request['trading_platform_ids'] ? json_encode($request['trading_platform_ids']) : json_encode([]));
        $mt_group_spec->products = $request['products'];
        $mt_group_spec->commissions = $request->get('commissions');
        $mt_group_spec->commissions_future = $request->get('commissions_future');
        $mt_group_spec->min_lot_size = $request->get('min_lot_size');
        $mt_group_spec->leverage = $request->get('leverage');
        $mt_group_spec->ea_allowed = $request->get('ea_allowed');
        $mt_group_spec->hedg_allowed = $request->get('hedg_allowed');
        $mt_group_spec->neg_balance_protection = $request->get('neg_balance_protection');
        $mt_group_spec->change_leverage_allowed = $request->get('change_leverage_allowed');
        $mt_group_spec->swap_free = $request->get('swap_free');
        $mt_group_spec->offerable = $request->get('offerable');
        $mt_group_spec->stop_level = $request->get('stop_level');
        $mt_group_spec->authorized_regions = $request->get('authorized_regions') ?? [];
        $mt_group_spec->affiliate_website_id = $request->get('affiliate_website_id') ?? null;
        $mt_group_spec->classification = $request->get('classification') ?? null;
        $mt_group_spec->featured = $request->get('featured');
        $mt_group_spec->description = $request->get('description');
        $mt_group_spec->brief = $request->get('brief');
        $mt_group_spec->locale = $request->get('locale');
        $mt_group_spec->internal_account_name = $request->get('internal_account_name') ?? $request->get('account_name');
        $mt_group_spec->save();

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->back();
    }

    public function destroy(Request $request, $id)
    {
        $mt_group_spec = OfferAccountType::findOrFail($id);
        $mt_group_spec->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }

    public function getAccountTypes(Request $request)
    {
        $user_id = $request->get('id');
        $offer_account_types = [];

        if (!empty($user_id)) {
            $affiliate_website_id = User::find($user_id)->application->affiliate_website_id;

            $offer_account_types = OfferAccountType::query()->where([
                'affiliate_website_id' => $affiliate_website_id,
                'offerable' => '1',
            ])->get();
        }

        return $offer_account_types;
    }
}
