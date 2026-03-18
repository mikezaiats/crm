<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\WithdrawalLimitHelper;
use App\Models\TemporaryFund;
use App\Payments\DeusXPayCrypto;
use Illuminate\Support\Facades\Cache;
use stdClass;
use Exception;
use Throwable;
use App\Models\Role;
use App\Models\User;
use App\Models\Order;
use App\Models\AppType;
use App\Models\Country;
use App\Models\MtGroup;
use App\Jobs\MailingJob;
use App\Models\Currency;
use App\Models\ErrorLog;
use App\Models\AppWallet;
use App\Models\Exchanger;
use App\Models\MtAccount;
use App\Models\OrderType;
use App\Payments\Help2Pay;
use App\Payments\MPesaPay;
use App\Payments\PayFawry;
use App\Helpers\MailHelper;
use App\Models\AccountForm;
use App\Models\Application;
use App\Models\Transaction;
use App\Payments\Cellulant;
use App\Payments\GateToPay;
use App\Services\TransactionService;
use Illuminate\Http\Request;
use App\Models\AppPaymentBank;
use App\Models\PaymentGateway;
use App\Payments\CliQGate2Pay;
use App\MetaTrader\MetaTrader5;
use App\Models\TransactionType;
use App\Services\TwilioService;
use Illuminate\Validation\Rule;
use App\Models\AppPaymentGateway;
use App\Models\SiteBankingDetail;
use App\Payments\NewAgeCryptoPay;
use App\Jobs\ProcessDataExportJob;
use App\Models\MtAgentRestriction;
use Illuminate\Support\Facades\DB;
use App\Helpers\ExchangeRateHelper;
use App\Models\MTSync\Real\MT5Deal;
use App\Models\OriginalTransaction;
use App\Models\User2FADevice;
use App\Services\OtpService;
use App\Mail\OTPMail;
use Illuminate\Support\Facades\Mail;
use App\Http\Controllers\Controller;
use App\Models\MTSync\Real\MT4Trade;
use App\Models\PaymentGatewayConfig;
use Illuminate\Support\Facades\Http;
use App\Models\CommissionTransaction;
use App\Helpers\ArrayPaginationHelper;
use App\Observers\TransactionObserver;
use Illuminate\Support\Facades\Session;
use App\Jobs\HedgingAutomaticWithdrawJob;
use App\Libraries\Manaf\AccountsTransfer;
use App\Models\MTSync\Real\MTRealAccount;
use Illuminate\Support\Facades\Validator;
use App\Jobs\SendMtAccountDepositEmailJob;
use App\Jobs\SendMtAccountWithdrawEmailJob;
use Illuminate\Database\Eloquent\Collection;
use App\Jobs\SendWalletTransferWithdrawEmailJob;
use App\Mail\ChangeFinancialInformationNotifyCS;
use App\Http\Requests\FinancialInformationRequest;
use App\Events\PaymentGateway\UserPaymentGatewaySelected;
use App\Repositories\Interfaces\CountryRepositoryInterface;
use Illuminate\Support\Number;

class UserTransactionController extends Controller
{
    protected $provider;

    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function financialInformation()
    {
        $user = $this->user;

        $user_country_id = $user->country_id ?? 0;

        $cellulant_countries = Country::query()->whereIn('country_code', array_values(Cellulant::$countries))->with(['bankTransferSpecs'])->get();

        $other_countries = resolve(CountryRepositoryInterface::class)
           ->getAllActiveBasedWebsite(with:['bankTransferSpecs'])
           ->keyBy('name')
           ->sortBy('name');

        $withdraw_options = Cellulant::$withdraw_options;

        $payment_gateways = PaymentGateway::getTranslatedContent(PaymentGateway::getData(new PaymentGateway(), [
            'where_json_or_contains' => [
                'countries' => ['all', $user_country_id],
                'countries_withdraw' => ['all', $user_country_id], // to handle the payment methods that support withdraw only
            ],
            'where_arr' => ['financeable' => 1],
        ]), session('locale'));

        # app payment methods with temp app payment methods
        $app_payment_gateways = $user->application->appPaymentGateway()
        ->whereHas('paymentGateway', function ($p) {
            $p->whereNotIn('slug', PaymentGateway::$ignored_fe_list);
        })
        ->with(['paymentGateway'])
        ->get();

        $app_payment_gateways_temp = $user->application->appPaymentGatewayOrder()->get();
        $app_payment_gateways = $app_payment_gateways->merge($app_payment_gateways_temp);

        # app payment banks with temp app payment banks
        $app_payment_banks = $user->application->appPaymentBank()->with(['paymentGateway'])->get();

        $app_payment_banks_temp = $user->application->appPaymentBankOrder()->get();
        $app_payment_banks = $app_payment_banks->merge($app_payment_banks_temp);

        # merge app payment methods with app payment banks
        $app_payment_gateways = $app_payment_gateways->merge($app_payment_banks)->sortByDesc('created_at');

        foreach ($payment_gateways as $payment_gateway) {
            $req_currency = Currency::query()->whereIn('id', json_decode($payment_gateway->currencies))->orderBy('code')->get();
            $payment_gateway->payment_currencies = Currency::getTranslatedContent($req_currency, session('locale'));
        }

        $referar = request('type');

        return view('templates.crm.members.financial-information', compact(
            'payment_gateways',
            'app_payment_gateways',
            'cellulant_countries',
            'other_countries',
            'user',
            'referar',
            'withdraw_options',
        ));
    }

    public function storeFinancialInformation(FinancialInformationRequest $request)
    {
        $validated_data = $request->validated();

        $payment_slug = $validated_data['slugname'];

        // OTP verification for crypto
        if ((in_array($payment_slug, PaymentGateway::$all_crypto_gateways)) && !$request->session()->has('financial_otp_verified')) {
            return $this->initiateFinancialOtpVerification($request, $validated_data, 'store');
        }

        if (array_key_exists('bank_name_select', $validated_data) && !is_null($validated_data['bank_name_select'])) {
            $validated_data['bank_name'] = $validated_data['bank_name_select'];
        }

        if (array_key_exists('mobile_provider_select', $validated_data) && !is_null($validated_data['mobile_provider_select'])) {
            $validated_data['mobile_provider'] = $validated_data['mobile_provider_select'];
        }

        $validated_data['application_id'] = auth()->user()?->application_id;

        unset(
            $validated_data['slugname'],
            $validated_data['bank_name_select'],
            $validated_data['mobile_provider_select']
        );

        // cellulant case county id
        if (array_key_exists('cellulant_country_id', $validated_data)) {
            $validated_data['country_id'] = $validated_data['cellulant_country_id'];
            unset($validated_data['cellulant_country_id']);
        }

        // cellulant case county id
        if (array_key_exists('cellulant_country_id', $validated_data)) {
            $validated_data['country_id'] = $validated_data['cellulant_country_id'];
            unset($validated_data['cellulant_country_id']);
        }

        if ($payment_slug == 'u-wallet' || $payment_slug == 'cliq') {
            $new_info = AppPaymentGateway::query()->create([
                'application_id' => $validated_data['application_id'],
                'payment_gateway_id' => $validated_data['payment_gateway_id'],
                'account_number' => $validated_data['account_number'],
                'extra_data' => [
                    'wallet_type' => $validated_data['wallet_type'],
                ],
            ]);

            $request->session()->flash('success', trans('content.financial_information_added'));
            $slug = $new_info->paymentGateway->slug;
            $referar = $request->get('referar');
            if (in_array($referar, ['withdraw-fund', 'deposit-fund'])) {
                return redirect()->route($referar, $slug);
            }

            return redirect()->back();
        }

        if ($payment_slug == 'cliq-g2p') {
            $user = auth()->user();

            $response = resolve(CliQGate2Pay::class)->checkUserData($validated_data, $user);

            if ($response['status'] !== 'success') {
                $request->session()->flash('fail', $response['message'] ?? trans('content.something_went_wrong'));

                return redirect()->back();
            }

            $fullName = $user->userExtra->english_full_name ?? null;

            $shouldCreatePendingOrder = true;

            if ($response['fullName'] == $fullName) {
                $shouldCreatePendingOrder = false;
                $cliqId = $response['id'];
                $confirmationResponse = resolve(CliQGate2Pay::class)->sendConfirmation($cliqId, $user);

                if ($confirmationResponse['status'] !== 'success') {
                    $shouldCreatePendingOrder = true;
                }
            }

            if ($shouldCreatePendingOrder) {
                $role = Role::assigneeBasedWorkflow('order', 'cliq_verification_request', $user->application?->affiliate_website_id);
                // create pending order
                Order::query()->create([
                    'user_id' => $user->id,
                    'application_id' => $user->application_id,
                    'role_id' => $role->id,
                    'ip_address' => ip_address(),
                    'order_type_id' => OrderType::where('key', 'cliq_verification_request')->value('id'),
                    'status' => Order::STATUS_PENDING,
                    'extra_data' => [
                        'account_number' => $validated_data['account_number'],
                        'wallet_type' => $validated_data['wallet_type'],
                        'payment_gateway_id' => $validated_data['payment_gateway_id'],
                        'full_name_in_cliq' => $response['fullName'],
                        'full_name_in_crm' => $fullName,
                        'payment_slug' => $payment_slug,
                        'cliqId' => $response['id'],
                    ],
                    'executed_by' => $user->id,
                ]);

                $request->session()->flash('success', trans('content.financial_information_order_added'));

                return redirect()->back();
            }
        }

        if ($payment_slug == 'fawry') {
            if ($request->hasFile('id_card')) {
                $file = $request->file('id_card');
                $file_name = file_upload('storage/payments', $file);
                $validated_data['id_card'] = $file_name;
            }

            $new_info = AppPaymentGateway::query()->create([
                'application_id' => $validated_data['application_id'],
                'payment_gateway_id' => $validated_data['payment_gateway_id'],
                'account_number' => $validated_data['account_number'],
                'extra_data' => [
                    'id_card' => $validated_data['id_card'],
                    'full_name' => $validated_data['full_name'],
                ],
            ]);

            $request->session()->flash('success', trans('content.financial_information_added'));
            $slug = $new_info->paymentGateway->slug;
            $referar = $request->get('referar');
            if (in_array($referar, ['withdraw-fund', 'deposit-fund'])) {
                return redirect()->route($referar, $slug);
            }

            return redirect()->back();
        }

        if (in_array($payment_slug, PaymentGateway::$required_bank_gateways) || in_array($payment_slug, PaymentGateway::$walletes)) {
            $user = auth()->user();
            $affWebsiteName = $user->application->affiliateWebsite?->iso;

            if ($affWebsiteName == 'au' && $payment_slug == 'wire-transfer') {
                $paymentRole = Role::assigneeBasedWorkflow('order', 'verify_financial_information', $user->application?->affiliate_website_id);
                $paymentOrder = OrderType::query()->where('key', 'verify_financial_information')->first();

                if ($request->hasFile('bank_statement')) {
                    $file = $request->file('bank_statement');
                    $file_name = file_upload('storage/bank-statements', $file);
                    $validated_data['bank_statement'] = $file_name;
                }

                Order::query()->updateOrCreate([
                    'user_id' => $user->id,
                    'application_id' => $user->application_id,
                    'order_type_id' => $paymentOrder->id,
                    'status' => Order::STATUS_PENDING,
                ], [
                    'role_id' => $paymentRole->id,
                    'executed_by' => $user->id,
                    'ip_address' => ip_address(),
                    'extra_data' => [
                        'payment_gateway_id' => $validated_data['payment_gateway_id'],
                        'currency_id' => $validated_data['currency_id'],
                        'country_id' => $validated_data['country_id'],
                        'account_number' => $validated_data['account_number'],
                        'beneficiary_name' => $validated_data['beneficiary_name'],
                        'bank_name' => $validated_data['bank_name'],
                        'iban' => $validated_data['iban'],
                        'swift_code' => $validated_data['swift_code'] ?? null,
                        'bank_statement' => $validated_data['bank_statement'] ?? null,
                        'bsb_code' => $validated_data['bsb_code'] ?? null
                    ],
                ]);

                $request->session()->flash('success', trans('content.financial_information_order_added'));

                return redirect()->back();
            } else {
                $new_info = AppPaymentBank::query()->create($validated_data);
            }
        } elseif (in_array($payment_slug, PaymentGateway::$crypto_gateways)) {
            $validated_data['verified'] = false;

            $new_info = AppPaymentGateway::query()->create($validated_data);
        } elseif ($payment_slug === 'deus-x-pay') {
            $user = auth()->user();
            $coin = $validated_data['coin'] ?? null;

            $paymentConfig = PaymentGatewayConfig::getPaymentGatewayConfig(
                $payment_slug,
                affiliateName: $user->application->getLeadSource()
            );

            if (empty($paymentConfig)) {
                $request->session()->flash('fail', trans('content.payment_gateway_not_configured'));

                return redirect()->back();
            }

            $deusXPay = resolve(DeusXPayCrypto::class, [
                'paymentConfig' => $paymentConfig
            ]);

            $linkedWalletResponse = $deusXPay->createLinkedWallet([
                'address' => $validated_data['account_number'],
                'coin' => $coin,
            ]);

            if ($linkedWalletResponse->status !== 'success') {
                if ($linkedWalletResponse->reason == 'invalid_address') {
                    return redirect()->back()
                        ->withErrors(['account_number' => trans('content.invalid_wallet_address')])
                        ->withInput();
                }

                $errorMessage = $linkedWalletResponse->message ?: trans('content.something_went_wrong');

                return redirect()->back()->with('fail', ucfirst($errorMessage));
            }

            $new_info = AppPaymentGateway::query()->create([
                'application_id' => $validated_data['application_id'],
                'payment_gateway_id' => $validated_data['payment_gateway_id'],
                'account_number' => $validated_data['account_number'],
                'verified' => false,
                'extra_data' => [
                    'coin' => $coin,
                    'linked_wallet_id' => $linkedWalletResponse->linked_wallet_id,
                ],
            ]);
        } else {
            if ($request->hasFile('qr_code')) {
                $file = $request->file('qr_code');
                $file_name = file_upload('storage/qr-codes', $file);
                $validated_data['qr_code'] = $file_name;
            }

            $new_info = AppPaymentGateway::query()->create([
                'application_id' => $validated_data['application_id'],
                'payment_gateway_id' => $validated_data['payment_gateway_id'],
                'account_number' => $validated_data['account_number'],
                'qr_code' => $validated_data['qr_code'] ?? null,
                'verified' => $validated_data['verified'] ?? false,
                'extra_data' => collect($validated_data)->except([
                    'application_id',
                    'payment_gateway_id',
                    'account_number',
                    'qr_code',
                    'verified',
                ])->toArray(),
            ]);
        }

        $request->session()->flash('success', trans('content.financial_information_added'));

        // Clear OTP verification flag for crypto
        if (in_array($payment_slug, PaymentGateway::$all_crypto_gateways)) {
            $request->session()->forget('financial_otp_verified');
        }

        $slug = $new_info->paymentGateway->slug;
        $referar = $request->get('referar');
        if (in_array($referar, ['withdraw-fund', 'deposit-fund'])) {
            return redirect()->route($referar, $slug);
        }

        return redirect()->back();
    }

    public function editFinancialInfo($payment_type, $id)
    {
        $wire_transfer_curr = $countries = $withdraw_options = [];

        $is_bank_payment = false;

        if (in_array($payment_type, ['u-wallet', 'cliq'])) {
            $app_payment_gateways = auth()->user()?->application->appPaymentGateway()->findOrFail($id);
        }

        if (in_array($payment_type, PaymentGateway::$required_bank_gateways) || in_array($payment_type, PaymentGateway::$walletes)) {
            $app_payment_gateways = auth()->user()?->application->appPaymentBank()->findOrFail($id);

            if ($payment_type == 'cellulant') {
                $countries = Country::query()->whereIn('country_code', array_values(Cellulant::$countries))->with([
                    'bankTransferSpecs'
                ])->get();
            } else {
                $countries = Country::getCountries(all: true, with_relations: ['bankTransferSpecs']);
            }

            $withdraw_options = Cellulant::$withdraw_options;

            $wire_transfer_gateways = PaymentGateway::query()->where('slug', $payment_type)->pluck('currencies')->first();
            if ($wire_transfer_gateways) {
                $wire_transfer_curr = json_decode($wire_transfer_gateways, true);
                $wire_transfer_curr = Currency::getTranslatedContent(Currency::query()->whereIn('id', $wire_transfer_curr)->orderBy('code')->get(), session('locale'));
            }

            $is_bank_payment = true;
        } else {
            $app_payment_gateways = auth()->user()?->application->appPaymentGateway()->findOrFail($id);
        }

        abort_if(!auth()->user()?->can('edit-financial', $app_payment_gateways), 403);

        $cryptocurrencies = [];

        $paymentConfig = PaymentGatewayConfig::getPaymentGatewayConfig(
            $payment_type,
            affiliateName: $this->user->application->getLeadSource()
        );

        if (in_array($payment_type, PaymentGateway::$all_crypto_gateways)) {
            $newAgePayment = resolve(NewAgeCryptoPay::class, [
                'paymentConfig' => $paymentConfig
            ]);

            $cryptocurrencies = $newAgePayment->getAvailableCryptocurrencies();
        } elseif ($payment_type == 'deus-x-pay') {
            $deusXPay = resolve(DeusXPayCrypto::class, [
                'paymentConfig' => $paymentConfig
            ]);

            $cryptocurrencies = $deusXPay->getAvailableCryptocurrencies();
        }

        return view('templates.crm.partials.edit-financial-list', compact(
            'payment_type',
            'wire_transfer_curr',
            'countries',
            'app_payment_gateways',
            'is_bank_payment',
            'withdraw_options',
            'cryptocurrencies'
        ));
    }

    public function viewFinancialInformationChanges($paymentType, $orderId)
    {
        $order = Order::query()
            ->where('user_id', auth()->id())
            ->where('order_type_id', OrderType::query()->where('key', 'update_financial_information')->value('id'))
            ->where('status', '0')
            ->findOrFail($orderId);

        $wireTransferCurrencies = $countries = $withdrawOptions = [];
        $isBankPayment = false;

        if (in_array($paymentType, PaymentGateway::$required_bank_gateways) || in_array($paymentType, PaymentGateway::$walletes)) {
            if ($paymentType === 'cellulant') {
                $countries = Country::query()
                    ->whereIn('country_code', array_values(Cellulant::$countries))
                    ->with('bankTransferSpecs')
                    ->get();
            } else {
                $countries = Country::getCountries(all: true, with_relations: ['bankTransferSpecs']);
            }

            $withdrawOptions = Cellulant::$withdraw_options;
            $wireTransferCurrencies = Currency::query()->pluck('code', 'id')->toArray();
            $isBankPayment = true;
        }

        $statuses = [
            '1' => __('content.approve'),
            '-1' => __('content.reject'),
        ];

        $isUpdateOrder = isset($order->extra_data['old_data']);

        $newData = collect($order->extra_data['data'] ?? [])
            ->except([
                'application_id',
                'slugname',
                'payment_gateway_id',
                'bank_name_select',
            ])
            ->toArray();

        $oldData = $order->extra_data['old_data'] ?? [];
        if ($oldData && array_key_exists('extra_data', $oldData)) {
            if (!blank($oldData['extra_data'])) {
                $extra = json_decode($oldData['extra_data'], true);
                if (is_array($extra)) {
                    $oldData = array_merge($oldData, $extra);
                }
            }
        }

        if (array_key_exists('country_id', $newData) && array_key_exists('country_id', $oldData)) {
            $countryNew = Country::query()->find($newData['country_id']);
            $countryOld = Country::query()->find($oldData['country_id']);
            $newData['country'] = $countryNew ? $countryNew->name : null;
            $oldData['country'] = $countryOld ? $countryOld->name : null;
            unset($newData['country_id'], $oldData['country_id']);
        }

        if (array_key_exists('currency_id', $newData) && array_key_exists('currency_id', $oldData)) {
            $currencyNew = Currency::query()->find($newData['currency_id']);
            $currencyOld = Currency::query()->find($oldData['currency_id']);
            $newData['currency'] = $currencyNew ? $currencyNew->code : null;
            $oldData['currency'] = $currencyOld ? $currencyOld->code : null;
            unset($newData['currency_id'], $oldData['currency_id']);
        }

        return view('templates.crm.members.edit-financial-request', compact(
            'paymentType',
            'wireTransferCurrencies',
            'statuses',
            'countries',
            'order',
            'isBankPayment',
            'withdrawOptions',
            'isUpdateOrder',
            'newData',
            'oldData'
        ));
    }

    public function storeFinancialInformationChanges(Request $request, $id)
    {
        $order = Order::query()
            ->where('id', $id)
            ->where('user_id', auth()->id())
            ->where('status', '0')
            ->firstOrFail();

        $validatedData = $request->validate([
            'status' => ['required', 'in:1,-1'],
            'comment' => ['nullable', 'string', 'max:1000', Rule::requiredIf($request->status == -1)],
        ]);

        try {
            if ($validatedData['status'] == '1') {
                $extra_data = $order->extra_data;
                $data = $extra_data['data'];

                $slugname = $extra_data['payment_type'] ?? null;
                $isUpdateOrder = array_key_exists('old_data', $extra_data);
                $isBank = $extra_data['table_name'] == 'app_payment_banks';

                if ($isUpdateOrder) {
                    $old_id = $extra_data['old_data']['id'];
                    $extraData = null;
                    if ($slugname && $slugname == 'fawry') {
                        $extraData = [
                            'full_name' => $data['full_name'],
                            'id_card' => $data['id_card'],
                        ];
                    }

                    if ($slugname && in_array($slugname, ['u-wallet', 'cliq', 'cliq-g2p'])) {
                        $extraData = ['wallet_type' => $data['wallet_type']];
                    }

                    if ($slugname === 'deus-x-pay' && isset($data['extra_data'])) {
                        $extraData = $data['extra_data'];
                    }

                    if ($isBank) {
                        if (array_key_exists('cellulant_country_id', $data) && !is_null($data['cellulant_country_id'])) {
                            $data['country_id'] = $data['cellulant_country_id'];
                            unset($data['cellulant_country_id']);
                        }

                        if (array_key_exists('bank_name_select', $data) && !is_null($data['bank_name_select'])) {
                            $data['bank_name'] = $data['bank_name_select'];
                        }

                        unset(
                            $data['slugname'],
                            $data['mobile_provider_select'],
                            $data['bank_name_select'],
                        );

                        AppPaymentBank::query()->updateOrCreate([
                            'id' => $old_id
                        ], $data);
                    } else {
                        AppPaymentGateway::query()->updateOrCreate([
                            'id' => $old_id
                        ], [
                            'account_number' => $data['account_number'],
                            'extra_data' => $extraData
                        ]);
                    }
                } else {
                    if (isset($data['wallet_type'])) {
                        $data['extra_data'] = ['wallet_type' => $data['wallet_type']];
                        unset($data['wallet_type']);
                    }

                    if ($slugname && $slugname == 'fawry') {
                        $data['extra_data'] = [
                            'full_name' => $data['full_name'],
                            'id_card' => $data['id_card'],
                        ];

                        unset($data['full_name'], $data['id_card']);
                    }

                    $isBank ? AppPaymentBank::query()->create($data)
                            : AppPaymentGateway::query()->create($data);
                }
            }

            $order->update([
                'status' => $validatedData['status'],
                'comment' => $validatedData['comment'] ?? null,
            ]);

            $csRole = Role::roleAffiliateBased('jr-customer-service');
            if ($csRole->department_email) {
                dispatch(new MailingJob(
                    $csRole->department_email,
                    (new ChangeFinancialInformationNotifyCS(
                        $order->application,
                        $validatedData['status'] == '1' ? 'approved' : 'rejected',
                        $validatedData['comment']
                    ))->locale('en')
                ));
            }

            $request->session()->flash(
                $validatedData['status'] == '1' ? 'success' : 'status',
                trans('content.' . ($validatedData['status'] == '1' ? 'financial_information_added' : 'financial_information_updates_rejected'))
            );
        } catch (Exception $e) {
            $request->session()->flash('fail', trans('content.request_failed'));

            return redirect()->route('financial-information');
        }

        return redirect()->route('financial-information');
    }

