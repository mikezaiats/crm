<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AccountType;
use App\Models\Contract;
use App\Models\Country;
use App\Models\Instrument;
use App\Models\ProductCategory;
use Closure;
use Illuminate\Http\Request;

class ContractController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request)
    {
        $contracts = Contract::query();

        if ($request->has('symbol')) {
            $symbol = $request->get('symbol');
            $contracts->whereHas('instrument', function ($q) use ($symbol) {
                $q->symbol($symbol);
            });
        }

        if ($request->has('account_type')) {
            $contracts->accountType($request->account_type);
        }

        if ($productCategoryId = $request->get('product_category_id')) {
            $contracts->whereRelation('Instrument', 'product_category_id', $productCategoryId);
        }

        if ($request->has('type')) {
            $contracts->type($request->get('type'));
        }

        $contracts = $contracts->with([
            'instrument.productCategory:id,name',
            'accountType.affiliateWebsite:id,site_name',
        ])
        ->latest('id')
        ->paginate();

        $types = Contract::TYPES;

        $account_types = AccountType::withAggregate('affiliateWebsite', 'site_name')->get();

        $productCategories = ProductCategory::pluck('name', 'id')->toArray();

        return view('templates.crm.admin.contract.index', compact(
            'contracts',
            'types',
            'request',
            'account_types',
            'productCategories'
        ));
    }

    public function create()
    {
        $countries = Country::getCountries(true);

        $spreads = Contract::SPREADS;

        $instruments = Instrument::all();

        $accountTypes = AccountType::withAggregate('affiliateWebsite', 'site_name')->get();

        $contractTypes = Contract::TYPES;

        return view('templates.crm.admin.contract.create', compact('countries', 'spreads', 'instruments', 'accountTypes', 'contractTypes'));
    }

    public function store(Request $request)
    {
        $contract = $this->validate(request(), [
            'instrument_id' => 'required|numeric|exists:instruments,id,deleted_at,NULL',
            'contract_size' => 'required|string|max:191',
            'type' => [
                'required',
                'string',
                'max:191',
                function (string $attribute, mixed $value, Closure $fail) use ($request) {
                    $productCategory = Instrument::query()->find($request->instrument_id)?->productCategory;
                    if ($productCategory) {
                        $spotOrFuture = in_array($productCategory->slug, Contract::HAS_SPOT_OR_FUTURE_TYPES);

                        if ($spotOrFuture && !in_array($value, ['spot', 'future'])) {
                            $fail('validation.invalid_contract_type')->translate([
                                'values' => __('content.spot_or_future'),
                            ]);
                        } elseif (!$spotOrFuture && !in_array($value, ['shares'])) {
                            $fail('validation.invalid_contract_type')->translate([
                                'values' => __('content.shares'),
                            ]);
                        }
                    }
                }],
            'margin' => 'nullable|string|max:191',
            'spread' => 'nullable|string|max:191',
            'commission' => 'nullable|string|max:191',
            'minimum_fluctuation' => 'nullable|string|max:191',
            'execution' => 'nullable|string|max:191',
            'trading_months' => 'nullable|string|max:191',
            'trading_days' => 'nullable|string|max:191',
            'trading_hours' => 'nullable|string|max:191',
            'order_level' => 'nullable|string|max:191',
            'country_id' => 'nullable|numeric|exists:countries,id,deleted_at,NULL',
            'sector' => 'nullable|string|max:191',
            'tick_price' => 'nullable|string|max:191',
            'listed_companies' => 'nullable|string|max:191',
            'margin_call' => 'nullable|string|max:191',
            'aum' => 'nullable|string|max:191',
            'account_type_id' => 'required|array',
        ]);

        $accountTypeIds = $contract['account_type_id'];

        foreach ($accountTypeIds as $accountTypeId) {
            Contract::query()->updateOrCreate([
                'instrument_id' => $contract['instrument_id'],
                'type' => $contract['type'],
                'account_type_id' => $accountTypeId,
            ], [
                'contract_size' => $contract['contract_size'],
                'margin' => $contract['margin'],
                'spread' => $contract['spread'],
                'commission' => $contract['commission'],
                'minimum_fluctuation' => $contract['minimum_fluctuation'],
                'execution' => $contract['execution'],
                'trading_months' => $contract['trading_months'],
                'trading_days' => $contract['trading_days'],
                'trading_hours' => $contract['trading_hours'],
                'order_level' => $contract['order_level'],
                'country_id' => $contract['country_id'],
                'sector' => $contract['sector'],
                'tick_price' => $contract['tick_price'],
                'listed_companies' => $contract['listed_companies'],
                'margin_call' => $contract['margin_call'],
                'aum' => $contract['aum'],
            ]);
        }

        $request->session()->flash('success', trans('content.added_successfully'));

        return redirect()->route('contracts.index');
    }

    public function show($id, $locale = null)
    {
        if (!$locale) {
            $locale = locale();
        }

        $readonly = null;
        if (!$this->user->can('edit-contract')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $locale, $readonly);
    }

    public function edit($id, $locale = 'en', $readonly = null)
    {
        $contract = Contract::query()
            ->with([
                'instrument' => function ($q) {
                    $q->withAggregate('productCategory', 'slug');
                },
            ])
            ->findOrFail($id);

        $contract->translationObject($locale);
        $translatable_fields = $contract->getTranslatable();

        $countries = Country::getCountries(true);

        $spreads = Contract::SPREADS;

        $accountTypes = AccountType::withAggregate('affiliateWebsite', 'site_name')->get();

        $contractTypes = Contract::TYPES;

        if (in_array($contract->instrument->product_category_slug, Contract::HAS_SPOT_OR_FUTURE_TYPES)) {
            unset($contractTypes[array_search('shares', $contractTypes)]);
        } else {
            unset($contractTypes[array_search('future', $contractTypes)], $contractTypes[array_search('spot', $contractTypes)]);
        }

        return view('templates.crm.admin.contract.edit', compact(
            'contract',
            'countries',
            'spreads',
            'readonly',
            'translatable_fields',
            'accountTypes',
            'contractTypes'
        ));
    }

    public function update(Request $request, $id)
    {
        $contract = Contract::query()->findOrFail($id);

        $rules = [
            'trading_days' => 'nullable|string|max:191',
            'trading_months' => 'nullable|string|max:191',
            'sector' => 'nullable|string|max:191',
        ];

        if ($request->get('locale') == config('app.fallback_locale')) {
            $rules = array_merge($rules, [
                'account_type_id' => 'required|exists:account_types,id,deleted_at,NULL',
                'type' => ['required', 'string', 'max:191', function (string $attribute, mixed $value, Closure $fail) use ($contract) {
                    $productCategory = Instrument::query()->find($contract->instrument_id)->productCategory;
                    $spotOrFuture = in_array($productCategory->slug, Contract::HAS_SPOT_OR_FUTURE_TYPES);
                    if ($spotOrFuture && !in_array($value, ['spot', 'future'])) {
                        $fail('validation.invalid_contract_type')->translate([
                            'values' => __('content.spot_or_future'),
                        ]);
                    } elseif (!$spotOrFuture && !in_array($value, ['shares'])) {
                        $fail('validation.invalid_contract_type')->translate([
                            'values' => __('content.shares'),
                        ]);
                    }
                }],
                'margin' => 'nullable|string|max:191',
                'contract_size' => 'required|string|max:191',
                'spread' => 'nullable|string|max:191',
                'commission' => 'nullable|string|max:191',
                'minimum_fluctuation' => 'nullable|string|max:191',
                'execution' => 'nullable|string|max:191',
                'trading_hours' => 'nullable|string|max:191',
                'order_level' => 'nullable|string|max:191',
                'country_id' => 'nullable|numeric|exists:countries,id,deleted_at,NULL',
                'tick_price' => 'nullable|string|max:191',
                'listed_companies' => 'nullable|string|max:191',
                'margin_call' => 'nullable|string|max:191',
                'aum' => 'nullable|string|max:191',
                'apply_changes' => 'nullable|boolean',
            ]);
        }

        $validatedData = $request->validate($rules);

        $contract->locale = $request->get('locale');
        $contract->fill($validatedData);
        $contract->save();

        if ($request->get('apply_changes')) {
            $contract->loadAggregate('Instrument', 'product_category_id');

            $attributes = collect($validatedData)->only([
                'contract_size', 'margin', 'spread', 'commission', 'minimum_fluctuation',
                'execution', 'trading_months', 'trading_days', 'trading_hours', 'order_level',
                'country_id', 'sector', 'tick_price', 'listed_companies', 'margin_call', 'aum',
            ])->toArray();

            Contract::query()
                ->whereHas('Instrument', function ($c) use ($contract) {
                    $c->where('product_category_id', $contract->instrument_product_category_id);
                })
                ->where('account_type_id', $request->get('account_type_id'))
                ->where('type', $request->get('type'))
                ->update($attributes);
        }

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->back();
    }

    public function destroy(Request $request, $id)
    {
        $contracts = Contract::findOrFail($id);
        $contracts->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }
}
