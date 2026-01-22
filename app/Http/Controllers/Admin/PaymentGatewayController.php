<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Jobs\MailingJob;
use App\Jobs\ProcessDataExportJob;
use App\Mail\PaymentGatewayDisabledMail;
use App\Mail\PaymentGatewayEnabledMail;
use App\Models\AffiliateWebsite;
use App\Models\AffiliateWebsiteConfig;
use App\Models\AppPaymentBank;
use App\Models\AppPaymentGateway;
use App\Models\Country;
use App\Models\Currency;
use App\Models\ErrorLog;
use App\Models\PaymentGateway;
use App\Models\PaymentGatewayConfig;
use App\Models\Role;
use App\Models\User;
use App\Payments\Cellulant;
use App\Payments\DeusXPayCrypto;
use App\Payments\Help2Pay;
use App\Payments\NewAgeCryptoPay;
use App\Payments\ThunderxInstant;
use App\Repositories\Interfaces\CountryRepositoryInterface;
use Cviebrock\EloquentSluggable\Services\SlugService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class PaymentGatewayController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request, $export = 0)
    {
        $paymentGateway = PaymentGateway::query();

        if ($request->has('name')) {
            $paymentGateway->name($request->get('name'));
        }

        if ($request->has('slug')) {
            $paymentGateway->slug($request->get('slug'));
        }

        if ($request->has('active')) {
            $paymentGateway->active($request->get('active'));
        }

        if ($export) {
            return $paymentGateway;
        }

        $paymentGateway = $paymentGateway->with([
            'alternativePaymentGateway:id,name'
        ])
        ->withCount([
            'transactions'
        ])
        ->latest('id')
        ->paginate();

        $currencies = Currency::query()->pluck('code', 'id')->toArray();

        return view('templates.crm.admin.payment_gateway.index', compact('paymentGateway', 'request', 'currencies'));
    }

    public function create()
    {
        $currencies = Currency::getAllCurrencies();

        $all_countries = resolve(CountryRepositoryInterface::class)->getAllCountriesGroupedByRegion();

        $all_payment_gateways = PaymentGateway::query()->pluck('name', 'id')->toArray();

        $wallet_currencies = Currency::getWalletableCurrencies()->pluck('code', 'id')->toArray();

        return view('templates.crm.admin.payment_gateway.create', compact(
            'currencies',
            'all_countries',
            'all_payment_gateways',
            'wallet_currencies'
        ));
    }

    public function store(Request $request)
    {
        $paymentGateway = $this->validate(request(), [
            'name' => 'required|string|max:191',
            'icon' => 'required|file|image|mimes:jpeg,png,jpg,gif|max:3072',
            'withdrawal_icon' => 'file|image|mimes:jpeg,png,jpg,gif|max:3072',
            'description' => 'nullable|string|max:10000',
            'allow_withdraw' => 'required|boolean',
            'withdraw_with_no_deposit' => 'required|boolean',
            'financeable' => 'required|boolean',
            'show_on_website' => 'required|boolean',
            'deposit_type' => 'required|boolean',
            'currencies' => 'required',
            'wallet_currencies' => 'required',
            'deposit_fees' => 'required|numeric|between:0,0.99',
            'withdrawal_fees' => 'nullable|required_if:allow_withdraw,1|numeric|between:0,0.99',
            'min_deposit' => 'nullable|integer',
            'max_deposit' => 'nullable|integer',
            'min_withdrawal' => 'nullable|integer',
            'max_withdrawal' => 'nullable|integer',
            'deposit_execution_period' => 'nullable|string|max:191',
            'withdrawal_execution_period' => 'nullable|string|max:191',
            'alternative_payment_gateway_id' => [
                'nullable', 'integer', 'exists:payment_gateways,id', 'required_if:allow_withdraw,0',
            ],
            'withdraw_require_otp' => 'sometimes|required|boolean',
        ]);

        if ($request->hasFile('icon')) {
            $file = $request->file('icon');
            $file_name = file_upload('/storage/payments/', $file);

            $paymentGateway['icon'] = $file_name;
        }

        if ($request->hasFile('withdrawal_icon')) {
            $file = $request->file('withdrawal_icon');
            $file_name = file_upload('/storage/payments/', $file);
            $paymentGateway['withdrawal_icon'] = $file_name;
        }

        $paymentGateway['slug'] = SlugService::createSlug(PaymentGateway::class, 'slug', $paymentGateway['name']);
        $paymentGateway['currencies'] = ($request['currencies'] ? json_encode($request['currencies']) : json_encode([]));
        $paymentGateway['countries'] = json_encode($request['countries']);
        $paymentGateway['countries_withdraw'] = json_encode($request['countries_withdraw']);
        $paymentGateway['alternative_payment_gateway_id'] = $request['allow_withdraw'] ? $request->get('alternative_payment_gateway_id') : null;

        PaymentGateway::query()->create($paymentGateway);

        $request->session()->flash('success', trans('content.added_successfully'));

        return redirect()->route('payment-gateways.index');
    }

    public function show($id, $locale = null)
    {
        if (!$locale) {
            $locale = locale();
        }

        $readonly = null;
        if (!$this->user->can('edit-payment_gateway')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $locale, $readonly);
    }

    public function edit($id, $locale = 'en', $readonly = null)
    {
        $paymentGateway = PaymentGateway::findOrFail($id);

        $paymentGateway->translationObject($locale);

        $all_websites = AffiliateWebsite::query();

        if (!in_array($paymentGateway->slug, PaymentGateway::$has_not_payment_config)) {
            $enabled_on_sites_ids = PaymentGatewayConfig::query()->where('payment_gateway_id', $paymentGateway->id)->pluck('affiliate_website_id')->unique()->toArray();
            $all_websites->whereIn('id', $enabled_on_sites_ids);
        }

        $all_websites = $all_websites->get();

        $enabled_websites = json_decode($paymentGateway->websites);

        $currencies = Currency::getAllCurrencies();

        $enabled_currencies = json_decode($paymentGateway->currencies);

        $obj = new PaymentGateway();

        $translatable_fields = $obj->getTranslatable();

        $all_countries = resolve(CountryRepositoryInterface::class)->getAllCountriesGroupedByRegion();

        $enabled_countries = json_decode($paymentGateway->countries);

        $enabled_countries_withdraw = json_decode($paymentGateway->countries_withdraw);

        $all_payment_gateways = PaymentGateway::query()->where('id', '!=', $paymentGateway->id)->pluck('name', 'id')->toArray();

        $wallet_currencies = Currency::getWalletableCurrencies()->pluck('code', 'id')->toArray();

        return view('templates.crm.admin.payment_gateway.edit', compact(
            'paymentGateway',
            'all_websites',
            'enabled_websites',
            'currencies',
            'enabled_currencies',
            'translatable_fields',
            'all_countries',
            'enabled_countries',
            'enabled_countries_withdraw',
            'readonly',
            'wallet_currencies',
            'all_payment_gateways'
        ));
    }

    public function update(Request $request, $id)
    {
        $paymentGateway = PaymentGateway::findOrFail($id);

        $rules = [
            'name' => 'required|string|max:191',
            'description' => 'nullable|string|max:10000',
            'alternative_payment_gateway_id' => [
                'nullable', 'integer', 'exists:payment_gateways,id', 'required_if:allow_withdraw,0',
            ],
            'withdraw_with_no_deposit' => 'nullable|boolean',
            'withdraw_require_otp' => 'sometimes|required|boolean',
        ];

        if ($request->get('locale') == config('app.fallback_locale')) {
            $rules['icon'] = 'nullable|file|image|mimes:jpeg,png,jpg,gif|max:3072';
            $rules['withdrawal_icon'] = 'nullable|file|image|mimes:jpeg,png,jpg,gif|max:3072';
            $rules['allow_withdraw'] = 'required|boolean';
            $rules['withdraw_type'] = 'nullable|required_if:allow_withdraw, 1,|boolean';
            $rules['financeable'] = 'required|boolean';
            $rules['show_on_website'] = 'required|boolean';
            $rules['deposit_type'] = 'required|boolean';
            $rules['currencies'] = 'required';
            $rules['wallet_currencies'] = 'required';
            $rules['deposit_fees'] = 'required|numeric|between:0,0.99';
            $rules['withdrawal_fees'] = 'nullable|required_if:allow_withdraw, 1|numeric|between:0,0.99';
            $rules['min_deposit'] = 'nullable|integer';
            $rules['max_deposit'] = 'nullable|integer';
            $rules['min_withdrawal'] = 'nullable|integer';
            $rules['max_withdrawal'] = 'nullable|integer';
            $rules['deposit_execution_period'] = 'nullable|string';
            $rules['withdrawal_execution_period'] = 'nullable|string';
            $rules['require_verification'] = 'nullable|boolean';
        }

        $this->validate(request(), $rules);

        if ($request->hasFile('icon')) {
            $file = $request->file('icon');
            $file_name = file_upload('/storage/payments/', $file);
            $paymentGateway['icon'] = $file_name;
        }

        if ($request->hasFile('withdrawal_icon')) {
            $file = $request->file('withdrawal_icon');
            $file_name = file_upload('/storage/payments/', $file);
            $paymentGateway['withdrawal_icon'] = $file_name;
        }

        $paymentGateway->name = $request->get('name');
        $paymentGateway->min_deposit = $request->get('min_deposit');
        $paymentGateway->max_deposit = $request->get('max_deposit');
        $paymentGateway->description = $request->get('description');
        $paymentGateway->min_withdrawal = $request['min_withdrawal'];
        $paymentGateway->max_withdrawal = $request['max_withdrawal'];
        $paymentGateway->deposit_fees = $request['deposit_fees'];
        $paymentGateway->withdrawal_fees = $request['withdrawal_fees'];
        $paymentGateway->allow_withdraw = $request['allow_withdraw'];
        $paymentGateway->alternative_payment_gateway_id = $request['allow_withdraw'] == 0 ? $request->get('alternative_payment_gateway_id') : null;
        $paymentGateway->withdraw_with_no_deposit = $request['withdraw_with_no_deposit'];
        $paymentGateway->withdraw_type = $request['withdraw_type'];
        $paymentGateway->financeable = $request['financeable'];
        $paymentGateway->show_on_website = $request['show_on_website'];
        $paymentGateway->deposit_type = $request['deposit_type'];
        $paymentGateway->deposit_execution_period = $request['deposit_execution_period'];
        $paymentGateway->withdrawal_execution_period = $request['withdrawal_execution_period'];
        $paymentGateway->websites = json_encode($request['websites'] ?? []);
        $paymentGateway->currencies = json_encode($request['currencies'] ?? []);
        $paymentGateway->countries = json_encode($request->get('countries') ?? []);
        $paymentGateway->countries_withdraw = json_encode($request->get('countries_withdraw') ?? []);
        $paymentGateway->wallet_currencies = $request->get('wallet_currencies') ?? [];
        $paymentGateway->locale = $request->get('locale');
        $paymentGateway->require_verification = $request->get('require_verification');
        $paymentGateway->withdraw_require_otp = $request->boolean('withdraw_require_otp');

        # check if $paymentGateway->websites dirty
        if ($paymentGateway->isDirty('websites')) {
            $originalWebsites = json_decode($paymentGateway->getOriginal('websites'), true) ?? [];
            $newWebsites = json_decode($paymentGateway->getAttribute('websites'), true) ?? [];

            $managers = User::query()
                ->whereHas('role', fn ($query) => $query->whereIn('name', Role::$account_manager_roles))
                ->whereHas('application', fn ($q) => $q->active())
                ->pluck('email')
                ->toArray();

            $supportEmails = AffiliateWebsiteConfig::where('key', 'site_support_email')
                ->pluck('value', 'affiliate_website_id')
                ->toArray();

            $paymentGatewayName = $paymentGateway->name;

            // Identify disabled websites
            $disabledWebsites = array_diff($originalWebsites, $newWebsites);
            if (!empty($disabledWebsites)) {
                $this->sendPaymentGatewayUpdateNotification($disabledWebsites, $supportEmails, $managers, $paymentGatewayName, PaymentGatewayDisabledMail::class);
            }

            // Identify newly enabled websites
            $enabledWebsites = array_diff($newWebsites, $originalWebsites);
            if (!empty($enabledWebsites)) {
                $this->sendPaymentGatewayUpdateNotification($enabledWebsites, $supportEmails, $managers, $paymentGatewayName, PaymentGatewayEnabledMail::class);
            }
        }

        $paymentGateway->save();

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->back();
    }

    public function sendPaymentGatewayUpdateNotification(array $websites, array $supportEmails, array $managers, string $paymentGatewayName, string $mailClass)
    {
        $entities = AffiliateWebsite::query()
            ->whereIn('id', $websites)
            ->with('regulationEntity:id,name')
            ->get();

        $recipients = [];
        $regulationEntities = [];

        foreach ($entities as $entity) {
            $regulationEntities[$entity->id] = $entity->regulationEntity?->name;
            $recipients[] = $supportEmails[$entity->id] ?? null;
        }

        dispatch(new MailingJob(
            array_filter(array_merge($recipients, $managers)),
            new $mailClass($paymentGatewayName, array_filter($regulationEntities))
        ));
    }

    public function destroy(Request $request, $id)
    {
        $paymentGateway = PaymentGateway::findOrFail($id);
        $paymentGateway->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }

    public function getPaymentAccounts(Request $request)
    {
        $source = $request->get('source');
        $user_id = $request->get('user_id');
        $accounts = [];

        if (!empty($user_id) && !empty($source)) {
            if (PaymentGateway::isBankPaymentGateway($source)) {
                $accounts = AppPaymentBank::query()->where('payment_gateway_id', $source)->withTrashed();
            } else {
                $accounts = AppPaymentGateway::query()->where('payment_gateway_id', $source)->withTrashed();
            }

            $accounts = $accounts->whereHas('application', function ($q) use ($user_id) {
                $q->whereHas('user', function ($q) use ($user_id) {
                    $q->where('id', $user_id);
                });
            })->get()->toArray();
        }

        return response()->json([
            'data' => json_encode($accounts),
            'status' => !empty($accounts),
        ]);
    }

    public function getPaymentSlugs()
    {
        $slug = '';
        $payment_id = request('payment_id');

        if ($payment_id) {
            $slug = PaymentGateway::query()->where('id', $payment_id)->pluck('slug')->first();
        }

        return response(['slug' => $slug]);
    }

    public function getPaymentSlugsWithCurrency()
    {
        $slug = '';
        $payment_id = request('payment_id');

        if ($payment_id) {
            $slug = PaymentGateway::query()->where('id', $payment_id)->first();
            $slug->payment_currencies = Currency::getTranslatedContent(
                Currency::query()->whereJsonContains('websites', (string) site_current()?->id)->orderBy('code')->get(),
                session('locale')
            );
        }

        return response(['slug' => $slug]);
    }

    public function getHelp2PayCurrencies()
    {
        return response(['currencies' => Help2Pay::DEPOSIT_BANKS]);
    }

    public function getCellulantCurrencies()
    {
        return response(['currencies' => Cellulant::DEPOSIT_BANKS]);
    }

    public function getThunderxInstantCurrencies()
    {
        return response(['currencies' => ThunderxInstant::DEPOSIT_BANKS]);
    }

    public function export(Request $request)
    {
        try {
            $query = $this->index(request: $request, export: true);

            ProcessDataExportJob::dispatch(
                exportType: 'payment_gateways',
                baseQuery: $query->toSql(),
                bindings: $query->getBindings(),
                filters: $request->all(),
                user: auth()->user(),
                fileName: 'Payment Methods',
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

    public function getMobileProviders()
    {
        $country_id = \request()->country_id;
        $selected_mobile_provider = AppPaymentBank::find(request('payment_gateway_id'));

        $country = Country::findOrFail($country_id);
        $mobile_providers = Cellulant::MOBILE_PAYMENT_PROVIDER[$country->country_code] ?? [];

        return response()->json([
            'mobile_providers' => $mobile_providers,
            'selected_provider' => $selected_mobile_provider?->mobile_provider ?? null,
        ]);
    }

    public function getBanksName()
    {
        $country_id = request()->country_id;
        $payment_gateway_id = request('payment_gateway_id');

        $result = [];

        if ($country_id && $payment_gateway_id) {
            $cacheKey = "banks_{$country_id}_{$payment_gateway_id}";

            $result = Cache::remember($cacheKey, now()->addHour(), function () use ($country_id, $payment_gateway_id) {
                $bankName = AppPaymentBank::where('id', $payment_gateway_id)->value('bank_name');
                $countryCode = Country::where('id', $country_id)->value('country_code');

                $countryBanks = null;

                if ($countryCode && array_key_exists($countryCode, Cellulant::COUNTRY_BANKS)) {
                    $countryBanks = Cellulant::COUNTRY_BANKS[$countryCode];
                }

                return [
                    'country_banks' => $countryBanks,
                    'selected_bank' => $bankName,
                ];
            });
        }

        return response()->json($result);
    }

    public function getCryptoCoinsData(Request $request)
    {
        $paymentSlug = $request->get('paymentSlug');
        $paymentGateway = PaymentGateway::query()->where('slug', $paymentSlug)->first();

        if (!$paymentGateway) {
            return response()->json(['error' => 'Payment method not found'], 404);
        }

        $paymentConfig = PaymentGatewayConfig::getPaymentGatewayConfig(
            $paymentSlug,
            affiliateName: $this->user->application->getLeadSource()
        );

        $cryptocurrencies = [];

        if ($paymentSlug == 'new-age-crypto') {
            $newAgePayment = resolve(NewAgeCryptoPay::class, [
                'paymentConfig' => $paymentConfig
            ]);

            $cryptocurrencies = $newAgePayment->getAvailableCryptocurrencies();
        } elseif ($paymentSlug == 'deus-x-pay') {
            $deusXPayPayment = resolve(DeusXPayCrypto::class, [
                'paymentConfig' => $paymentConfig
            ]);

            $cryptocurrencies = $deusXPayPayment->getAvailableCryptocurrencies();
        }

        return response()->json([
            'coins' => $cryptocurrencies,
        ]);
    }
}
