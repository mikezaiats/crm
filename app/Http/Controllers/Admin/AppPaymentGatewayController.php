<?php

namespace App\Http\Controllers\Admin;

use Exception;
use App\Models\ErrorLog;
use App\Mail\ChangeFinancialInformationNotifyClient;
use App\Models\Application;
use Illuminate\Http\Request;
use App\Models\AppPaymentGateway;
use App\Models\Order;
use App\Models\OrderType;
use App\Models\PaymentGateway;
use App\Jobs\ProcessDataExportJob;
use App\Http\Controllers\Controller;
use App\Providers\AppServiceProvider;
use Illuminate\Support\Facades\Mail;
use App\Http\Requests\FinancialInformationRequest;
use App\Payments\CliQGate2Pay;
use App\Payments\DeusXPayCrypto;
use App\Models\PaymentGatewayConfig;

class AppPaymentGatewayController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request, $export = 0)
    {
        $user = $this->user;

        $app_payment_gateways = AppPaymentGateway::query();

        $app_payment_gateways->whereHas('application', function ($a) {
            $a->userApplications();
        });

        if ($request->has('name')) {
            $name = $request->get('name');
            $app_payment_gateways->whereHas('application', function ($a) use ($name) {
                $a->name($name);
            });
        }

        if ($request->has('account_number')) {
            $app_payment_gateways->accountNumber($request->get('account_number'));
        }

        if ($request->has('payment_gateway')) {
            $app_payment_gateways->paymentGatewayId($request->get('payment_gateway'));
        }

        $app_payment_gateways
        ->latest('id')->with([
            'application.mainUser',
            'paymentGateway:id,name',
        ]);

        if ($export) {
            return $app_payment_gateways;
        }

        $app_payment_gateways = $app_payment_gateways->paginate();

        $payment_gateways = PaymentGateway::query()
        ->whereNotIn('slug', array_merge(PaymentGateway::$walletes, PaymentGateway::$required_bank_gateways))
        ->pluck('name', 'id')->toArray();

        return view('templates.crm.admin.app_payment_gateway.index', compact('app_payment_gateways', 'request', 'payment_gateways'));
    }

    public function export(Request $request)
    {
        try {
            $query = $this->index(request: $request, export: true);

            ProcessDataExportJob::dispatch(
                exportType: 'app_payment_gateways',
                baseQuery: $query->toSql(),
                bindings: $query->getBindings(),
                filters: $request->all(),
                user: auth()->user(),
                fileName: 'App Payment Methods',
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

        $payment_gateways = PaymentGateway::query()->active()->whereNotIn('slug', array_merge(PaymentGateway::$walletes, PaymentGateway::$required_bank_gateways))->get();

        $referrer = AppServiceProvider::getRefererUrl($request);

        $applications = Application::getAllUsers($selected_app_id)->get();

        return view('templates.crm.admin.app_payment_gateway.create', compact('payment_gateways', 'applications', 'selected_app_id', 'referrer'));
    }

    public function store(FinancialInformationRequest $request)
    {
        $app_payment_gateway = $request->validated();

        $slugname = $app_payment_gateway['slugname'];

        unset($app_payment_gateway['slugname']);

        # If the client is adding their own financial information save it directly into app_payment_banks
        # If someone else is adding the data , it will be stored as order and notify the client

        $application = Application::query()->with([
            'mainUser.language:id,abbreviation',
            'affiliateWebsite:id,name',
        ])->findOrFail($app_payment_gateway['application_id']);

        $financial_info_request = site_config('financial_info_request', $application->affiliateWebsite->name);

        $attachment = null;
        if ($request->hasFile('id_card')) {
            $attachment = file_upload('storage/payments', $request->file('id_card'));
        }

        if ($request->hasFile('qr_code')) {
            $file = $request->file('qr_code');
            $file_name = file_upload('storage/qr-codes', $file);
            $app_payment_gateway['qr_code'] = $file_name;
        }

        if ($slugname == 'cliq-g2p') {
            $response = resolve(CliQGate2Pay::class)->checkUserData($app_payment_gateway, $application->mainUser);

            if ($response['status'] !== 'success') {
                $request->session()->flash('fail', $response['message'] ?? trans('content.something_went_wrong'));

                return redirect()->back();
            }

            $fullName = $application->mainUser->userExtra->english_full_name ?? null;

            if ($response['fullName'] == $fullName) {
                $cliqId = $response['id'];
                $confirmationResponse = resolve(CliQGate2Pay::class)->sendConfirmation($cliqId, $application->mainUser);

                if ($confirmationResponse['status'] !== 'success') {
                    $request->session()->flash('fail', $confirmationResponse['message'] ?? trans('content.something_went_wrong'));

                    return redirect()->back();
                }
            } else {
                $request->session()->flash('fail', trans('content.the_alias_name_does_not_match', [
                    'user_name' => $fullName,
                    'cliq_name' => $response['fullName'],
                ]));

                return redirect()->back();
            }
        }

        // Handle deus-x-pay - call API before storing or sending to client for approval
        if ($slugname === 'deus-x-pay') {
            $coin = $app_payment_gateway['coin'] ?? null;

            $paymentConfig = PaymentGatewayConfig::getPaymentGatewayConfig(
                $slugname,
                affiliateName: $application->getLeadSource()
            );

            if (empty($paymentConfig)) {
                $request->session()->flash('fail', trans('content.payment_gateway_not_configured'));

                return redirect()->back();
            }

            $deusXPay = resolve(DeusXPayCrypto::class, [
                'paymentConfig' => $paymentConfig
            ]);

            $linkedWalletResponse = $deusXPay->createLinkedWallet([
                'address' => $app_payment_gateway['account_number'],
                'coin' => $coin,
            ]);

            if ($linkedWalletResponse->status !== 'success') {
                if ($linkedWalletResponse->reason == 'invalid_address') {
                    return redirect()->back()
                        ->withErrors(['account_number' => trans('content.invalid_wallet_address')])
                        ->withInput();
                }

                if ($linkedWalletResponse->reason == 'duplicate_wallet') {
                    return redirect()->back()
                        ->withErrors(['account_number' => trans('content.duplicate_wallet_address')])
                        ->withInput();
                }

                $errorMessage = $linkedWalletResponse->message ?: trans('content.something_went_wrong');

                return redirect()->back()->with('fail', ucfirst($errorMessage));
            }

            $app_payment_gateway['extra_data'] = [
                'coin' => $coin,
                'linked_wallet_id' => $linkedWalletResponse->linked_wallet_id,
            ];

            $app_payment_gateway['verified'] = false;
            unset($app_payment_gateway['coin']);
        }

        if (auth()->user()->application_id == $app_payment_gateway['application_id'] || $financial_info_request != 'true') {
            // handle U-wallet
            if (isset($app_payment_gateway['wallet_type'])) {
                $app_payment_gateway['extra_data'] = [
                    'wallet_type' => $app_payment_gateway['wallet_type']
                ];
                unset($app_payment_gateway['wallet_type']);
            }

            if ($slugname == 'fawry') {
                $app_payment_gateway['extra_data'] = [
                    'full_name' => $app_payment_gateway['full_name'],
                    'id_card' => $attachment,
                ];
                unset($app_payment_gateway['full_name'], $app_payment_gateway['id_card']);
            }

            AppPaymentGateway::query()->create($app_payment_gateway);

            $request->session()->flash('success', trans('content.added_successfully'));
        } else {
            $orderData = $app_payment_gateway;

            // For deus-x-pay, convert coin slug to readable name for display
            if ($slugname === 'deus-x-pay' && isset($orderData['extra_data']['coin'])) {
                $coinSlug = $orderData['extra_data']['coin'];
                $orderData['coin'] = DeusXPayCrypto::$availableCryptocurrencies[$coinSlug] ?? $coinSlug;
            }

            $extra_data['data'] = $orderData;
            $extra_data['payment_type'] = $slugname;
            $extra_data['table_name'] = (new AppPaymentGateway())->getTable();
            $extra_data['application_id'] = $app_payment_gateway['application_id'];

            if ($slugname == 'fawry' && $attachment) {
                $extra_data['data']['id_card'] = $attachment;
            }

            Order::query()->create([
                'user_id' => $application->mainUser->id,
                'application_id' => $application->id,
                'role_id' => $application->mainUser->role_id,
                'order_type_id' => OrderType::query()->where('key', 'update_financial_information')->value('id'),
                'status' => Order::STATUS_PENDING,
                'extra_data' => $extra_data,
                'executed_by' => auth()->user()?->id,
                'ip_address' => ip_address(),
            ]);

            try {
                Mail::to($application->mainUser->email)
                    ->locale($application->mainUser->language->abbreviation)
                    ->send(new ChangeFinancialInformationNotifyClient($application));
            } catch (Exception $e) {
            }

            $request->session()->flash('info', trans('content.request_sent_for_client approval'));
        }

        return $request->referrer ? redirect()->to($request->referrer) : redirect()->back();
    }

    public function show($id)
    {
        $readonly = null;

        if (!$this->user->can('edit-app_payment_gateway')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $readonly);
    }

    public function edit($id, $readonly = null)
    {
        $app_payment_gateway = AppPaymentGateway::query()->with('application.mainUser')->findOrFail($id);

        abort_if(!Application::isMyApplication($app_payment_gateway->application_id), 403);

        $referrer = AppServiceProvider::getRefererUrl(request());

        $ignored = array_merge(PaymentGateway::$walletes, PaymentGateway::$required_bank_gateways);

        $payment_gateways = PaymentGateway::query()->active()->whereNotIn('slug', $ignored)->get();

        return view('templates.crm.admin.app_payment_gateway.edit', compact('app_payment_gateway', 'payment_gateways', 'referrer', 'readonly'));
    }

    public function update(FinancialInformationRequest $request, $id)
    {
        $app_payment_gateway = AppPaymentGateway::query()->with('paymentGateway')->findOrFail($id);

        $validated_data = $request->validated();

        $app_payment_gateway->payment_gateway_id = $validated_data['payment_gateway_id'];

        $slugname = $app_payment_gateway->paymentGateway->slug;

        $application = Application::query()
            ->where('id', $validated_data['application_id'])
            ->with([
                'mainUser.language:id,abbreviation',
                'affiliateWebsite:id,name',
            ])
            ->first();

        $financial_info_request = site_config('financial_info_request', $application->affiliateWebsite->name);

        $attachment = null;
        if ($request->hasFile('id_card')) {
            $attachment = file_upload('storage/payments', $request->file('id_card'));
        }

        if ($request->hasFile('qr_code')) {
            $file = $request->file('qr_code');
            $file_name = file_upload('storage/qr-codes', $file);
            $validated_data['qr_code'] = $file_name;
        }

        if ($slugname == 'cliq-g2p') {
            if ($app_payment_gateway->account_number != $request->get('account_number')) {
                $response = resolve(CliQGate2Pay::class)->checkUserData($app_payment_gateway, $application->mainUser);

                if ($response['status'] !== 'success') {
                    $request->session()->flash('fail', $response['message'] ?? trans('content.something_went_wrong'));

                    return redirect()->back();
                }

                $fullName = $application->mainUser->userExtra->english_full_name ?? null;

                if ($response['fullName'] == $fullName) {
                    $cliqId = $response['id'];
                    $confirmationResponse = resolve(CliQGate2Pay::class)->sendConfirmation($cliqId, $application->mainUser);

                    if ($confirmationResponse['status'] !== 'success') {
                        $request->session()->flash('fail', $confirmationResponse['message'] ?? trans('content.something_went_wrong'));

                        return redirect()->back();
                    }
                } else {
                    $request->session()->flash('fail', trans('content.the_alias_name_does_not_match', [
                        'user_name' => $fullName,
                        'cliq_name' => $response['fullName'],
                    ]));

                    return redirect()->back();
                }
            }
        }

        // Handle deus-x-pay - validate wallet with API before updating or sending to client for approval
        if ($slugname === 'deus-x-pay') {
            $coin = $validated_data['coin'] ?? null;
            $oldCoin = $app_payment_gateway->extra_data['coin'] ?? null;

            // Check if wallet address or coin has changed
            if ($app_payment_gateway->account_number !== $validated_data['account_number'] || $oldCoin !== $coin) {
                $paymentConfig = PaymentGatewayConfig::getPaymentGatewayConfig(
                    $slugname,
                    affiliateName: $application->getLeadSource()
                );

                if (empty($paymentConfig)) {
                    $request->session()->flash('fail', trans('content.payment_gateway_not_configured'));

                    return redirect()->back();
                }

                $deusXPay = resolve(DeusXPayCrypto::class, [
                    'paymentConfig' => $paymentConfig
                ]);

                // Create new linked wallet to validate the address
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

                    if ($linkedWalletResponse->reason == 'duplicate_wallet') {
                        return redirect()->back()
                            ->withErrors(['account_number' => trans('content.duplicate_wallet_address')])
                            ->withInput();
                    }

                    $errorMessage = $linkedWalletResponse->message ?: trans('content.something_went_wrong');

                    return redirect()->back()->with('fail', ucfirst($errorMessage));
                }

                $validated_data['extra_data'] = [
                    'coin' => $coin,
                    'linked_wallet_id' => $linkedWalletResponse->linked_wallet_id,
                ];
                $validated_data['verified'] = false;
                unset($validated_data['coin']);
            }
        }

        if (auth()->user()->application_id == $app_payment_gateway['application_id'] || $financial_info_request != 'true') {
            if (isset($validated_data['wallet_type'])) {
                $app_payment_gateway['extra_data'] = [
                    'wallet_type' => $validated_data['wallet_type']
                ];
            }

            if ($slugname == 'fawry') {
                $app_payment_gateway['extra_data'] = [
                    'full_name' => $validated_data['full_name'],
                    'id_card' => $attachment,
                ];

                unset($app_payment_gateway['full_name'], $app_payment_gateway['id_card']);
            }

            if ($slugname === 'deus-x-pay' && isset($validated_data['extra_data'])) {
                $app_payment_gateway['extra_data'] = $validated_data['extra_data'];
            }

            if ($app_payment_gateway->transactions()->count()) {
                $app_payment_gateway->account_number = $request['account_number'];
                $app_payment_gateway->delete();

                // new payment data
                $new_payment_data = $app_payment_gateway->toArray();
                unset($new_payment_data['id'], $new_payment_data['deleted_at']);

                // delete and create another one
                AppPaymentGateway::query()->create($new_payment_data);
            } else {
                // update
                $app_payment_gateway->account_number = $validated_data['account_number'];
                $app_payment_gateway->save();
            }

            $request->session()->flash('success', trans('content.updated_successfully'));
        } else {
            if ($slugname == 'fawry') {
                $extraData['full_name'] = $validated_data['full_name'];
                $extraData['id_card'] = $attachment;
                $validated_data['id_card'] = $attachment;
            }

            $oldData = $app_payment_gateway->getRawOriginal();

            // For deus-x-pay, convert coin slug to readable name for display and store old wallet ID
            if ($slugname === 'deus-x-pay') {
                $newCoin = $validated_data['coin'] ?? $validated_data['extra_data']['coin'] ?? null;
                $oldCoin = $app_payment_gateway->extra_data['coin'] ?? null;

                if ($newCoin) {
                    $validated_data['coin'] = DeusXPayCrypto::$availableCryptocurrencies[$newCoin] ?? $newCoin;
                }

                if ($oldCoin && isset($oldData['extra_data']['coin'])) {
                    $oldData['extra_data']['coin'] = DeusXPayCrypto::$availableCryptocurrencies[$oldCoin] ?? $oldCoin;
                }
            }

            $extraData = [
                'data' => $validated_data,
                'old_data' => $oldData,
                'payment_type' => $slugname,
                'table_name' => (new AppPaymentGateway())->getTable(),
                'application_id' => $validated_data['application_id'],
            ];

            $order_type_id = OrderType::query()->where('key', 'update_financial_information')->value('id');

            $order = Order::query()
                ->where([
                    'user_id' => $application->mainUser->id,
                    'role_id' => $application->mainUser->role_id,
                    'application_id' => $application->id,
                    'order_type_id' => $order_type_id,
                    'status' => Order::STATUS_PENDING,
                ])
                ->whereJsonContains('extra_data->old_data->id', $app_payment_gateway->id)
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
                    'order_type_id' => $order_type_id,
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
        $app_payment_gateway = AppPaymentGateway::findOrFail($id);

        abort_if(!Application::isMyApplication($app_payment_gateway->application_id), 403);

        $app_payment_gateway->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }
}