    public function updateFinancialInfo(FinancialInformationRequest $request, $payment_type, $id)
    {
        $validated_data = $request->validated();

        // OTP verification for crypto
        if ((in_array($payment_type, PaymentGateway::$all_crypto_gateways)) && !$request->session()->has('financial_otp_verified')) {
            $validated_data['_record_id'] = $id;

            return $this->initiateFinancialOtpVerification($request, $validated_data, 'update', $payment_type);
        }

        if (array_key_exists('bank_name_select', $validated_data) && !is_null($validated_data['bank_name_select'])) {
            $validated_data['bank_name'] = $validated_data['bank_name_select'];
        }

        if (array_key_exists('mobile_provider_select', $validated_data) && !is_null($validated_data['mobile_provider_select'])) {
            $validated_data['mobile_provider'] = $validated_data['mobile_provider_select'];
        }

        unset(
            $validated_data['slugname'],
            $validated_data['bank_name_select'],
            $validated_data['mobile_provider_select']
        );

        // cellulant case county id
        if (array_key_exists('cellulant_country_id', $validated_data)) {
            $validated_data['country_id'] = $validated_data['cellulant_country_id'];
            unset($validated_data['cellulant_country_id']);
        }

        $bank_gateways = PaymentGateway::$required_bank_gateways;
        $wallets = PaymentGateway::$walletes;

        if (in_array($payment_type, $bank_gateways)) {
            $app_payment_gateways = auth()->user()?->application->appPaymentBank()->findOrFail($id);
            $app_payment_gateways->country_id = $validated_data['country_id'] ?? null;
            $app_payment_gateways->bsb_code = $validated_data['bsb_code'] ?? null;
            $app_payment_gateways->beneficiary_name = $validated_data['beneficiary_name'] ?? null;
            $app_payment_gateways->bank_name = $validated_data['bank_name'] ?? null;
            $app_payment_gateways->swift_code = $validated_data['swift_code'] ?? null;
            $app_payment_gateways->currency_id = $validated_data['currency_id'] ?? null;

            if (array_key_exists('iban', $validated_data) && !is_null($validated_data['iban'])) {
                $app_payment_gateways->iban = $validated_data['iban'];
                $app_payment_gateways->routing = null;
            }

            if (array_key_exists('withdraw_option', $validated_data) && !is_null($validated_data['withdraw_option'])) {
                $app_payment_gateways->withdraw_option = $validated_data['withdraw_option'];
            }

            if (array_key_exists('mobile_provider', $validated_data) && !is_null($validated_data['mobile_provider'])) {
                $app_payment_gateways->mobile_provider = $validated_data['mobile_provider'];
            }

            if (array_key_exists('routing', $validated_data) && !is_null($validated_data['routing'])) {
                $app_payment_gateways->routing = $validated_data['routing'];
                $app_payment_gateways->iban = null;
            }
        } elseif (in_array($payment_type, $wallets)) {
            $app_payment_gateways = auth()->user()?->application->appPaymentBank()->findOrFail($id);
            $app_payment_gateways->beneficiary_name = $validated_data['beneficiary_name'] ?? null;
            $app_payment_gateways->account_number = $validated_data['account_number'];
        } else {
            $app_payment_gateways = auth()->user()?->application->appPaymentGateway()->findOrFail($id);
        }

        if ($request->hasFile('qr_code')) {
            $file = $request->file('qr_code');
            $file_name = file_upload('storage/qr-codes', $file);
            $app_payment_gateways->qr_code = $file_name;
        }

        if ($request->hasFile('bank_statement')) {
            $file = $request->file('bank_statement');
            $file_name = file_upload('storage/bank-statements', $file);
            $app_payment_gateways->bank_statement = $file_name;
        }

        abort_if(!auth()->user()?->can('edit-financial', $app_payment_gateways), 403);

        $app_payment_gateways->account_number = $request['account_number'];

        if ($payment_type == 'fawry') {
            $extraData = $app_payment_gateways->extra_data ;

            if ($request->hasFile('id_card')) {
                $file = $request->file('id_card');
                $file_name = file_upload('storage/payments', $file);
            }

            $app_payment_gateways->extra_data = [
                'full_name' => $validated_data['full_name'] ?? $extraData['full_name'],
                'id_card' => $file_name ?? $extraData['id_card']
            ];
        }

        if ($payment_type == 'cliq-g2p') {
            $user = auth()->user();

            if ($app_payment_gateways->isDirty('account_number')) {
                $response = resolve(CliQGate2Pay::class)->checkUserData($validated_data, $user);

                if ($response['status'] !== 'success') {
                    $request->session()->flash('fail', trans('content.something_went_wrong'));

                    return redirect()->back();
                }

                $full_name = $user->userExtra->english_full_name ?? null;

                $shouldCreatePendingOrder = true;

                if ($response['fullName'] == $full_name) {
                    $shouldCreatePendingOrder = false;
                    $cliqId = $response['id'];
                    $confirmationResponse = resolve(CliQGate2Pay::class)->sendConfirmation($cliqId, $user);

                    if ($confirmationResponse['status'] !== 'success') {
                        $shouldCreatePendingOrder = true;
                    }
                }

                if ($shouldCreatePendingOrder) {
                    $role = Role::assigneeBasedWorkflow('order', 'cliq_verification_request', $user->application?->affiliate_website_id);

                    Order::query()->create([
                        'user_id' => $user->id,
                        'application_id' => $user->application_id,
                        'role_id' => $role->id,
                        'ip_address' => ip_address(),
                        'order_type_id' => OrderType::where('key', 'cliq_verification_request')->value('id'),
                        'status' => Order::STATUS_PENDING,
                        'extra_data' => [
                            'account_number' => $validated_data['account_number'],
                            'wallet_type' => $validated_data['wallet_type'],
                            'payment_gateway_id' => $validated_data['payment_gateway_id'],
                            'full_name_in_cliq' => $response['fullName'],
                            'full_name_in_crm' => $full_name,
                            'payment_slug' => $payment_type,
                            'cliqId' => $response['id'],
                        ],
                        'executed_by' => $user->id,
                    ]);

                    $request->session()->flash('success', trans('content.financial_information_order_added'));

                    return redirect()->back();
                }
            }
        }

        if ($app_payment_gateways->isDirty() && $app_payment_gateways->transactions()->count()) {
            $app_payment_gateways->delete();

            $model = get_class($app_payment_gateways);
            $data = $app_payment_gateways->toArray();
            unset($data['id'], $data['deleted_at'], $data['created_at'], $data['updated_at']);
            $model::query()->create($data);
        } else {
            $app_payment_gateways->save();
        }

        $request->session()->flash('success', trans('content.updated_successfully'));

        // Clear OTP verification flag for crypto
        if (in_array($payment_type, PaymentGateway::$all_crypto_gateways)) {
            $request->session()->forget('financial_otp_verified');
        }

        return redirect()->route('financial-information');
    }

    public function deleteFinancialInfo(Request $request, $payment_type, $id)
    {
        if (in_array($payment_type, [...PaymentGateway::$required_bank_gateways, ...PaymentGateway::$walletes])) {
            $app_payment_gateways = auth()->user()?->application->appPaymentBank()->find($id);
        } else {
            $app_payment_gateways = auth()->user()?->application->appPaymentGateway()->findOrFail($id);
        }

        if (!$app_payment_gateways) {
            session()->flash('fail', trans('content.something_went_wrong'));

            return;
        }

        // Deactivate linked wallet in Deus X Pay
        $linkedWalletId = $app_payment_gateways->extra_data['linked_wallet_id'] ?? null;

        if ($payment_type === 'deus-x-pay' && $linkedWalletId) {
            $user = auth()->user();
            $paymentConfig = PaymentGatewayConfig::getPaymentGatewayConfig(
                $payment_type,
                affiliateName: $user->application->getLeadSource()
            );

            if (!empty($paymentConfig)) {
                $deusXPay = resolve(DeusXPayCrypto::class, [
                    'paymentConfig' => $paymentConfig
                ]);

                $deusXPay->updateLinkedWallet($linkedWalletId, [
                    'inactive' => true,
                ]);
            }
        }

        $app_payment_gateways->delete();
        session()->flash('success', trans('content.deleted_successfully'));
    }

    public function depositFund(Request $request, $slug = '')
    {
        $user = $this->user;

        $slug = strtolower($slug);

        abort_unless($user->can('access-deposit-account'), 403);

        $user_country_id = $user->country_id ?? 0;

        $affiliate_website_id = $user->application?->affiliate_website_id;

        $mt_real_accounts = [];

        Session::forget('deposit_order');

        $user_wallet = $user->application->getApplicationWallet();

        $where_statement = [
            'where_json_contains' => ['countries' => ['all', $user_country_id]],
            'with_relations' => ['paymentGatewayExceptions', 'translations'],
        ];

        if ($user_wallet) {
            $where_statement['where_json_contains']['wallet_currencies'] = [$user_wallet->currency_id];
        }

        $payment_gateways = PaymentGateway::getTranslatedContent(PaymentGateway::getData(new PaymentGateway(), $where_statement), session('locale'));

        if (empty($slug)) {
            return view('templates.crm.members.deposit-fund', compact(
                'payment_gateways',
                'user',
                'slug'
            ));
        } else {
            $app_payment_gateways = $site_details = $banks = $fawry_payment_methods = null;

            // check if found
            $slug_where_statement = [
                'where_arr' => ['slug' => $slug],
                'where_json_contains' => ['countries' => ['all', $user_country_id]],
            ];

            if ($user_wallet) {
                $slug_where_statement['where_json_contains']['wallet_currencies'] = [$user_wallet->currency_id];
            }

            $payment_gateway = PaymentGateway::getTranslatedContent(PaymentGateway::getData(new PaymentGateway(), $slug_where_statement), session('locale'))->first();

            $payment_config = PaymentGatewayConfig::getPaymentGatewayConfig($slug, affiliateName: $user->application->getLeadSource());

            if ($payment_gateway && $user->can('auth-deposit')) {
                $countries = resolve(CountryRepositoryInterface::class)
                    ->getAllActiveBasedWebsite(with:['bankTransferSpecs'])
                    ->keyBy('name')
                    ->sortBy('name');

                $payment_gateway_id = $payment_gateway->id;

                $payment_currencies = json_decode($payment_gateway->currencies, true);

                $deposit_currencies = Currency::getTranslatedContent(Currency::query()->whereIn('id', $payment_currencies)->orderBy('code')->get(), session('locale'));
                if ($user->can('access-cyprus-domain')) {
                    $deposit_currencies = $deposit_currencies->filter(function ($currency) {
                        return in_array($currency->code, ['USD', 'EUR']);
                    });
                }

                // check if has wallet or deposit to mt accounts
                if ($user->can('direct-deposit-mt')) {
                    $mt_real_accounts = MtAccount::getUserTransactionalAccounts($user);
                }

                if (in_array($slug, PaymentGateway::$required_bank_gateways)) {
                    $banks = SiteBankingDetail::query()
                       ->where(function ($c) {
                           $c->whereJsonContains('countries', ['all'])->orWhereJsonContains('countries', (string) auth()->user()?->country_id);
                       })->where(function ($s) use ($affiliate_website_id) {
                           $s->whereJsonContains('websites', ['all'])->orWhereJsonContains('websites', (string) $affiliate_website_id);
                       })
                       ->where(function ($q) use ($slug) {
                           $q->where('type', 'bank');
                       })
                       ->withAggregate('currency', 'code')
                       ->get();

                    $app_payment_banks = $user->application->appPaymentBank()->where('payment_gateway_id', $payment_gateway->id)->get();

                    $data = compact(
                        'user',
                        'countries',
                        'payment_gateways',
                        'payment_gateway',
                        'deposit_currencies',
                        'app_payment_banks',
                        'mt_real_accounts',
                        'payment_currencies',
                        'banks',
                        'slug'
                    );

                    if ($slug == 'help2pay') {
                        $deposit_banks = [];
                        $help_to_pay_av_banks = Help2Pay::DEPOSIT_BANKS;
                        foreach ($deposit_currencies as $c) {
                            if (array_key_exists($c->code, $help_to_pay_av_banks)) {
                                $deposit_banks[$c->code] = $help_to_pay_av_banks[$c->code];
                            }
                        }
                        $data['deposit_banks'] = $deposit_banks;
                    }
                } else {
                    if ($slug == 'pay-retailers') {
                        $paymentConfig = PaymentGatewayConfig::getPaymentGatewayConfig($slug, affiliateName: $user->application->getLeadSource());

                        if (!$paymentConfig) {
                            request()->session()->flash('fail', trans('content.cant_process_your_transaction'));

                            return redirect()->back();
                        }

                        if (
                            !isset($paymentConfig['HEXO_PAY_RETAILERS_PAYMENTS_SECRET'])
                            || !isset($paymentConfig['HEXO_PAY_RETAILERS_USER_ID'])
                            || !isset($paymentConfig['HEXO_PAY_RETAILERS_PAYMENTS_URL'])
                        ) {
                            request()->session()->flash('fail', trans('content.cant_process_your_transaction'));

                            return redirect()->back();
                        }

                        $secretKey = $paymentConfig['HEXO_PAY_RETAILERS_PAYMENTS_SECRET'];
                        $userName = $paymentConfig['HEXO_PAY_RETAILERS_USER_ID'];
                        $paymentMethodsURL = $paymentConfig['HEXO_PAY_RETAILERS_PAYMENTS_URL'];

                        try {
                            $payRetailResponse = Http::withBasicAuth($userName, $secretKey)->get($paymentMethodsURL);

                            if ($payRetailResponse->failed()) {
                                request()->session()->flash('fail', trans('content.cant_process_your_transaction'));

                                return redirect()->back();
                            }

                            $payRetailResponseBody = $payRetailResponse->body();

                            $payRetailPaymentList = json_decode($payRetailResponseBody, true)['list'] ?? '';

                            if (empty($payRetailPaymentList)) {
                                request()->session()->flash('fail', trans('content.cant_process_your_transaction'));

                                return redirect()->back();
                            }

                            $payRetailCurrencyList = collect($payRetailPaymentList);

                            $currencies = json_decode($payment_gateway->currencies, true);

                            // only USD currency allowed in Pay Retailer
                            $getCurrency = Currency::getTranslatedContent(
                                Currency::query()->whereIn('id', $currencies)->first(),
                                session('locale')
                            );

                            $payRetailCurrencyList = collect([
                                $getCurrency->code => $payRetailCurrencyList,
                            ]);

                            $intersectedCurrencies = [$getCurrency->code];
                            $deposit_currencies = [$getCurrency];

                            // if the given currencies from pay retailers is empty
                            // we cannot proceed the transaction
                            if (empty($intersectedCurrencies)) {
                                request()->session()->flash('fail', trans('content.cant_process_your_transaction'));

                                return redirect()->back();
                            }

                            $paymentMethodsCountries = collect($payRetailPaymentList)->groupBy(['country']);

                            $countries = Country::query()->whereIn('country_code', $paymentMethodsCountries->keys()->toArray())->get();

                            $countries = Country::getTranslatedContent($countries, session('locale'))->pluck('name', 'country_code')->toArray();

                            $payRetailDataList = [];
                            foreach ($intersectedCurrencies as $currency) {
                                $paymentMethodsByCurrency = $payRetailCurrencyList[$currency];

                                foreach ($paymentMethodsByCurrency as $paymentMethod) {
                                    $payRetailDataList[$currency][$paymentMethod['country']][] = [
                                        'code' => $paymentMethod['paymentMethodId'],
                                        'name' => $paymentMethod['name'],
                                    ];
                                }
                            }

                            if (!empty(old('currency'))) {
                                $newCountries = [];
                                foreach ($payRetailDataList[old('currency')] as $key => $obj) {
                                    $newCountries[$key] = $countries[$key];
                                }
                                $countries = $newCountries;
                            }

                            $banks_codes = [];
                            if (!empty(old('currency')) && !empty(old('country'))) {
                                foreach ($payRetailDataList[old('currency')][old('country')] as $value) {
                                    $banks_codes[] = $value;
                                }
                            }
                        } catch (Exception $e) {
                            request()->session()->flash('fail', trans('content.cant_process_your_transaction'));

                            return redirect()->back();
                        }
                    }

                    if ($slug == 'gate-to-pay') {
                        $paymentConfig = PaymentGatewayConfig::getPaymentGatewayConfig($slug, affiliateName: $user->application->getLeadSource());

                        $gateToPay = new GateToPay();
                        if (empty($paymentConfig)
                            || !array_key_exists('BASE_URL', $paymentConfig)
                            || !array_key_exists('PUBLIC_KEY', $paymentConfig)
                            || !array_key_exists('APP_ID', $paymentConfig)
                        ) {
                            return abort(404);
                        }

                        // deposit
                        $gateToPay->setAppId($paymentConfig['APP_ID']);
                        $gateToPay->setBaseUrl($paymentConfig['BASE_URL']);
                        $gateToPay->setPublicKey($paymentConfig['PUBLIC_KEY']);
                        $gateToPay->setCustomerId($user->application_id);
                        $cards = $gateToPay->getCardListAPI();

                        $card_request_order_type_id = OrderType::query()->where('key', 'g2p_card_request')->value('id');

                        $order_status_request = Order::query()
                            ->where('user_id', $user->id)
                            ->where('order_type_id', $card_request_order_type_id)
                            ->pluck('status')
                            ->toArray();

                        $order_status_request = array_unique($order_status_request);

                        $listOfCards = collect();
                        if ($cards) {
                            $listOfCards = collect($cards);
                        }
                    }

                    if ($slug == 'payid') {
                        $banks = SiteBankingDetail::query()
                           ->where(function ($c) {
                               $c->whereJsonContains('countries', ['all'])->orWhereJsonContains('countries', (string) auth()->user()?->country_id);
                           })->where(function ($s) use ($affiliate_website_id) {
                               $s->whereJsonContains('websites', ['all'])->orWhereJsonContains('websites', (string) $affiliate_website_id);
                           })
                           ->where(function ($q) {
                               $q->where('type', 'payid');
                           })
                           ->withAggregate('currency', 'code')
                           ->get();
                    }

                    $data = [];

                    $app_payment_gateways = $user->application->appPaymentGateway()->where('payment_gateway_id', $payment_gateway->id)->get();

                    if ($slug == 'pay-retailers') {
                        $data['banks_codes'] = $banks_codes ?? [];
                        $data['pay_retail_data_list'] = $payRetailDataList ?? [];
                    }

                    if ($slug == 'gate-to-pay') {
                        $data['cards'] = $listOfCards ?? [];
                        $data['order_status_request'] = $order_status_request ?? [];
                    }

                    if ($slug == 'zain-cash-iraq') {
                        $site_details = SiteBankingDetail::query()
                           ->where(function ($c) {
                               $c->whereJsonContains('countries', ['all'])->orWhereJsonContains('countries', (string) auth()->user()?->country_id);
                           })->where(function ($s) use ($affiliate_website_id) {
                               $s->whereJsonContains('websites', ['all'])->orWhereJsonContains('websites', (string) $affiliate_website_id);
                           })
                           ->where('type', 'exchange')
                           ->get();
                    }

                    if ($slug == 'cliq') {
                        $banks = SiteBankingDetail::query()
                           ->where(function ($c) {
                               $c->whereJsonContains('countries', ['all'])->orWhereJsonContains('countries', (string) auth()->user()?->country_id);
                           })->where(function ($s) use ($affiliate_website_id) {
                               $s->whereJsonContains('websites', ['all'])->orWhereJsonContains('websites', (string) $affiliate_website_id);
                           })
                           ->where('type', 'cliq')
                           ->withAggregate('currency', 'code')
                           ->get();
                    }

                    if ($slug == 'cliq-g2p') {
                        $app_payment_gateways = $user->application->appPaymentGateway()->where('payment_gateway_id', $payment_gateway->id)->first();
                        $paymentConfig = PaymentGatewayConfig::getPaymentGatewayConfig($slug, affiliateName: $user->application->getLeadSource());
                        $alias = $paymentConfig['ALIAS'] ?? null;
                        $phone_number = $paymentConfig['PHONE_NUMBER'] ?? null;
                        $data['alias'] = $alias;
                        $data['phone_number'] = $phone_number;
                    }
                }

                if ($slug == 'wire-transfer-jo') {
                    $slug = 'wire-transfer';
                }
                if ($slug == 'fawry') {
                    $fawry_payment_methods = PayFawry::PAYMENT_METHODS;
                }

                if (in_array($slug, PaymentGateway::$walletes)) {
                    $slug = 'orange-money';
                }

                if ($slug == 'new-age-crypto') {
                    $paymentConfig = PaymentGatewayConfig::getPaymentGatewayConfig(
                        $slug,
                        affiliateName: $this->user->application->getLeadSource()
                    );

                    $newAgePayment = resolve(NewAgeCryptoPay::class, [
                        'paymentConfig' => $paymentConfig
                    ]);

                    $data['cryptocurrencies'] = $newAgePayment->getAvailableCryptocurrencies();
                }

                if ($slug == 'deus-x-pay') {
                    $paymentConfig = PaymentGatewayConfig::getPaymentGatewayConfig(
                        $slug,
                        affiliateName: $this->user->application->getLeadSource()
                    );

                    $deusXPayPayment = resolve(DeusXPayCrypto::class, [
                        'paymentConfig' => $paymentConfig
                    ]);

                    $data['cryptoCurrencies'] = $deusXPayPayment->getAvailableCryptocurrencies();
                }

                $transaction_policy = AccountForm::getTranslatedContent(AccountForm::getData(new AccountForm(), [
                    'where_in_arr' => ['key' => [
                        'deposit-and-withdrawal-policy',
                    ]],
                    'where_json_contains' => ['countries' => ['all', $user_country_id]],
                ]), session('locale'))->pluck('file', 'name')->first();

                $view_path = 'templates.crm.members.deposit-' . $slug;
                if (!view()->exists($view_path)) {
                    abort(404);
                }

                UserPaymentGatewaySelected::dispatch($user, $payment_gateway);

                $data = array_merge($data, compact(
                    'user',
                    'countries',
                    'payment_gateways',
                    'payment_gateway',
                    'deposit_currencies',
                    'app_payment_gateways',
                    'mt_real_accounts',
                    'transaction_policy',
                    'site_details',
                    'payment_config',
                    'banks',
                    'slug',
                    'fawry_payment_methods'
                ));

                return view($view_path, $data);
            } else {
                return view('templates.crm.members.restricted-agent-page');
            }
        }
    }

