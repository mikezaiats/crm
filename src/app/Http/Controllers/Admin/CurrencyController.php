<?php

namespace App\Http\Controllers\Admin;

use App\Models\Currency;
use App\Models\ErrorLog;
use App\Jobs\ProcessDataExportJob;
use Illuminate\Http\Request;
use App\Models\AffiliateWebsite;
use App\Http\Controllers\Controller;
use App\Libraries\Manaf\LookupCurrencies;
use Exception;

class CurrencyController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request, $export = 0)
    {
        $currencies = Currency::query();

        if ($request->has('name')) {
            $currencies->name($request->get('name'));
        }

        if ($request->has('code')) {
            $currencies->code($request->get('code'));
        }

        if ($request->has('type')) {
            $currencies->type($request->get('type'));
        }

        if ($export) {
            return $currencies;
        }

        $currencies = $currencies->latest('id')->paginate();

        $affiliateWebsiteArr = AffiliateWebsite::query()->pluck('name', 'id')->toArray();

        return view('templates.crm.admin.currency.index', compact('currencies', 'request', 'affiliateWebsiteArr'));
    }

    public function create()
    {
        $currency_types = Currency::TYPES;
        $all_websites = AffiliateWebsite::all();

        return view('templates.crm.admin.currency.create', compact('currency_types', 'all_websites'));
    }

    public function store(Request $request)
    {
        $currency_types = Currency::TYPES;

        $currencies = $this->validate(request(), [
            'code' => 'required|unique:currencies,code,NULL,id,deleted_at,NULL',
            'currency' => 'required|string|max:191',
            'type' => 'required|string|max:191|in:'.implode(',', (array) $currency_types),
            'is_walletable' => 'required:in:0,1',
            'change_wallet_currency' => 'required:in:0,1',
        ]);

        $currencies['websites'] = ($request['websites'] ? json_encode($request['websites']) : json_encode([]));

        $currency = Currency::query()->create($currencies);

        $this->integrationWithManaf(class: LookupCurrencies::class, object: $currency, method: 'insert');

        $request->session()->flash('success', trans('content.added_successfully'));

        return redirect()->route('currencies.index');
    }

    public function show($id, $locale = null)
    {
        if (!$locale) {
            $locale = locale();
        }

        $readonly = null;
        if (!$this->user->can('edit-currency')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $locale, $readonly);
    }

    public function edit($id, $locale = 'en', $readonly = null)
    {
        $currency = Currency::findOrFail($id);

        $currency->translationObject($locale);
        $currency_types = Currency::TYPES;
        $all_websites = AffiliateWebsite::all();
        $enabled_websites = json_decode($currency->websites);
        $obj = new Currency();
        $translatable_fields = $obj->getTranslatable();

        return view('templates.crm.admin.currency.edit', compact('currency', 'currency_types', 'all_websites', 'enabled_websites', 'translatable_fields', 'readonly'));
    }

    public function update(Request $request, $id)
    {
        $currency_types = Currency::TYPES;

        $currency = Currency::findOrFail($id);

        $rules = [
            'currency' => 'required|string|max:191',
        ];
        if ($request->get('locale') == config('app.default_locale')) {
            $rules = [
                'code' => 'required|unique:currencies,code,'.$id.',id,deleted_at,NULL',
                'type' => 'required|string|max:191|in:'.implode(',', (array) $currency_types),
                'is_walletable' => 'required:in:0,1',
                'change_wallet_currency' => 'required:in:0,1',
            ];
        }
        $this->validate(request(), $rules);

        $currency->code = $request->get('code');
        $currency->currency = $request->get('currency');
        $currency->type = $request->get('type');
        $currency->is_walletable = $request->get('is_walletable');
        $currency->change_wallet_currency = $request->get('change_wallet_currency');
        $currency->websites = ($request['websites'] ? json_encode($request['websites']) : json_encode([]));
        $currency->locale = $request->get('locale');
        $currency->save();

        $this->integrationWithManaf(class: LookupCurrencies::class, object: $currency, method: 'update');

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->back();
    }

    public function destroy(Request $request, $id)
    {
        $currency = Currency::findOrFail($id);

        $currency->delete();

        $this->integrationWithManaf(class: LookupCurrencies::class, object: $currency, method: 'delete');

        session()->flash('success', trans('content.deleted_successfully'));
    }

    public function export(Request $request)
    {
        try {
            $query = $this->index(request: $request, export: true);

            ProcessDataExportJob::dispatch(
                exportType: 'currencies',
                baseQuery: $query->toSql(),
                bindings: $query->getBindings(),
                filters: $request->all(),
                user: auth()->user(),
                fileName: 'Currencies',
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
