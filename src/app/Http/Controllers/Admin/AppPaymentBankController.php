<?php

namespace App\Http\Controllers\Admin;

use Exception;
use App\Mail\ChangeFinancialInformationNotifyClient;
use App\Models\Country;
use App\Models\ErrorLog;
use App\Models\Application;
use App\Models\Order;
use App\Models\OrderType;
use App\Payments\Cellulant;
use Illuminate\Http\Request;
use App\Models\AppPaymentBank;
use App\Models\PaymentGateway;
use App\Jobs\ProcessDataExportJob;
use App\Http\Controllers\Controller;
use App\Providers\AppServiceProvider;
use Illuminate\Support\Facades\Mail;
use App\Http\Requests\FinancialInformationRequest;

class AppPaymentBankController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request, $export = 0)
    {
        $user = $this->user;
        $countries = Country::getCountries();

        $app_payment_banks = AppPaymentBank::query();

        $app_payment_banks->whereHas('application', function ($a) {
            $a->userApplications();
        });

        if ($request->has('name')) {
            $name = $request->get('name');
            $app_payment_banks->whereHas('application', function ($a) use ($name) {
                $a->name($name);
            });
        }

        if ($request->has('account_number')) {
            $app_payment_banks->accountNumber($request->get('account_number'));
        }

        if ($request->has('bank_name')) {
            $app_payment_banks->bankName($request->get('bank_name'));
        }

        if ($request->has('country_id')) {
            $app_payment_banks->countryId($request->get('country_id'));
        }

        if ($request->has('iban')) {
            $app_payment_banks->iban($request->get('iban'));
        }

        if ($request->has('beneficiary_name')) {
            $app_payment_banks->beneficiaryName($request->get('beneficiary_name'));
        }

        if ($request->has('payment_gateway')) {
            $app_payment_banks->paymentGatewayId($request->get('payment_gateway'));
        }

        $app_payment_banks->with([
            'application.mainUser',
            'paymentGateway:id,name',
        ])->latest('id');

        if ($export) {
            return $app_payment_banks;
        }

        $app_payment_banks = $app_payment_banks->paginate();

        $payment_gateways = PaymentGateway::query()
        ->whereIn('slug', [...PaymentGateway::$required_bank_gateways, ...PaymentGateway::$walletes])
        ->pluck('name', 'id')->toArray();

        return view('templates.crm.admin.app_payment_bank.index', compact('app_payment_banks', 'request', 'countries', 'payment_gateways'));
    }

    public function export(Request $request)
    {
        try {
            $query = $this->index(request: $request, export: true);

            ProcessDataExportJob::dispatch(
                exportType: 'app_payment_banks',
                baseQuery: $query->toSql(),
                bindings: $query->getBindings(),
                filters: $request->all(),
                user: auth()->user(),
                fileName: 'App Payment Banks',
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

    public function create(Request $request)
    {
        $selected_app_id = $request->get('app_id');

        $cellulant_countries = Country::getTranslatedContent(Country::query()->whereIn('country_code', array_values(Cellulant::$countries))->with(['bankTransferSpecs'])->orderBy('name')->get(), session('locale'))->sortBy('name');

        $other_countries = Country::getTranslatedContent(Country::query()->with(['bankTransferSpecs'])->orderBy('name')->get(), session('locale'))->sortBy('name');

        $withdraw_options = Cellulant::$withdraw_options;

        $bank_payment_gateway = PaymentGateway::query()->active()->whereIn('slug', [...PaymentGateway::$required_bank_gateways, ...PaymentGateway::$walletes])->get();

        $referrer = AppServiceProvider::getRefererUrl($request);

        $applications = Application::getAllUsers($selected_app_id)->get();

        return view('templates.crm.admin.app_payment_bank.create', compact(
            'bank_payment_gateway',
            'applications',
            'selected_app_id',
            'referrer',
            'other_countries',
            'cellulant_countries',
            'withdraw_options'
        ));
    }

    public function store(FinancialInformationRequest $request)
    {
        $appPaymentBank = $request->validated();

        if (!empty($appPaymentBank['bank_name_select'])) {
            $appPaymentBank['bank_name'] = $appPaymentBank['bank_name_select'];
        }

        $appPaymentBank['application_id'] = $request->get('application_id');

        unset(
            $appPaymentBank['slugname'],
            $appPaymentBank['bank_name_select'],
            $appPaymentBank['mobile_provider_select']
        );

        if (isset($appPaymentBank['cellulant_country_id'])) {
            $appPaymentBank['country_id'] = $appPaymentBank['cellulant_country_id'];
            unset($appPaymentBank['cellulant_country_id']);
        }

        $application = Application::query()->with([
            'mainUser.language:id,abbreviation',
            'affiliateWebsite:id,name',
        ])->findOrFail($appPaymentBank['application_id']);

        $financialInfoRequest = site_config('financial_info_request', $application->affiliateWebsite->name);

        if (auth()->user()->application_id == $appPaymentBank['application_id'] || $financialInfoRequest !== 'true') {
            AppPaymentBank::query()->create($appPaymentBank);

            $request->session()->flash('success', trans('content.added_successfully'));
        } else {
            Order::query()->create([
                'user_id' => $application->mainUser->id,
                'application_id' => $application->id,
                'role_id' => $application->mainUser->role_id,
                'order_type_id' => OrderType::query()->where('key', 'update_financial_information')->value('id'),
                'status' => Order::STATUS_PENDING,
                'extra_data' => [
                    'data' => $appPaymentBank,
                    'table_name' => (new AppPaymentBank())->getTable(),
                    'application_id' => $appPaymentBank['application_id'],
                ],
                'executed_by' => auth()->id(),
                'ip_address' => ip_address(),
            ]);

            try {
                Mail::to($application->mainUser->email)
                    ->locale($application->mainUser->language->abbreviation)
                    ->send(new ChangeFinancialInformationNotifyClient($application));
            } catch (Exception $e) {
                // Log the error or handle it appropriately
            }

            $request->session()->flash('info', trans('content.request_sent_for_client approval'));
        }

        return $request->referrer ? redirect()->to($request->referrer) : redirect()->back();
    }

    public function show($id)
    {
        $readonly = null;
        if (!$this->user->can('edit-app_payment_bank')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $readonly);
    }

    public function edit($id, $readonly = null)
    {
        $app_payment_bank = AppPaymentBank::query()
        ->with([
            'application.mainUser',
            'paymentGateway'
        ])
        ->findOrFail($id);

        abort_if(!Application::isMyApplication($app_payment_bank->application_id), 403);

        $cellulant_countries = Country::getTranslatedContent(Country::query()->whereIn('country_code', array_values(Cellulant::$countries))->with(['bankTransferSpecs'])->orderBy('name')->get(), session('locale'))->sortBy('name');

        $other_countries = Country::getTranslatedContent(Country::query()->with(['bankTransferSpecs'])->orderBy('name')->get(), session('locale'))->sortBy('name');
        $withdraw_options = Cellulant::$withdraw_options;

        $bank_payment_gateway = PaymentGateway::query()->active()
          ->where(function ($p) use ($app_payment_bank) {
              $p->whereIn('slug', [...PaymentGateway::$required_bank_gateways, ...PaymentGateway::$walletes])
              ->orWhere('id', $app_payment_bank->payment_gateway_id);
          })
          ->get();

        $referrer = AppServiceProvider::getRefererUrl(request());

        return view('templates.crm.admin.app_payment_bank.edit', compact(
            'app_payment_bank',
            'bank_payment_gateway',
            'referrer',
            'readonly',
            'other_countries',
            'withdraw_options',
            'cellulant_countries'
        ));
    }

    public function update(FinancialInformationRequest $request, $id)
    {
        $app_payment_bank = AppPaymentBank::query()->with([
            'paymentGateway',
            'application.affiliateWebsite:id,name'
        ])->findOrFail($id);

        $payment_gateway = PaymentGateway::findOrFail($request->get('payment_gateway_id'));

        abort_if(!Application::isMyApplication($app_payment_bank->application_id), 403);

        $validated_data = $request->validated();

        $app_payment_bank->payment_gateway_id = $validated_data['payment_gateway_id'];

        $application = $app_payment_bank->application;

        if (array_key_exists('bank_name_select', $validated_data) && !is_null($validated_data['bank_name_select'])) {
            $validated_data['bank_name'] = $validated_data['bank_name_select'];
        }

        if (in_array($payment_gateway->slug, PaymentGateway::$required_bank_gateways)) {
            // cellulant case county id
            if (array_key_exists('cellulant_country_id', $validated_data)) {
                $app_payment_bank->country_id = $validated_data['cellulant_country_id'];
            } else {
                $app_payment_bank->country_id = $validated_data['country_id'];
            }

            $app_payment_bank->beneficiary_name = $validated_data['beneficiary_name'] ?? null;
            $app_payment_bank->bank_name = $validated_data['bank_name'] ?? null;
            $app_payment_bank->swift_code = $validated_data['swift_code'] ?? null;
            $app_payment_bank->currency_id = $validated_data['currency_id'] ?? null;

            if (array_key_exists('iban', $validated_data) && !is_null($validated_data['iban'])) {
                $app_payment_bank->iban = $validated_data['iban'];
                $app_payment_bank->routing = null;
            }

            if (array_key_exists('routing', $validated_data) && !is_null($validated_data['routing'])) {
                $app_payment_bank->routing = $validated_data['routing'];
                $app_payment_bank->iban = null;
            }
        } elseif (in_array($payment_gateway->slug, PaymentGateway::$walletes)) {
            $app_payment_bank->beneficiary_name = $validated_data['beneficiary_name'] ?? null;
            $app_payment_bank->account_number = $validated_data['account_number'];
        }

        $financial_info_request = site_config('financial_info_request', $application->affiliateWebsite->name);

        if (auth()->user()->application_id == $app_payment_bank->application_id || $financial_info_request != 'true') {
            if ($app_payment_bank->isDirty() && $app_payment_bank->transactions()->count()) {
                $app_payment_bank->account_number = $request['account_number'];
                $app_payment_bank->delete();

                // new payment data
                $new_payment_data = $app_payment_bank->toArray();
                unset($new_payment_data['id'], $new_payment_data['deleted_at'], $new_payment_data['payment_gateway']);

                AppPaymentBank::query()->create($new_payment_data);
            } else {
                $app_payment_bank->save();
            }

            $request->session()->flash('success', trans('content.updated_successfully'));
        } else {
            $extraData = [
                'data' => $validated_data,
                'old_data' => $app_payment_bank->getRawOriginal(),
                'payment_type' => $app_payment_bank->paymentGateway->slug,
                'table_name' => (new AppPaymentBank())->getTable(),
                'application_id' => $app_payment_bank->application_id,
            ];

            $order = Order::query()
                ->where([
                    'user_id' => $application->mainUser->id,
                    'role_id' => $application->mainUser->role_id,
                    'application_id' => $application->id,
                    'order_type_id' => OrderType::query()->where('key', 'update_financial_information')->value('id'),
                    'status' => Order::STATUS_PENDING,
                ])
                ->whereJsonContains('extra_data->old_data->id', $app_payment_bank->id)
                ->latest()
                ->first();

            if ($order) {
                $order->update([
                    'extra_data' => $extraData,
                    'executed_by' => auth()->user()?->id,
                    'ip_address' => ip_address(),
                ]);
            } else {
                Order::query()->create([
                    'user_id' => $application->mainUser->id,
                    'role_id' => $application->mainUser->role_id,
                    'application_id' => $application->id,
                    'order_type_id' => OrderType::query()->where('key', 'update_financial_information')->value('id'),
                    'status' => Order::STATUS_PENDING,
                    'extra_data' => $extraData,
                    'executed_by' => auth()->user()?->id,
                    'ip_address' => ip_address(),
                ]);
            }

            try {
                if (!$order) {
                    Mail::to($application->mainUser->email)
                        ->locale($application->mainUser->language->abbreviation)
                        ->send(new ChangeFinancialInformationNotifyClient($application));
                }
            } catch (Exception $e) {
            }

            $request->session()->flash('info', trans('content.request_sent_for_client approval'));
        }

        return $request->referrer ? redirect()->to($request->referrer) : redirect()->back();
    }

    public function destroy(Request $request, $id)
    {
        $app_payment_bank = AppPaymentBank::findOrFail($id);

        abort_if(!Application::isMyApplication($app_payment_bank->application_id), 403);

        $app_payment_bank->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }
}