    public function withdrawFund(Request $request, $slug = '')
    {
        $user = $this->user;

        abort_unless($user->can('access-withdraw-account'), 403);

        $authorization = $this->checkWithAuthorization($user);
        if ($authorization !== true) {
            return $authorization;
        }

        $currencies = $withdraw_methods = $mt_real_accounts = [];

        $min_withdrawal = $max_withdrawal = 0;
        $disable_submit = false;

        $user_country_id = $user->country_id;
        $where_statement = [
            'where_json_contains' => [
                'countries_withdraw' => ['all', $user_country_id],
            ],
            'with_relations' => ['paymentGatewayExceptions', 'translations'],
        ];

        $is_agent_partner = in_array($user->application->appType->name, AppType::$partnerAppTypes) ? true : false;
        if (!$is_agent_partner) {
            $payment_method_ids = $user->application->withdrawPaymentMethodIds();
            $where_statement['where_in_arr'] = ['id' => $payment_method_ids];
        }

        $payment_gateways = PaymentGateway::getTranslatedContent(PaymentGateway::getData(new PaymentGateway(), $where_statement), session('locale'));
        $currencies = Currency::getTranslatedContent(Currency::get(), session('locale'))->pluck('code', 'id')->toArray();

        // check if has wallet or deposit to mt accounts
        $userWallet = $user->application->appMtWallet || $user->application->mainAppWallet;
        if (empty($userWallet)) {
            $mt_real_accounts = MtAccount::getUserTransactionalAccounts($user);
        }

        if (empty($slug)) {
            return view('templates.crm.members.withdraw-fund', compact(
                'payment_gateways',
                'withdraw_methods',
                'user',
                'currencies',
                'min_withdrawal',
                'max_withdrawal',
                'slug',
                'mt_real_accounts'
            ));
        } else {
            // check if found
            $where_statement['where_arr']['slug'] = $slug;
            $where_statement['with_relations'] = ['translations'];

            $payment_gateway = PaymentGateway::getTranslatedContent(PaymentGateway::getData(new PaymentGateway(), $where_statement), session('locale'))->first();

            abort_if(!$payment_gateway, 403);

            // payment method limits
            $limits_array = [];
            $withdrawLimits = WithdrawalLimitHelper::getUserWithdrawalLimits($payment_gateway->id, $user->id);
            foreach ($withdrawLimits as $limit) {
                $limit_data = $limit->limit_type == 'amount'
                    ? Number::currency($limit->limit_value)
                    : trans_choice('content.count_number', (int) $limit->limit_value, ['number' => $limit->limit_value]);
                $limits_array[] = $limit_data . ' ' . $limit->limit_interval;
            }
            $payment_gateway->withdrawal_limits = implode(', ', $limits_array) ?? null;

            $paymentGatewayException = $payment_gateway->getPaymentGatewayException($user);
            if ($paymentGatewayException) {
                $payment_gateway->withdrawal_fees = $paymentGatewayException['withdrawal_fees'] ?? $payment_gateway->withdrawal_fees;
                $payment_gateway->min_withdrawal = $paymentGatewayException['min_withdrawal'] ?? $payment_gateway->min_withdrawal;
                $payment_gateway->max_withdrawal = $paymentGatewayException['max_withdrawal'] ?? $payment_gateway->max_withdrawal;
            }
            $payment_gateway->withdrawal_fees *= 100;

            // check if has wallet or deposit to mt accounts
            if ($user->cannot('access-app-wallet')) {
                $currencies = Currency::query()->where('code', 'USD')->get();
            } else {
                $wallet_currency_id = $user->application->appWallet()->pluck('currency_id')->first();
                if ($wallet_currency_id) {
                    $currencies = Currency::query()->where('id', $wallet_currency_id)->get();
                }
            }

            abort_if(!$payment_gateway, 404);

            $transaction_policy = AccountForm::getTranslatedContent(AccountForm::getData(new AccountForm(), [
                'where_in_arr' => ['key' => [
                    'deposit-and-withdrawal-policy',
                ]],
                'where_json_contains' => ['countries' => ['all', $user_country_id]],
            ]), session('locale'))->pluck('file', 'name')->first();

            $has_amount_in_currency = in_array($slug, PaymentGateway::$has_amount_in_currency);

            if (in_array($slug, PaymentGateway::$exists_in_app_banks)) {
                $app_payment_banks = $user->application->appPaymentBank()->where('payment_gateway_id', $payment_gateway->id)->get();

                $readonly = '';
                if (count($app_payment_banks) == 0) {
                    $readonly = 'disabled';
                }

                return view('templates.crm.members.withdraw-payment-banks', compact(
                    'readonly',
                    'currencies',
                    'app_payment_banks',
                    'payment_gateway',
                    'transaction_policy',
                    'payment_gateways',
                    'slug',
                    'mt_real_accounts',
                    'has_amount_in_currency',
                ));
            } else {
                $app_payment_gateways = $user->application->appPaymentGateway()->where('payment_gateway_id', $payment_gateway->id)->get();

                $readonly = '';
                if (!in_array($slug, ['cheque', 'link-transfer-kuwait', 'wmd-kuwait']) && count($app_payment_gateways) == 0) {
                    $readonly = 'disabled';
                }

                if ($slug == 'gate-to-pay') {
                    $paymentConfig = PaymentGatewayConfig::getPaymentGatewayConfig($slug, affiliateName: $user->application->getLeadSource());

                    try {
                        $gateToPay = new GateToPay();
                        if (empty($paymentConfig)
                            || !array_key_exists('BASE_URL', $paymentConfig)
                            || !array_key_exists('APP_ID', $paymentConfig)
                        ) {
                            return abort(404);
                        }

                        // withdraw
                        $gateToPay->setAppId($paymentConfig['APP_ID']);
                        $gateToPay->setBaseUrl($paymentConfig['BASE_URL']);
                        $gateToPay->setCustomerId($user->application_id);
                        $gateToPay->setPublicKey($paymentConfig['PUBLIC_KEY']);
                        $cards = $gateToPay->getCardListAPI();

                        $listOfCards = collect();
                        if ($cards) {
                            $listOfCards = collect($cards);
                        }
                    } catch (Throwable $e) {
                    }

                    $cards = $listOfCards ?? [];
                    $readonly = '';
                    if (count($cards) == 0) {
                        $readonly = 'disabled';
                    }

                    if (!$user->can('access-app-wallet')) {
                        $currencies = Currency::query()->where('code', 'USD')->get();
                    } else {
                        $wallet_currency_id = $user->application->appWallet()->pluck('currency_id')->first();
                        if ($wallet_currency_id) {
                            $currencies = Currency::query()->where('id', $wallet_currency_id)->get();
                        }
                    }

                    return view('templates.crm.members.withdraw-gate-to-pay', compact(
                        'readonly',
                        'currencies',
                        'app_payment_gateways',
                        'payment_gateway',
                        'payment_gateways',
                        'transaction_policy',
                        'cards',
                        'slug',
                        'mt_real_accounts',
                        'has_amount_in_currency',
                    ));
                } elseif ($slug == 'm-pesapay') {
                    return view('templates.crm.members.withdraw-mpesa-pay', compact(
                        'readonly',
                        'currencies',
                        'app_payment_gateways',
                        'payment_gateway',
                        'transaction_policy',
                        'payment_gateways',
                        'slug',
                        'mt_real_accounts',
                        'has_amount_in_currency',
                    ));
                }

                if ($slug == 'zain-cash-iraq') {
                    $exchange_rate = null;
                    $ex_rate = ExchangeRateHelper::getExchangeRate([
                        'transfer_amount' => 1,
                        'from_currency' => 'USD',
                        'to_currency' => 'IQD',
                    ]);

                    if ($ex_rate['status'] == 'success') {
                        $exchange_rate = $ex_rate['data']['exchange_rate'];
                        $exchange_rate = trans('content.iqr_exchange_rate', ['exchange_rate' => $exchange_rate]);
                    }

                    $readonly = '';
                    if (count($app_payment_gateways) == 0) {
                        $readonly = 'disabled';
                    }

                    return view('templates.crm.members.withdraw-zain-cash-iraq', compact(
                        'readonly',
                        'transaction_policy',
                        'payment_gateway',
                        'exchange_rate',
                        'user',
                        'app_payment_gateways',
                        'payment_gateways',
                        'slug',
                        'mt_real_accounts',
                        'has_amount_in_currency',
                    ));
                }

                if ($slug == 'exchanger') {
                    $transaction_type_id = TransactionType::query()->where('key', 'exchanger_deposit_to_client')->value('id');
                    $available_exchangers = $user->application->transaction()->where('transaction_type_id', $transaction_type_id)->pluck('app_wallet_id');
                    $applications = AppWallet::query()->whereIn('id', $available_exchangers)->pluck('application_id');
                    $exchangers = Exchanger::query()->whereIntegerInRaw('application_id', $applications)->pluck('alias', 'application_id');

                    return view('templates.crm.members.withdraw-exchanger', compact(
                        'payment_gateway',
                        'exchangers',
                        'mt_real_accounts',
                        'has_amount_in_currency',
                    ));
                }

                if ($slug == 'wmd-kuwait') {
                    return view('templates.crm.members.withdraw-wmd-kuwait', compact(
                        'readonly',
                        'transaction_policy',
                        'payment_gateway',
                        'user',
                        'slug',
                        'currencies',
                        'payment_gateways',
                        'mt_real_accounts',
                        'has_amount_in_currency',
                    ));
                }

                if ($slug == 'link-transfer-kuwait') {
                    return view('templates.crm.members.withdraw-link-transfer-kuwait', compact(
                        'readonly',
                        'transaction_policy',
                        'payment_gateway',
                        'user',
                        'slug',
                        'currencies',
                        'payment_gateways',
                        'mt_real_accounts',
                        'has_amount_in_currency',
                    ));
                }

                return view('templates.crm.members.withdraw-payment-gateways', compact(
                    'readonly',
                    'currencies',
                    'app_payment_gateways',
                    'payment_gateway',
                    'transaction_policy',
                    'payment_gateways',
                    'slug',
                    'mt_real_accounts',
                    'disable_submit',
                    'has_amount_in_currency',
                ));
            }
        }
    }

    public function storeChequeWithdrawal(Request $request)
    {
        $user = $this->user;

        $authorization = $this->checkWithAuthorization($user);

        if ($authorization !== true) {
            return $authorization;
        }

        $rules = [
            'amount' => 'required|numeric',
            'currency' => 'required|numeric|exists:currencies,id,deleted_at,NULL',
            'confirmation' => 'required|accepted',
            'slug' => 'required',
            'deposit_confirmation' => [
                'nullable',
                'boolean',
                Rule::requiredIf(function () use ($user) {
                    return $user->cannot('access-asic-domain');
                }),
            ],
        ];

        if ($request->has('mt_account')) {
            $rules['mt_account'] = ['required'];

            $accounts = MtAccount::getUserTransactionalAccounts($user);

            if ($request->mt_account == 'wallet') {
                unset($rules['mt_account']);

                return;
            }

            $rules['mt_account'] = array_merge($rules['mt_account'], [
                Rule::exists('mt_accounts', 'id')->whereNull('deleted_at'),
                Rule::in(array_keys($accounts))
            ]);
        }

        // ensure the request slug is jordan-portal-chq
        // if not we will redirect to previous url
        if ($request->slug != 'cheque') {
            return redirect()->back()->with(['fail' => trans('content.action_chq_only')]);
        }

        $paymentGateway = PaymentGateway::query()->where('slug', $request->slug)->first();
        if (!$paymentGateway) {
            return redirect()->back()->with(['fail' => trans('content.cant_process_your_transaction')]);
        }

        // set withdrawal min / max conditions
        $minWithdrawalCondition = $paymentGateway->min_withdrawal ? '|min:' . $paymentGateway->min_withdrawal : '|min:1';
        $maxWithdrawalCondition = $paymentGateway->max_withdrawal ? '|max:' . $paymentGateway->max_withdrawal : '';
        $rules['amount'] .= $minWithdrawalCondition . $maxWithdrawalCondition;

        // set input validation
        $validated = $request->validate($rules);

        // validate available currency code
        $currency = Currency::query()->where(['id' => $validated['currency']])->first();

        if ($currency->code != 'USD') {
            return redirect()->back()->with(['fail' => trans('content.cannot_complete_process_invalid_currency')]);
        }

        //then check if the user country is JO
        if ($user->country->country_code !== 'JO') {
            return redirect()->back()->with(['fail' => trans('content.action_jordanian_only')]);
        }

        $req_currency_id = $validated['currency'];
        $req_amount = floatval($validated['amount']);

        $limitCheckResult = $this->checkWithdrawalLimitAndLog(
            $user,
            $paymentGateway->id,
            $req_amount,
            $req_currency_id
        );

        if ($limitCheckResult !== null) {
            return $limitCheckResult;
        }

        $sender_mt_account_id = null;

        // get the account balance
        if (!$user->can('access-app-wallet')) {
            $from_currency_code = Currency::query()
               ->where('id', $req_currency_id)
               ->pluck('code')
               ->first();

            // no app wallet, withdraw from mt wallet or trading account
            $wallet = $user->application->appMtWallet;
            if ($wallet) {
                $sender_mt_account = $user->application->appMtWallet()->with(['mtGroup.currency:id,code'])->first();
            } else {
                $sender_mt_account = MtAccount::query()
                ->where('id', $request->mt_account)
                ->where('application_id', $user->application_id)
                ->with(['mtGroup.currency:id,code'])
                ->first();
            }

            $to_currency_code = $sender_mt_account->mtGroup->currency->code;
            $sender_mt_account_id = $sender_mt_account->id;

            // get the free margin
            $net_amount_ex = ExchangeRateHelper::getExchangeRate([
                'transfer_amount' => MtAccount::getMtAvailableMargin($sender_mt_account_id),
                'from_currency' => $to_currency_code,
                'to_currency' => $from_currency_code,
            ]);

            if ($net_amount_ex['status'] != 'success') {
                $request->session()->flash('fail', trans('content.cant_process_your_transaction'));

                return redirect()->back();
            }

            $account_balance = $net_amount_ex['data']['net_amount'];
        } else {
            $app_wallet = $user->application->mainAppWallet;
            $account_balance = $app_wallet->balance;
        }

        $account_balance = $this->getTotalBalance($this->user->application, $account_balance);

        if ($account_balance < $req_amount) {
            return redirect()->back()->withErrors(['amount' => trans('content.no_enough_amount')]);
        }

        $withdrawal_fees = PaymentGateway::getPaymentWithdrawalFees($paymentGateway->id, $user);
        $total_fees = $req_amount * $withdrawal_fees;

        $ticket_no = null;

        if (!$user->can('access-app-wallet')) {
            $withdraw_balance = ExchangeRateHelper::getExchangeRate([
                'transfer_amount' => $req_amount,
                'from_currency' => $from_currency_code,
                'to_currency' => $to_currency_code,
            ]);

            if ($withdraw_balance['status'] != 'success') {
                $request->session()->flash('fail', trans('content.cant_process_your_transaction'));

                return redirect()->back();
            }

            $rec_amount_net = $withdraw_balance['data']['net_amount'];
            $exchange_rate = $withdraw_balance['data']['exchange_rate'];
            $rec_currency_id = $sender_mt_account->mtGroup->currency_id;

            $rec_amount = $rec_amount_net - ($rec_amount_net * $withdrawal_fees);

            // withdraw from mt account
            $tx_comment = 'To ' . $paymentGateway->name;
            $transfer_amount = TransactionService::mtWithdraw($sender_mt_account_id, $rec_amount_net, $tx_comment);

            if ($transfer_amount && $transfer_amount['status'] != 'success') {
                $request->session()->flash('fail', trans('content.cant_process_your_transaction'));

                return redirect()->back();
            }

            if (array_key_exists('ticket', $transfer_amount)) {
                $ticket_no = $transfer_amount['ticket'];
            }
        } else {
            $rec_amount = $req_amount;
            $rec_currency_id = $app_wallet->currency->id;
            $exchange_rate = 1;

            $rec_amount = $rec_amount - ($rec_amount * $withdrawal_fees);

            // Transfer from Wallet to MT
            TransactionService::walletWithdraw($app_wallet, $req_amount);
        }

        // assign transaction to risk management
        $transaction_type = TransactionType::query()->where('key', 'withdrawal')->first();

        $assignedRole = Role::assigneeBasedWorkflow(
            category: 'transaction',
            type: $transaction_type->name,
            affiliate_website_id: $user->application?->affiliate_website_id,
        );

        // create pending transaction
        $transaction = Transaction::query()->create([
            'application_id' => $user->application_id,
            'account_manager_id' => $user->application?->getAccountManager()?->id,
            'user_id' => $user->id,
            'executed_by' => $user->id,
            'transaction_type_id' => $transaction_type->id,
            'source' => $paymentGateway->id,
            'status' => Transaction::STATUS_PENDING,
            'ip_address' => ip_address(),
            'req_amount' => $validated['amount'],
            'req_currency' => $validated['currency'],
            'rec_amount' => $rec_amount,
            'sender_mt_account_id' => $sender_mt_account_id ?? null,
            'extra_transaction_id' => 'INGOT CHEQUE #' . time(),
            'rec_currency' => $rec_currency_id,
            'exchange_rate' => $exchange_rate,
            'role_id' => $assignedRole->id,
            'fee' => $total_fees,
            'comment' => $ticket_no ? "MetaTrader Ticket No: {$ticket_no}" : null,
        ]);

        dispatch(new HedgingAutomaticWithdrawJob($request->all(), $transaction));

        try {
            MailHelper::sendTransactionNotification($transaction);
        } catch (Exception $e) {
        }

        return redirect(route('success-withdraw', $paymentGateway->slug));
    }

    public function storeGateToPayWithdraw(Request $request)
    {

        $user = $this->user;

        $authorization = $this->checkWithAuthorization($user);

        if ($authorization !== true) {
            return $authorization;
        }

        $slug = 'gate-to-pay';

        $lock = Cache::lock($slug . '-withdrawal-lock-' . $user->id , 15);

        if (!$lock->get()) {
            $request->session()->flash('status', trans('content.transaction_already_in_progress'));

            return redirect()->back();
        }

        $payment_gateway = PaymentGateway::query()->where('slug', $slug)->firstOrFail();
        $withdraw = $payment_gateway->getPaymentGatewayException();
        $min_withdraw_condition = $withdraw['min_withdrawal'] ? 'min:' . $withdraw['min_withdrawal'] : 'min:1';
        $max_withdraw_condition = $withdraw['max_withdrawal'] ? 'max:' . $withdraw['max_withdrawal'] : '';
        $currentYear = date('y');

        $rules = [
            'amount' => ['required', 'numeric'],
            'currency' => 'required|numeric|exists:currencies,id,deleted_at,NULL',
            'confirmation' => 'required|accepted',
            'card_id' => 'required',
            'card_expiry_date' => 'nullable',
            'month' => 'required|max:12|min:1|digits:2',
            'year' => 'required|numeric|min:' . $currentYear . '|max:' . $currentYear + 10 . '|digits:2',
            'deposit_confirmation' => [
                'nullable',
                'boolean',
                Rule::requiredIf(function () use ($user) {
                    return $user->cannot('access-asic-domain');
                }),
            ],
        ];

        if ($request->has('mt_account')) {
            $rules['mt_account'] = ['required'];

            $accounts = MtAccount::getUserTransactionalAccounts($user);

            if ($request->mt_account == 'wallet') {
                unset($rules['mt_account']);
                $lock->release();
                return;
            }

            $rules['mt_account'] = array_merge($rules['mt_account'], [
                Rule::exists('mt_accounts', 'id')->whereNull('deleted_at'),
                Rule::in(array_keys($accounts))
            ]);
        }

        $request->request->add([
            'card_expiry_date' => $request->month . '/' . $request->year,
        ]);

        if (!empty($min_withdraw_condition)) {
            $rules['amount'][] = $min_withdraw_condition;
        }

        if (!empty($max_withdraw_condition)) {
            $rules['amount'][] = $max_withdraw_condition;
        }

        $this->validate(request(), $rules);

        $req_currency_id = $request->get('currency');
        $req_amount = $request->get('amount');

        $limitCheckResult = $this->checkWithdrawalLimitAndLog(
            $user,
            $payment_gateway->id,
            $req_amount,
            $req_currency_id
        );

        if ($limitCheckResult !== null) {
            $lock->release();
            return $limitCheckResult;
        }

        $paymentConfig = PaymentGatewayConfig::getPaymentGatewayConfig($slug, affiliateName: $user->application->getLeadSource());
        $sender_mt_account_id = null;

        if (empty($paymentConfig)
            || !array_key_exists('BASE_URL', $paymentConfig)
            || !array_key_exists('APP_ID', $paymentConfig)
            || !array_key_exists('BASE_CURRENCY', $paymentConfig)
        ) {
            ErrorLog::query()->create([
                'user_id' => auth()->user()?->id,
                'application_id' => auth()->user()?->application_id,
                'table_name' => 'storeGateToPayWithdraw',
                'error' => 'Missing Payment Configs',
                'ip_address' => ip_address(),
                'request' => json_encode($request->request->all()),
            ]);
            $request->session()->flash('fail', trans('content.cant_process_your_transaction'));
            $lock->release();
            return redirect()->back()->withInput();
        }

        $from_currency_code = Currency::query()
           ->where('id', $req_currency_id)
           ->pluck('code')
           ->first();

        // get the account balance
        if (!$user->can('access-app-wallet')) {
            // no app wallet, withdraw from mt wallet or trading account
            $wallet = $user->application->appMtWallet;
            if ($wallet) {
                $sender_mt_account = $user->application->appMtWallet()->with(['mtGroup.currency:id,code'])->first();
            } else {
                $sender_mt_account = MtAccount::query()
                ->where('id', $request->mt_account)
                ->where('application_id', $user->application_id)
                ->with(['mtGroup.currency:id,code'])
                ->first();
            }

            $to_currency_code = $sender_mt_account->mtGroup->currency->code;
            $sender_mt_account_id = $sender_mt_account->id;

            // get the free margin
            $net_amount_ex = ExchangeRateHelper::getExchangeRate([
                'transfer_amount' => MtAccount::getMtAvailableMargin($sender_mt_account_id),
                'from_currency' => $to_currency_code,
                'to_currency' => $from_currency_code,
            ]);

            if ($net_amount_ex['status'] != 'success') {
                ErrorLog::query()->create([
                    'user_id' => auth()->user()?->id,
                    'application_id' => auth()->user()?->application_id,
                    'table_name' => 'storeGateToPayWithdraw',
                    'error' => 'Missing FX Rate: net_amount_ex',
                    'ip_address' => ip_address(),
                    'request' => json_encode($request->request->all()),
                ]);
                $request->session()->flash('fail', trans('content.cant_process_your_transaction'));
                $lock->release();
                return redirect()->back()->withInput();
            }

            $account_balance = $net_amount_ex['data']['net_amount'];
        } else {
            $app_wallet = $user->application->mainAppWallet;
            $account_balance = $app_wallet->balance;
        }

        $account_balance = $this->getTotalBalance($this->user->application, $account_balance);

        if ($account_balance < $req_amount) {
            $lock->release();
            return redirect()->back()->withErrors(['amount' => trans('content.no_enough_amount')]);
        }

        $otpStatus = $this->handleOtpVerification($request, $user->phone, $payment_gateway);

        if ($otpStatus) {
            $lock->release();
            return $otpStatus;
        }

        session()->forget("otp_for_{$slug}_verified");

        $rec_currency_id = Currency::query()
           ->where('code', $paymentConfig['BASE_CURRENCY'])
           ->pluck('id')
           ->first();

        $withdraw_balance = ExchangeRateHelper::getExchangeRate([
            'transfer_amount' => $req_amount,
            'from_currency' => $from_currency_code,
            'to_currency' => $paymentConfig['BASE_CURRENCY'],
        ]);

        if ($withdraw_balance['status'] != 'success') {
            ErrorLog::query()->create([
                'user_id' => auth()->user()?->id,
                'application_id' => auth()->user()?->application_id,
                'table_name' => 'storeGateToPayWithdraw',
                'error' => 'Missing FX Rate: withdraw_balance',
                'ip_address' => ip_address(),
                'request' => json_encode($request->request->all()),
            ]);
            $request->session()->flash('fail', trans('content.cant_process_your_transaction'));
            $lock->release();
            return redirect()->back()->withInput();
        }

        $rec_amount_net = $withdraw_balance['data']['net_amount'];
        $exchange_rate = $withdraw_balance['data']['exchange_rate'];

        // withdraw fees
        $withdrawal_fees = PaymentGateway::getPaymentWithdrawalFees($payment_gateway->id, $user);
        $total_fees = $req_amount * $withdrawal_fees;
        $rec_amount = $rec_amount_net - ($rec_amount_net * $withdrawal_fees);

        $ticket_no = null;

        if (!$user->can('access-app-wallet')) {
            $tx_comment = 'To ' . $payment_gateway->name;
            $transfer_amount = TransactionService::mtWithdraw($sender_mt_account_id, $req_amount, $tx_comment);
            if ($transfer_amount && $transfer_amount['status'] != 'success') {
                ErrorLog::query()->create([
                    'user_id' => auth()->user()?->id,
                    'application_id' => auth()->user()?->application_id,
                    'table_name' => 'storeGateToPayWithdraw',
                    'error' => 'Can not withdraw from Mt Account',
                    'ip_address' => ip_address(),
                    'request' => json_encode($request->request->all()),
                ]);
                $request->session()->flash('fail', trans('content.cant_process_your_transaction'));
                $lock->release();
                return redirect()->back()->withInput();
            }

            if (array_key_exists('ticket', $transfer_amount)) {
                $ticket_no = $transfer_amount['ticket'];
            }
        } else {
            TransactionService::walletWithdraw($app_wallet, $req_amount);
        }

        $transaction_type = TransactionType::query()->where('key', 'withdrawal')->first();

        $assignedRole = Role::assigneeBasedWorkflow(
            category: 'transaction',
            type: $transaction_type->name,
            affiliate_website_id: $user->application?->affiliate_website_id,
        );

        $referenceId = ($user->id . time());

        // create pending transaction
        $transaction = Transaction::query()->create([
            'application_id' => $user->application_id,
            'account_manager_id' => $user->application?->getAccountManager()?->id,
            'user_id' => $user->id,
            'executed_by' => $user->id,
            'transaction_type_id' => $transaction_type->id,
            'source' => $payment_gateway->id,
            'ip_address' => ip_address(),
            'req_amount' => request()->amount,
            'req_currency' => request()->currency,
            'rec_amount' => $rec_amount,
            'rec_currency' => $rec_currency_id,
            'sender_mt_account_id' => $sender_mt_account_id ?? null,
            'exchange_rate' => $exchange_rate,
            'role_id' => $assignedRole->id,
            'status' => Transaction::STATUS_PENDING,
            'extra_details' => [
                'card_id' => request()->card_id,
                'card_expiry_date' => request()->card_expiry_date,
                'hash_reference' => $referenceId,
            ],
            'fee' => $total_fees,
            'comment' => $ticket_no ? "MetaTrader Ticket No: {$ticket_no}" : null,
        ]);

        dispatch(new HedgingAutomaticWithdrawJob($request->all(), $transaction));

        try {
            MailHelper::sendTransactionNotification($transaction);
        } catch (Exception $e) {
        }

        $lock->release();
        return redirect(route('success-withdraw', $payment_gateway->slug));
    }

    public function storeMpesaWithdraw(Request $request)
    {
        $user = $this->user;

        $authorization = $this->checkWithAuthorization($user);

        if ($authorization !== true) {
            return $authorization;
        }

        $slug = 'm-pesapay';

        $payment_gateway = PaymentGateway::query()->where('slug', $slug)->firstOrFail();

        $withdraw = $payment_gateway->getPaymentGatewayException();
        $min_withdraw_condition = $withdraw['min_withdrawal'] ? 'min:' . $withdraw['min_withdrawal'] : 'min:1';
        $max_withdraw_condition = $withdraw['max_withdrawal'] ? 'max:' . $withdraw['max_withdrawal'] : '';

        $rules = [
            'amount' => ['required', 'numeric'],
            'confirmation' => 'required|accepted',
            'app_payment_id' => 'required|exists:app_payment_gateways,id,deleted_at,NULL',
            'currency' => 'required|numeric|exists:currencies,id,deleted_at,NULL',
            'deposit_confirmation' => [
                'nullable',
                'boolean',
                Rule::requiredIf(function () use ($user) {
                    return $user->cannot('access-asic-domain');
                }),
            ],
        ];

        if ($request->has('mt_account')) {
            $rules['mt_account'] = ['required'];

            $accounts = MtAccount::getUserTransactionalAccounts($user);

            if ($request->mt_account == 'wallet') {
                unset($rules['mt_account']);

                return;
            }

            $rules['mt_account'] = array_merge($rules['mt_account'], [
                Rule::exists('mt_accounts', 'id')->whereNull('deleted_at'),
                Rule::in(array_keys($accounts))
            ]);
        }

        if (!empty($min_withdraw_condition)) {
            $rules['amount'][] = $min_withdraw_condition;
        }

        if (!empty($max_withdraw_condition)) {
            $rules['amount'][] = $max_withdraw_condition;
        }

        $this->validate(request(), $rules);

        $paymentConfig = PaymentGatewayConfig::getPaymentGatewayConfig($slug, affiliateName: $user->application->getLeadSource());

        $req_currency_id = $request->get('currency');
        $req_amount = $request->get('amount');

        $limitCheckResult = $this->checkWithdrawalLimitAndLog(
            $user,
            $payment_gateway->id,
            $req_amount,
            $req_currency_id
        );

        if ($limitCheckResult !== null) {
            return $limitCheckResult;
        }

        if (!$paymentConfig
            || !array_key_exists('CLIENT_CODE_B2C', $paymentConfig)
            || !array_key_exists('CLIENT_KEY_B2C', $paymentConfig)
            || !array_key_exists('SECRET_KEY_B2C', $paymentConfig)
            || !array_key_exists('BASE_URL', $paymentConfig)
        ) {
            $request->session()->flash('fail', trans('content.cant_process_your_transaction'));

            return redirect()->back()->withInput();
        }

        $phone_number = AppPaymentGateway::query()->where('id', $request->app_payment_id)->value('account_number') ?? null;

        $from_currency_code = Currency::query() ->where('id', $req_currency_id) ->pluck('code') ->first();

        $app_wallet = $user->application->mainAppWallet;

        if (!$app_wallet) {
            $request->session()->flash('fail', trans('content.cant_process_your_transaction'));

            return redirect()->back()->withInput();
        }

        $account_balance = $app_wallet->balance;

        $account_balance = $this->getTotalBalance($this->user->application, $account_balance);

        if ($account_balance < $req_amount) {
            return redirect()->back()->withInput()->withErrors(['amount' => trans('content.no_enough_amount')]);
        }

        $otpStatus = $this->handleOtpVerification($request, $user->phone, $payment_gateway);
        if ($otpStatus) {
            return $otpStatus;
        }

        session()->forget("otp_for_{$slug}_verified");

        $withdraw_balance = ExchangeRateHelper::getExchangeRate([
            'transfer_amount' => $req_amount,
            'from_currency' => $from_currency_code,
            'to_currency' => 'KES',
        ]);

        if ($withdraw_balance['status'] != 'success') {
            $request->session()->flash('fail', trans('content.cant_process_your_transaction'));

            return redirect()->back()->withInput();
        }

        $rec_amount_net = $withdraw_balance['data']['net_amount'];
        $exchange_rate = $withdraw_balance['data']['exchange_rate'];

        // withdraw fees
        $withdrawal_fees = PaymentGateway::getPaymentWithdrawalFees($payment_gateway->id, $user);
        $total_fees = $req_amount * $withdrawal_fees;
        $rec_amount = $rec_amount_net - ($rec_amount_net * $withdrawal_fees);

        // TO DO: to handle the Transfer from Wallet to MT or MT account

        $transaction_type = TransactionType::query()->where('key', 'withdrawal')->first();

        $rec_currency_id = Currency::query() ->where('code', 'KES') ->pluck('id') ->first();

        // deduct the balance
        $status = TransactionService::walletWithdraw($app_wallet, $req_amount);
        if ($status != 'success') {
            $request->session()->flash('fail', trans('content.cant_process_your_transaction'));

            return redirect()->back()->withInput();
        }

        $assignedRole = Role::assigneeBasedWorkflow(
            category: 'transaction',
            type: $transaction_type->name,
            affiliate_website_id: $user->application?->affiliate_website_id,
        );

        // create pending transaction
        $transaction = Transaction::query()->create([
            'application_id' => $user->application_id,
            'account_manager_id' => $user->application?->getAccountManager()?->id,
            'user_id' => $user->id,
            'executed_by' => $user->id,
            'transaction_type_id' => $transaction_type->id,
            'source' => $payment_gateway->id,
            'app_payment_id' => $request->app_payment_id,
            'ip_address' => ip_address(),
            'req_amount' => request()->amount,
            'req_currency' => request()->currency,
            'rec_amount' => $rec_amount,
            'rec_currency' => $rec_currency_id,
            'exchange_rate' => $exchange_rate,
            'role_id' => $assignedRole->id,
            'status' => Transaction::STATUS_PENDING,
            'fee' => $total_fees,
        ]);

        // check if the user has more than 2 withdraws
        $mtAccounts = $user->application->mtAccount()->whereHas('mtGroup', function ($query) {
            $query->where('account_type', 'real');
        })->pluck('login');

        $profit = MT4Trade::whereIn('login', $mtAccounts)->sum('profit');

        $profit += MT5Deal::whereIn('login', $mtAccounts)->sum('profit');

        $withdrawCount = Transaction::query()->where('application_id', $user->application_id)
           ->where('status', Transaction::STATUS_APPROVED)
           ->where('transaction_type_id', $transaction_type->id)
           ->whereDate('created_at', now()->toDateString())
           ->count();

        if ($withdrawCount <= 2 && $profit <= 1000) {
            $mpesaPay = new MPesaPay($paymentConfig);
            $isAuthenticated = $mpesaPay->authentication('b2c');
            if ($isAuthenticated) {
                $response = $mpesaPay->withdraw($rec_amount_net, $phone_number);
                if ($response
                    && array_key_exists('ResponseCode', $response)
                    && array_key_exists('ConversationID', $response)
                    && $response['ResponseCode'] == 0
                ) {
                    $transaction->extra_transaction_id = $response['ConversationID'];
                    $transaction->save();
                }
            }
        }

        return redirect(route('success-withdraw', $payment_gateway->slug));
    }

    public function storePaymentsWithdraw(Request $request)
    {
        $user = $this->user;
        $payment_gateway = null;

        $authorization = $this->checkWithAuthorization($user);

        if ($authorization !== true) {
            return $authorization;
        }

        // get payment method id
        $account_id = $request->get('account_id');

        if ($account_id) {
            $app_payment_gateway = AppPaymentGateway::query()->where([
                'id' => $account_id,
                'application_id' => $user->application_id,
            ])
            ->with(['paymentGateway'])
            ->first();

            if ($app_payment_gateway && $app_payment_gateway->paymentGateway) {
                $payment_gateway = $app_payment_gateway->paymentGateway;
                $payment_gateway_id = $payment_gateway->id;

                $withdrawal = $payment_gateway->getPaymentGatewayException();
                $min_withdrawal_condition = $withdrawal['min_withdrawal'] ? '|min:' . $withdrawal['min_withdrawal'] : '|min:1';
                $max_withdrawal_condition = $withdrawal['max_withdrawal'] ? '|max:' . $withdrawal['max_withdrawal'] : '';
            }
        }

        $user_payment_account_ids = $user->application->appPaymentGateway()->pluck('id')->toArray();

        $rules = [
            'account_id' => 'required|in:' . implode(',', (array) $user_payment_account_ids),
            'amount' => 'required|numeric',
            'currency' => 'required|numeric|exists:currencies,id,deleted_at,NULL',
            'confirmation' => 'required|accepted',
            'deposit_confirmation' => [
                'nullable',
                'boolean',
                Rule::requiredIf(function () use ($user) {
                    return $user->cannot('access-asic-domain');
                }),
            ],
        ];

        if ($request->has('mt_account')) {
            $rules['mt_account'] = ['required'];

            $accounts = MtAccount::getUserTransactionalAccounts($user);

            if ($request->mt_account == 'wallet') {
                unset($rules['mt_account']);

                return;
            }

            $rules['mt_account'] = array_merge($rules['mt_account'], [
                Rule::exists('mt_accounts', 'id')->whereNull('deleted_at'),
                Rule::in(array_keys($accounts))
            ]);
        }

        if (!empty($min_withdrawal_condition)) {
            $rules['amount'] .= $min_withdrawal_condition;
        }

        if (!empty($max_withdrawal_condition)) {
            $rules['amount'] .= $max_withdrawal_condition;
        }

        $this->validate(request(), $rules);

        if ($payment_gateway) {
            $req_currency_id = $request->get('currency');
            $req_amount = floatval($request->amount);

            $limitCheckResult = $this->checkWithdrawalLimitAndLog(
                $user,
                $payment_gateway_id,
                $req_amount,
                $req_currency_id,
                $account_id
            );

            if ($limitCheckResult !== null) {
                return $limitCheckResult;
            }

            $app_payment_gateway = $user->application->appPaymentGateway->where('id', $account_id)->first();
            // get the account balance
            if (!$user->can('access-app-wallet')) {
                // no app wallet, withdraw from mt wallet or trading account
                $wallet = $user->application->appMtWallet;
                if ($wallet) {
                    $sender_mt_account = $user->application->appMtWallet()->with(['mtGroup.currency:id,code'])->first();
                } else {
                    $sender_mt_account = MtAccount::query()
                    ->where('id', $request->mt_account)
                    ->where('application_id', $user->application_id)
                    ->with(['mtGroup.currency:id,code'])
                    ->first();
                }

                $to_currency_code = $sender_mt_account->mtGroup->currency->code;
                $sender_mt_account_id = $sender_mt_account->id;

                $from_currency_code = Currency::query()->where('id', $req_currency_id)->value('code');

                // get the free margin
                $net_amount_ex = ExchangeRateHelper::getExchangeRate([
                    'transfer_amount' => MtAccount::getMtAvailableMargin($sender_mt_account_id),
                    'from_currency' => $to_currency_code,
                    'to_currency' => $from_currency_code,
                ]);

                if ($net_amount_ex['status'] != 'success') {
                    $request->session()->flash('fail', trans('content.cant_process_your_transaction'));

                    return redirect()->back();
                }
                $account_balance = $net_amount_ex['data']['net_amount'];
            } else {
                $app_wallet = $this->user->application->mainAppWallet;
                $account_balance = $app_wallet->balance;
            }

            $account_balance = $this->getTotalBalance($this->user->application, $account_balance);

            $ticket_no = null;

            if ($account_balance < $req_amount) {
                return redirect()->back()->withErrors(['amount' => trans('content.no_enough_amount')]);
            }

            $otpStatus = $this->handleOtpVerification($request, $user->phone, $payment_gateway);

            if ($otpStatus) {
                return $otpStatus;
            }

            session()->forget("otp_for_{$payment_gateway->slug}_verified");

            $withdrawal_fees = PaymentGateway::getPaymentWithdrawalFees($payment_gateway->id, $user);
            $total_fees = $req_amount * $withdrawal_fees;

            if (!$user->can('access-app-wallet')) {
                $withdraw_balance = ExchangeRateHelper::getExchangeRate([
                    'transfer_amount' => $req_amount,
                    'from_currency' => $from_currency_code,
                    'to_currency' => $to_currency_code,
                ]);

                if ($withdraw_balance['status'] != 'success') {
                    $request->session()->flash('fail', trans('content.cant_process_your_transaction'));

                    return redirect()->back();
                }

                $rec_amount_net = $withdraw_balance['data']['net_amount'];
                $exchange_rate = $withdraw_balance['data']['exchange_rate'];
                $rec_currency_id = $sender_mt_account->mtGroup->currency_id;

                $rec_amount = $rec_amount_net - ($rec_amount_net * $withdrawal_fees);

                // withdraw from mt account
                $tx_comment = 'To ' . $payment_gateway->name;
                $transfer_amount = TransactionService::mtWithdraw($sender_mt_account_id, $rec_amount_net, $tx_comment);

                if ($transfer_amount && $transfer_amount['status'] != 'success') {
                    $message = $transfer_amount['message'] ?? trans('content.cant_process_your_transaction');
                    $request->session()->flash('fail', $message);

                    return redirect()->back();
                }

                if (array_key_exists('ticket', $transfer_amount)) {
                    $ticket_no = $transfer_amount['ticket'];
                }
            } else {
                $rec_amount = $req_amount;
                $rec_currency_id = $app_wallet->currency->id;
                $exchange_rate = 1;

                $rec_amount = $rec_amount - ($rec_amount * $withdrawal_fees);

                // Transfer from Wallet to MT
                TransactionService::walletWithdraw($app_wallet, $req_amount);
            }

            // get role to assign and create a transaction
            $transaction_type = TransactionType::query()->where('key', 'withdrawal')->first();

            $assignedRole = Role::assigneeBasedWorkflow(
                category: 'transaction',
                type: $transaction_type->name,
                affiliate_website_id: $user->application?->affiliate_website_id,
            );

            $transaction = Transaction::query()->create([
                'application_id' => $user->application_id,
                'account_manager_id' => $user->application?->getAccountManager()?->id,
                'user_id' => $user->id,
                'executed_by' => $user->id,
                'transaction_type_id' => $transaction_type->id,
                'app_payment_id' => $app_payment_gateway->id,
                'site_bank_id' => $request->get('site_bank_id') ?? null,
                'source' => $payment_gateway_id,
                'status' => Transaction::STATUS_PENDING,
                'ip_address' => ip_address(),
                'req_amount' => $req_amount,
                'req_currency' => $req_currency_id,
                'rec_amount' => $rec_amount,
                'rec_currency' => $rec_currency_id,
                'exchange_rate' => $exchange_rate,
                'role_id' => $assignedRole->id,
                'sender_mt_account_id' => $sender_mt_account_id ?? null,
                'fee' => $total_fees,
                'comment' => $ticket_no ? "MetaTrader Ticket No: {$ticket_no}" : null,
            ]);

            dispatch(new HedgingAutomaticWithdrawJob($request->all(), $transaction));

            try {
                MailHelper::sendTransactionNotification($transaction);
            } catch (Exception $e) {
            }

            return redirect(route('success-withdraw', $payment_gateway->slug));
        } else {
            abort(404);
        }
    }

    public function storeBankWithdraw(Request $request)
    {
        $user = $this->user;

        $authorization = $this->checkWithAuthorization($user);

        if ($authorization !== true) {
            return $authorization;
        }

        $account_id = $request->get('account_id');
        $slug = $sender_mt_account_id = null;

        if ($account_id) {
            $app_payment_gateway = AppPaymentBank::query()->where([
                'id' => $account_id,
                'application_id' => $user->application_id,
            ])
            ->with(['paymentGateway'])
            ->first();

            if ($app_payment_gateway && $app_payment_gateway->paymentGateway) {
                $payment_gateway = $app_payment_gateway->paymentGateway;
                $payment_gateway_id = $payment_gateway->id;
                $slug = $payment_gateway->slug;

                $withdrawal = $payment_gateway->getPaymentGatewayException();
                $min_withdrawal_condition = $withdrawal['min_withdrawal'] ? '|min:' . $withdrawal['min_withdrawal'] : '|min:1';
                $max_withdrawal_condition = $withdrawal['max_withdrawal'] ? '|max:' . $withdrawal['max_withdrawal'] : '';
            }
        }

        $user_bank_ids = $user->application->appPaymentBank()->pluck('id')->toArray();

        $rules = [
            'account_id' => 'required|in:' . implode(',', (array) $user_bank_ids),
            'amount' => 'required|numeric',
            'currency' => 'required|numeric|exists:currencies,id,deleted_at,NULL',
            'confirmation' => 'required|accepted',
            'deposit_confirmation' => [
                'nullable',
                'boolean',
                Rule::requiredIf(function () use ($user) {
                    return $user->cannot('access-asic-domain');
                }),
            ],
        ];

        if ($request->has('mt_account')) {
            $rules['mt_account'] = ['required'];

            $accounts = MtAccount::getUserTransactionalAccounts($user);

            if ($request->mt_account == 'wallet') {
                unset($rules['mt_account']);

                return;
            }

            $rules['mt_account'] = array_merge($rules['mt_account'], [
                Rule::exists('mt_accounts', 'id')->whereNull('deleted_at'),
                Rule::in(array_keys($accounts))
            ]);
        }

        if (!empty($min_withdrawal_condition)) {
            $rules['amount'] .= $min_withdrawal_condition;
        }

        if (!empty($max_withdrawal_condition)) {
            $rules['amount'] .= $max_withdrawal_condition;
        }

        $this->validate(request(), $rules);

        $req_currency_id = $request->get('currency');
        $req_amount = floatval($request->amount);
        $account_id = $request->get('account_id');

        if (isset($payment_gateway_id)) {
            $limitCheckResult = $this->checkWithdrawalLimitAndLog(
                $user,
                $payment_gateway_id,
                $req_amount,
                $req_currency_id,
                $account_id
            );

            if ($limitCheckResult !== null) {
                return $limitCheckResult;
            }
        }

        $app_payment_bank = $user->application->appPaymentBank->where('id', $account_id)->first();

        // get the account balance
        if (!$user->can('access-app-wallet')) {
            // no app wallet, withdraw from mt wallet or trading account
            $wallet = $user->application->appMtWallet;
            if ($wallet) {
                $sender_mt_account = $user->application->appMtWallet()->with(['mtGroup.currency:id,code'])->first();
            } else {
                $sender_mt_account = MtAccount::query()
                ->where('id', $request->mt_account)
                ->where('application_id', $user->application_id)
                ->with(['mtGroup.currency:id,code'])
                ->first();
            }

            $to_currency_code = $sender_mt_account->mtGroup->currency->code;
            $sender_mt_account_id = $sender_mt_account->id;

            $from_currency_code = Currency::query()->where('id', $req_currency_id)->value('code');

            // get the free margin
            $net_amount_ex = ExchangeRateHelper::getExchangeRate([
                'transfer_amount' => MtAccount::getMtAvailableMargin($sender_mt_account_id),
                'from_currency' => $to_currency_code,
                'to_currency' => $from_currency_code,
            ]);

            if ($net_amount_ex['status'] != 'success') {
                $request->session()->flash('fail', trans('content.cant_process_your_transaction'));

                return redirect()->back();
            }

            $account_balance = $net_amount_ex['data']['net_amount'];
        } else {
            $app_wallet = $this->user->application->mainAppWallet;
            $account_balance = $app_wallet->balance;
        }

        $account_balance = $this->getTotalBalance($this->user->application, $account_balance);
        if ($account_balance < $req_amount) {
            return redirect()->back()->withErrors(['amount' => trans('content.no_enough_amount')])->withInput();
        }

        $otpStatus = $this->handleOtpVerification($request, $user->phone, $payment_gateway);
        if ($otpStatus) {
            return $otpStatus;
        }

        session()->forget("otp_for_{$slug}_verified");

        $withdrawal_fees = PaymentGateway::getPaymentWithdrawalFees($payment_gateway->id, $user);
        $total_fees = $req_amount * $withdrawal_fees;

        $ticket_no = null;

        if (!$user->can('access-app-wallet')) {
            $withdraw_balance = ExchangeRateHelper::getExchangeRate([
                'transfer_amount' => $req_amount,
                'from_currency' => $from_currency_code,
                'to_currency' => $to_currency_code,
            ]);

            if ($withdraw_balance['status'] != 'success') {
                $request->session()->flash('fail', trans('content.cant_process_your_transaction'));

                return redirect()->back();
            }

            $rec_amount_net = $withdraw_balance['data']['net_amount'];
            $rec_currency_id = $sender_mt_account->mtGroup->currency_id;
            $exchange_rate = $withdraw_balance['data']['exchange_rate'];

            $rec_amount = $rec_amount_net - ($rec_amount_net * $withdrawal_fees);

            // withdraw from mt account
            $tx_comment = 'To ' . $payment_gateway->name;
            $transfer_amount = TransactionService::mtWithdraw($sender_mt_account_id, $rec_amount_net, $tx_comment);

            if ($transfer_amount && $transfer_amount['status'] != 'success') {
                $request->session()->flash('fail', trans('content.cant_process_your_transaction'));

                return redirect()->back();
            }

            if (array_key_exists('ticket', $transfer_amount)) {
                $ticket_no = $transfer_amount['ticket'];
            }
        } else {
            $rec_amount = $req_amount;
            $rec_currency_id = $app_wallet->currency->id;
            $exchange_rate = 1;

            $rec_amount = $rec_amount - ($rec_amount * $withdrawal_fees);

            // Transfer from Wallet to MT
            TransactionService::walletWithdraw($app_wallet, $req_amount);
        }

        // get role to assign and create a transaction
        $transaction_type = TransactionType::query()->where('key', 'withdrawal')->first();

        $assignedRole = Role::assigneeBasedWorkflow(
            category: 'transaction',
            type: $transaction_type->name,
            affiliate_website_id: $user->application?->affiliate_website_id,
        );

        $transactionData = [
            'application_id' => $user->application_id,
            'account_manager_id' => $user->application?->getAccountManager()?->id,
            'user_id' => $user->id,
            'executed_by' => $user->id,
            'transaction_type_id' => $transaction_type->id,
            'app_payment_id' => $app_payment_bank->id,
            'site_bank_id' => $request->get('site_bank_id') ?? null,
            'source' => $payment_gateway_id,
            'status' => Transaction::STATUS_PENDING,
            'ip_address' => ip_address(),
            'req_amount' => $req_amount,
            'req_currency' => $req_currency_id,
            'rec_amount' => $rec_amount,
            'rec_currency' => $rec_currency_id,
            'exchange_rate' => $exchange_rate,
            'role_id' => $assignedRole->id,
            'sender_mt_account_id' => $sender_mt_account_id ?? null,
            'fee' => $total_fees,
            'comment' => $ticket_no ? "MetaTrader Ticket No: {$ticket_no}" : null,
        ];

        if ($slug == 'help2pay') {
            $transactionData['extra_transaction_id'] = 'INGOT-HELP2PAY-PAYOUT-' . time();
        }

        $transaction = Transaction::query()->create($transactionData);

        dispatch(new HedgingAutomaticWithdrawJob($request->all(), $transaction));

        try {
            MailHelper::sendTransactionNotification($transaction);
        } catch (Exception $e) {
        }

        return redirect(route('success-withdraw', $payment_gateway->slug));
    }

    public function storeWmdKuwaitWithdraw(Request $request)
    {
        $user = $this->user;

        $authorization = $this->checkWithAuthorization($user);
        $payment_gateway = PaymentGateway::query()->where('slug', 'wmd-kuwait')->first();

        if (!$payment_gateway) {
            $request->session()->flash('fail', trans('content.cant_process_your_transaction'));

            return redirect()->back();
        }

        if ($authorization !== true) {
            return $authorization;
        }

        $sender_mt_account_id = null;
        $type = $request->get('type');

        $rules = [
            'type' => ['required', Rule::in(['wmd', 'full_name'])],
            'amount' => 'required|numeric',
            'wmd_number' => ['nullable','string', Rule::requiredIf(function () use ($type) {
                return $type == 'wmd';
            })],
            'recipient_full_name' => ['nullable','string', Rule::requiredIf(function () use ($type) {
                return $type == 'full_name';
            })],
            'currency' => 'required|numeric|exists:currencies,id,deleted_at,NULL',
            'confirmation' => 'required|accepted',
            'deposit_confirmation' => [
                'nullable',
                'boolean',
                Rule::requiredIf(function () use ($user) {
                    return $user->cannot('access-asic-domain');
                }),
            ],
        ];

        if ($request->has('mt_account')) {
            $rules['mt_account'] = ['required'];

            $accounts = MtAccount::getUserTransactionalAccounts($user);

            if ($request->mt_account == 'wallet') {
                unset($rules['mt_account']);

                return;
            }

            $rules['mt_account'] = array_merge($rules['mt_account'], [
                Rule::exists('mt_accounts', 'id')->whereNull('deleted_at'),
                Rule::in(array_keys($accounts))
            ]);
        }

        $withdrawal = $payment_gateway->getPaymentGatewayException($user);
        $min_withdrawal_condition = $withdrawal['min_withdrawal'] ? '|min:' . $withdrawal['min_withdrawal'] : '|min:1';
        $max_withdrawal_condition = $withdrawal['max_withdrawal'] ? '|max:' . $withdrawal['max_withdrawal'] : '';

        if (!empty($min_withdrawal_condition)) {
            $rules['amount'] .= $min_withdrawal_condition;
        }

        if (!empty($max_withdrawal_condition)) {
            $rules['amount'] .= $max_withdrawal_condition;
        }

        $this->validate(request(), $rules);

        $req_currency_id = $request->get('currency');
        $req_amount = floatval($request->amount);

        $limitCheckResult = $this->checkWithdrawalLimitAndLog(
            $user,
            $payment_gateway->id,
            $req_amount,
            $req_currency_id
        );

        if ($limitCheckResult !== null) {
            return $limitCheckResult;
        }

        // get the account balance
        if (!$user->can('access-app-wallet')) {
            // no app wallet, withdraw from mt wallet or trading account
            $wallet = $user->application->appMtWallet;
            if ($wallet) {
                $sender_mt_account = $user->application->appMtWallet()->with(['mtGroup.currency:id,code'])->first();
            } else {
                $sender_mt_account = MtAccount::query()
                ->where('id', $request->mt_account)
                ->where('application_id', $user->application_id)
                ->with(['mtGroup.currency:id,code'])
                ->first();
            }

            $to_currency_code = $sender_mt_account->mtGroup->currency->code;
            $sender_mt_account_id = $sender_mt_account->id;

            $from_currency_code = Currency::query()->where('id', $req_currency_id)->value('code');

            // get the free margin
            $net_amount_ex = ExchangeRateHelper::getExchangeRate([
                'transfer_amount' => MtAccount::getMtAvailableMargin($sender_mt_account_id),
                'from_currency' => $to_currency_code,
                'to_currency' => $from_currency_code,
            ]);

            if ($net_amount_ex['status'] != 'success') {
                $request->session()->flash('fail', trans('content.cant_process_your_transaction'));

                return redirect()->back();
            }

            $account_balance = $net_amount_ex['data']['net_amount'];
        } else {
            $app_wallet = $this->user->application->mainAppWallet;
            $account_balance = $app_wallet->balance;
        }

        $account_balance = $this->getTotalBalance($this->user->application, $account_balance);
        if ($account_balance < $req_amount) {
            return redirect()->back()->withErrors(['amount' => trans('content.no_enough_amount')])->withInput();
        }

        $withdrawal_fees = PaymentGateway::getPaymentWithdrawalFees($payment_gateway->id, $user);
        $total_fees = $req_amount * $withdrawal_fees;

        $ticket_no = null;

        if (!$user->can('access-app-wallet')) {
            $withdraw_balance = ExchangeRateHelper::getExchangeRate([
                'transfer_amount' => $req_amount,
                'from_currency' => $from_currency_code,
                'to_currency' => $to_currency_code,
            ]);

            if ($withdraw_balance['status'] != 'success') {
                $request->session()->flash('fail', trans('content.cant_process_your_transaction'));

                return redirect()->back();
            }

            $rec_amount_net = $withdraw_balance['data']['net_amount'];
            $rec_currency_id = $sender_mt_account->mtGroup->currency_id;
            $exchange_rate = $withdraw_balance['data']['exchange_rate'];

            $rec_amount = $rec_amount_net - ($rec_amount_net * $withdrawal_fees);

            // withdraw from mt account
            $tx_comment = 'To ' . $payment_gateway->name;
            $transfer_amount = TransactionService::mtWithdraw($sender_mt_account_id, $rec_amount_net, $tx_comment);

            if ($transfer_amount && $transfer_amount['status'] != 'success') {
                $request->session()->flash('fail', trans('content.cant_process_your_transaction'));

                return redirect()->back();
            }

            if (array_key_exists('ticket', $transfer_amount)) {
                $ticket_no = $transfer_amount['ticket'];
            }
        } else {
            $rec_amount = $req_amount;
            $rec_currency_id = $app_wallet->currency->id;
            $exchange_rate = 1;

            $rec_amount = $rec_amount - ($rec_amount * $withdrawal_fees);

            // Transfer from Wallet to MT
            TransactionService::walletWithdraw($app_wallet, $req_amount);
        }

        // get role to assign and create a transaction
        $transaction_type = TransactionType::query()->where('key', 'withdrawal')->first();

        $assignedRole = Role::assigneeBasedWorkflow(
            category: 'transaction',
            type: $transaction_type->name,
            affiliate_website_id: $user->application?->affiliate_website_id,
        );

        $transactionData = [
            'application_id' => $user->application_id,
            'account_manager_id' => $user->application?->getAccountManager()?->id,
            'user_id' => $user->id,
            'executed_by' => $user->id,
            'transaction_type_id' => $transaction_type->id,
            'site_bank_id' => $request->get('site_bank_id') ?? null,
            'source' => $payment_gateway->id,
            'status' => Transaction::STATUS_PENDING,
            'ip_address' => ip_address(),
            'req_amount' => $req_amount,
            'req_currency' => $req_currency_id,
            'rec_amount' => $rec_amount,
            'rec_currency' => $rec_currency_id,
            'exchange_rate' => $exchange_rate,
            'role_id' => $assignedRole->id,
            'sender_mt_account_id' => $sender_mt_account_id ?? null,
            'fee' => $total_fees,
            'extra_details' => [
                'wmd_number' => request()->wmd_number,
                'recipient_full_name' => request()->recipient_full_name,
            ],
            'comment' => $ticket_no ? "MetaTrader Ticket No: {$ticket_no}" : null,
        ];

        $transaction = Transaction::query()->create($transactionData);

        dispatch(new HedgingAutomaticWithdrawJob($request->all(), $transaction));

        try {
            MailHelper::sendTransactionNotification($transaction);
        } catch (Exception $e) {
        }

        return redirect(route('success-withdraw', $payment_gateway->slug));
    }

    public function storeLinkTransferKuwaitWithdraw(Request $request)
    {
        $user = $this->user;

        $authorization = $this->checkWithAuthorization($user);
        $payment_gateway = PaymentGateway::query()->where('slug', 'link-transfer-kuwait')->first();

        if (!$payment_gateway) {
            $request->session()->flash('fail', trans('content.cant_process_your_transaction'));

            return redirect()->back();
        }

        if ($authorization !== true) {
            return $authorization;
        }

        $sender_mt_account_id = null;

        $rules = [
            'amount' => 'required|numeric',
            'personal_payment_link' => ['required' , 'string' , 'url'],
            'currency' => 'required|numeric|exists:currencies,id,deleted_at,NULL',
            'confirmation' => 'required|accepted',
            'deposit_confirmation' => [
                'nullable',
                'boolean',
                Rule::requiredIf(function () use ($user) {
                    return $user->cannot('access-asic-domain');
                }),
            ],
        ];

        if ($request->has('mt_account')) {
            $rules['mt_account'] = ['required'];

            $accounts = MtAccount::getUserTransactionalAccounts($user);

            if ($request->mt_account == 'wallet') {
                unset($rules['mt_account']);

                return;
            }

            $rules['mt_account'] = array_merge($rules['mt_account'], [
                Rule::exists('mt_accounts', 'id')->whereNull('deleted_at'),
                Rule::in(array_keys($accounts))
            ]);
        }

        $withdrawal = $payment_gateway->getPaymentGatewayException($user);
        $min_withdrawal_condition = $withdrawal['min_withdrawal'] ? '|min:' . $withdrawal['min_withdrawal'] : '|min:1';
        $max_withdrawal_condition = $withdrawal['max_withdrawal'] ? '|max:' . $withdrawal['max_withdrawal'] : '';

        if (!empty($min_withdrawal_condition)) {
            $rules['amount'] .= $min_withdrawal_condition;
        }

        if (!empty($max_withdrawal_condition)) {
            $rules['amount'] .= $max_withdrawal_condition;
        }

        $this->validate(request(), $rules);

        $req_currency_id = $request->get('currency');
        $req_amount = floatval($request->amount);

        $limitCheckResult = $this->checkWithdrawalLimitAndLog(
            $user,
            $payment_gateway->id,
            $req_amount,
            $req_currency_id
        );

        if ($limitCheckResult !== null) {
            return $limitCheckResult;
        }

        // get the account balance
        if (!$user->can('access-app-wallet')) {
            // no app wallet, withdraw from mt wallet or trading account
            $wallet = $user->application->appMtWallet;
            if ($wallet) {
                $sender_mt_account = $user->application->appMtWallet()->with(['mtGroup.currency:id,code'])->first();
            } else {
                $sender_mt_account = MtAccount::query()
                    ->where('id', $request->mt_account)
                    ->where('application_id', $user->application_id)
                    ->with(['mtGroup.currency:id,code'])
                    ->first();
            }

            $to_currency_code = $sender_mt_account->mtGroup->currency->code;
            $sender_mt_account_id = $sender_mt_account->id;

            $from_currency_code = Currency::query()->where('id', $req_currency_id)->value('code');

            // get the free margin
            $net_amount_ex = ExchangeRateHelper::getExchangeRate([
                'transfer_amount' => MtAccount::getMtAvailableMargin($sender_mt_account_id),
                'from_currency' => $to_currency_code,
                'to_currency' => $from_currency_code,
            ]);

            if ($net_amount_ex['status'] != 'success') {
                $request->session()->flash('fail', trans('content.cant_process_your_transaction'));

                return redirect()->back();
            }

            $account_balance = $net_amount_ex['data']['net_amount'];
        } else {
            $app_wallet = $this->user->application->mainAppWallet;
            $account_balance = $app_wallet->balance;
        }

        $account_balance = $this->getTotalBalance($this->user->application, $account_balance);
        if ($account_balance < $req_amount) {
            return redirect()->back()->withErrors(['amount' => trans('content.no_enough_amount')])->withInput();
        }

        $withdrawal_fees = PaymentGateway::getPaymentWithdrawalFees($payment_gateway->id, $user);
        $total_fees = $req_amount * $withdrawal_fees;

        $ticket_no = null;

        if (!$user->can('access-app-wallet')) {
            $withdraw_balance = ExchangeRateHelper::getExchangeRate([
                'transfer_amount' => $req_amount,
                'from_currency' => $from_currency_code,
                'to_currency' => $to_currency_code,
            ]);

            if ($withdraw_balance['status'] != 'success') {
                $request->session()->flash('fail', trans('content.cant_process_your_transaction'));

                return redirect()->back();
            }

            $rec_amount_net = $withdraw_balance['data']['net_amount'];
            $rec_currency_id = $sender_mt_account->mtGroup->currency_id;
            $exchange_rate = $withdraw_balance['data']['exchange_rate'];

            $rec_amount = $rec_amount_net - ($rec_amount_net * $withdrawal_fees);

            // withdraw from mt account
            $tx_comment = 'To ' . $payment_gateway->name;
            $transfer_amount = TransactionService::mtWithdraw($sender_mt_account_id, $rec_amount_net, $tx_comment);

            if ($transfer_amount && $transfer_amount['status'] != 'success') {
                $request->session()->flash('fail', trans('content.cant_process_your_transaction'));

                return redirect()->back();
            }

            if (array_key_exists('ticket', $transfer_amount)) {
                $ticket_no = $transfer_amount['ticket'];
            }
        } else {
            $rec_amount = $req_amount;
            $rec_currency_id = $app_wallet->currency->id;
            $exchange_rate = 1;

            $rec_amount = $rec_amount - ($rec_amount * $withdrawal_fees);

            // Transfer from Wallet to MT
            TransactionService::walletWithdraw($app_wallet, $req_amount);
        }

        // get role to assign and create a transaction
        $transaction_type = TransactionType::query()->where('key', 'withdrawal')->first();

        $assignedRole = Role::assigneeBasedWorkflow(
            category: 'transaction',
            type: $transaction_type->name,
            affiliate_website_id: $user->application?->affiliate_website_id,
        );

        $transactionData = [
            'application_id' => $user->application_id,
            'account_manager_id' => $user->application?->getAccountManager()?->id,
            'user_id' => $user->id,
            'executed_by' => $user->id,
            'transaction_type_id' => $transaction_type->id,
            'site_bank_id' => $request->get('site_bank_id') ?? null,
            'source' => $payment_gateway->id,
            'status' => Transaction::STATUS_PENDING,
            'ip_address' => ip_address(),
            'req_amount' => $req_amount,
            'req_currency' => $req_currency_id,
            'rec_amount' => $rec_amount,
            'rec_currency' => $rec_currency_id,
            'exchange_rate' => $exchange_rate,
            'role_id' => $assignedRole->id,
            'sender_mt_account_id' => $sender_mt_account_id ?? null,
            'fee' => $total_fees,
            'extra_details' => [
                'personal_payment_link' => request()->personal_payment_link,
            ],
            'comment' => $ticket_no ? "MetaTrader Ticket No: {$ticket_no}" : null,
        ];

        $transaction = Transaction::query()->create($transactionData);

        dispatch(new HedgingAutomaticWithdrawJob($request->all(), $transaction));

        try {
            MailHelper::sendTransactionNotification($transaction);
        } catch (Exception $e) {
        }

        return redirect(route('success-withdraw', $payment_gateway->slug));
    }

    public function storeZainCashIraqWithdraw(Request $request)
    {
        $user = $this->user;
        $slug = 'zain-cash-iraq';

        $payment_gateway = PaymentGateway::query()->where('slug', $slug)->firstOrFail();
        $payment_gateway_id = $payment_gateway->id;

        $authorization = $this->checkWithAuthorization($user);

        if ($authorization !== true) {
            return $authorization;
        }

        $withdraw = $payment_gateway->getPaymentGatewayException();

        $min_withdraw_condition = $withdraw['min_withdrawal'] ? 'min:' . $withdraw['min_withdrawal'] : 'min:1';
        $max_withdraw_condition = $withdraw['max_withdrawal'] ? 'max:' . $withdraw['max_withdrawal'] : '';

        $rules = [
            'phone_number' => [
                'required',
                'exists:app_payment_gateways,id,deleted_at,NULL'
            ],
            'amount' => ['required', 'numeric', 'gt:0'],
            'otp' => [
                'nullable',
                'numeric',
                Rule::requiredIf(function () {
                    return session()->has('show_zain_otp');
                }),
            ],
            'confirmation' => 'required|accepted',
            'deposit_confirmation' => [
                'nullable',
                'boolean',
                Rule::requiredIf(function () use ($user) {
                    return $user->cannot('access-asic-domain');
                }),
            ],
        ];

        if ($request->has('mt_account')) {
            $rules['mt_account'] = ['required'];

            $accounts = MtAccount::getUserTransactionalAccounts($user);

            if ($request->mt_account == 'wallet') {
                unset($rules['mt_account']);

                return;
            }

            $rules['mt_account'] = array_merge($rules['mt_account'], [
                Rule::exists('mt_accounts', 'id')->whereNull('deleted_at'),
                Rule::in(array_keys($accounts))
            ]);
        }

        if (!empty($min_withdraw_condition)) {
            $rules['amount'][] = $min_withdraw_condition;
        }

        if (!empty($max_withdraw_condition)) {
            $rules['amount'][] = $max_withdraw_condition;
        }

        $this->validate(request(), $rules);

        $app_payment_gateway = AppPaymentGateway::query()->where('id', $request->phone_number)->first();

        $status = $this->handleOtpVerification($request, $app_payment_gateway->account_number, $payment_gateway);

        if ($status) {
            return $status;
        }

        // handling funds and withdraw
        $req_currency = Currency::query()->where('code', 'USD')->first();
        $req_currency_id = $req_currency->id;
        $req_amount = $request->get('amount');

        $limitCheckResult = $this->checkWithdrawalLimitAndLog(
            $user,
            $payment_gateway->id,
            $req_amount,
            $req_currency_id
        );

        if ($limitCheckResult !== null) {
            return $limitCheckResult;
        }

        // get the account balance
        if (!$user->can('access-app-wallet')) {
            $from_currency_code = Currency::query()->where('id', $req_currency_id)->value('code');

            // no app wallet, withdraw from mt wallet or trading account
            $wallet = $user->application->appMtWallet;
            if ($wallet) {
                $sender_mt_account = $user->application->appMtWallet()->with(['mtGroup.currency:id,code'])->first();
            } else {
                $sender_mt_account = MtAccount::query()
                ->where('id', $request->mt_account)
                ->where('application_id', $user->application_id)
                ->with(['mtGroup.currency:id,code'])
                ->first();
            }

            $to_currency_code = $sender_mt_account->mtGroup->currency->code;
            $sender_mt_account_id = $sender_mt_account->id;

            // get the free margin
            $net_amount_ex = ExchangeRateHelper::getExchangeRate([
                'transfer_amount' => MtAccount::getMtAvailableMargin($sender_mt_account_id),
                'from_currency' => $to_currency_code,
                'to_currency' => $from_currency_code,
            ]);

            if ($net_amount_ex['status'] != 'success') {
                $request->session()->flash('fail', trans('content.cant_process_your_transaction'));

                return redirect()->back();
            }

            $account_balance = $net_amount_ex['data']['net_amount'];
        } else {
            $app_wallet = $this->user->application->mainAppWallet;
            $account_balance = $app_wallet->balance;
        }

        $account_balance = $this->getTotalBalance($this->user->application, $account_balance);

        if ($account_balance < $req_amount) {
            return redirect()->back()->withErrors(['amount' => trans('content.no_enough_amount')])->withInput();
        }

        $withdrawal_fees = PaymentGateway::getPaymentWithdrawalFees($payment_gateway->id, $user);
        $total_fees = $req_amount * $withdrawal_fees;
        $ticket_no = null;

        if (!$user->can('access-app-wallet')) {
            $withdraw_balance = ExchangeRateHelper::getExchangeRate([
                'transfer_amount' => $req_amount,
                'from_currency' => $from_currency_code,
                'to_currency' => $to_currency_code,
            ]);

            if ($withdraw_balance['status'] != 'success') {
                $request->session()->flash('fail', trans('content.cant_process_your_transaction'));

                return redirect()->back();
            }

            $rec_amount_net = $withdraw_balance['data']['net_amount'];

            $rec_amount = $rec_amount_net - ($rec_amount_net * $withdrawal_fees);

            // withdraw from mt account
            $tx_comment = 'To ' . $payment_gateway->name;

            $transfer_amount = TransactionService::mtWithdraw($sender_mt_account_id, $rec_amount_net, $tx_comment);

            if ($transfer_amount && $transfer_amount['status'] != 'success') {
                $request->session()->flash('fail', trans('content.cant_process_your_transaction'));

                return redirect()->back();
            }

            if (array_key_exists('ticket', $transfer_amount)) {
                $ticket_no = $transfer_amount['ticket'];
            }
        } else {
            $rec_amount = $req_amount;

            $rec_amount = $rec_amount - ($rec_amount * $withdrawal_fees);

            // Transfer from Wallet to MT
            TransactionService::walletWithdraw($app_wallet, $req_amount);
        }

        // get role to assign and create a transaction
        $transaction_type = TransactionType::query()->where('key', 'withdrawal')->first();

        $assignedRole = Role::assigneeBasedWorkflow(
            category: 'transaction',
            type: $transaction_type->name,
            affiliate_website_id: $user->application?->affiliate_website_id,
        );

        $transaction = Transaction::query()->create([
            'application_id' => $user->application_id,
            'account_manager_id' => $user->application?->getAccountManager()?->id,
            'user_id' => $user->id,
            'transaction_type_id' => $transaction_type->id,
            'site_bank_id' => $request->get('site_bank_id') ?? null,
            'source' => $payment_gateway_id,
            'app_payment_id' => $app_payment_gateway->id,
            'status' => Transaction::STATUS_PENDING,
            'ip_address' => ip_address(),
            'req_amount' => $req_amount,
            'req_currency' => $req_currency_id,
            'role_id' => $assignedRole->id,
            'sender_mt_account_id' => $sender_mt_account_id ?? null,
            'fee' => $total_fees,
            'comment' => $ticket_no ? "MetaTrader Ticket No: {$ticket_no}" : null,
        ]);

        dispatch(new HedgingAutomaticWithdrawJob($request->all(), $transaction));

        try {
            MailHelper::sendTransactionNotification($transaction);
        } catch (Exception $e) {
        }

        return redirect(route('success-withdraw', $payment_gateway->slug));
    }

    public function transferFund()
    {
        $user = $this->user;

        if ($user->can('auth-fund-transfer', [null])) {
            $wallets = $user->application->mainAppWallet;
            $wallet_item = $wallet_logins = [];

            if ($wallets) {
                $wallet_item['wallet'] = [
                    'login' => trans('content.my_wallet'),
                    'balance' => number_format($wallets->balance, 4, '.', ''),
                ];
            }

            $mt_wallet_item = [];

            $restricted_groups = MtAgentRestriction::getAgentExceptedGroupIds($user->application?->appRelation?->parentApplication?->id) ?? [];

            $restricted_mam_transfer = MtAgentRestriction::isAuthorized('fund_transfer_from_and_to_mam', $user)['authorized'];

            // get all user trading accounts
            $all_accounts = MtAccount::query()->activeAccount()
                ->where('application_id', $user->application_id)
                ->whereHas('mtGroup', function ($g) use ($restricted_mam_transfer) {
                    $g->isRealAccount();
                    $g->when(!$restricted_mam_transfer, function ($t) {
                        $t->whereNotIn('account_type', MtGroup::MAM_ACCOUNT_TYPES);
                    });
                })
                ->when($restricted_groups, function ($q) use ($restricted_groups) {
                    $q->whereIn('mt_group_id', $restricted_groups);
                })
                ->with([
                    'mtGroup.tradingPlatform:id,name',
                ])
                ->get()
                ->map(function ($f) use (&$wallet_logins) {
                    # store wallet logins (mt account of type wallet)
                    if ($f->mtGroup->account_type == 'wallet') {
                        $wallet_logins[] = $f->login;
                    }

                    return $f;
                });

            // array platform and account
            $account_data = $all_accounts->mapToGroups(function ($item) {
                return [$item->mtGroup->tradingPlatform->name => $item];
            });

            // get data and extra step filter
            $mt_data = MTRealAccount::getAccountsDetails($account_data);

            $mt_accounts_arr = [];

            foreach ($all_accounts as $account) {
                $account_id = $account->id;
                $login = $account->login;

                if (!array_key_exists($account_id, $mt_data)) {
                    continue;
                }

                $mt_accounts_arr[$account_id] = $mt_data[$account_id];

                if ($wallet_logins && in_array($login, $wallet_logins) && array_key_exists('login', $mt_data[$account_id])) {
                    $mt_accounts_arr[$account_id]['login'] = $wallets ? $login : trans('content.my_wallet');
                    # to sort array of logins (set e wallet at the top of array)
                    $mt_wallet_item[$account_id] = $mt_accounts_arr[$account_id];
                } else {
                    $mt_accounts_arr[$account_id]['account_name'] = $account->label ?? $account->mtGroup->display_name;
                }
            }

            $mt_accounts_arr = $wallet_item + $mt_wallet_item + $mt_accounts_arr;

            return view('templates.crm.members.transfer-fund', compact('wallets', 'mt_accounts_arr', 'user'));
        } else {
            return view('templates.crm.members.restricted-agent-page');
        }
    }

    public function storeTransferFund(Request $request)
    {
        $user = $this->user;

        $ticket_no = null;

        // get requested data
        $transfer_from = $request->get('transfer_from');
        $transfer_to = $request->get('transfer_to');
        $transferAmount = floatval($request->get('transfer_amount'));

        $assignedRoleName = $user->role->name;

        $rules = [
            'transfer_from' => 'required',
            'transfer_to' => 'required',
            'transfer_amount' => 'required|numeric|min:1',
            'user_app_id' => 'nullable',
        ];

        $mt_transfer = $account_details = null;
        if ($transfer_from == 'wallet') {
            if (!in_array($transfer_to, ['client_wallet', 'agent_wallet'])) {
                $transfer_to_mt_accounts = MtAccount::getInternalTransferMtRecipients($transfer_from);
                $rules['transfer_to'] .= '|numeric|in:' . implode(',', array_keys($transfer_to_mt_accounts));
                $mt_transfer = $transfer_to;

                $mt_transfer_account = MtAccount::query()->where('id', $mt_transfer)->with(['mtGroup.tradingPlatform', 'metaTraderRealAccount', 'metaTraderDemoAccount'])->first();
                if ($mt_transfer_account) {
                    $account_details = $mt_transfer_account->isReal() ? $mt_transfer_account->metaTraderRealAccount : $mt_transfer_account->metaTraderDemoAccount;
                }
            }
        } elseif ($transfer_from == 'commission_wallet') {
            $availableBalance = $user->application->cellxpertApplication->wallet_balance;
            $assignedRoleName = Role::$partnership;
            $rules['transfer_amount'] = 'required|numeric|min:50|max:' . $availableBalance;
        } else {
            // from is an MT account
            $transfer_from_mt_accounts = MtAccount::query()->where([
                'application_id' => $user->application_id,
                'hidden' => 0,
            ])->whereHas('mtGroup', function ($g) {
                $g->isRealAccount();
            })->pluck('id')->toArray();

            // transfer from mt account
            $rules['transfer_from'] .= '|numeric|in:' . implode(',', (array) $transfer_from_mt_accounts);
            $mt_transfer = $transfer_from;
        }

        if ($transfer_to == 'client_wallet'
            && $user->can('access-app-wallet')
            && !$user->can('access-africa-regulation')
            && $user->application->appType->name == 'agent'
        ) {
            $receiver_app_ids = Application::getAllActiveApplications()->where('application_id', '!=', $user->application_id)->pluck('application_id')->toArray();
            $rules['user_app_id'] .= '|required|integer|in:' . implode(',', (array) $receiver_app_ids);
        }

        $fromMtAccount = MtAccount::query()
        ->where('id', $transfer_from)
        ->with([
            'mtGroup.tradingPlatform',
        ])->first();

        if ($transfer_from != 'wallet') {
            $account_details = MTRealAccount::getAccountInformation($fromMtAccount);
            if ($account_details) {
                $max_amount = 0;

                if (($account_details['free_margin'] - $account_details['credit']) > $account_details['balance']) {
                    $max_amount = $account_details['balance'];
                } else {
                    $max_amount = $account_details['free_margin'] - $account_details['credit'];
                }

                if ($max_amount == 0) {
                    return redirect()->back()->withInput()->withErrors([
                        'transfer_amount' => trans('validation.custom.insufficient_balance')
                    ]);
                }

                $rules['transfer_amount'] .= '|max:' . $max_amount;
            }
        }

        $this->validate(request(), $rules);

        $assignedRoleId = Role::query()->where('name', $assignedRoleName)->value('id');

        $toMtAccount = MtAccount::query()->where('id', $transfer_to)->first();

        usleep((mt_rand(0, 2000000) / 1000000) * 1000000);

        $user = User::query()
           ->where('id', $user->id)
           ->with([
               'application.appType',
               'application.appRelation.parentApplication.appType:id,name',
               'application.mainAppWallet.currency:id,code',
           ])
           ->first();

        // preparing data
        $senderWalletCurrency = $senderWalletCurrencyId = null;
        $senderWalletDetails = $user->application->mainAppWallet;
        if ($senderWalletDetails) {
            $senderWalletBalance = $senderWalletDetails->balance;
            $senderWalletCurrency = $senderWalletDetails->currency->code;
            $senderWalletCurrencyId = $senderWalletDetails->currency->id;
        }

        if ($user->can('auth-fund-transfer', [$fromMtAccount?->mt_group_id]) && $user->can('auth-fund-transfer', [$toMtAccount?->mt_group_id])) {
            // transfer from main wallet to user mt accounts
            // the only wat to transfer from wallet into the user own mt accounts
            if ($transfer_from == 'wallet') {
                // 1. wallet to mt account >> withdraw_from_wallet
                // 2. client wallet to agent wallet >> withdraw_to_wallet, deposit_from_wallet
                // 3. agent wallet to client wallet >> withdraw_to_wallet, deposit_from_wallet

                // check wallet balance
                if ($senderWalletBalance < $transferAmount) {
                    return redirect()->back()->withErrors(['transfer_amount' => trans('content.no_enough_amount')]);
                }

                // withdraw from sender wallet
                $status = TransactionService::walletWithdraw($senderWalletDetails, $transferAmount);

                if ($status && $status == 'success') {
                    // transfer to another wallet account
                    if (in_array($transfer_to, ['client_wallet', 'agent_wallet'])) {
                        // transfer to client
                        if ($transfer_to == 'client_wallet') {
                            // transfer to selected account
                            $user_app_id = $request->user_app_id;
                        } elseif ($transfer_to == 'agent_wallet' && $user->application?->appRelation?->parentApplication?->appType?->name == 'agent') {
                            // transfer to my agent wallet
                            $user_app_id = $user->application->appRelation->parent_app_id;
                        }

                        // get 2 users wallet currencies
                        // get my wallet currency
                        $receiverUser = User::query()
                           ->where('application_id', $user_app_id)
                           ->with([
                               'application.appType',
                               'application.mainAppWallet',
                           ])
                           ->first();

                        if ($receiverUser->can('access-app-wallet')) {
                            $recWalletDetails = AppWallet::query()->where('application_id', $user_app_id)->with(['currency'])->first();
                            $receiverWalletCurrency = $recWalletDetails->currency->code;
                            $recWalletCurrencyId = $recWalletDetails->currency_id;
                        } else {
                            $recWalletDetails = MtAccount::getUserMtWalletAccount($receiverUser)->first();
                            $receiverWalletCurrency = $recWalletDetails->mtGroup->currency->code;
                            $recWalletCurrencyId = $recWalletDetails->mtGroup->currency->id;
                        }

                        $exchange_details = ExchangeRateHelper::getExchangeRate([
                            'transfer_amount' => $transferAmount,
                            'from_currency' => $senderWalletCurrency,
                            'to_currency' => $receiverWalletCurrency,
                        ]);

                        if ($exchange_details['status'] == 'success') {
                            $net_amount = $exchange_details['data']['net_amount'];
                            $exchangeRate = $exchange_details['data']['exchange_rate'];

                            // Transfer from Wallet to MT transaction
                            $transactionType = TransactionType::query()->where('key', 'withdraw_to_wallet')->first();

                            // if from agent to his clients create pending transaction
                            $txStatus = '1';
                            if ($transfer_to == 'client_wallet') {
                                $txStatus = '0';

                                $assignedRole = Role::assigneeBasedWorkflow(
                                    category: 'transaction',
                                    type: $transactionType->name,
                                    affiliate_website_id: $user->application?->affiliate_website_id,
                                );
                                $assignedRoleId = $assignedRole->id;
                            }

                            $withdraw_tx = Transaction::query()->create([
                                'user_id' => $user->id,
                                'application_id' => $user->application_id,
                                'transaction_type_id' => $transactionType->id,
                                'app_wallet_id' => $receiverUser->can('access-app-wallet') ? $recWalletDetails->id : null,
                                'rec_mt_account_id' => $receiverUser->can('access-app-wallet') ? null : $recWalletDetails->id,
                                'req_amount' => $transferAmount,
                                'req_currency' => $senderWalletCurrencyId,
                                'rec_amount' => $transferAmount,
                                'rec_currency' => $senderWalletCurrencyId,
                                'exchange_rate' => $exchangeRate,
                                'role_id' => $assignedRoleId,
                                'status' => $txStatus,
                                'account_manager_id' => $user->application?->getAccountManager()?->id,
                                'executed_by' => $txStatus == '1' ? $user->id : null,
                                'ip_address' => ip_address(),
                                'fee' => 0,
                            ]);

                            if ($withdraw_tx->wasRecentlyCreated) {
                                if ($txStatus == '1') {
                                    // if the transaction is created and the status is 1
                                    // deposit to receiver wallet
                                    if ($receiverUser->can('access-app-wallet')) {
                                        $status = TransactionService::walletDeposit($recWalletDetails, $net_amount);
                                    } else {
                                        // add a transaction to the receiver mt account
                                        $mt_deduction = TransactionService::mtDeposit($recWalletDetails->id, $net_amount);
                                        if ($mt_deduction && array_key_exists('status', $mt_deduction)) {
                                            $status = $mt_deduction['status'];

                                            if ($status == 'success' && array_key_exists('ticket', $mt_deduction)) {
                                                $ticket_no = $mt_deduction['ticket'];
                                            }
                                        }
                                    }

                                    if ($status == 'success') {
                                        // create a new transaction for receiver
                                        $transactionTypeId = TransactionType::query()->where('key', 'deposit_from_wallet')->value('id');

                                        Transaction::query()->create([
                                            'user_id' => $receiverUser->id,
                                            'application_id' => $receiverUser->application_id,
                                            'transaction_type_id' => $transactionTypeId,
                                            'app_wallet_id' => $receiverUser->can('access-app-wallet') ? $senderWalletDetails->id : null,
                                            'req_amount' => $transferAmount,
                                            'req_currency' => $senderWalletCurrencyId,
                                            'rec_amount' => $net_amount,
                                            'rec_currency' => $recWalletCurrencyId,
                                            'exchange_rate' => $exchangeRate,
                                            'role_id' => $assignedRoleId,
                                            'status' => $txStatus,
                                            'account_manager_id' => $user->application?->getAccountManager()?->id,
                                            'executed_by' => $txStatus == '1' ? $user->id : null,
                                            'ip_address' => ip_address(),
                                            'fee' => 0,
                                            'comment' => $ticket_no ? "MetaTrader Ticket No: {$ticket_no}" : null,
                                        ]);

                                        $request->session()->flash('success', trans('content.successfully_transferred'));

                                        // notify the user
                                        try {
                                            dispatch(new SendWalletTransferWithdrawEmailJob($user, $withdraw_tx));
                                        } catch (Exception $e) {
                                        }
                                    } else {
                                        // refund to the sender
                                        TransactionService::walletDeposit($recWalletDetails, $net_amount);
                                        $request->session()->flash('fail', trans('content.cant_transfer_now'));
                                    }
                                } else {
                                    $request->session()->flash('info', trans('content.request_was_sent_for_review'));
                                }
                            }
                        } else {
                            // refund to the sender
                            TransactionService::walletDeposit($senderWalletDetails, $transferAmount);
                            $request->session()->flash('fail', trans('content.cant_transfer_now'));
                        }
                    } else {
                        // transfer to another mt account
                        // get MT account details
                        $mt_account_details = MtAccount::query()->where('id', $transfer_to)
                           ->with([
                               'mtGroup.currency:id,code',
                           ])
                           ->first();
                        $account_currency_code = $mt_account_details->mtGroup->currency->code;
                        $account_currency_id = $mt_account_details->mtGroup->currency_id;
                        $account_login = $mt_account_details->login;

                        // get exchange rate
                        $exchange_details = ExchangeRateHelper::getExchangeRate([
                            'transfer_amount' => $transferAmount,
                            'from_currency' => $senderWalletCurrency,
                            'to_currency' => $account_currency_code,
                        ]);

                        if ($exchange_details['status'] == 'success') {
                            $net_amount = $exchange_details['data']['net_amount'];

                            // transfer amount
                            $transfer = TransactionService::mtDeposit($transfer_to, $net_amount);

                            if ($transfer && $transfer['status'] == 'success') {
                                $ticket_no = null;
                                if (array_key_exists('ticket', $transfer)) {
                                    $ticket_no = $transfer['ticket'];
                                }

                                $transaction_type = TransactionType::query()->where('key', 'withdraw_from_wallet')->first();

                                $withdrawTransaction = Transaction::query()->create([
                                    'application_id' => $senderWalletDetails->application_id,
                                    'user_id' => $user->id,
                                    'account_manager_id' => $user->application?->getAccountManager()?->id,
                                    'transaction_type_id' => $transaction_type->id,
                                    'rec_mt_account_id' => $mt_account_details->id,
                                    'status' => Transaction::STATUS_APPROVED,
                                    'exchange_rate' => $exchange_details['data']['exchange_rate'] ?? null,
                                    'req_amount' => $transferAmount,
                                    'req_currency' => $senderWalletCurrencyId,
                                    'rec_amount' => $net_amount,
                                    'rec_currency' => $account_currency_id,
                                    'role_id' => $assignedRoleId,
                                    'executed_by' => $user->id,
                                    'ip_address' => ip_address(),
                                    'comment' => $ticket_no ? "MetaTrader Ticket No: {$ticket_no}" : null,
                                    'fee' => 0,
                                ]);

                                try {
                                    dispatch(new SendMtAccountDepositEmailJob($user, $net_amount, $account_currency_code, $account_login));

                                    // send a notification email
                                    MailHelper::sendTransferNotification(
                                        $withdrawTransaction,
                                        $account_login,
                                        $net_amount,
                                        $account_currency_code,
                                        $user,
                                    );
                                } catch (Exception $e) {
                                }

                                $request->session()->flash('success', trans('content.internal_transfer_successfully'));
                            } else {
                                // refund the amount if there is any error
                                TransactionService::walletDeposit($senderWalletDetails, $transferAmount);
                                $request->session()->flash('fail', $transfer['message']);
                            }
                        } else {
                            // refund the amount if there is any error
                            TransactionService::walletDeposit($senderWalletDetails, $transferAmount);
                            $request->session()->flash('fail', trans('content.cant_transfer_now'));
                        }
                    }

                    return redirect()->back();
                } else {
                    return redirect()->back()->withErrors(['transfer_amount' => trans('content.cant_transfer_now')]);
                }
            } elseif ($transfer_from == 'commission_wallet') {
                $mt_wallet = $app_wallet = null;

                $app_wallet = $user->application->mainAppWallet;
                if (!$app_wallet) {
                    $mt_wallet = $user->application->appMtWallet;
                }

                $transactionTypeId = TransactionType::query()->where('key', 'cellxpert_deposit')->value('id');
                if (!$transactionTypeId) {
                    $request->session()->flash('fail', trans('content.cant_transfer_now'));

                    return redirect()->back();
                }

                $withdraw = TransactionService::commissionWalletWithdraw($user->application->cellxpertApplication, $transferAmount);
                if ($withdraw != 'success') {
                    $request->session()->flash('fail', trans('content.cant_transfer_now'));

                    return redirect()->back();
                }

                Transaction::query()->create([
                    'application_id' => $user->application_id,
                    'account_manager_id' => $user->application?->getAccountManager()?->id,
                    'user_id' => $user->id,
                    'transaction_type_id' => $transactionTypeId,
                    'rec_mt_account_id' => $mt_wallet->id ?? null,
                    'status' => Transaction::STATUS_PENDING,
                    'req_amount' => $transferAmount,
                    'req_currency' => Currency::query()->where('code', 'USD')->value('id'),
                    'role_id' => $assignedRoleId,
                    'exchange_rate' => 1,
                    'executed_by' => $user->id,
                    'ip_address' => ip_address(),
                    'comment' => "Affiliate ID: {$user->application->cellxpertApplication->affiliate_id}",
                ]);

                $request->session()->flash('info', trans('content.request_was_sent_for_review'));

                return redirect()->back();
            } else {
                // transfer from my account to wallet or their clients
                // from account details

                $fromMtAccount->loadMissing([
                    'mtGroup.currency:id,code'
                ]);

                $from_currency_code = $fromMtAccount->mtGroup->currency->code;
                $from_currency_id = $fromMtAccount->mtGroup->currency_id;
                $from_login = $fromMtAccount->login;

                if ($transfer_to == 'wallet') {
                    $to_currency_code = $senderWalletCurrency;
                    $sender_mt_account_id = $transfer_from;
                    $rec_mt_account_id = null;
                    $app_wallet_id = $senderWalletDetails->id;
                    $to_currency_id = $senderWalletCurrencyId;
                } else {
                    // to account details
                    // from agent, to mt account
                    $toMtAccount->loadMissing(['mtGroup.currency']);
                    $to_currency_code = $toMtAccount->mtGroup->currency->code;
                    $to_currency_id = $toMtAccount->mtGroup->currency_id;
                    $to_login = $toMtAccount->login;
                    $sender_mt_account_id = $transfer_from;
                    $rec_mt_account_id = $toMtAccount->id;
                    $app_wallet_id = null;
                }

                // get exchange rate
                $exchange_details = ExchangeRateHelper::getExchangeRate([
                    'transfer_amount' => $transferAmount,
                    'from_currency' => $from_currency_code,
                    'to_currency' => $to_currency_code,
                ]);

                if ($exchange_details['status'] == 'success') {
                    $net_deposit_amount = $exchange_details['data']['net_amount'];
                    $exchangeRate = $exchange_details['data']['exchange_rate'];

                    // instant transfer funds
                    if ($transfer_to == 'wallet') {
                        $transaction_type = TransactionType::query()->where('key', 'withdrawal')->value('name');
                    } else {
                        $transaction_type = 'To ' . $to_login;
                    }

                    $withdraw = TransactionService::mtWithdraw($transfer_from, $transferAmount, $transaction_type);
                    $deposit_no = $withdraw_no = null;

                    if ($withdraw && $withdraw['status'] == 'success') {
                        $ticket_no = null;
                        if (array_key_exists('ticket', $withdraw)) {
                            $ticket_no = $withdraw['ticket'];
                            $withdraw_no = $withdraw['ticket'];
                        }

                        if ($transfer_to == 'wallet') {
                            // fund wallet
                            AppWallet::query()->where('application_id', $user->application_id)->update([
                                'balance' => $senderWalletBalance + $net_deposit_amount,
                            ]);
                        } else {
                            // deposit to another account
                            $transaction_type = 'From ' . $from_login;
                            $deposit = TransactionService::mtDeposit($transfer_to, $net_deposit_amount, $transaction_type);

                            if ($deposit && $deposit['status'] != 'success') {
                                # refund
                                TransactionService::mtDeposit($transfer_from, $transferAmount, 'Refund');
                                $request->session()->flash('fail', trans('content.cant_transfer_now'));

                                return redirect()->back();
                            }

                            if (array_key_exists('ticket', $deposit)) {
                                $ticket_no = $deposit['ticket'];
                                $deposit_no = $deposit['ticket'];
                            }
                        }

                        if ($app_wallet_id) {
                            // Transfer from MT to Wallet
                            $transaction_type = TransactionType::query()->where('key', 'deposit_to_wallet')->first();
                            $transaction = Transaction::query()->create([
                                'application_id' => $senderWalletDetails->application_id,
                                'user_id' => $user->id,
                                'account_manager_id' => $user->application?->getAccountManager()?->id,
                                'transaction_type_id' => $transaction_type->id,
                                'sender_mt_account_id' => $sender_mt_account_id ?? null,
                                'rec_mt_account_id' => $rec_mt_account_id,
                                'status' => Transaction::STATUS_APPROVED,
                                'exchange_rate' => $exchange_details['data']['exchange_rate'] ?? null,
                                'req_amount' => $transferAmount,
                                'req_currency' => $from_currency_id,
                                'rec_amount' => $net_deposit_amount,
                                'rec_currency' => $senderWalletDetails->currency->id,
                                'role_id' => $assignedRoleId,
                                'executed_by' => $user->id,
                                'ip_address' => ip_address(),
                                'comment' => $ticket_no ? "MetaTrader Ticket No: {$ticket_no}" : null,
                                'fee' => 0,
                            ]);

                            $transaction->loadMissing([
                                'appPayment',
                            ]);

                            if ($transaction->status == '1' && $transaction->application->isEligibleForManaf()) {
                                $transactions_number = [
                                    'deposit' => $deposit_no ?? null,
                                    'withdraw' => $withdraw_no ?? null,
                                ];

                                $transactionObj = new stdClass();
                                $transactionObj->transaction = $transaction;
                                $transactionObj->transactions_number = $transactions_number;

                                match ($transaction_type->key) {
                                    'deposit_to_wallet', 'withdraw_from_wallet' => $this->integrationWithManaf(class: AccountsTransfer::class, object: $transactionObj, method: 'transferByTradeNumbers'),
                                    default => null
                                };
                            }
                        } else {
                            if ($fromMtAccount->mtGroup->account_type == 'wallet') {
                                $tx_key = 'withdraw_from_wallet';
                            } else {
                                $tx_key = ($toMtAccount->mtGroup?->account_type == 'wallet' || $transfer_to == 'wallet') ? 'deposit_to_wallet' : 'internal_transfer';
                            }

                            if ($tx_key != 'internal_transfer') {
                                $transaction_type = TransactionType::query()->where('key', $tx_key)->first();
                                $transaction = Transaction::query()->create([
                                    'application_id' => $fromMtAccount->application_id,
                                    'account_manager_id' => $user->application?->getAccountManager()?->id,
                                    'user_id' => $user->id,
                                    'transaction_type_id' => $transaction_type->id,
                                    'sender_mt_account_id' => $sender_mt_account_id ?? null,
                                    'rec_mt_account_id' => $rec_mt_account_id,
                                    'status' => Transaction::STATUS_APPROVED,
                                    'exchange_rate' => $exchange_details['data']['exchange_rate'] ?? null,
                                    'req_amount' => $transferAmount,
                                    'req_currency' => $from_currency_id,
                                    'rec_amount' => $net_deposit_amount,
                                    'rec_currency' => $to_currency_id,
                                    'role_id' => $assignedRoleId,
                                    'executed_by' => $user->id,
                                    'ip_address' => ip_address(),
                                    'comment' => $ticket_no ? "MetaTrader Ticket No: {$ticket_no}" : null,
                                    'fee' => 0,
                                ]);

                                $transaction->loadMissing([
                                    'appPayment',
                                ]);

                                if ($transaction->status == Transaction::STATUS_APPROVED && $transaction->application->isEligibleForManaf()) {
                                    $transactions_number = [
                                        'deposit' => $deposit_no ?? null,
                                        'withdraw' => $withdraw_no ?? null,
                                    ];

                                    $transactionObj = new stdClass();
                                    $transactionObj->transaction = $transaction;
                                    $transactionObj->transactions_number = $transactions_number;

                                    match ($transaction_type->key) {
                                        'deposit_to_wallet', 'withdraw_from_wallet' => $this->integrationWithManaf(class: AccountsTransfer::class, object: $transactionObj, method: 'transferByTradeNumbers'),
                                        default => null
                                    };
                                }
                            }
                        }

                        $request->session()->flash('success', trans('content.successfully_transferred'));

                        try {
                            // send email
                            $withdrawal_percentage = isset($account_details->equity) && $account_details->equity ? round(($net_deposit_amount / $account_details->equity) * 100, 2) : 0;

                            dispatch(new SendMtAccountWithdrawEmailJob($user, $net_deposit_amount, $from_currency_code, $from_login, $transfer_to));

                            // send a notification email
                            MailHelper::sendTransferNotification(
                                $transaction,
                                $from_login,
                                $net_deposit_amount,
                                $from_currency_code,
                                $user,
                                $withdrawal_percentage,
                            );
                        } catch (Exception $e) {
                        }
                    } else {
                        // refund if failed withdraw
                        $request->session()->flash('fail', $withdraw['message']);
                    }
                } else {
                    $request->session()->flash('fail', trans('content.cant_transfer_now'));
                }

                return redirect()->back();
            }
        } else {
            return view('templates.crm.members.restricted-agent-page');
        }
    }

    public function getTransferCurrency(Request $request)
    {
        $transfer_currency = null;

        $transfer_from = $request->get('transfer_from');
        if ($transfer_from == 'wallet') {
            $wallet_details = $this->getWalletDetails();
            if ($wallet_details && array_key_exists('currency', $wallet_details)) {
                $transfer_currency = $wallet_details['currency'];
            }
        } else {
            $account_currency = MtAccount::query()->where('id', $transfer_from)->value('mt_group_id');
            $account_currency = MtGroup::query()->where('id', $account_currency)->value('currency_id');
            $transfer_currency = Currency::query()->where('id', $account_currency)->value('code');
        }

        return response(['transfer_currency' => $transfer_currency]);
    }

    public function getTransferMtRecipients(Request $request)
    {
        $transfer_from = $request->get('transfer_from');

        if ($this->user->can('has-cellxpert-app') && $transfer_from == 'commission_wallet') {
            return response([
                'recipients' => [
                    'wallet' => trans('content.my_wallet')
                ],
            ]);
        }

        $recipients = MtAccount::getInternalTransferMtRecipients($transfer_from);

        // if wallet value is in recipients, remove other keys and values
        if (in_array('Wallet', $recipients, true)) {
            // if wallet value is in recipients retrieve its key and value only
            $wallet_key = array_search('e_wallet', $recipients, true);
            $recipients = [
                $wallet_key => $recipients[$wallet_key],
            ];
        }

        foreach ($recipients as $key => $value) {
            $mt_account = MtAccount::query()->where('id', $key)->with(['mtGroup'])->first();

            if ($mt_account) {
                $recipients[$key] = [
                    'login' => $value,
                    'account_name' => $mt_account->label ?? $mt_account->mtGroup?->display_name,
                    'type' => $mt_account->mtGroup?->account_type,
                ];
            }
        }

        return response([
            'recipients' => $recipients,
        ]);
    }

    public function getTransferUserRecipients(Request $request)
    {
        $transfer_to = $request->get('transfer_to');

        $recipients = MtAccount::getInternalTransferUserRecipients($transfer_to);

        $external = $transfer_to == 'client_wallet' || MtAccount::query()->where('id', $transfer_to)->where('application_id', '!=', auth()->user()?->application_id)->exists();

        return response([
            'recipients' => $recipients,
            'external' => $external,
        ]);
    }

    public function accountTransactions(Request $request, $application_id, $export = false)
    {
        abort_if(!Application::isMyApplication($application_id), 403);

        $summary = $mt_account_curr = $transaction_types = $mt_creation_list = [];
        $total_withdrawals = $total_deposits = 0;
        $total_out = $total_in = $pending_withdrawals = $total_commissions = 0;
        $transactions_summary = $transfer_summary = $commissions_summary = new Collection();
        $expected_balance = $comments = $total_affected_txs = null;
        $has_origin_amount = $has_wallet_balance_after_transaction = false;

        $application = Application::query()->with([
            'mainAppWallet.currency:id,code',
            'mtAccount.mtGroup.currency:id,code',
            'appType:id,name',
            'mainUser.role:id,name',
            'transaction'
        ])
        ->withCount([
            'orders' => function ($query) {
                $query->whereHas('orderType', function ($type) {
                    $type->where('key', 'change_wallet_currency');
                })->where('status', '1');
            },
        ])
        ->findOrFail($application_id);

        $user = $application->mainUser;
        $app_wallet = $application->mainAppWallet;

        $is_agent_partner = in_array($application->appType->name, AppType::$partnerAppTypes) ? true : false;

        $transaction_types = TransactionType::getTransactionTypes();

        if ($is_agent_partner) {
            $transaction_types['commission'] = trans('content.commission_transaction');
        }

        $statuses = Transaction::$statuses;

        foreach ($application->mtAccount as $a) {
            $mt_account_curr[$a->login] = $a->mtGroup?->currency?->code;
        }

        $wallet_transactions = $application
            ->transaction()
            ->whereHas('transactionType', function ($type) {
                if (auth()->user()->cannot('show-held-amount')) {
                    $type->whereNotIn('key', ['held', 'unheld']);
                }
            });

        if ($request->has('ignore_internals')) {
            $wallet_transactions->whereHas('transactionType', function ($type) {
                $type->whereNotIn('key', ['internal_transfer']);
            });
        }

        if ($request->has('transaction_type')) {
            $wallet_transactions->whereIn('transaction_type_id', (array) $request->get('transaction_type'));
        }

        if ($request->has('reference_id')) {
            $wallet_transactions->where('id', $request->get('reference_id'));
        }

        if ($request->has('payment_gateway_ids')) {
            $wallet_transactions->whereIn('source', (array) $request->get('payment_gateway_ids'));
        }

        if ($request->has('ignore_rejected')) {
            $wallet_transactions->where('status', '!=', '-1');
        }

        $wallet_transactions->with([
            'trashedSenderMtAccount.mtGroup',
            'trashedRecMtAccount.mtGroup',
            'paymentGateway',
            'appPaymentBank',
            'appPaymentGateway',
            'appWallet',
            'originalTransaction.currency',
            'transactionType',
            'walletCurrencyAfterTransaction',
            'appPayment',
            'executedBy',
            'oldestTransactionLog.executedBy'
        ])
           ->withAggregate('RecCurrency', 'code')
           ->withAggregate('ReqCurrency', 'code')
           ->get();

        if ($request->has('transaction_from')) {
            $wallet_transactions->where('created_at', '>=', $request->get('transaction_from'));
        }

        if ($request->has('transaction_to')) {
            $wallet_transactions->where('created_at', '<=', $request->get('transaction_to'));
        }

        $wallet_transactions = $wallet_transactions->get();

        // get commission transactions for partners
        if ($is_agent_partner) {
            // commission transactions from commission system
            $commissions_summary = $application->commissionTransactions()->where('paid', CommissionTransaction::COMMISSION_PAID);
            if ($request->has('transaction_from')) {
                $commissions_summary->where('paid_at', '>=', $request->get('transaction_from'));
            }
            if ($request->has('transaction_to')) {
                $commissions_summary->where('paid_at', '<=', $request->get('transaction_to'));
            }
            $commissions_summary = $commissions_summary->with(['mtAccount:id,login'])->get();
        }

        $negative_tx_types = TransactionType::query()->where('direction', 'out')->where('key', '!=', 'commission')->pluck('id')->toArray();

        $positive_tx_types = TransactionType::query()->where('direction', 'in')->where('key', '!=', 'commission')->pluck('id')->toArray();

        try {
            // get metatrader transactions
            if ($request->has('mt_transactions')) {
                $transfer_summary = Transaction::getMtTransfers($application_id) ?? [];
            }

            $transactions_summary = $transfer_summary->concat($wallet_transactions)->concat($commissions_summary);

            $transaction_type_ids = TransactionType::query()
               ->whereIn('key', [
                   'deposit',
                   'withdrawal',
                   'deposit_correction',
                   'withdrawal_correction',
               ])
               ->pluck('id', 'key')
               ->toArray();

            $counter = 0;

            foreach ($transactions_summary as $transaction) {
                $account_number = $payment_gateway = $transaction_currency = $amount = $account_number_url = null;
                $wallet_transaction = $exchanger_transaction = false;

                $summary[$counter]['count'] = ++$counter;

                if ($transaction instanceof Transaction) {
                    $summary[$counter]['transaction_id'] = $transaction->id;
                    $summary[$counter]['executed_by'] = $transaction->executedBy->full_name ?? '-';
                    $summary[$counter]['created_by'] = $transaction->oldestTransactionLog->executedBy->full_name ?? '-';
                    $summary[$counter]['executed_at'] = $transaction->executed_at;
                    $summary[$counter]['transaction'] = $transaction->transactionType->name;

                    if (in_array($transaction->transactionType->name, Transaction::$internal_wallet_transactions)) {
                        $wallet_transaction = true;
                    }

                    if (in_array($transaction->transactionType->name, Transaction::$exchanger_transactions)) {
                        $exchanger_transaction = true;
                    }

                    if ($wallet_transaction) {
                        $payment_gateway = trans('content.wallet');
                    } else {
                        $payment_gateway = $transaction->paymentGateway?->name;
                    }

                    if ((in_array($transaction->transactionType->id, [$transaction_type_ids['deposit'], $transaction_type_ids['deposit_correction']])
                            && $transaction->sender_mt_account_id)
                        || (in_array($transaction->transaction_type_id, [$transaction_type_ids['withdrawal'], $transaction_type_ids['withdrawal_correction']])
                            && $transaction->rec_mt_account_id)
                    ) {
                        $payment_gateway = trans('content.metatrader');
                    }

                    $summary[$counter]['payment_gateway'] = $payment_gateway;

                    if ($transaction->sender_mt_account_id || $transaction->rec_mt_account_id) {
                        $account_number = implode(' > ', array_filter([
                            $transaction->trashedSenderMtAccount?->login,
                            $transaction->trashedRecMtAccount?->login,
                        ]));
                    } elseif ($wallet_transaction || $exchanger_transaction) { // wallet transaction
                        $account_number = $transaction->appWallet?->getAppWalletId();
                        if ($account_number) {
                            $account_number_url = route('wallet-summary', ['app_id' => $transaction->appWallet->application_id]);
                        }
                    } elseif ($transaction->source) { // normal transaction
                        if (in_array($transaction->paymentGateway?->slug, PaymentGateway::$required_bank_gateways)) {
                            $app_payment = $transaction->appPaymentBank()?->withTrashed()->first();
                        } else {
                            $app_payment = $transaction->appPaymentGateway()?->withTrashed()->first();
                        }

                        $account_number = $app_payment->account_number ?? null;
                        if ($account_number) {
                            $account_number = (in_array(auth()->user()?->role?->name, Role::$client_roles) ? string_mask($account_number) : $account_number) ?? '-';
                        }
                    }

                    $summary[$counter]['account_number'] = $account_number ?? '-';
                    $summary[$counter]['account_number_url'] = $account_number_url;
                    $summary[$counter]['created_at'] = $transaction->executed_at ? $transaction->executed_at : $transaction->created_at;

                    // wallet deduction
                    if (in_array($transaction->transaction_type_id, $negative_tx_types)) {
                        $summary[$counter]['amount_out'] = number_format($transaction->req_amount * -1, 2, '.', '');
                        $transaction_currency = $transaction->req_currency_code;

                        $client_amount = number_format($transaction->rec_amount, 2, '.', '') . ' ' . $transaction->rec_currency_code;
                    } else {
                        if (in_array($transaction->status, [Transaction::STATUS_APPROVED])) {
                            $summary[$counter]['amount_in'] = number_format($transaction->rec_amount, 2, '.', '');
                            $transaction_currency = $transaction->rec_currency_code;
                        } else {
                            $summary[$counter]['amount_in'] = number_format($transaction->req_amount, 2, '.', '');
                            $transaction_currency = $transaction->req_currency_code;
                        }

                        $client_amount = number_format($transaction->req_amount, 2, '.', '') . ' ' . $transaction->req_currency_code;
                    }

                    $summary[$counter]['currency'] = $transaction_currency;

                    $summary[$counter]['exchange_rate'] = $transaction->exchange_rate;
                    $summary[$counter]['usd_amount'] = number_format($transaction->usd_amount, 2);
                    $summary[$counter]['executed_at'] = $transaction->executed_at ?? '-';
                    $summary[$counter]['created_at'] = $transaction->created_at ?? '-';

                    if (!empty($transaction->wallet_balance_after_transaction)) {
                        $summary[$counter]['wallet_balance_after_transaction'] = number_format($transaction->wallet_balance_after_transaction, 2) . ' ' . $transaction->walletCurrencyAfterTransaction?->code;
                        $has_wallet_balance_after_transaction = true;
                    }

                    if ($transaction->originalTransaction?->currency?->code
                        && $transaction->originalTransaction?->rec_amount
                    ) {
                        $summary[$counter]['origin_amount'] = $transaction->originalTransaction?->rec_amount;
                        $summary[$counter]['origin_currency'] = $transaction->originalTransaction?->currency?->code;
                        $has_origin_amount = true;
                    }

                    $summary[$counter]['date'] = $transaction->created_at?->format('Y-m-d H:i:s A') ?? '-';
                    $summary[$counter]['status'] = $statuses[$transaction->status];
                    $summary[$counter]['comment'] = $transaction->comment;
                    $summary[$counter]['id'] = $transaction->id;
                    $summary[$counter]['fee'] = $transaction->fee;
                    $summary[$counter]['client_amount'] = $client_amount;
                    $summary[$counter]['extra_transaction_id'] = $transaction->extra_transaction_id ?? '-';

                    if ($transaction->transactionType->cancelable && $transaction->status == '0'
                        && auth()->user()?->can('cancel-transaction', $transaction)
                    ) {
                        $summary[$counter]['can_cancel'] = true;
                    } else {
                        $summary[$counter]['can_cancel'] = false;
                    }

                    $summary[$counter]['wallet_balance_after_transaction'] = number_format($transaction->wallet_balance_after_transaction, 2) . ' ' . $transaction->walletCurrencyAfterTransaction?->code;
                } elseif ($transaction instanceof CommissionTransaction) {
                    $summary[$counter]['transaction_id'] = $transaction->id;
                    $summary[$counter]['executed_by'] = 'INGOT Brokers';
                    $summary[$counter]['executed_at'] = $transaction->created_at ?? '-';
                    $summary[$counter]['transaction'] = trans('content.commission_transaction');
                    $summary[$counter]['payment_gateway'] = trans('content.commission_system');
                    $summary[$counter]['account_number'] = $transaction->mtAccount?->login;
                    $summary[$counter]['amount_in'] = $transaction->commission;
                    $summary[$counter]['currency'] = $transaction->offer_currency;
                    $summary[$counter]['client_amount'] = '-';
                    $summary[$counter]['extra_transaction_id'] = $transaction->extra_transaction_id ?? '-';
                    $summary[$counter]['created_at'] = $transaction->paid_at;
                    $summary[$counter]['executed_at'] = $transaction->paid_at;
                    $summary[$counter]['status'] = 'approved';
                    $summary[$counter]['usd_amount'] = $transaction->usd_amount ?? '-';
                    if (!empty($transaction->wallet_balance_after_transaction)) {
                        $summary[$counter]['wallet_balance_after_transaction'] = number_format($transaction->wallet_balance_after_transaction, 2) . ' ' . $transaction->walletCurrencyAfterTransaction?->code;
                        $has_wallet_balance_after_transaction = true;
                    }
                } else {
                    $login = $transaction->login;
                    $summary[$counter]['transaction_id'] = $transaction->deal ?? '-';
                    $summary[$counter]['account_id'] = $transaction->account_id ?? '-';
                    $summary[$counter]['transaction'] = $transaction->comment;
                    $summary[$counter]['payment_gateway'] = 'Metatrader';
                    $summary[$counter]['account_number'] = $login;

                    $currency = array_key_exists($login, $mt_account_curr) ? $mt_account_curr[$login] : '-';

                    $profit = $transaction->profit * -1;
                    // positive amount is deduction from the wallet
                    // negative amount is addition to the wallet
                    if ($profit > 0) {
                        $summary[$counter]['amount_in'] = $profit;
                    } else {
                        $summary[$counter]['amount_out'] = $profit;
                    }
                    $summary[$counter]['currency'] = $currency;
                    $summary[$counter]['client_amount'] = '-';
                    $summary[$counter]['extra_transaction_id'] = $transaction->extra_transaction_id ?? '-';

                    $executed_at = $created_at = date('Y-m-d H:i:s', strtotime($transaction->open_time)) ?? '-';
                    $summary[$counter]['created_at'] = $created_at;
                    $summary[$counter]['executed_at'] = $executed_at;
                    $summary[$counter]['status'] = 'approved';
                }
            }
        } catch (Exception $e) {
        }

        if ($export) {
            return collect($summary);
        }

        // paginate the array result
        $summary = ArrayPaginationHelper::paginate($request, $summary, 'created_at', perPage: 250);

        // get wallet details
        if (!$app_wallet) {
            $mt_account = MtAccount::query()
               ->activeAccount()
               ->where('application_id', $user->application_id)
               ->whereHas('mtGroup', function ($g) {
                   $g->where('account_type', 'wallet');
               })
               ->with('mtGroup.currency:id,code')
               ->first();

            if ($mt_account) {
                $mt5 = new MetaTrader5();
                $mt_account_information = $mt5->getAccountInformation($mt_account->login, $mt_account->mtGroup);
                $result = json_decode((string) $mt_account_information, true);
                if ($result && array_key_exists('status', $result) && $result['status'] == 'success') {
                    $app_wallet['balance'] = $result['data']['Equity'] ?? '0';
                    $app_wallet['currency'] = $mt_account->mtGroup?->currency?->code;
                    $app_wallet = (object) $app_wallet;
                }
            }
        } else {
            $app_wallet->currency = $app_wallet->currency->code;
        }

        if ($is_agent_partner) {
            $cx_commissions = (float) $application->transaction()->whereHas('transactionType', function ($type) {
                $type->whereIn('name', ['commission']);
            })->where('status', Transaction::STATUS_APPROVED)->sum('req_amount');

            $total_commissions = $application->commissionTransactions->where('paid', CommissionTransaction::COMMISSION_PAID)->sum('commission');
            $total_commissions += $cx_commissions;
        }

        // get the held amount
        $held_amount = $application->transaction()->whereHas('transactionType', function ($type) {
            $type->whereIn('key', ['held']);
        })->sum('req_amount');
        $unheld_amount = $application->transaction()->whereHas('transactionType', function ($type) {
            $type->whereIn('key', ['unheld']);
        })->sum('rec_amount');

        $total_withdrawals = $application->transaction()->whereHas('transactionType', function ($type) {
            $type->whereIn('key', ['withdrawal', 'withdrawal_correction', 'withdraw_to_wallet']);
        })->where('status', Transaction::STATUS_APPROVED)->sum('req_amount');

        $pending_withdrawals = (float) $application->transaction()->whereHas('transactionType', function ($type) {
            $type->whereIn('key', ['withdrawal', 'withdrawal_correction']);
        })->where('status', Transaction::STATUS_PENDING)->sum('req_amount');

        $total_deposits = $application->transaction()->whereHas('transactionType', function ($type) {
            $type->whereIn('key', ['deposit', 'deposit_correction', 'deposit_from_wallet']);
        })->where('status', Transaction::STATUS_APPROVED)->sum('rec_amount');

        // calculate expected balance
        $total_affected_txs = Transaction::query()
           ->selectRaw('
                sum(case when transaction_type_id IN (' . implode(',', (array) $negative_tx_types) . ') then req_amount else 0 end) as total_withdrawals,
                sum(case when transaction_type_id IN (' . implode(',', (array) $positive_tx_types) . ') then rec_amount else 0 end) as total_deposits
            ')
           ->where('application_id', $application_id)
           ->groupBy('application_id')
           ->where('status', Transaction::STATUS_APPROVED)
           ->first();

        if ($total_affected_txs) {
            $total_out = (float) $total_affected_txs->total_withdrawals;
            $total_in = (float) $total_affected_txs->total_deposits;
        }

        $total_of_held = $held_amount - $unheld_amount;

        $expected_balance = ($total_in + $total_commissions + $total_of_held) - $total_out - $pending_withdrawals;

        $payment_gateways = PaymentGateway::query()->pluck('name', 'id')->toArray();

        $comments = $application->comments()->with(['commenter', 'commentLog']);

        return view('templates.crm.members.account-transactions', compact(
            'summary',
            'app_wallet',
            'application',
            'total_deposits',
            'total_commissions',
            'total_withdrawals',
            'request',
            'application_id',
            'user',
            'has_origin_amount',
            'transaction_types',
            'payment_gateways',
            'has_wallet_balance_after_transaction',
            'comments',
            'expected_balance',
            'pending_withdrawals',
            'total_of_held'
        ));
    }

    public function export(Request $request, $application_id = null)
    {
        try {
            $collection = $this->accountTransactions(request: $request, application_id: $application_id, export: true);

            ProcessDataExportJob::dispatch(
                exportType: 'user_transactions',
                filters: array_merge($request->all(), ['app_id' => $application_id]),
                user: auth()->user(),
                fileName: 'User Account Transactions',
                collectionData: $collection,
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

    public function getBankingDetails(Request $request)
    {
        $banking_details = [];
        $account_number = $request->get('account_number');

        if ($account_number) {
            $user = $this->user;
            $application_id = $user->application_id;

            $banking_details = AppPaymentBank::query()->where([
                'account_number' => $account_number,
                'application_id' => $application_id,
            ])->first();
        }

        return response(['banking_details' => $banking_details]);
    }

    public function geAjaxExchangeRate(Request $request)
    {
        $dataExchange = [];

        $from_currency = $request->from_currency;
        $to_currency = $request->to_currency;
        $amount = $request->amount;
        $priceType = $request->price_type;

        if (!empty($from_currency) && !empty($to_currency) && !empty($amount) && $amount != 0) {
            $pair_details = ExchangeRateHelper::getExchangeRate([
                'transfer_amount' => $amount,
                'from_currency' => $from_currency,
                'to_currency' => $to_currency,
            ], $priceType);

            if ($pair_details['status'] == 'success') {
                $dataExchange = $pair_details['data'];
            }
        }

        return response()->json([
            'dataExchange' => json_encode($dataExchange),
        ]);
    }

    public function updateWalletCurrency(Request $request)
    {
        // Validate requested currency
        $currenciesCodes = Currency::query()->where('is_walletable', 1)->pluck('id', 'code')->toArray();

        $this->validate($request, ['code' => 'in:' . implode(',', array_keys($currenciesCodes))]);

        // Retrieve user and their main application wallet
        $user = User::query()
            ->with(['application.mainAppWallet.currency:id,code'])
            ->whereHas('application', fn ($query) => $query->userApplications())
            ->find($this->user->id);

        if (!$user) {
            return response()->json(['success' => false, 'message' => 'User not found'], 404);
        }

        $appWallet = $user->application->mainAppWallet;
        $fromCurrencyCode = $appWallet->currency->code;
        $newCurrencyCode = $request->code;
        $newCurrencyId = $currenciesCodes[$newCurrencyCode];
        $exchangeRates = [];

        // Update all transactions based on the new currency
        $transactions = Transaction::query()
            ->where('application_id', $user->application_id)
            ->with([
                'transactionType:id,direction',
                'recCurrency:id,code',
                'reqCurrency:id,code',
                'originalTransaction'
            ])
            ->get();

        DB::beginTransaction();

        try {
            foreach ($transactions as $transaction) {
                // Define tags based on transaction direction
                $direction = $transaction->transactionType?->direction;

                if ($direction === 'out') {
                    $currentTxCurrency = $transaction->reqCurrency?->code;
                    $requestedTxCurrencyCode = $transaction->recCurrency?->code;

                    $currencyTag = 'req_currency';
                    $amountTag = 'req_amount';
                } else {
                    // If the transaction is approved, we will switch the receiver currency and amount
                    if (in_array($transaction->status, [Transaction::STATUS_APPROVED])) {
                        $currentTxCurrency = $transaction->recCurrency?->code;
                        $currencyTag = 'rec_currency';
                        $amountTag = 'rec_amount';
                    } else {
                        $currentTxCurrency = $transaction->reqCurrency?->code;
                        $currencyTag = 'req_currency';
                        $amountTag = 'req_amount';
                    }

                    $requestedTxCurrencyCode = $transaction->reqCurrency?->code;
                }

                $originalTransaction = $transaction->originalTransaction;

                // If original transaction currency matches the new currency
                if ($originalTransaction?->rec_currency === $newCurrencyId) {
                    $transaction->$amountTag = $originalTransaction->rec_amount;
                    $transaction->$currencyTag = $originalTransaction->rec_currency;
                    $transaction->wallet_balance_after_transaction = $originalTransaction->wallet_balance_after_transaction;
                    $transaction->wallet_currency_after_transaction = $originalTransaction->wallet_currency_after_transaction;
                    $transaction->exchange_rate = $originalTransaction->exchange_rate;
                    $originalTransaction->delete();
                } else {
                    // Save original transaction if it doesn't exist
                    // If transaction dont have original transaction, just create it
                    if (!$originalTransaction) {
                        $originalTransaction = new OriginalTransaction();
                        $originalTransaction->transaction_id = $transaction->id;
                        $originalTransaction->rec_amount = $transaction->$amountTag ?? 0;
                        $originalTransaction->rec_currency = $transaction->$currencyTag;
                        $originalTransaction->wallet_balance_after_transaction = $transaction->wallet_balance_after_transaction;
                        $originalTransaction->wallet_currency_after_transaction = $transaction->wallet_currency_after_transaction;
                        $originalTransaction->exchange_rate = $transaction->exchange_rate;
                        $originalTransaction->save();
                    }

                    // Get exchange rate for transaction update
                    $txPair = $currentTxCurrency . $newCurrencyCode;
                    if (!isset($exchangeRates[$txPair])) {
                        $exchangeData = ExchangeRateHelper::getExchangePrice($currentTxCurrency, $newCurrencyCode);
                        $exchangeRates[$txPair] = [
                            'price' => $exchangeData['price'],
                            'action' => $exchangeData['action'],
                        ];
                    }

                    $txExchangeRate = $exchangeRates[$txPair]['price'];
                    $txAction = $exchangeRates[$txPair]['action'];

                    // Apply exchange rate to transaction
                    if ($txAction === 'Multiply') {
                        $transaction->$amountTag *= $txExchangeRate;
                        $transaction->wallet_balance_after_transaction *= $txExchangeRate;
                    } else {
                        $transaction->$amountTag /= $txExchangeRate;
                        $transaction->wallet_balance_after_transaction /= $txExchangeRate;
                    }

                    $transaction->$currencyTag = $newCurrencyId;
                    $transaction->wallet_currency_after_transaction = $newCurrencyId;

                    // Update exchange rate for original transaction
                    $txOriginPair = $requestedTxCurrencyCode . $newCurrencyCode;
                    if (!isset($exchangeRates[$txOriginPair])) {
                        $exchangeData = ExchangeRateHelper::getExchangePrice($requestedTxCurrencyCode, $newCurrencyCode);
                        $exchangeRates[$txOriginPair] = [
                            'price' => $exchangeData['price'],
                            'action' => $exchangeData['action'],
                        ];
                    }
                    $transaction->exchange_rate = $exchangeRates[$txOriginPair]['price'];
                }

                // Run only saved observer to store the log
                app(TransactionObserver::class)->saved($transaction);
                // Save without run the observer
                $transaction->saveQuietly();
            }

            // Update wallet balance and currency
            $walletExchangePair = $fromCurrencyCode . $newCurrencyCode;
            if (!isset($exchangeRates[$walletExchangePair])) {
                $exchangeData = ExchangeRateHelper::getExchangePrice($fromCurrencyCode, $newCurrencyCode);
                $exchangeRates[$walletExchangePair] = [
                    'price' => $exchangeData['price'],
                    'action' => $exchangeData['action'],
                ];
            }

            $walletExchangeRate = $exchangeRates[$walletExchangePair]['price'];
            $walletAction = $exchangeRates[$walletExchangePair]['action'];
            $appWallet->balance = round($walletAction === 'Multiply'
                ? $appWallet->balance * $walletExchangeRate
                : $appWallet->balance / $walletExchangeRate, 6);
            $appWallet->currency_id = $newCurrencyId;
            $appWallet->save();

            // Log the currency change
            Order::query()->create([
                'user_id' => $user->id,
                'application_id' => $user->application_id,
                'role_id' => $user->role_id,
                'ip_address' => ip_address(),
                'order_type_id' => OrderType::where('key', 'change_wallet_currency')->value('id'),
                'status' => Order::STATUS_APPROVED,
                'extra_data' => [
                    'from' => $fromCurrencyCode,
                    'to' => $newCurrencyCode,
                    'exchange_rate' => $walletExchangeRate,
                ],
                'executed_by' => $user->id,
            ]);

            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();

            report_error([
                'user_id' => $user->id,
                'application_id' => $user->application_id,
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'trace' => $e->getTraceAsString(),
                'request' => request()->all(),
                'table_name' => __FUNCTION__,
                'line' => __LINE__,
                'ip_address' => ip_address() ?? null,
            ]);

            session()->flash('info', __('content.request_failed'));

            return response()->json(['success' => false], 500);
        }

        session()->flash('info', __('content.updated_successfully'));

        return response()->json(['success' => true]);
    }

    public function childTransactions(Request $request, $export = 0)
    {
        $transactions = Transaction::query()
       ->whereHas('application', function ($a) {
           $a->referredApplications();
       })->status(Transaction::STATUS_APPROVED);

        if ($request->has('name')) {
            $name_selected = $request->get('name');
            $transactions->where(function ($x) use ($name_selected) {
                $x->whereHas('user', function ($q) use ($name_selected) {
                    $q->name($name_selected);
                })->orWhereHas('application', function ($a) use ($name_selected) {
                    $a->whereHas('company', function ($c) use ($name_selected) {
                        $c->name($name_selected);
                    });
                });
            });
        }

        $types_strings = TransactionType::getTransactionTypes();
        $type_selected = $request->get('type');
        if (!empty($type_selected) && isset($types_strings[$type_selected])) {
            $transactions->whereHas('transactionType', function ($t) use ($type_selected) {
                $t->where('id', $type_selected);
            });
        }

        if ($request->has('app_id')) {
            $transactions->where('application_id', $request->get('app_id'));
        }

        $created_at_from_selected = $request->get('created_at_from');
        if (!empty($created_at_from_selected)) {
            $transactions->fromDate($created_at_from_selected);
        }

        $created_at_to_selected = $request->get('created_at_to');
        if (!empty($created_at_to_selected)) {
            $transactions->toDate($created_at_to_selected);
        }

        $transactions = $transactions->whereDoesntHave('hidden')
           ->with([
               'user.application.appType',
               'recCurrency',
               'paymentGateway:id,name',
               'transactionType:id,name',
           ])->latest('id');

        if ($export) {
            return $transactions;
        }

        $transactions = $transactions->paginate();

        return view('templates.crm.members.affiliate-transactions', compact(
            'transactions',
            'request',
            'types_strings'
        ));
    }

    public function exportChildTransactions(Request $request)
    {
        try {
            $query = $this->childTransactions(request: $request, export: true);

            ProcessDataExportJob::dispatch(
                exportType: 'child_transactions',
                baseQuery: $query->toSql(),
                bindings: $query->getBindings(),
                filters: $request->all(),
                user: auth()->user(),
                fileName: 'User Account Transactions'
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

    private function getWalletDetails()
    {
        $wallet_details = null;

        $app_wallet = $this->user->application->mainAppWallet;
        if ($app_wallet) {
            $wallet_details = [
                'balance' => $app_wallet->balance,
                'currency' => Currency::query()->where('id', $app_wallet->currency_id)->value('code'),
            ];
        }

        return $wallet_details;
    }

    public function verifyFinancialInformation(Request $request)
    {
        $user = auth()->user();

        $validator = Validator::make($request->all(), [
            'attachment' => 'required|mimes:png,jpg,jpeg,pdf|max:4096',
            'app_payment_id' => 'required|exists:app_payment_gateways,id,application_id,' . $user->application_id,
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'invalid data found when processing input',
                'data' => $validator->messages(),
            ], 422);
        }

        $appPaymentGateway = AppPaymentGateway::query()->where('id', $request->app_payment_id)
           ->where('application_id', $user->application_id)
           ->first();

        if ($request->hasFile('attachment')) {
            $attachment = $request->file('attachment');
            $file_name = file_upload('/storage/transactions/', $attachment);
            $extra_data['attachment'] = $file_name;
            $appPaymentGateway->extra_data = $extra_data;
            $appPaymentGateway->save();
        }

        $request->session()->flash('success', trans('content.added_successfully'));

        return redirect()->route('financial-information');
    }

    public function getTransactionTypes($user_id)
    {
        $transaction_types = TransactionType::query()->whereIn('key', [
            'deposit',
            'withdrawal',
            'commission',
            'deposit_correction',
            'withdrawal_correction',
            'bonus',
            're_fund',
        ])
        ->orderBy('name')
        ->pluck('name', 'id')
        ->toArray();

        $user = User::query()->find($user_id);

        $can_withdraw = $user->can('access-withdraw-account');

        $can_deposit = $user->can('access-deposit-account');

        if (!$can_withdraw) {
            $transaction_types = array_diff_key($transaction_types, array_flip([
                TransactionType::query()->where('key', 'withdrawal')->value('id'),
                TransactionType::query()->where('key', 'withdrawal_correction')->value('id'),
            ]));
        }

        if (!$can_deposit) {
            $transaction_types = array_diff_key($transaction_types, array_flip([
                TransactionType::query()->where('key', 'deposit')->value('id'),
                TransactionType::query()->where('key', 'deposit_correction')->value('id'),
            ]));
        }

        return response()->json($transaction_types);
    }

    private function handleOtpVerification(Request $request, $phone, PaymentGateway $paymentGateway): mixed
    {
        if (!$paymentGateway->withdraw_require_otp) {
            return null;
        }

        $slug = $paymentGateway->slug;
        $sessionKey = "show_{$slug}_otp";
        $verifiedSessionKey = "otp_for_{$slug}_verified";

        if (session()->has($verifiedSessionKey)) {
            return null;
        }

        if (!session()->has($sessionKey)) {
            session()->forget($verifiedSessionKey);

            $otpInputs = array_filter($request->all(), function ($key) {
                return strpos($key, 'otp') === 0;
            }, ARRAY_FILTER_USE_KEY);

            $otp = implode('', $otpInputs);

            if (blank($otp)) {
                $isValidAndOtpSent = app(TwilioService::class)->sendVerificationCode($phone);
            } else {
                $isValidAndOtpSent = [
                    'status' => true,
                ];
            }

            // phone number is invalid
            if (!$isValidAndOtpSent['status']) {
                if ($slug == 'zain-cash-iraq') {
                    return redirect()
                       ->back()
                       ->withInput()
                       ->withErrors(['phone_number' => trans('validation.phone')]);
                }

                if (array_key_exists('message', $isValidAndOtpSent)) {
                    $message = $isValidAndOtpSent['message'];
                    if (!blank($message['key']) && $message['key'] == 'invalid_phone_number') {
                        $request->session()->flash('fail', __('content.your_phone_number_is_invalid', ['url' => route('profile-information')]));
                    } else {
                        $request->session()->flash('fail', __('content.cant_transfer_now'));
                    }
                } else {
                    $request->session()->flash('fail', __('content.cant_transfer_now'));
                }

                return redirect()->back()->withInput();
            }

            // add session to display otp
            $request->session()->flash($sessionKey);

            if (blank($otp)) {
                return redirect()->back()->withInput();
            }

            $validOtpCode = app(TwilioService::class)->verifyVerificationCode($otp, $phone);

            // invalid otp code
            if (!$validOtpCode) {
                return redirect()->back()->withInput()->withErrors([
                    'otp' => trans('validation.invalid_otp')
                ]);
            }

            session()->put($verifiedSessionKey, true);

            return null;
        }

        session()->forget($verifiedSessionKey);

        return redirect()->back()->withInput();
    }

    private function getTotalBalance($application, $wallet_balance)
    {
        $held_balance = $application->transaction()->whereHas('transactionType', function ($t) {
            $t->where('key', 'held');
        })->sum('req_amount');

        $unheld_balance = $application->transaction()->whereHas('transactionType', function ($t) {
            $t->where('key', 'unheld');
        })->sum('req_amount');

        $totalHeld = $held_balance - $unheld_balance;

        if ($totalHeld < 0) {
            $totalHeld = 0;
        }

        return $wallet_balance - $totalHeld;
    }

    private function checkWithAuthorization($user)
    {
        if ($user->cannot('auth-withdrawal-restriction')) {
            return view('templates.crm.members.restricted-agent-page');
        }

        if ($user->cannot('auth-withdrawal')) {
            return view('templates.crm.members.contact-support-team-page');
        }

        if ($user->can('freeze-withdrawals-after-last-deposit')) {
            return view('templates.crm.members.freeze-withdrawals');
        }

        if ($user->cannot('auth-withdraw-after-profile-update-restriction')) {
            return view('templates.crm.members.restricted-updated-profile-information-page');
        }

        return true;
    }

    private function checkWithdrawalLimitAndLog(
        User  $user,
        int   $paymentGatewayId,
        float $reqAmount,
        int   $reqCurrencyId,
        ?int  $accountId = null
    ): ?object {
        $limitCheck = WithdrawalLimitHelper::checkWithdrawalLimit(
            $paymentGatewayId,
            $user->id,
            $reqAmount,
            $reqCurrencyId
        );

        if (!$limitCheck['allowed']) {
            if ($limitCheck['error']) {
                ErrorLog::query()->create([
                    'user_id' => $user->id,
                    'application_id' => $user->application_id,
                    'table_name' => 'withdrawal_limit_check',
                    'error' => $limitCheck['message'] ?? 'Unknown error during withdrawal limit check',
                    'ip_address' => ip_address(),
                    'request' => json_encode([
                        'payment_gateway_id' => $paymentGatewayId,
                        'req_amount' => $reqAmount,
                        'req_currency_id' => $reqCurrencyId,
                        'account_id' => $accountId,
                    ]),
                ]);

                request()->session()->flash('fail', __('content.something_went_wrong'));

                return redirect()->back();
            }

            TemporaryFund::query()->create([
                'user_id' => $user->id,
                'application_id' => $user->application_id,
                'payment_gateway_id' => $paymentGatewayId,
                'type' => 'withdrawal',
                'app_payment_id' => $accountId,
                'req_amount' => $reqAmount,
                'req_currency' => $reqCurrencyId,
                'fund_token' => 'LIMIT_EXCEEDED_' . time(),
                'ip_address' => ip_address(),
                'status' => '-1',
                'comment' => 'Withdrawal limit exceeded: ' . $limitCheck['message'],
                'extra_data' => [
                    'limit_check' => $limitCheck,
                    'reason' => 'withdrawal_limit_exceeded'
                ]
            ]);

            // Flash error message based on locale
            request()->session()->flash('fail', trans('content.withdrawal_limit_exceeded'));

            return redirect()->back();
        }

        return null;
    }

    private function initiateFinancialOtpVerification(Request $request, array $validated_data, string $action, ?string $payment_type = null): mixed
    {
        // Store form data in session
        $request->session()->put('financial_data_pending', [
            'data' => $validated_data,
            'action' => $action,
            'payment_type' => $payment_type ?? $validated_data['slugname'],
        ]);

        // Get user's preferred OTP channel
        $otpChannel = $this->getUserPreferredOtpChannel();

        // Send OTP
        $otpResult = $this->sendFinancialOtp($otpChannel);

        if (!$otpResult['sent']) {
            $request->session()->flash('fail', trans('content.failed_to_send_otp'));

            return redirect()->back()->withInput();
        }

        // Store actual OTP channel used in session (might be different from preferred if fallback occurred)
        $request->session()->put('financial_otp_channel', $otpResult['channel']);
        $request->session()->put('show_financial_otp_modal', true);

        // Return back with flag to show modal
        return redirect()->back()->withInput();
    }

    private function getUserPreferredOtpChannel(): string
    {
        $user = auth()->user();

        // Get the primary 2FA device
        $primaryDevice = User2FADevice::query()
            ->where('user_id', $user->id)
            ->confirmed(true)
            ->isPrimary(true)
            ->first();

        if ($primaryDevice) {
            // Map the device type to OTP channel
            // Note: 'app' type falls back to email for financial OTP
            return match ($primaryDevice->type) {
                'sms' => 'sms',
                'email' => 'email',
                default => 'email', // fallback to email (including 'app' type)
            };
        }

        // No primary device found, use email as fallback
        return 'email';
    }

    private function sendFinancialOtp(string $channel): array
    {
        $user = auth()->user();
        $otpService = new OtpService();

        try {
            if ($channel === 'email') {
                $otp = $otpService->generateOtp($user->email);

                Mail::to($user->email)
                    ->locale($user->language->abbreviation ?? 'en')
                    ->send(new OTPMail($otp, $user));

                return ['sent' => true, 'channel' => 'email'];
            } elseif ($channel === 'sms') {
                try {
                    $twilioService = new TwilioService();
                    $smsResponse = $twilioService->sendVerificationCode($user->phone);

                    if (!empty($smsResponse['status'])) {
                        return ['sent' => true, 'channel' => 'sms'];
                    }

                    // SMS failed, fallback to email
                    $emailOtp = $otpService->generateOtp($user->email);

                    Mail::to($user->email)
                        ->locale($user->language->abbreviation ?? 'en')
                        ->send(new OTPMail($emailOtp, $user));

                    return ['sent' => true, 'channel' => 'email'];
                } catch (Throwable $e) {
                    // SMS service failed, fallback to email
                    $emailOtp = $otpService->generateOtp($user->email);

                    Mail::to($user->email)
                        ->locale($user->language->abbreviation ?? 'en')
                        ->send(new OTPMail($emailOtp, $user));

                    return ['sent' => true, 'channel' => 'email'];
                }
            }
        } catch (Throwable $e) {
            return ['sent' => false, 'channel' => $channel];
        }

        return ['sent' => false, 'channel' => $channel];
    }

    public function verifyFinancialOtp(Request $request)
    {
        $request->validate([
            'otp' => 'required|string|min:6|max:6',
        ]);

        if (!session()->has('financial_data_pending')) {
            return redirect()->route('financial-information');
        }

        $otpChannel = session('financial_otp_channel', 'email');
        $user = auth()->user();

        // Validate OTP based on channel (only email and sms supported)
        if ($otpChannel === 'sms') {
            $isValid = resolve(TwilioService::class)->verifyVerificationCode(
                code: $request->otp,
                to: $user->phone,
            );
        } else {
            // Email or any other fallback
            $isValid = resolve(OtpService::class)->validateOtp(
                identifier: $user->email,
                otp: $request->otp
            );
        }

        if (!$isValid) {
            return redirect()->route('financial-information')
                ->withErrors(['otp' => trans('validation.invalid_otp')])
                ->with('show_financial_otp_modal', true)
                ->withInput();
        }

        // OTP is valid - mark as verified and proceed with the original action
        $request->session()->put('financial_otp_verified', true);
        $pendingData = session('financial_data_pending');

        // Clear OTP session data
        $request->session()->forget(['financial_otp_channel', 'financial_data_pending', 'show_financial_otp_modal']);

        // Process the financial information based on action
        if ($pendingData['action'] === 'store') {
            return $this->saveCryptoPaymentFinancialInfo($pendingData['data'], $request);
        } elseif ($pendingData['action'] === 'update') {
            $recordId = $pendingData['data']['_record_id'] ?? null;

            return $this->updateCryptoPaymentFinancialInfo($pendingData['data'], $recordId, $pendingData['payment_type'], $request);
        }

        return redirect()->route('financial-information');
    }

    public function resendFinancialOtp(Request $request)
    {
        if (!session()->has('financial_data_pending')) {
            return response()->json(['success' => false, 'message' => trans('content.session_expired')], 400);
        }

        $otpChannel = session('financial_otp_channel', 'email');

        // Send OTP
        $otpResult = $this->sendFinancialOtp($otpChannel);

        if (!$otpResult['sent']) {
            return response()->json(['success' => false, 'message' => trans('content.failed_to_send_otp')], 500);
        }

        // Update session with actual channel used (in case of fallback)
        $request->session()->put('financial_otp_channel', $otpResult['channel']);

        return response()->json(['success' => true, 'message' => trans('content.otp_resent_successfully')]);
    }

    public function cancelFinancialOtp(Request $request)
    {
        // Clear all OTP-related session data
        $request->session()->forget([
            'financial_data_pending',
            'financial_otp_channel',
            'show_financial_otp_modal',
            'financial_otp_verified'
        ]);

        return response()->json(['success' => true]);
    }

    private function saveCryptoPaymentFinancialInfo(array $data, Request $request)
    {
        // For crypto, create the payment gateway record
        $new_info = AppPaymentGateway::query()->create([
            'application_id' => auth()->user()->application_id,
            'payment_gateway_id' => $data['payment_gateway_id'],
            'account_number' => $data['account_number'],
            'extra_data' => ['coin' => $data['coin'] ?? null],
        ]);

        $request->session()->flash('success', trans('content.financial_information_added'));
        $request->session()->forget('financial_otp_verified');

        $slug = $new_info->paymentGateway->slug;
        $referar = $data['referar'] ?? null;

        if ($referar && in_array($referar, ['withdraw-fund', 'deposit-fund'])) {
            return redirect()->route($referar, $slug);
        }

        return redirect()->route('financial-information');
    }

    private function updateCryptoPaymentFinancialInfo(array $data, $id, string $payment_type, Request $request)
    {
        $app_payment_gateway = auth()->user()->application->appPaymentGateway()->findOrFail($id);

        abort_if(!auth()->user()->can('edit-financial', $app_payment_gateway), 403);

        $app_payment_gateway->account_number = $data['account_number'];
        $app_payment_gateway->extra_data = ['coin' => $data['coin'] ?? null];
        $app_payment_gateway->save();

        $request->session()->flash('success', trans('content.updated_successfully'));
        $request->session()->forget('financial_otp_verified');

        return redirect()->route('financial-information');
    }
}
