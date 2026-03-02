<?php

namespace App\Http\Controllers\Admin;

use App\Payments\DeusXPayCrypto;
use Carbon\Carbon;
use App\Models\Role;
use App\Payments\Ozow;
use App\Models\Country;
use App\Models\Currency;
use App\Models\ErrorLog;
use App\Payments\Praxis;
use App\Models\Exchanger;
use App\Models\MtAccount;
use App\Payments\HexoPay;
use App\Payments\MepsPay;
use App\Payments\PayTron;
use App\Payments\PoliPay;
use App\Payments\TazaPay;
use App\Payments\UWallet;
use App\Payments\AstroPay;
use App\Payments\Help2Pay;
use App\Payments\MPesaPay;
use App\Payments\PayFawry;
use App\Models\Application;
use App\Models\Transaction;
use App\Payments\Cellulant;
use App\Payments\GateToPay;
use App\Payments\PaySkrill;
use App\Payments\PayTether;
use Illuminate\Support\Str;
use App\Payments\NetworkPay;
use App\Payments\NewMepsPay;
use App\Payments\PayBitcoin;
use App\Payments\PayPaysafe;
use Illuminate\Http\Request;
use App\Models\TemporaryFund;
use App\Payments\OrangeMoney;
use App\Payments\PayEthereum;
use App\Models\BitcoinAddress;
use App\Models\PaymentGateway;
use App\Models\TransactionType;
use App\Payments\PayBridgerpay;
use App\Payments\PayCreditCard;
use App\Payments\PayNicheckout;
use App\Models\AppPaymentGateway;
use App\Payments\NewAgeCryptoPay;
use App\Helpers\TransactionHelper;
use App\Helpers\ExchangeRateHelper;
use App\Http\Controllers\Controller;
use App\Models\PaymentGatewayConfig;
use App\Services\TransactionService;
use App\Models\TransactionHashAttempt;
use App\Models\PaymentMethodWebhookLog;
use Illuminate\Support\Facades\Session;
use App\Http\Requests\UserPaymentRequest;
use App\Libraries\PaymentsApi\Zotapay\Zotapay;
use App\Libraries\PaymentsApi\BscScan\MetaMask;
use App\Payments\EfawateercomNew as Efawateercom;
use App\Libraries\PaymentsApi\Zotapay\Deposit as ZotapayDeposit;
use App\Libraries\PaymentsApi\Zotapay\DepositOrder as ZotapayDepositOrder;
use Throwable;

class UserPaymentController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function storeBankDeposit(UserPaymentRequest $request)
    {
        $user = $this->user;

        if ($user->can('auth-deposit')) {
            $validated = $request->validated();

            $file_name = null;
            if ($request->hasFile('proof_of_payment')) {
                $receipt_file = $request->file('proof_of_payment');
                $file_name = file_upload('/storage/receipts/', $receipt_file);
            }

            $fund_token = generate_unique_token();

            $temp_data = [
                'user_id' => $user->id,
                'application_id' => $user->application_id,
                'payment_gateway_id' => $validated['payment_gateway_id'],
                'req_amount' => (float) $validated['amount'],
                'req_currency' => $validated['currency'],
                'ip_address' => ip_address(),
                'status' => '0',
                'rec_mt_account_id' => $validated['mt_account'] ?? null,
                'fund_token' => $fund_token,
                'attachment' => $file_name ?? null,
                'site_bank_id' => $validated['site_bank_id'],
            ];

            TemporaryFund::query()->create($temp_data);

            return redirect(route('success-deposit', $fund_token));
        } else {
            abort(403);
        }
    }

    public function storePaypalDeposit(UserPaymentRequest $request)
    {
        $user = $this->user;

        if ($user->can('auth-deposit')) {
            $validated = $request->validated();

            $slug = $validated['slug'];

            $payment_config = PaymentGatewayConfig::getPaymentGatewayConfig($slug, affiliateName: $user->application->getLeadSource());
            if ($payment_config
                && array_key_exists('BASE_URL', $payment_config)
                && array_key_exists('MERCHANT_ID', $payment_config)) {
                $deposit_base_url = $payment_config['BASE_URL'];
                $deposit_merchant_id = $payment_config['MERCHANT_ID'];
            } else {
                $request->session()->flash('fail', trans('content.cant_process_your_transaction'));

                return redirect()->back();
            }

            $amount = number_format(floatval($validated['amount']), 4, '.', '');
            $currency = $validated['currency'];
            $account_number = $validated['account_number'];

            $fund_token = generate_unique_token();
            $pay_currency = Currency::query()->where('id', $currency)->value('code');
            $app_payment_gateway = $user->application->appPaymentGateway?->where('account_number', $account_number)->first();

            // add temp fund
            $temp_data = [
                'user_id' => $user->id,
                'application_id' => $user->application_id,
                'payment_gateway_id' => $validated['payment_gateway_id'],
                'req_amount' => $amount,
                'req_currency' => $currency,
                'ip_address' => ip_address(),
                'fund_token' => $fund_token,
                'rec_mt_account_id' => $validated['mt_account'] ?? null,
                'status' => '0',
            ];

            if ($app_payment_gateway) {
                $temp_data['app_payment_id'] = $app_payment_gateway->id;
            } else {
                $temp_data['extra_data'] = [
                    'account_number' => $account_number,
                ];
            }
            TemporaryFund::query()->create($temp_data);

            $data = [
                'cmd' => '_xclick',
                'business' => $deposit_merchant_id,
                'currency_code' => $pay_currency,
                'return' => route('view-success-deposit'),
                'cancel_return' => route('view-failed-deposit'),
                'notify_url' => route('paypal-transaction'),
                'item_name' => 'INGOT Brokers Online Funding',
                'item_number' => '1',
                'amount' => $amount,
                'custom' => $fund_token,
            ];

            return view('templates.crm.partials.post-redirect', [
                'data' => $data,
                'redirect_url' => $deposit_base_url,
            ]);
        } else {
            return view('templates.crm.members.restricted-agent-page');
        }
    }

    public function storeFawryDeposit(UserPaymentRequest $request)
    {
        $user = $this->user;

        if (!$user->can('auth-deposit')) {
            $request->session()->flash('info', trans('content.cant_transfer_now'));

            return redirect()->back();
        }

        $validated = $request->validated();

        $paymentConfig = PaymentGatewayConfig::getPaymentGatewayConfig('fawry', affiliateName: $user->application->getLeadSource());

        $payFawry = new PayFawry($paymentConfig);

        $result = $payFawry->initiatePayment($request);

        $merchantRefNum = $result->getData()->data->merchantRefNum;

        $fund_token = generate_unique_token();

        // add temp fund
        TemporaryFund::query()->create([
            'user_id' => $user->id,
            'application_id' => $user->application_id,
            'payment_gateway_id' => $validated['payment_gateway_id'],
            'req_amount' => $validated['amount'],
            'req_currency' => $validated['currency'],
            'ip_address' => ip_address(),
            'fund_token' => $fund_token,
            'rec_mt_account_id' => $validated['mt_account'] ?? null,
            'status' => '0',
            'extra_transaction_id' => $merchantRefNum
        ]);

        $request->session()->flash('success', trans('content.request_placed_successfully'));

        return $result;
    }

    public function storeNewAgeCryptoDeposit(UserPaymentRequest $request)
    {
        $user = $this->user;

        if ($user->can('auth-deposit')) {
            $application_id = $user->application_id;

            $validated = $request->validated();

            $slug = $validated['slug'];

            # payment method config
            $payment_config = PaymentGatewayConfig::getPaymentGatewayConfig($slug, affiliateName: $user->application->getLeadSource());

            if (!$payment_config
                || !array_key_exists('DEPOSIT_MERCHANT_ID', $payment_config)
                || !array_key_exists('DEPOSIT_API_PUBLIC_KEY', $payment_config)
                || !array_key_exists('DEPOSIT_API_SECRET_KEY', $payment_config)
                || !array_key_exists('DEPOSIT_BASE_URL', $payment_config)) {
                $request->session()->flash('fail', trans('content.cant_process_your_transaction'));

                return redirect()->back();
            }

            $amount = floatval($validated['amount']);
            $cryptocurrency = $request->cryptocurrency;
            $currency = $validated['currency'];
            $pay_currency = Currency::query()->where('id', $currency)->value('code');

            $rec_mt_account_id = $validated['mt_account'] ?? null;
            $fund_token = generate_unique_token();
            $transactionId = uniqid(random_int(0, getrandmax()), true);

            $deposit_details = [
                'fund_token' => $fund_token,
                'order_id' => $transactionId,
                'currency' => $pay_currency,
                'cryptocurrency' => $cryptocurrency,
                'amount' => $amount,
            ];

            $deposit = new NewAgeCryptoPay($payment_config);
            $deposit_response = $deposit->deposit($deposit_details);

            if (array_key_exists('status', $deposit_response->toArray()) && $deposit_response['status'] != 'success') {
                $request->session()->flash('fail', trans('content.cant_process_your_transaction'));

                return redirect()->back();
            }

            $deposit_wallet_address = $deposit_response['order_address'];
            $deposit_wallet_tag = $deposit_response['order_tag'] ?? null;

            $request->session()->put('deposit_order_new_age_crypto', [
                'order_id' => $transactionId,
                'fund_token' => $fund_token,
                'deposit_wallet_address' => $deposit_wallet_address,
                'from_currency' => $deposit_response['order_currency'],
                'from_amount' => $amount,
                'to_currency' => $deposit_response['order_cryptocurrency'],
                'to_amount' => $deposit_response['order_amount'],
                'crypto_end_time' => $deposit_response['order_expires'],
                'rec_mt_account_id' => $rec_mt_account_id,
                'config' => $payment_config,
                'nonce' => $deposit_response['nonce'],
                'timestamp' => $deposit_response['timestamp'],
                'deposit_wallet_tag' => $deposit_wallet_tag,
            ]);

            TemporaryFund::query()->firstOrCreate([
                'user_id' => $user->id,
                'application_id' => $application_id,
                'payment_gateway_id' => $validated['payment_gateway_id'],
                'fund_token' => $fund_token,
                'status' => '0',
            ], [
                'req_currency' => $currency,
                'req_amount' => $amount,
                'ip_address' => ip_address(),
                'rec_mt_account_id' => $rec_mt_account_id,
                'order_id' => $transactionId,
                'extra_data' => [
                    'nonce' => $deposit_response['nonce'],
                    'timestamp' => $deposit_response['timestamp'],
                    'account_number' => $deposit_response['order_address'],
                    'disclaimer_name' => $request->has('disclaimer_name'),
                ]
            ]);

            return redirect()->route('place-order-new-age-crypto-deposit');
        } else {
            return view('templates.crm.members.restricted-agent-page');
        }
    }

    public function storeDeusXPayCryptoDeposit(UserPaymentRequest $request)
    {
        $user = $this->user;

        if ($user->can('auth-deposit')) {
            $application_id = $user->application_id;

            $validated = $request->validated();

            $slug = $validated['slug'];

            # payment method config
            $payment_config = PaymentGatewayConfig::getPaymentGatewayConfig($slug, affiliateName: $user->application->getLeadSource());

            if (!$payment_config
                || !array_key_exists('BASE_URL', $payment_config)
                || !array_key_exists('PROFILE_ID', $payment_config)
                || !array_key_exists('API_KEY', $payment_config)
                || !array_key_exists('API_SECRET', $payment_config)) {
                $request->session()->flash('fail', trans('content.cant_process_your_transaction'));

                return redirect()->back();
            }

            $amount = floatval($validated['amount']);
            $cryptocurrency = $validated['cryptocurrency'];
            $currency = $validated['currency'];
            $pay_currency = Currency::query()->where('id', $currency)->value('code');

            $rec_mt_account_id = $validated['mt_account'] ?? null;
            $fund_token = generate_unique_token();
            $transactionId = uniqid(random_int(0, getrandmax()), true);

            $deposit_details = [
                'fund_token' => $fund_token,
                'order_id' => $transactionId,
                'currency' => $pay_currency,
                'cryptocurrency' => $cryptocurrency,
                'amount' => $amount,
            ];

            $deposit = new DeusXPayCrypto($payment_config);
            $deposit_response = $deposit->createPayment($deposit_details);

            if (array_key_exists('status', $deposit_response->toArray()) && $deposit_response['status'] != 'success') {
                $request->session()->flash('fail', trans('content.cant_process_your_transaction'));

                return redirect()->back();
            }

            $deposit_wallet_address = $deposit_response['order_address'];

            $request->session()->put('deposit_order_deus_x_pay', [
                'order_id' => $transactionId,
                'fund_token' => $fund_token,
                'deposit_wallet_address' => $deposit_wallet_address,
                'from_currency' => $deposit_response['order_currency'],
                'from_amount' => $amount,
                'to_currency' => $deposit_response['order_cryptocurrency'],
                'to_amount' => $deposit_response['order_amount'],
                'crypto_end_time' => $deposit_response['order_expires'],
                'rec_mt_account_id' => $rec_mt_account_id,
                'config' => $payment_config,
                'nonce' => $deposit_response['nonce'],
                'timestamp' => $deposit_response['timestamp'],
                'transaction_id' => $deposit_response['transaction_id'],
            ]);

            TemporaryFund::query()->firstOrCreate([
                'user_id' => $user->id,
                'application_id' => $application_id,
                'payment_gateway_id' => $validated['payment_gateway_id'],
                'fund_token' => $fund_token,
                'status' => '0',
            ], [
                'req_currency' => $currency,
                'req_amount' => $amount,
                'ip_address' => ip_address(),
                'rec_mt_account_id' => $rec_mt_account_id,
                'order_id' => $transactionId,
                'extra_data' => [
                    'nonce' => $deposit_response['nonce'],
                    'timestamp' => $deposit_response['timestamp'],
                    'account_number' => $deposit_response['order_address'],
                    'disclaimer_name' => $request->has('disclaimer_name'),
                ]
            ]);

            return redirect()->route('place-order-deus-x-pay-deposit');
        } else {
            return view('templates.crm.members.restricted-agent-page');
        }
    }

    public function placeOrderDeusXPayCryptoDeposit(Request $request)
    {
        $user = $this->user;
        $crypto_end_time = null;
        $deposit_order = $request->session()->get('deposit_order_deus_x_pay');

        if ($user->can('auth-deposit') && $deposit_order) {
            $payment_gateway = PaymentGateway::query()->where('slug', 'deus-x-pay')->firstOrFail();
            if (array_key_exists('crypto_end_time', $deposit_order)) {
                $crypto_end_time = $deposit_order['crypto_end_time'];
                if (now()->greaterThanOrEqualTo($crypto_end_time)) {
                    abort(419);
                }
            }

            if (!$user->can('access-app-wallet')
                && array_key_exists('rec_mt_account_id', $deposit_order)) {
                $rec_mt_account_id = $deposit_order['rec_mt_account_id'];
                $mt_account = MtAccount::query()->where('id', $rec_mt_account_id)->with('MtGroup.currency')->first();
                $wallet_currency = $mt_account->MtGroup->currency->code;
            } else {
                $wallet_currency = $user->application->mainAppWallet->currency->code;
            }

            $deposit_wallet_address = $deposit_order['deposit_wallet_address'];
            $from_amount = $deposit_order['from_amount'];
            $from_currency = $deposit_order['from_currency'];
            $to_amount = $deposit_order['to_amount'];
            $to_currency = $deposit_order['to_currency'];

            return view('templates.crm.members.deposit-deus-x-pay-place-order', compact(
                'deposit_wallet_address',
                'wallet_currency',
                'from_amount',
                'from_currency',
                'to_amount',
                'to_currency',
                'payment_gateway',
                'crypto_end_time',
            ));
        }

        return view('templates.crm.members.restricted-agent-page');
    }

    public function storePlaceOrderDeusXPayCryptoDeposit(Request $request)
    {
        $user = $this->user;

        $deposit_order = $request->session()->get('deposit_order_deus_x_pay');

        abort_if(!$deposit_order, 403);

        if ($user->can('auth-deposit')) {
            $payment_gateways = PaymentGateway::query()->where('slug', 'deus-x-pay')->firstOrFail();

            if (array_key_exists('crypto_end_time', $deposit_order)) {
                $crypto_end_time = $deposit_order['crypto_end_time'];
                if (now()->greaterThanOrEqualTo($crypto_end_time)) {
                    abort(419);
                }
            }

            $to_currency = $deposit_order['to_currency'];

            $rules = [
                'tx_hash' => [
                    'required',
                    'string',
                ],
                'acknowledge_payments' => 'nullable',
            ];

            if ($to_currency == 'BTC') {
                $rules['tx_hash'][] = 'size:64';
            } elseif (
                $to_currency == 'ETH' || str_contains($to_currency, 'ERC20') || str_contains($to_currency, 'BEP20')
            ) {
                $rules['tx_hash'][] = 'regex:/^(0x)?([A-Fa-f0-9]{64})$/';
            } elseif (str_contains($to_currency, 'TRC20')) {
                $rules['tx_hash'][] = 'size:64';
            }

            $this->validate(request(), $rules);

            $paymentConfig = $deposit_order['config'] ?? null;
            $tx_hash = $request->tx_hash;
            $fund_token = $deposit_order['fund_token'];
            $deusTransactionId = $deposit_order['transaction_id'];

            $tempFund = TemporaryFund::query()
                ->withTrashed()
                ->firstWhere([
                    'user_id' => $user->id,
                    'application_id' => $user->application_id,
                    'payment_gateway_id' => $payment_gateways->id,
                    'fund_token' => $fund_token,
                ]);

            if (!$tempFund) {
                return redirect()->route('failed-deposit', $fund_token);
            }

            $newAgePayment = new DeusXPayCrypto($paymentConfig);

            $transactionResponse = $newAgePayment->getDepositTransactionStatus(
                transactionId: $deusTransactionId
            );

            $request->session()->forget('deposit_order_deus_x_pay');

            if ($transactionResponse['status'] != 'success'
                || $transactionResponse['coin'] != $to_currency
            ) {
                return redirect()->route('failed-deposit', $fund_token);
            }

            return redirect()->route('view-success-deposit');
        }

        return view('templates.crm.members.restricted-agent-page');
    }

    public function storeTronUsdtDeposit(UserPaymentRequest $request)
    {
        $user = $this->user;
        if ($user->can('auth-deposit')) {
            $validated = $request->validated();
            $slug = $validated['slug'];

            $payment_config = PaymentGatewayConfig::getPaymentGatewayConfig($slug, affiliateName: $user->application->getLeadSource());
            if ($payment_config && array_key_exists('WALLET_ADDRESS', $payment_config)) {
                $deposit_merchant_account = $payment_config['WALLET_ADDRESS'];
            } else {
                $request->session()->flash('fail', trans('content.cant_process_your_transaction'));

                return redirect()->back();
            }
            $rec_mt_account_id = $validated['mt_account'] ?? null;
            $amount = floatval($validated['amount']);

            $from_currency = 'USD';
            $to_currency = 'USDT';

            $pair_details = ExchangeRateHelper::getExchangeRate([
                'transfer_amount' => $amount,
                'from_currency' => $from_currency,
                'to_currency' => $to_currency,
            ]);

            if ($pair_details['status'] == 'success') {
                $exchange_rate = $pair_details['data']['exchange_rate'];
                $rec_amount = $pair_details['data']['net_amount'];

                Session::put('deposit_order', [
                    'payment_gateway' => $slug,
                    'deposit_wallet_address' => $deposit_merchant_account,
                    'from_currency' => $from_currency,
                    'from_amount' => $amount,
                    'origin_amount' => $amount,
                    'to_currency' => $to_currency,
                    'to_amount' => $rec_amount,
                    'exchange_rate' => $exchange_rate,
                    'rec_mt_account_id' => $rec_mt_account_id,
                    'crypto_end_time' => date('Y-m-d H:i:s', strtotime('+30 minutes', strtotime(date('Y-m-d H:i:s'))))
                ]);

                return redirect()->route('place-order-crypto-deposit');
            } else {
                ErrorLog::create([
                    'user_id' => $user->id,
                    'application_id' => $user->application_id,
                    'table_name' => 'transactions',
                    'error' => $pair_details['message'],
                    'ip_address' => ip_address(),
                    'request' => json_encode($request->request->all()),
                ]);
                $request->session()->flash('fail', trans('content.cant_transfer_now'));
            }

            return redirect()->back()->withInput();
        } else {
            return view('templates.crm.members.restricted-agent-page');
        }
    }

    public function storeTetherDeposit(UserPaymentRequest $request)
    {
        $user = $this->user;

        if ($user->can('auth-deposit')) {
            $validated = $request->validated();
            $slug = $validated['slug'];

            $payment_config = PaymentGatewayConfig::getPaymentGatewayConfig($slug, affiliateName: $user->application->getLeadSource());
            if ($payment_config && array_key_exists('WALLET_ADDRESS', $payment_config)) {
                $deposit_merchant_account = $payment_config['WALLET_ADDRESS'];
            } else {
                $request->session()->flash('fail', trans('content.cant_process_your_transaction'));

                return redirect()->back();
            }

            $rec_mt_account_id = $validated['mt_account'] ?? null;
            $amount = floatval($validated['amount']);
            $from_currency = 'USD';
            $to_currency = 'USDT';

            $pair_details = ExchangeRateHelper::getExchangeRate([
                'transfer_amount' => $amount,
                'from_currency' => $from_currency,
                'to_currency' => $to_currency,
            ]);

            if ($pair_details['status'] == 'success') {
                $exchange_rate = $pair_details['data']['exchange_rate'];
                $rec_amount = $pair_details['data']['net_amount'];

                Session::put('deposit_order', [
                    'payment_gateway' => $slug,
                    'deposit_wallet_address' => $deposit_merchant_account,
                    'from_currency' => $from_currency,
                    'from_amount' => $amount,
                    'origin_amount' => $amount,
                    'to_currency' => $to_currency,
                    'to_amount' => $rec_amount,
                    'exchange_rate' => $exchange_rate,
                    'rec_mt_account_id' => $rec_mt_account_id,
                    'crypto_end_time' => date('Y-m-d H:i:s', strtotime('+30 minutes', strtotime(date('Y-m-d H:i:s')))),
                ]);

                return redirect()->route('place-order-crypto-deposit');
            } else {
                ErrorLog::create([
                    'user_id' => $user->id,
                    'application_id' => $user->application_id,
                    'table_name' => 'transactions',
                    'error' => $pair_details['message'],
                    'ip_address' => ip_address(),
                    'request' => json_encode($request->request->all()),
                ]);
                $request->session()->flash('fail', trans('content.cant_transfer_now'));
            }

            return redirect()->back()->withInput();
        } else {
            return view('templates.crm.members.restricted-agent-page');
        }
    }

    public function storeMepspayDeposit(UserPaymentRequest $request)
    {
        $user = $this->user;
        $application_id = $user->application_id;

        if ($user->can('auth-deposit')) {
            $validated = $request->validated();
            $slug = $validated['slug'];

            $payment_config = PaymentGatewayConfig::getPaymentGatewayConfig($slug, affiliateName: $user->application->getLeadSource());
            if ($payment_config
                && array_key_exists('MERCHANT_ID', $payment_config)
                && array_key_exists('API_PASSWORD', $payment_config)
                && array_key_exists('BASE_URL', $payment_config)) {
                $deposit_merchant_account = $payment_config['MERCHANT_ID'];
                $deposit_api_password = $payment_config['API_PASSWORD'];
                $deposit_base_url = $payment_config['BASE_URL'];
            } else {
                $request->session()->flash('fail', trans('content.cant_process_your_transaction'));

                return redirect()->back();
            }

            $amount = floatval($validated['amount']);
            $currency = $validated['currency'];
            $pay_currency = Currency::query()->where('id', $currency)->value('code');
            $fund_token = generate_unique_token();
            $transactionId = uniqid(random_int(0, getrandmax()), true);
            $uniqu_id = time();

            $deposit_details = [
                'api_operation' => 'CREATE_CHECKOUT_SESSION',
                'api_password' => $deposit_api_password,
                'merchant_account' => $deposit_merchant_account,
                'base_url' => $deposit_base_url,
                'order_id' => $transactionId,
                'amount' => $amount,
                'currency' => $pay_currency,
                'user_name' => 'merchant.' . $deposit_merchant_account,
                'operation' => 'PURCHASE',
                'uniqu_id' => $uniqu_id,
            ];

            $deposit = new MepsPay();

            $deposit_fund = $deposit->deposit($deposit_details);
            $deposit_fund = json_decode($deposit_fund, true);

            if (empty($deposit_fund) || $deposit_fund['result'] == 'ERROR') {
                ErrorLog::query()->create([
                    'user_id' => $user->id,
                    'application_id' => $application_id,
                    'table_name' => 'transactions',
                    'error' => $deposit_fund['error.explanation'],
                    'ip_address' => ip_address(),
                    'request' => json_encode($request->request->all()),
                ]);

                $request->session()->flash('fail', trans('content.cant_transfer_now'));

                return redirect()->back()->withInput();
            }

            TemporaryFund::query()->create([
                'user_id' => $user->id,
                'application_id' => $application_id,
                'payment_gateway_id' => $validated['payment_gateway_id'],
                'req_amount' => $amount,
                'req_currency' => $currency,
                'fund_token' => $fund_token,
                'ip_address' => ip_address(),
                'status' => '0',
                'order_id' => $transactionId,
                'rec_mt_account_id' => $validated['mt_account'] ?? null,
                'extra_transaction_id' => $uniqu_id,
                'extra_data' => '',
            ]);

            $deposit_fund['order.id'] = $transactionId;
            $deposit_fund['order.amount'] = $amount;
            $deposit_fund['merchant_account'] = $deposit_merchant_account;
            $deposit_fund['currency'] = $pay_currency;

            return view('templates.crm.partials.post-hosted-mepspay', compact('deposit_fund'));
        } else {
            return view('templates.crm.members.restricted-agent-page');
        }
    }

    public function storeBitcoinDeposit(UserPaymentRequest $request)
    {
        $user = $this->user;

        if ($user->can('auth-deposit')) {
            $validated = $request->validated();
            $slug = $validated['slug'];

            $deposit_wallet_address = $this->getBTCWalletAddress();
            if (!$deposit_wallet_address) {
                $request->session()->flash('fail', trans('content.cant_process_your_transaction'));

                return redirect()->back();
            }

            $amount = floatval($validated['amount']);
            $from_currency = 'USD';
            $to_currency = 'BTC';

            $pair_details = ExchangeRateHelper::getExchangeRate([
                'transfer_amount' => $amount,
                'from_currency' => $from_currency,
                'to_currency' => $to_currency,
            ]);

            if ($pair_details['status'] == 'success') {
                $exchange_rate = $pair_details['data']['exchange_rate'];
                $rec_amount = $pair_details['data']['net_amount'];

                Session::put('deposit_order', [
                    'payment_gateway' => $slug,
                    'deposit_wallet_address' => $deposit_wallet_address,
                    'from_currency' => $from_currency,
                    'from_amount' => $amount,
                    'to_currency' => $to_currency,
                    'to_amount' => $rec_amount,
                    'exchange_rate' => $exchange_rate,
                    'rec_mt_account_id' => $validated['mt_account'] ?? null,
                    'crypto_end_time' => date('Y-m-d H:i:s', strtotime('+30 minutes', strtotime(date('Y-m-d H:i:s')))),
                ]);

                return redirect()->route('place-order-crypto-deposit');
            } else {
                ErrorLog::create([
                    'user_id' => $user->id,
                    'application_id' => $user->application_id,
                    'table_name' => 'transactions',
                    'error' => $pair_details['message'],
                    'ip_address' => ip_address(),
                    'request' => json_encode($request->request->all()),
                ]);
                $request->session()->flash('fail', trans('content.cant_transfer_now'));
            }

            return redirect()->back()->withInput();
        } else {
            return view('templates.crm.members.restricted-agent-page');
        }
    }

    public function storePayidDeposit(UserPaymentRequest $request)
    {
        $user = $this->user;

        if ($user->can('auth-deposit')) {
            $validated = $request->validated();

            // add transaction atta
            $file_name = null;
            if ($request->hasFile('proof_of_payment')) {
                $receipt_file = $request->file('proof_of_payment');
                $file_name = file_upload('/storage/receipts/', $receipt_file);
            }

            $fund_token = generate_unique_token();

            $temp_data = [
                'user_id' => $user->id,
                'application_id' => $user->application_id,
                'payment_gateway_id' => $validated['payment_gateway_id'],
                'req_amount' => (float) $validated['amount'],
                'req_currency' => $validated['currency'],
                'ip_address' => ip_address(),
                'status' => '0',
                'rec_mt_account_id' => $validated['mt_account'] ?? null,
                'fund_token' => $fund_token,
                'attachment' => $file_name ?? null,
                'site_bank_id' => $validated['site_bank_id'],
            ];

            TemporaryFund::query()->create($temp_data);

            return redirect(route('success-deposit', $fund_token));
        } else {
            abort(403);
        }
    }

    public function storeEthereumDeposit(UserPaymentRequest $request)
    {
        $user = $this->user;

        if ($user->can('auth-deposit')) {
            $validated = $request->validated();
            $slug = $validated['slug'];

            $payment_config = PaymentGatewayConfig::getPaymentGatewayConfig($slug);
            if ($payment_config && array_key_exists('WALLET_ADDRESS', $payment_config)) {
                $deposit_wallet_address = $payment_config['WALLET_ADDRESS'];
            } else {
                $request->session()->flash('fail', trans('content.cant_process_your_transaction'));

                return redirect()->back();
            }

            $amount = floatval($validated['amount']);
            $from_currency = 'USD';
            $to_currency = 'ETH';

            $pair_details = ExchangeRateHelper::getExchangeRate([
                'transfer_amount' => $amount,
                'from_currency' => $from_currency,
                'to_currency' => $to_currency,
            ]);

            if ($pair_details['status'] == 'success') {
                $exchange_rate = $pair_details['data']['exchange_rate'];
                $rec_amount = $pair_details['data']['net_amount'];

                Session::put('deposit_order', [
                    'payment_gateway' => $slug,
                    'deposit_wallet_address' => $deposit_wallet_address,
                    'from_currency' => $from_currency,
                    'from_amount' => $amount,
                    'origin_amount' => $amount,
                    'to_currency' => $to_currency,
                    'to_amount' => $rec_amount,
                    'exchange_rate' => $exchange_rate,
                    'rec_mt_account_id' => $validated['mt_account'] ?? null,
                    'crypto_end_time' => date('Y-m-d H:i:s', strtotime('+30 minutes', strtotime(date('Y-m-d H:i:s')))),
                ]);

                return redirect()->route('place-order-crypto-deposit');
            } else {
                ErrorLog::create([
                    'user_id' => $user->id,
                    'application_id' => $user->application_id,
                    'table_name' => 'transactions',
                    'error' => $pair_details['message'],
                    'ip_address' => ip_address(),
                    'request' => json_encode($request->request->all()),
                ]);
                $request->session()->flash('fail', trans('content.cant_transfer_now'));
            }

            return redirect()->back()->withInput();
        } else {
            return view('templates.crm.members.restricted-agent-page');
        }
    }

    public function storeLocalExchangerTransfer(UserPaymentRequest $request)
    {
        $user = $this->user;

        if ($user->can('auth-deposit')) {
            $validated = $request->validated();

            // add transaction attachment
            $file_name = null;
            if ($request->hasFile('proof_of_payment')) {
                $receipt_file = $request->file('proof_of_payment');
                $file_name = file_upload('/storage/receipts/', $receipt_file);
            }

            $fund_token = generate_unique_token();

            TemporaryFund::query()->create([
                'user_id' => $user->id,
                'application_id' => $user->application_id,
                'payment_gateway_id' => $validated['payment_gateway_id'],
                'req_amount' => (float) $validated['amount'],
                'req_currency' => $validated['from_currency'],
                'ip_address' => ip_address(),
                'status' => '0',
                'rec_mt_account_id' => $validated['mt_account'] ?? null,
                'fund_token' => $fund_token,
                'attachment' => $file_name ?? null,
            ]);

            return redirect(route('success-deposit', $fund_token));
        } else {
            abort(403);
        }
    }

    public function storeLocalBangladeshTransfer(UserPaymentRequest $request)
    {
        $user = $this->user;

        if ($user->can('auth-deposit')) {
            $validated = $request->validated();

            // add transaction attachment
            $file_name = null;
            if ($request->hasFile('proof_of_payment')) {
                $receipt_file = $request->file('proof_of_payment');
                $file_name = file_upload('/storage/receipts/', $receipt_file);
            }

            $fund_token = generate_unique_token();

            TemporaryFund::query()->create([
                'user_id' => $user->id,
                'application_id' => $user->application_id,
                'payment_gateway_id' => $validated['payment_gateway_id'],
                'req_amount' => (float) $validated['amount'],
                'req_currency' => $validated['from_currency'],
                'ip_address' => ip_address(),
                'status' => '0',
                'rec_mt_account_id' => $validated['mt_account'] ?? null,
                'fund_token' => $fund_token,
                'attachment' => $file_name ?? null,
            ]);

            return redirect(route('success-deposit', $fund_token));
        } else {
            abort(403);
        }
    }

    public function storeLocalEgyptTransfer(UserPaymentRequest $request)
    {
        $user = $this->user;

        if ($user->can('auth-deposit')) {
            $validated = $request->validated();

            // add transaction attachment
            $file_name = null;
            if ($request->hasFile('proof_of_payment')) {
                $receipt_file = $request->file('proof_of_payment');
                $file_name = file_upload('/storage/receipts/', $receipt_file);
            }

            $fund_token = generate_unique_token();

            TemporaryFund::query()->create([
                'user_id' => $user->id,
                'application_id' => $user->application_id,
                'payment_gateway_id' => $validated['payment_gateway_id'],
                'req_amount' => (float) $validated['amount'],
                'req_currency' => $validated['from_currency'],
                'ip_address' => ip_address(),
                'status' => '0',
                'rec_mt_account_id' => $validated['mt_account'] ?? null,
                'fund_token' => $fund_token,
                'attachment' => $file_name ?? null,
            ]);

            return redirect(route('success-deposit', $fund_token));
        } else {
            abort(403);
        }
    }

    public function storeNetworkPayDeposit(UserPaymentRequest $request)
    {
        $user = $this->user;

        if ($user->can('auth-deposit')) {
            $application_id = $user->application_id;
            $validated = $request->validated();

            # get payment specifications
            $slug = $validated['slug'];

            # payment method config
            $payment_config = PaymentGatewayConfig::getPaymentGatewayConfig($slug, affiliateName: $user->application->getLeadSource());

            if (!$payment_config
                || !array_key_exists('MERCHANT_ID', $payment_config)
                || !array_key_exists('API_PASSWORD', $payment_config)
                || !array_key_exists('API_USERNAME', $payment_config)
                || !array_key_exists('BASE_URL', $payment_config)) {
                $request->session()->flash('fail', trans('content.cant_process_your_transaction'));

                return redirect()->back();
            }

            $amount = floatval($validated['amount']);
            $currency = $validated['currency'];
            $pay_currency = Currency::query()->where('id', $currency)->value('code');

            $fund_token = md5($user->id . time());
            $transactionId = uniqid(rand(), true);

            if (!in_array($pay_currency, NetworkPay::$allowedCurrencies)) {
                $exchange_details = ExchangeRateHelper::getExchangeRate([
                    'transfer_amount' => $amount,
                    'from_currency' => $pay_currency,
                    'to_currency' => 'USD',
                ]);

                if ($exchange_details['status'] == 'success') {
                    $amount = $exchange_details['data']['net_amount'];
                    $pay_currency = 'USD';
                    $currency = Currency::query()->where('code', $pay_currency)->value('id');
                }
            }

            $deposit_details = [
                'fund_token' => $fund_token,
                'order_id' => $transactionId,
                'currency' => $pay_currency,
                'amount' => $amount,
                'application' => $user->application,
            ];

            $deposit = new NetworkPay($payment_config);
            $deposit_response = $deposit->deposit($deposit_details);

            if (array_key_exists('status', $deposit_response) && $deposit_response['status'] != 'success') {
                $request->session()->flash('fail', trans('content.cant_process_your_transaction'));

                return redirect()->back();
            }

            TemporaryFund::query()->create([
                'user_id' => $user->id,
                'application_id' => $application_id,
                'payment_gateway_id' => $validated['payment_gateway_id'],
                'req_amount' => $amount,
                'req_currency' => $currency,
                'fund_token' => $fund_token,
                'ip_address' => ip_address(),
                'status' => '0',
                'order_id' => $transactionId,
                'rec_mt_account_id' => $validated['mt_account'] ?? null,
            ]);

            return view('templates.crm.partials.post-hosted-network-pay', compact('deposit_response'));
        } else {
            return view('templates.crm.members.restricted-agent-page');
        }
    }

    public function storeCliqDeposit(UserPaymentRequest $request)
    {
        $user = $this->user;

        if ($user->can('auth-deposit')) {
            $validated = $request->validated();

            $file_name = null;
            if ($request->hasFile('proof_of_payment')) {
                $receipt_file = $request->file('proof_of_payment');
                $file_name = file_upload('/storage/receipts/', $receipt_file);
            }

            $fund_token = generate_unique_token();

            $temp_data = [
                'user_id' => $user->id,
                'application_id' => $user->application_id,
                'payment_gateway_id' => $validated['payment_gateway_id'],
                'req_amount' => (float) $validated['amount'],
                'req_currency' => $validated['currency'],
                'ip_address' => ip_address(),
                'status' => '0',
                'rec_mt_account_id' => $validated['mt_account'] ?? null,
                'fund_token' => $fund_token,
                'attachment' => $file_name ?? null,
                'site_bank_id' => $request->site_bank_id,
            ];

            TemporaryFund::query()->create($temp_data);

            return redirect(route('success-deposit', $fund_token));
        } else {
            abort(403);
        }
    }

    public function storePraxisDeposit(UserPaymentRequest $request)
    {
        $user = $this->user;
        if ($user->can('auth-deposit')) {
            $validated = $request->validated();

            # getting requested data
            $amount = floatval($validated['amount']);
            $currency = $validated['currency'];
            $pay_currency = Currency::query()->where('id', $currency)->first();

            $praxis = new Praxis($user);
            $redirectUrl = $praxis->generateRedirectUrl($amount, $pay_currency);

            if ($redirectUrl) {
                return redirect($redirectUrl);
            }

            $request->session()->flash('fail', trans('content.cant_process_your_transaction'));
        } else {
            $request->session()->flash('info', trans('content.cant_transfer_now'));
        }

        return redirect()->back()->withInput();
    }

    public function storeEfawateercomDeposit(UserPaymentRequest $request)
    {
        $user = $this->user;

        if ($user->can('auth-deposit')) {
            $validated = $request->validated();
            $slug = $validated['slug'];

            # getting requested data
            $amount = floatval($validated['amount']);
            $currency = $validated['currency'];

            $pay_currency = Currency::query()->where('id', $currency)->value('code');
            $paymentGateway = PaymentGateway::query()->where('slug', $slug)->firstOrFail();

            if ($pay_currency !== 'JOD') {
                $request->session()->flash('info', trans('content.cant_process_your_transaction'));
            } else {
                $eFawateercom = new Efawateercom($paymentGateway, $user);
                $eFawateercom->generateBill($amount, $currency, $user);

                Session::put('deposit_order', [
                    'payment_gateway' => $slug,
                    'amount' => $amount,
                    'currency' => $pay_currency,
                ]);

                return redirect()->route('efawateercom-bill');
            }
        } else {
            $request->session()->flash('info', trans('content.cant_process_your_transaction'));
        }

        return redirect()->back();
    }

    public function storeCellulantDeposit(UserPaymentRequest $request)
    {
        $user = $this->user;

        $doRedirectBack = function ($message = null) use ($request) {
            $request->session()->flash('fail', $message ?? trans('content.cant_process_your_transaction'));

            return redirect()->back();
        };

        if ($user->can('auth-deposit')) {
            $validated = $request->validated();
            $slug = $validated['slug'];

            # payment method config
            $payment_config = PaymentGatewayConfig::getPaymentGatewayConfig($slug, affiliateName: $user->application->getLeadSource());
            $currency = $validated['currency'];

            if (!$payment_config
                || !array_key_exists('SERVICE_CODE', $payment_config)
                || !array_key_exists('CLIENT_CODE', $payment_config)
                || !array_key_exists('IV_KEY', $payment_config)
                || !array_key_exists('SECRET_KEY', $payment_config)
                || !array_key_exists('ACCESS_KEY', $payment_config)
                || !array_key_exists('CLIENT_ID', $payment_config)
                || !array_key_exists('CLIENT_SECRET', $payment_config)
                || !array_key_exists('END_POINT', $payment_config)) {
                return $doRedirectBack();
            }

            $currencyCode = Currency::query()->where('id', $currency)->value('code');

            if (!isset(Cellulant::$countries[$currencyCode])) {
                return $doRedirectBack(trans('content.cant_process_your_transaction'));
            }

            $payment_config['REQUEST_CURRENCY_CODE'] = $currencyCode;

            $cellulant = new Cellulant($payment_config);
            $cellulant->setCountry(Cellulant::$countries[$currencyCode]);
            $cellulant->setCurrency($currencyCode);
            $redirectUrl = $cellulant->expressCheckout();

            if ($redirectUrl === false) {
                return $doRedirectBack();
            }

            $tempData = [
                'user_id' => $user->id,
                'application_id' => $user->application_id,
                'payment_gateway_id' => $validated['payment_gateway_id'],
                'req_amount' => floatval($validated['amount']),
                'req_currency' => $currency,
                'ip_address' => ip_address(),
                'fund_token' => $cellulant->getAccountNumber(),
                'order_id' => $cellulant->getMerchantTransactionId(),
                'rec_mt_account_id' => $validated['mt_account'] ?? null,
                'status' => '0',
            ];

            TemporaryFund::query()->create($tempData);

            return redirect($redirectUrl);
        } else {
            return view('templates.crm.members.restricted-agent-page');
        }
    }

    public function storeIpayDeposit(UserPaymentRequest $request)
    {
        $user = $this->user;

        if ($user->can('auth-deposit')) {
            $validated = $request->validated();
            $slug = $validated['slug'];

            // check if account already exists
            $phone_number = $validated['phone_number'];

            $payment_config = PaymentGatewayConfig::getPaymentGatewayConfig($slug, affiliateName: $user->application->getLeadSource());
            if ($payment_config
                && array_key_exists('IPAY_HASH_KEY', $payment_config)
                && array_key_exists('IPAY_VENDOR_ID', $payment_config)
                && array_key_exists('IPAY_BASE_URL', $payment_config)) {
                $hash_key = $payment_config['IPAY_HASH_KEY'];
                $vendor_id = $payment_config['IPAY_VENDOR_ID'];
                $redirect_url = $payment_config['IPAY_BASE_URL'];
            } else {
                $request->session()->flash('fail', trans('content.cant_process_your_transaction'));

                return redirect()->back();
            }

            $amount = floatval($validated['amount']);
            $currency = $validated['currency'];
            $rec_mt_account_id = $validated['mt_account'] ?? null;

            // preparing data
            $pay_currency_code = Currency::query()->where('id', $currency)->value('code');
            $order_id = 'ipay' . time();

            $fund_token = generate_unique_token();

            /*
            crl: This parameter holds the value of the URL on your server to which iPay will send back payment processing data to.
            Please note that the call back URL parameter is ONLY required if the cURL parameter (crl) is set to zero (0), meaning that you want a browser redirect back to your website.
            crl=0 for http/https call back
            crl=1 for a data stream of comma separated values
            crl=2 for a json data stream.

            cst: The customer email notification flag of value 1 or 0.
            (Set to “1” By Default to allow customer to receive txn notifications from iPay for online txns)

             */
            $data = [
                'live' => is_local_env() ? '0' : '1',
                'oid' => $order_id, //order Id
                'inv' => $order_id, //invoice id
                'ttl' => $amount, //total
                'tel' => $phone_number, //phone
                'eml' => $validated['email'], //email
                'vid' => $vendor_id, //vendor id
                'curr' => $pay_currency_code, //currency
                'p1' => $order_id, //order id as optional parameter
                'p2' => $fund_token, //fund token as optional parameter
                'p3' => '', //optional parameter
                'p4' => '', //optional parameter
                'cbk' => route('ipay-status-check'), //webhook
                'lbk' => route('view-success-deposit'), //redirect_url
                'cst' => '1',
                'crl' => '2',
                'autopay' => '1',
            ];

            $data_string = implode('', [
                $data['live'], $data['oid'], $data['inv'], $data['ttl'], $data['tel'],
                $data['eml'], $data['vid'], $data['curr'],
                $data['p1'], $data['p2'], $data['p3'], $data['p4'],
                $data['cbk'], $data['cst'], $data['crl']
            ]);

            $data['hsh'] = hash_hmac('sha1', $data_string, $hash_key);

            TemporaryFund::query()->create([
                'user_id' => $user->id,
                'application_id' => $user->application_id,
                'payment_gateway_id' => $validated['payment_gateway_id'],
                'req_amount' => $amount,
                'req_currency' => $currency,
                'ip_address' => ip_address(),
                'fund_token' => $fund_token,
                'rec_mt_account_id' => $rec_mt_account_id,
                'status' => '0',
                'order_id' => $order_id,
            ]);

            // redirect to start fund
            return view('templates.crm.partials.post-redirect', compact('data', 'redirect_url'));
        } else {
            return view('templates.crm.members.restricted-agent-page');
        }
    }

    public function storeThunderxInstantDeposit(UserPaymentRequest $request)
    {
        $user = $this->user;
        $application_id = $user->application_id;

        if ($user->can('auth-deposit')) {
            $validated = $request->validated();
            $slug = $validated['slug'];

            $payment_config = PaymentGatewayConfig::getPaymentGatewayConfig($slug, affiliateName: $user->application->getLeadSource());
            if ($payment_config
                && array_key_exists('AUTH_USERNAME', $payment_config)
                && array_key_exists('AUTH_PASSWORD', $payment_config)
                && array_key_exists('TXPAY_ID', $payment_config)
                && array_key_exists('BASE_URL', $payment_config)) {
                $txpUsername = $payment_config['AUTH_USERNAME'];
                $txpPassword = $payment_config['AUTH_PASSWORD'];
                $txpId = $payment_config['TXPAY_ID'];
                $deposit_base_url = $payment_config['BASE_URL'];
            } else {
                $request->session()->flash('fail', trans('content.cant_process_your_transaction'));

                return redirect()->back();
            }

            $amount = floatval($validated['amount']);
            $currency = $validated['currency'];
            $rec_mt_account_id = $validated['mt_account'] ?? null;

            $details = ExchangeRateHelper::getExchangeRate([
                'transfer_amount' => $amount,
                'from_currency' => 'USD',
                'to_currency' => $currency,
            ]);

            $net_amount = number_format($details['data']['net_amount'], 4, '.', '');

            # preparing data
            $pay_currency_id = Currency::query()->where('code', $currency)->value('id');
            $order_id = $slug . time();

            $fund_token = generate_unique_token();

            $wallet_account_number = '0000';
            if ($rec_mt_account_id) {
                $wallet_account_number = MtAccount::query()->where('id', $rec_mt_account_id)->pluck('login')->first();
            } else {
                $wallet_account_number = $user->application->appWallet?->first()->getAppWalletId();
            }

            $data = [
                'transaction_code' => $order_id,
                'auth_username' => $txpUsername,
                'auth_password' => md5($txpPassword),
                'txpay_id' => $txpId,
                'account_number' => $wallet_account_number,
                'person_name' => $user->getUserHolderName(),
                'person_email' => $user->email,
                'person_phone' => $user->phone,
                'deposit_amount' => $net_amount,
                'currency' => $currency,
                'callback_url' => route('view-success-deposit'),
                'trace_id' => $fund_token,
            ];
            $redirect_url = $deposit_base_url;

            // add temp fund
            TemporaryFund::query()->create([
                'user_id' => $user->id,
                'application_id' => $user->application_id,
                'payment_gateway_id' => $validated['payment_gateway_id'],
                'req_amount' => $net_amount,
                'req_currency' => $pay_currency_id,
                'ip_address' => ip_address(),
                'fund_token' => $fund_token,
                'rec_mt_account_id' => $rec_mt_account_id,
                'status' => '0',
                'order_id' => $order_id,
            ]);

            // redirect to start fund
            return view('templates.crm.partials.post-redirect', compact('data', 'redirect_url'));
        } else {
            return view('templates.crm.members.restricted-agent-page');
        }
    }

    public function storeThunderxQRDeposit(UserPaymentRequest $request)
    {
        $user = $this->user;
        $application_id = $user->application_id;

        if ($user->can('auth-deposit')) {
            $validated = $request->validated();
            $slug = $validated['slug'];

            $payment_config = PaymentGatewayConfig::getPaymentGatewayConfig($slug, affiliateName: $user->application->getLeadSource());
            if ($payment_config
                && array_key_exists('AUTH_USERNAME', $payment_config)
                && array_key_exists('AUTH_PASSWORD', $payment_config)
                && array_key_exists('TXPAY_ID', $payment_config)
                && array_key_exists('BASE_URL', $payment_config)) {
                $txpUsername = $payment_config['AUTH_USERNAME'];
                $txpPassword = $payment_config['AUTH_PASSWORD'];
                $txpId = $payment_config['TXPAY_ID'];
                $deposit_base_url = $payment_config['BASE_URL'];
            } else {
                $request->session()->flash('fail', trans('content.cant_process_your_transaction'));

                return redirect()->back();
            }

            $amount = floatval($validated['amount']);
            $currency = $validated['currency'];
            $rec_mt_account_id = $validated['mt_account'] ?? null;

            $details = ExchangeRateHelper::getExchangeRate([
                'transfer_amount' => $amount,
                'from_currency' => 'USD',
                'to_currency' => $currency,
            ]);

            $net_amount = number_format($details['data']['net_amount'], 4, '.', '');

            // preparing data
            $pay_currency_id = Currency::query()->where('code', $currency)->value('id');
            $order_id = $slug . time();

            $fund_token = generate_unique_token();

            $wallet_account_number = '0000';
            if ($rec_mt_account_id) {
                $wallet_account_number = MtAccount::query()->where('id', $rec_mt_account_id)->pluck('login')->first();
            } else {
                $wallet_account_number = $user->application->appWallet?->first()->getAppWalletId();
            }

            $data = [
                'transaction_code' => $order_id,
                'auth_username' => $txpUsername,
                'auth_password' => md5($txpPassword),
                'txpay_id' => $txpId,
                'account_number' => $wallet_account_number,
                'person_name' => $user->getUserHolderName(),
                'person_email' => $user->email,
                'person_phone' => $user->phone,
                'deposit_amount' => $net_amount,
                'currency' => $currency,
                'callback_url' => route('view-success-deposit'),
                'trace_id' => $fund_token,
            ];
            $redirect_url = $deposit_base_url;

            // add temp fund
            TemporaryFund::query()->create([
                'user_id' => $user->id,
                'application_id' => $user->application_id,
                'payment_gateway_id' => $validated['payment_gateway_id'],
                'req_amount' => $net_amount,
                'req_currency' => $pay_currency_id,
                'ip_address' => ip_address(),
                'fund_token' => $fund_token,
                'rec_mt_account_id' => $rec_mt_account_id,
                'status' => '0',
                'order_id' => $order_id,
            ]);

            // redirect to start fund
            return view('templates.crm.partials.post-redirect', compact('data', 'redirect_url'));
        } else {
            return view('templates.crm.members.restricted-agent-page');
        }
    }

    public function storeInteracDeposit(UserPaymentRequest $request)
    {
        $user = $this->user;
        $application_id = $user->application_id;

        if ($user->can('auth-deposit')) {
            $validated = $request->validated();
            $slug = $validated['slug'];

            $payment_config = PaymentGatewayConfig::getPaymentGatewayConfig($slug, affiliateName: $user->application->getLeadSource());
            if ($payment_config
                && array_key_exists('HEXO_INTERAC_SHOP_ID', $payment_config)
                && array_key_exists('HEXO_INTERAC_SECRET_KEY', $payment_config)
                && array_key_exists('HEXO_INTERAC_GATEWAY_BASE', $payment_config)) {
                $shop_id = $payment_config['HEXO_INTERAC_SHOP_ID'];
                $secret_key = $payment_config['HEXO_INTERAC_SECRET_KEY'];
                $gateway_base = $payment_config['HEXO_INTERAC_GATEWAY_BASE'];
            } else {
                $request->session()->flash('fail', trans('content.cant_process_your_transaction'));

                return redirect()->back();
            }

            $currency = $validated['currency'];
            $pay_currency_code = Currency::query()->where('id', $currency)->value('code');
            $amount = floatval($validated['amount']);

            $fund_token = generate_unique_token();
            $order_id = 'interac-' . time() ;

            $custom_data = [
                'login_id' => (string) $user->application_id,
                'first_name' => $user->first_name,
                'last_name' => $user->last_name,
                'email' => $user->email,
                'fund_token' => $fund_token,
                'channel' => 'CPI',
                'phone' => $user->phone,
            ];

            $api = new HexoPay($slug, $shop_id, $secret_key, $gateway_base);
            $payment_result = $api->getInteracPaymentToken($amount, $pay_currency_code, $order_id, $custom_data);

            if (!empty($payment_result)
                && isset($payment_result->transaction->status)
                && $payment_result->transaction->status == 'pending') {
                if (isset($payment_result->transaction->form->action)) {
                    $pay_currency = Currency::query()->where('code', $pay_currency_code)->value('id');

                    TemporaryFund::query()->create([
                        'user_id' => $user->id,
                        'application_id' => $application_id,
                        'payment_gateway_id' => $validated['payment_gateway_id'],
                        'req_amount' => $amount,
                        'req_currency' => $pay_currency,
                        'fund_token' => $fund_token,
                        'ip_address' => ip_address(),
                        'status' => '0',
                        'order_id' => $order_id,
                        'extra_data' => '',
                    ]);

                    $payment_url = $payment_result->transaction->form->action;
                    $request_params = $payment_result->transaction->form->fields;
                    $interac_request_param = '?';
                    foreach ($request_params as $param) {
                        $interac_request_param = $interac_request_param . $param->name . '=' . $param->value . '&';
                    }
                    $payment_url .= rtrim($interac_request_param, '&');

                    return redirect()->to($payment_url);
                } else {
                    report_error([
                        'error' => isset($payment_result->payment) ? $payment_result->payment : null,
                        'table_name' => __FUNCTION__,
                        'line' => __LINE__,
                    ]);

                    $request->session()->flash('fail', trans('content.cant_transfer_now'));

                    return redirect()->back()->withInput();
                }
            } else {
                report_error([
                    'error' => $payment_result->message ?? null,
                    'table_name' => __FUNCTION__,
                    'line' => __LINE__,
                ]);

                $request->session()->flash('fail', trans('content.cant_transfer_now'));

                return redirect()->back()->withInput();
            }
        } else {
            return view('templates.crm.members.restricted-agent-page');
        }
    }

    public function storeNewMepsDeposit(UserPaymentRequest $request)
    {
        $user = $this->user;

        $application_id = $user->application_id;
        if ($user->can('auth-deposit')) {
            $validated = $request->validated();
            $slug = $validated['slug'];

            # payment method config
            $payment_config = PaymentGatewayConfig::getPaymentGatewayConfig($slug, affiliateName: $user->application->getLeadSource());

            if (!$payment_config
                || !array_key_exists('MERCHANT_ID', $payment_config)
                || !array_key_exists('API_PASSWORD', $payment_config)
                || !array_key_exists('BASE_URL', $payment_config)) {
                $request->session()->flash('fail', trans('content.cant_process_your_transaction'));

                return redirect()->back();
            }

            $amount = floatval($validated['amount']);
            $currency = $validated['currency'];
            $pay_currency = Currency::query()->where('id', $currency)->value('code');

            $rec_mt_account_id = $validated['mt_account'] ?? null;
            $fund_token = generate_unique_token();
            $transactionId = uniqid(random_int(0, getrandmax()), true);
            if (!in_array($pay_currency, NewMepsPay::$allowedCurrencies)) {
                $exchange_details = ExchangeRateHelper::getExchangeRate([
                    'transfer_amount' => $amount,
                    'from_currency' => $pay_currency,
                    'to_currency' => 'USD',
                ]);

                if ($exchange_details['status'] == 'success') {
                    $amount = $exchange_details['data']['net_amount'];
                    $pay_currency = 'USD';
                    $currency = Currency::query()->where('code', $pay_currency)->value('id');
                }
            }

            $deposit = new NewMepsPay($payment_config);

            $deposit_fund = $deposit->deposit(
                user: $user,
                data: [
                    'transaction_id' => $transactionId,
                    'currency' => $pay_currency,
                    'amount' => $amount,
                ]
            );

            if (!$deposit_fund) {
                $request->session()->flash('fail', trans('content.cant_process_your_transaction'));

                return redirect()->back();
            }

            TemporaryFund::query()->create([
                'user_id' => $user->id,
                'application_id' => $application_id,
                'payment_gateway_id' => $validated['payment_gateway_id'],
                'req_amount' => $amount,
                'req_currency' => $currency,
                'fund_token' => $fund_token,
                'ip_address' => ip_address(),
                'status' => '0',
                'order_id' => $transactionId,
                'rec_mt_account_id' => $rec_mt_account_id,
            ]);

            return redirect($deposit_fund->redirect_url);
        } else {
            return view('templates.crm.members.restricted-agent-page');
        }
    }

    public function storeOrangeDeposit(UserPaymentRequest $request)
    {
        $user = $this->user;

        if ($user->can('auth-deposit')) {
            # get payment specifications
            $validated = $request->validated();

            $pay_currency = Currency::query()->where('id', $validated['currency'])->first();
            $otp = $validated['otp'] ?? null;

            $data = [
                'user' => $user,
                'amount' => floatval($validated['amount']),
                'currency' => $pay_currency,
                'alias' => $validated['alias'],
                'otp' => $otp ,
            ];

            $orange_money = new OrangeMoney($data);

            if ($otp) {
                $authorize = $orange_money->confirmOtp();
                if ($authorize) {
                    return redirect()->route('view-success-deposit');
                }
            } else {
                $authorize = $orange_money->authorizePayment();
                if (is_array($authorize) && array_key_exists('isSuccess', $authorize) && $authorize['isSuccess']) {
                    session()->put('otp_timer', time() + 60);
                    session()->flash('show_otp', true);

                    return redirect()->back()->withInput();
                }
            }

            $request->session()->flash('fail', $authorize['errorDescription'] ?? trans('content.cant_process_your_transaction'));
        } else {
            $request->session()->flash('info', trans('content.cant_transfer_now'));
        }

        return redirect()->back();
    }

    public function storeMPesapayDeposit(UserPaymentRequest $request)
    {
        $user = $this->user;
        $application_id = $user->application_id;
        if ($user->can('auth-deposit')) {
            $validated = $request->validated();
            $slug = $validated['slug'];

            $payment_gateway = PaymentGateway::query()->where('slug', $slug)->firstOrFail();

            $app_payment_gateway = $user->application->appPaymentGateway()
                ->where('payment_gateway_id', $payment_gateway->id)
                ->where('account_number', $validated['phone_number'])
                ->first();

            # payment method config
            $payment_config = PaymentGatewayConfig::getPaymentGatewayConfig($slug, affiliateName: $user->application->getLeadSource());
            if (!$payment_config
                || !array_key_exists('CLIENT_CODE_C2B', $payment_config)
                || !array_key_exists('PASS_KEY', $payment_config)
                || !array_key_exists('CLIENT_KEY_C2B', $payment_config)
                || !array_key_exists('SECRET_KEY_C2B', $payment_config)
                || !array_key_exists('BASE_URL', $payment_config)) {
                $request->session()->flash('fail', trans('content.cant_process_your_transaction'));

                return redirect()->back();
            }

            # getting requested data
            $currency = $validated['currency'];
            $rec_mt_account_id = $validated['mt_account'] ?? null;

            # preparing data
            $account_number = 'm-pesa-ingot-' . time() . '-' . Str::random();
            $amount = floatval($validated['amount']);

            $mpesaPay = new MPesaPay($payment_config);
            $isAuthenticated = $mpesaPay->authentication(path: 'c2b');
            if (!$isAuthenticated) {
                $request->session()->flash('fail', trans('content.cant_process_your_transaction'));

                return redirect()->back()->withInput();
            }

            $response = $mpesaPay->sendPayBillOnline($validated['phone_number'], $validated['amount'], $account_number);
            if (!$response) {
                $request->session()->flash('fail', trans('content.cant_process_your_transaction'));

                return redirect()->back()->withInput();
            }

            if (!isset($response['MerchantRequestID'], $response['CheckoutRequestID'])
                || (isset($response['ResponseCode']) && !in_array($response['ResponseCode'], MPesaPay::$approvedStatues))) {
                return redirect()->route('view-failed-deposit');
            }

            $temp_data = [
                'user_id' => $user->id,
                'application_id' => $application_id,
                'payment_gateway_id' => $validated['payment_gateway_id'],
                'req_amount' => $amount,
                'req_currency' => $currency,
                'ip_address' => ip_address(),
                'rec_mt_account_id' => $rec_mt_account_id,
                'fund_token' => $response['MerchantRequestID'],
                'order_id' => $response['CheckoutRequestID'],
                'status' => '0',
            ];

            if ($app_payment_gateway) {
                $temp_data['app_payment_id'] = $app_payment_gateway->id;
            } else {
                $temp_data['extra_data'] = [
                    'account_number' => $validated['phone_number'],
                ];
            }

            # add temp fund
            TemporaryFund::query()->create($temp_data);

            return redirect()->route('view-success-deposit');
        } else {
            return view('templates.crm.members.restricted-agent-page');
        }
    }

    public function resetGatetopayDeposit()
    {
        Session::forget('g2p_deposit_order');

        Session::forget('show_otp');

        return redirect()->route('deposit-fund', 'gate-to-pay');
    }

    public function storeGatetopayDeposit(UserPaymentRequest $request)
    {
        $user = $this->user;

        if (!$user->can('auth-deposit')) {
            return view('templates.crm.members.restricted-agent-page');
        }

        $doReturnBack = function ($message = null, $state = 'fail') use ($request) {
            $request->session()->flash($state, $message ?? trans('content.cant_process_your_transaction'));

            return redirect()->back()->withInput();
        };

        $validated = $request->validated();
        $slug = $validated['slug'];

        $paymentConfig = PaymentGatewayConfig::getPaymentGatewayConfig($slug, affiliateName: $user->application->getLeadSource());
        $rec_mt_account_id = $validated['mt_account'] ?? null;
        if (empty($paymentConfig)
            || !array_key_exists('BASE_URL', $paymentConfig)
            || !array_key_exists('APP_ID', $paymentConfig)
            || !array_key_exists('PUBLIC_KEY', $paymentConfig)
        ) {
            return $doReturnBack();
        }

        $currencyCode = Currency::query()->where('id', $validated['currency'])->value('code');
        if (!$currencyCode) {
            return $doReturnBack(__('content.cannot_complete_process_invalid_currency'));
        }

        $fund_token = generate_unique_token();
        $order_id = $slug . time();
        $expiryDate = $validated['month'] . '/' . $validated['year'];
        $amount = $validated['amount'];
        $otp = $validated['otp'] ?? null;

        $gateToPay = new GateToPay();
        $gateToPay->setCardId($validated['card_id']);
        $gateToPay->setCustomerId($user->application_id);
        $gateToPay->setAppId($paymentConfig['APP_ID']);
        $gateToPay->setBaseUrl($paymentConfig['BASE_URL']);
        $gateToPay->setPublicKey($paymentConfig['PUBLIC_KEY']);
        $gateToPay->setCurrencyCode($currencyCode);
        $gateToPay->setCardExpiryDate($expiryDate);
        $gateToPay->setAmount($amount);
        $gateToPay->setOtp($otp);
        $gateToPay->setReferenceTransactionId($fund_token);
        $isDeposited = $gateToPay->depositAPI();

        // handle any error from api`s
        if (!empty($gateToPay->getErrorsBag())) {
            PaymentMethodWebhookLog::query()->create([
                'payment_gateway_id' => $validated['payment_gateway_id'],
                'response' => [
                    'request' => $gateToPay->getErrorsBag(),
                    'header' => request()->headers->all(),
                    'method' => request()->method(),
                    'type' => 'error',
                ],
            ]);

            return $doReturnBack($gateToPay->getErrorsBag()['description']);
        }

        // check if user request to get opt
        if (empty($request->get('otp'))) {
            Session::put('show_otp', true);

            Session::put('g2p_deposit_order', [
                'amount' => $validated['amount'],
                'currency' => $validated['currency'],
                'card_id' => $validated['card_id'],
                'month' => $validated['month'],
                'year' => $validated['year'],
            ]);

            return redirect()->back()->withInput();
        }

        Session::forget('show_otp');

        if (!isset($isDeposited['transactionId'])) {
            return $doReturnBack();
        }

        // validate the payment if was created
        $paymentResponse = $gateToPay->inquireTransaction($isDeposited['transactionId']);

        PaymentMethodWebhookLog::query()->create([
            'payment_gateway_id' => $validated['payment_gateway_id'],
            'response' => [
                'request' => $paymentResponse,
                'header' => request()->headers->all(),
                'method' => request()->method(),
                'type' => 'validate',
            ],
        ]);

        $tempFund = TemporaryFund::query()->create([
            'user_id' => $user->id,
            'application_id' => $user->application_id,
            'payment_gateway_id' => $validated['payment_gateway_id'],
            'req_amount' => $validated['amount'],
            'req_currency' => $validated['currency'],
            'ip_address' => ip_address(),
            'fund_token' => $fund_token,
            'rec_mt_account_id' => $rec_mt_account_id,
            'status' => '0',
            'order_id' => $order_id,
            'extra_transaction_id' => $isDeposited['transactionId'],
        ]);

        if ($isDeposited && $paymentResponse) {
            TransactionHelper::approve($tempFund);

            return redirect()->route('view-success-deposit');
        }

        TransactionHelper::reject($tempFund);

        Session::forget('g2p_deposit_order');

        return redirect()->route('view-failed-deposit');
    }

    public function storeHelp2payDeposit(UserPaymentRequest $request)
    {
        $user = $this->user;

        if ($user->can('auth-deposit')) {
            $validated = $request->validated();
            $slug = $validated['slug'];

            $account_number = $validated['account_number'];
            $app_payment_bank = $user->application->appPaymentBank->where('account_number', $account_number)->first();

            $currency = $validated['currency'];

            $payment_config = PaymentGatewayConfig::getPaymentGatewayConfig($slug, affiliateName: $user->application->getLeadSource());
            if ($payment_config
                && array_key_exists('BASE_URL', $payment_config)
                && array_key_exists('MERCHANT_ID', $payment_config)
                && array_key_exists('SECURITY_CODE', $payment_config)) {
                $redirect_url = $payment_config['BASE_URL'];
                $deposit_security_code = $payment_config['SECURITY_CODE'];
                $deposit_merchant_id = $payment_config['MERCHANT_ID'];
            } else {
                $request->session()->flash('fail', trans('content.cant_process_your_transaction'));

                return redirect()->back();
            }

            $requested_amt = $validated['amount'];
            $pair_details = ExchangeRateHelper::getExchangeRate([
                'transfer_amount' => $requested_amt,
                'from_currency' => 'USD',
                'to_currency' => $currency,
            ]);

            if ($pair_details['status'] != 'success') {
                $request->session()->flash('fail', trans('content.cant_process_your_transaction'));

                return redirect()->back();
            }

            $net_amount = $pair_details['data']['net_amount'];
            $amount = number_format($net_amount, 4, '.', '');

            $deposit_currency_id = Currency::query()->where('code', $currency)->value('id');
            $rec_mt_account_id = $validated['mt_account'] ?? null;
            $beneficiary_name = $validated['beneficiary_name'] ?? null;
            $bank_name = $validated['bank_name'] ?? null;
            $fund_token = generate_unique_token();
            $transaction_id = 'INGOT-HELP2PAY-' . time();

            $deposit = new Help2Pay();
            $deposit->setApiCredentials($deposit_merchant_id, $deposit_security_code);
            $deposit_details = [
                'amount' => number_format($amount, 2, '.', ''),
                'bank_name' => $bank_name,
                'currency' => $currency,
                'front_url' => route('help2pay-front'),
                'back_url' => route('help2pay-transaction'),
                'merchent_ref' => $transaction_id,
            ];
            $data = $deposit->initiateDeposit($deposit_details);

            $temp_data = [
                'user_id' => $user->id,
                'application_id' => $user->application_id,
                'payment_gateway_id' => $validated['payment_gateway_id'],
                'req_amount' => $amount,
                'req_currency' => $deposit_currency_id,
                'ip_address' => ip_address(),
                'status' => '0',
                'rec_mt_account_id' => $rec_mt_account_id,
                'fund_token' => $fund_token,
                'extra_transaction_id' => $transaction_id,
                'rec_amount' => $requested_amt,
                'rec_currency' => Currency::query()->where('code', 'USD')->value('id') ?? null,
            ];

            if ($app_payment_bank) {
                $temp_data['app_payment_id'] = $app_payment_bank->id;
            } else {
                $temp_data['extra_data'] = [
                    'account_number' => $account_number,
                    'bank_name' => $bank_name,
                    'beneficiary_name' => $beneficiary_name,
                    'account_currency' => $deposit_currency_id,
                ];
            }
            TemporaryFund::query()->create($temp_data);

            return view('templates.crm.partials.post-redirect', compact('data', 'redirect_url'));
        } else {
            return view('templates.crm.members.restricted-agent-page');
        }
    }

    public function storeMetaMaskDeposit(UserPaymentRequest $request)
    {
        $user = $this->user;

        if ($user->can('auth-deposit')) {
            $validated = $request->validated();
            $slug = $validated['slug'];

            $payment_config = PaymentGatewayConfig::getPaymentGatewayConfig($slug, affiliateName: $user->application->getLeadSource());
            if (!$payment_config || !array_key_exists('WALLET_ADDRESS', $payment_config)) {
                $request->session()->flash('fail', trans('content.cant_process_your_transaction'));

                return redirect()->back();
            }

            $depositAccount = $payment_config['WALLET_ADDRESS'];
            $rec_mt_account_id = $validated['mt_account'] ?? null;
            $amount = floatval($validated['amount']);
            $from_currency = 'USD';
            $to_currency = 'USDT';

            $pair_details = ExchangeRateHelper::getExchangeRate([
                'transfer_amount' => $amount,
                'from_currency' => $from_currency,
                'to_currency' => $to_currency,
            ]);

            if ($pair_details['status'] != 'success') {
                ErrorLog::query()->create([
                    'user_id' => $user->id,
                    'application_id' => $user->application_id,
                    'table_name' => 'transactions',
                    'error' => $pair_details['message'],
                    'ip_address' => ip_address(),
                    'request' => json_encode($request->request->all()),
                ]);

                $request->session()->flash('fail', trans('content.cant_transfer_now'));

                return redirect()->back()->withInput();
            }

            $exchange_rate = $pair_details['data']['exchange_rate'];
            $rec_amount = $pair_details['data']['net_amount'];

            Session::put('deposit_order', [
                'payment_gateway' => $slug,
                'deposit_wallet_address' => $depositAccount,
                'config' => $payment_config,
                'from_currency' => $from_currency,
                'from_amount' => $amount,
                'to_currency' => $to_currency,
                'to_amount' => $rec_amount,
                'exchange_rate' => $exchange_rate,
                'rec_mt_account_id' => $rec_mt_account_id,
                'crypto_end_time' => date('Y-m-d H:i:s', strtotime('+30 minutes', strtotime(date('Y-m-d H:i:s')))),
            ]);

            return redirect()->route('place-order-crypto-deposit');
        } else {
            return view('templates.crm.members.restricted-agent-page');
        }
    }

    public function storePolipayDeposit(UserPaymentRequest $request)
    {
        $user = $this->user;

        if ($user->can('auth-deposit')) {
            $validated = $request->validated();
            $slug = $validated['slug'];

            $payment_config = PaymentGatewayConfig::getPaymentGatewayConfig($slug, affiliateName: $user->application->getLeadSource());
            if ($payment_config
                && array_key_exists('BASE_URL', $payment_config)
                && array_key_exists('MERCHANT_CODE', $payment_config)
                && array_key_exists('AUTHENTICATION_CODE', $payment_config)) {
                $deposit_base_url = $payment_config['BASE_URL'];
                $deposit_merchant_code = $payment_config['MERCHANT_CODE'];
                $deposit_authentication_code = $payment_config['AUTHENTICATION_CODE'];
            } else {
                $request->session()->flash('fail', trans('content.cant_process_your_transaction'));

                return redirect()->back();
            }

            // getting requested data
            $amount = floatval($validated['amount']);
            $currency = $validated['currency'];
            $rec_mt_account_id = $validated['mt_account'] ?? null;

            $pay_currency = Currency::query()->where('id', $currency)->value('code');
            $fund_token = generate_unique_token();
            $transaction_id = 'INGOT-POLIPAY-' . time();

            $deposit_details = [
                'base_url' => $deposit_base_url,
                'merchent_code' => $deposit_merchant_code,
                'authentication_code' => $deposit_authentication_code,
                'amount' => $amount,
                'currency_code' => $pay_currency,
                'merchant_reference' => $transaction_id,
                'merchant_homepage_url' => http_host_name(),
                'success_url' => route('polipay-callback', $fund_token),
                'notification_url' => route('polipay-transaction'),
                'failure_url' => route('failed-deposit', $fund_token),
                'cancellation_url' => route('failed-deposit', $fund_token),
            ];

            $deposit = new PoliPay();
            $deposit->setApiCredentials($deposit_base_url, $deposit_merchant_code, $deposit_authentication_code);
            $deposit_fund = $deposit->initiateDeposit($deposit_details);
            $deposit_fund = json_decode($deposit_fund, true);

            if ($deposit_fund['status'] == 'success') {
                $deposit_data = $deposit_fund['data'];
                $redirect_url = $deposit_data['NavigateURL'];
                $transactionRefNo = $deposit_data['TransactionRefNo'];

                // add temp fund
                $temp_data = [
                    'user_id' => $user->id,
                    'application_id' => $user->application_id,
                    'payment_gateway_id' => $validated['payment_gateway_id'],
                    'req_amount' => $amount,
                    'req_currency' => $currency,
                    'ip_address' => ip_address(),
                    'fund_token' => $fund_token,
                    'order_id' => $transaction_id,
                    'rec_mt_account_id' => $rec_mt_account_id,
                    'extra_transaction_id' => $transactionRefNo,
                    'status' => '0',
                ];

                TemporaryFund::query()->create($temp_data);

                if ($redirect_url) {
                    return redirect($redirect_url);
                } else {
                    $request->session()->flash('fail', trans('content.cant_transfer_now'));

                    return redirect()->back()->withInput();
                }
            } else {
                ErrorLog::create([
                    'user_id' => $user->id,
                    'application_id' => $user->application_id,
                    'table_name' => 'transactions',
                    'error' => $deposit_fund['message'],
                    'ip_address' => ip_address(),
                    'request' => json_encode($request->request->all()),
                ]);

                $request->session()->flash('fail', trans('content.cant_transfer_now'));

                return redirect()->back()->withInput();
            }
        } else {
            return view('templates.crm.members.restricted-agent-page');
        }
    }

    public function storePayspaceDeposit(UserPaymentRequest $request)
    {
        $user = $this->user;

        if ($user->can('auth-deposit')) {
            $validated = $request->validated();
            $slug = $validated['slug'];

            $app_payment_gateway = $user->application->appPaymentGateway->where('account_number', $validated['account_number'])->first();

            $payment_config = PaymentGatewayConfig::getPaymentGatewayConfig($slug, affiliateName: $user->application->getLeadSource());
            if ($payment_config
                && array_key_exists('BASE_URL', $payment_config)
                && array_key_exists('MERCHANT_ID', $payment_config)
                && array_key_exists('API_PASSWORD', $payment_config)) {
                $deposit_base_url = $payment_config['BASE_URL'];
                $deposit_merchant_id = $payment_config['MERCHANT_ID'];
                $deposit_api_password = $payment_config['API_PASSWORD'];
            } else {
                $request->session()->flash('fail', trans('content.cant_process_your_transaction'));

                return redirect()->back();
            }

            $amount = number_format($validated['amount'], 4, '.', '');
            $currency = $validated['currency'];

            // preparing data
            $order_id = time();
            $fund_token = generate_unique_token();

            // preparing paymnent data
            $payment_data = base64_encode(json_encode([
                'amount' => $amount,
                'currency' => Currency::query()->where('id', $currency)->value('code'),
                'description' => 'INGOT Brokers Online Funding',
            ]));
            $payment = 'CC';
            $success_url = route('success-deposit', $fund_token);
            $error_url = route('failed-deposit', $fund_token);
            $redirect_url = $deposit_base_url;

            $payment_sign = md5(strtoupper(strrev($deposit_merchant_id) . strrev($payment) . strrev($payment_data) . strrev($success_url) . strrev($deposit_api_password)));

            $data = [
                // user info
                'first_name' => $user->first_name ?? '',
                'last_name' => $user->last_name ?? '',
                'address' => $user->address ?? '',
                'city' => $user->city ?? '',
                'country' => $user->country->country_code ?? '',
                'phone' => $user->phone,
                'email' => $user->email,
                'payment' => $payment,
                'key' => $deposit_merchant_id,
                'url' => $success_url,
                'error_url' => $error_url,
                'data' => $payment_data,
                'sign' => $payment_sign,
                'order' => $order_id,
                'lang' => locale(),
            ];

            $temp_data = [
                'user_id' => $user->id,
                'application_id' => $user->application_id,
                'payment_gateway_id' => $validated['payment_gateway_id'],
                'req_amount' => $amount,
                'req_currency' => $currency,
                'fund_token' => $fund_token,
                'ip_address' => ip_address(),
                'status' => '0',
            ];

            if ($app_payment_gateway) {
                $temp_data['app_payment_id'] = $app_payment_gateway->id;
            } else {
                $temp_data['extra_data'] = [
                    'account_number' => $validated['account_number'],
                ];
            }

            TemporaryFund::query()->create($temp_data);

            // redirect to start fund
            return view('templates.crm.partials.post-redirect', compact('data', 'redirect_url'));
        } else {
            return view('templates.crm.members.restricted-agent-page');
        }
    }

    public function storeCoinifyDeposit(UserPaymentRequest $request)
    {
        $user = $this->user;
        $application_id = $user->application_id;

        if ($user->can('auth-deposit')) {
            $validated = $request->validated();
            $slug = $validated['slug'];

            $payment_config = PaymentGatewayConfig::getPaymentGatewayConfig($slug, affiliateName: $user->application->getLeadSource());
            if ($payment_config
                && array_key_exists('HEXO_COINIFY_SHOP_ID', $payment_config)
                && array_key_exists('HEXO_COINIFY_SECRET_KEY', $payment_config)
                && array_key_exists('HEXO_COINIFY_PUBLIC_KEY', $payment_config)
                && array_key_exists('HEXO_COINIFY_GATEWAY_BASE', $payment_config)
                && array_key_exists('HEXO_COINIFY_CHECKOUT_BASE', $payment_config)) {
                $shop_id = $payment_config['HEXO_COINIFY_SHOP_ID'];
                $secret_key = $payment_config['HEXO_COINIFY_SECRET_KEY'];
                $public_key = $payment_config['HEXO_COINIFY_PUBLIC_KEY'];
                $gateway_base = $payment_config['HEXO_COINIFY_GATEWAY_BASE'];
                $checkout_base = $payment_config['HEXO_COINIFY_CHECKOUT_BASE'];
            } else {
                $request->session()->flash('fail', trans('content.cant_process_your_transaction'));

                return redirect()->back();
            }

            $currency = 'USD';
            $amount = floatval($validated['amount']);

            $fund_token = generate_unique_token();
            $order_id = 'Coinify-' . time();

            $custom_data = [
                'first_name' => $user->first_name,
                'last_name' => $user->last_name,
                'fund_token' => $fund_token,
            ];

            $api = new HexoPay($slug, $shop_id, $secret_key, $gateway_base, $checkout_base);
            $payment_result = $api->getPaymentToken($amount, $currency, $order_id, $custom_data);

            if (!empty($payment_result)
                && isset($payment_result->transaction->status)
                && $payment_result->transaction->status == 'pending') {
                $pay_currency = Currency::query()->where('code', $currency)->value('id');

                $temp_data = [
                    'user_id' => $user->id,
                    'application_id' => $application_id,
                    'payment_gateway_id' => $validated['payment_gateway_id'],
                    'req_amount' => $amount,
                    'req_currency' => $pay_currency,
                    'fund_token' => $fund_token,
                    'ip_address' => ip_address(),
                    'status' => '0',
                    'order_id' => $order_id,
                    'extra_data' => '',
                ];

                TemporaryFund::query()->create($temp_data);

                $payment_url = $payment_result->transaction->form->action;

                return redirect()->to($payment_url);
            } else {
                ErrorLog::create([
                    'user_id' => $user->id,
                    'application_id' => $user->application_id,
                    'table_name' => 'transactions',
                    'error' => isset($payment_result->payment->message) ? $payment_result->payment->message : '',
                    'ip_address' => ip_address(),
                    'request' => json_encode($request->request->all()),
                ]);

                $request->session()->flash('fail', trans('content.cant_transfer_now'));

                return redirect()->back()->withInput();
            }
        } else {
            return view('templates.crm.members.restricted-agent-page');
        }
    }

    public function storePayretailDeposit(UserPaymentRequest $request)
    {
        $user = $this->user;
        $application_id = $user->application_id;

        if ($user->can('auth-deposit')) {
            $validated = $request->validated();
            $slug = $validated['slug'];

            $payment_config = PaymentGatewayConfig::getPaymentGatewayConfig($slug, affiliateName: $user->application->getLeadSource());
            if ($payment_config
                && array_key_exists('HEXO_PAY_RETAILERS_SHOP_ID', $payment_config)
                && array_key_exists('HEXO_PAY_RETAILERS_SECRET_KEY', $payment_config)
                && array_key_exists('HEXO_PAY_RETAILERS_GATEWAY_BASE', $payment_config)) {
                $shop_id = $payment_config['HEXO_PAY_RETAILERS_SHOP_ID'];
                $secret_key = $payment_config['HEXO_PAY_RETAILERS_SECRET_KEY'];
                $gateway_base = $payment_config['HEXO_PAY_RETAILERS_GATEWAY_BASE'];
            } else {
                $request->session()->flash('fail', trans('content.cant_process_your_transaction'));

                return redirect()->back()->withInput();
            }

            $currencyCode = $validated['currency'];
            $id_number = $validated['id_number'];

            $currency = Currency::query()->where('code', $currencyCode)->first();
            if (!$currency) {
                $request->session()->flash('fail', trans('content.cant_transfer_now'));

                return redirect()->back()->withInput();
            }

            $amount = floatval($validated['amount']);
            $fund_token = generate_unique_token();
            $order_id = 'INGOT-PAY-RETAILERS-' . time();
            $custom_data = [
                'login_id' => (string) $user->application->id,
                'first_name' => trim($user->first_name),
                'last_name' => trim($user->last_name),
                'email' => trim($user->email),
                'fund_token' => trim($fund_token),
                'channel' => trim($validated['bank_details']),
                'phone' => trim($user->phone),
                'country' => trim($validated['country']),
                'city' => trim($user->city),
                'address' => trim($user->address),
                'id_number' => trim($id_number) ?? $user->id,
            ];

            $api = new HexoPay('pay_retailers', $shop_id, $secret_key, $gateway_base);
            $payment_result = $api->getPayRetailersToken($amount, $currency->code, $order_id, $custom_data);

            if (!empty($payment_result)
                && isset($payment_result->transaction, $payment_result->transaction->status)
                && $payment_result->transaction->status == 'pending') {
                $temp_data = [
                    'user_id' => $user->id,
                    'application_id' => $application_id,
                    'payment_gateway_id' => $validated['payment_gateway_id'],
                    'req_amount' => $amount,
                    'req_currency' => $currency->id,
                    'fund_token' => $fund_token,
                    'ip_address' => ip_address(),
                    'status' => '0',
                    'order_id' => $order_id,
                    'extra_data' => '',
                ];

                if (isset($payment_result->transaction->form->action)) {
                    TemporaryFund::query()->create($temp_data);

                    $payment_url = $payment_result->transaction->form->action;
                    $request_params = $payment_result->transaction->form->fields;
                    $payRetailerRequestParam = '?';
                    foreach ($request_params as $param) {
                        $payRetailerRequestParam = $payRetailerRequestParam . $param->name . '=' . $param->value . '&';
                    }
                    $payRetailerRequestParam = rtrim($payRetailerRequestParam, '&');
                    $redirectUrl = $payment_url . $payRetailerRequestParam;

                    return redirect($redirectUrl);
                } else {
                    ErrorLog::create([
                        'user_id' => $user->id,
                        'application_id' => $user->application_id,
                        'table_name' => 'transactions',
                        'error' => $payment_result->payment->message ?? '',
                        'ip_address' => ip_address(),
                        'request' => json_encode($request->request->all()),
                    ]);

                    $request->session()->flash('fail', trans('content.cant_transfer_now'));

                    return redirect()->back()->withInput();
                }
            } else {
                ErrorLog::create([
                    'user_id' => $user->id,
                    'application_id' => $user->application_id,
                    'table_name' => 'transactions',
                    'error' => $payment_result->payment->message ?? '',
                    'ip_address' => ip_address(),
                    'request' => json_encode($request->request->all()),
                ]);

                $request->session()->flash('fail', trans('content.cant_transfer_now'));

                return redirect()->back()->withInput();
            }
        } else {
            return view('templates.crm.members.restricted-agent-page');
        }
    }

    public function storeCreditCardDeposit(UserPaymentRequest $request)
    {
        $user = $this->user;

        if ($user->can('auth-deposit')) {
            $validated = $request->validated();
            $slug = $validated['slug'];

            $payment_config = PaymentGatewayConfig::getPaymentGatewayConfig($slug, affiliateName: $user->application->getLeadSource());
            if (array_key_exists('MERCHANT_ACCOUNT', $payment_config)) {
                $deposit_merchant_id = $payment_config['MERCHANT_ID'];
            } else {
                $request->session()->flash('fail', trans('content.cant_process_your_transaction'));

                return redirect()->back();
            }

            $amount = floatval($validated['amount']);
            $currency = $validated['currency'];
            $account_number = $validated['account_number'];
            $name = $validated['name'];
            $email = $validated['email'];
            $zip_code = $validated['zip_code'];
            $address = $validated['address'];
            $city = $validated['city'];
            $country_id = $validated['country'];
            $state = $validated['state'];
            $rec_mt_account_id = $validated['mt_account'];

            // preparing data
            $pay_currency = Currency::query()->where('id', $currency)->value('code');
            $pay_country = Country::query()->where('id', $country_id)->pluck('country_code')->first();
            $fund_token = generate_unique_token();

            $deposit_details = [
                'v_merchant_id' => $deposit_merchant_id,
                'cur' => $pay_currency,
                'item_1' => 'MetaTrader',
                'description_1' => 'INGOT Brokers Online Funding',
                'price_1' => $amount,
                'total' => $amount,
                'fail_url' => route('failed-deposit-post', $fund_token),
                'success_url' => route('success-deposit', $fund_token),
                'notify_url' => '',
                'developer_code' => '',
                'merchant_ref' => '',
                'name' => $name,
                'email' => $email,
                'address' => $address,
                'city' => $city,
                'state' => $state,
                'zipcode' => $zip_code,
                'country' => $pay_country,
                'memo' => 'INGOT Brokers Online Funding',
            ];

            $deposit = new PayCreditCard();
            $deposit_fund = $deposit->deposit($deposit_details);
            $deposit_fund = json_decode($deposit_fund, true);

            if ($deposit_fund['status'] == 'success') {
                TemporaryFund::query()->create([
                    'user_id' => $user->id,
                    'req_currency' => $currency,
                    'fund_token' => $fund_token,
                    'ip_address' => ip_address(),
                    'status' => '0',
                    'rec_mt_account_id' => $rec_mt_account_id,
                ]);

                // redirect to start fund
                if ($deposit_fund['data']) {
                    return redirect($deposit_fund['data']);
                } else {
                    $request->session()->flash('fail', trans('content.cant_transfer_now'));

                    return redirect()->back()->withInput();
                }
            } else {
                ErrorLog::create([
                    'user_id' => $user->id,
                    'application_id' => $user->application_id,
                    'table_name' => 'transactions',
                    'error' => $deposit_fund['message'],
                    'ip_address' => ip_address(),
                    'request' => json_encode($request->request->all()),
                ]);

                $request->session()->flash('fail', trans('content.cant_transfer_now'));

                return redirect()->back()->withInput();
            }
        } else {
            return view('templates.crm.members.restricted-agent-page');
        }
    }

    public function storeBridgerpayDeposit(UserPaymentRequest $request)
    {
        $user = $this->user;

        if ($user->can('auth-deposit')) {
            $validated = $request->validated();
            $slug = $validated['slug'];

            $payment_config = PaymentGatewayConfig::getPaymentGatewayConfig($slug, affiliateName: $user->application->getLeadSource());
            if ($payment_config
                && $payment_config('BASE_URL', $payment_config)
                && $payment_config('CASHIER_URL', $payment_config)
                && $payment_config('CASHIER_KEY', $payment_config)
                && $payment_config('MERCHANT_ID', $payment_config)
                && $payment_config('MERCHANT_SECRET', $payment_config)
                && $payment_config('API_KEY', $payment_config)) {
                $deposit_base_url = $payment_config['BASE_URL'];
                $deposit_cashier_url = $payment_config['CASHIER_URL'];
                $deposit_cashier_key = $payment_config['CASHIER_KEY'];
                $deposit_merchant_id = $payment_config['MERCHANT_ID'];
                $deposit_merchant_secret = $payment_config['MERCHANT_SECRET'];
                $deposit_api_key = $payment_config['API_KEY'];
            } else {
                $request->session()->flash('fail', trans('content.cant_process_your_transaction'));

                return redirect()->back();
            }

            $amount = floatval($validated['amount']);
            $currency = $validated['currency'];
            $account_number = $validated['account_number'];
            $rec_mt_account_id = $validated['mt_account'];

            // preparing data
            $pay_currency = Currency::query()->where('id', $currency)->value('code');
            $fund_token = generate_unique_token();
            $order_id = time();

            $deposit_details = [
                'amount' => $amount,
                'currency' => $pay_currency,
                'first_name' => $user->first_name,
                'last_name' => $user->last_name,
                'email' => $user->email,
                'phone' => $user->phone,
                'country' => $user->country->country_code,
                'address' => $user->address,
                'city' => $user->city,
                'order_id' => $order_id,
                'payload' => $fund_token,
                'deposit_base_url' => $deposit_base_url,
                'deposit_cashier_url' => $deposit_cashier_url,
                'deposit_cashier_key' => $deposit_cashier_key,
                'deposit_merchant_id' => $deposit_merchant_id,
                'deposit_merchant_secret' => $deposit_merchant_secret,
                'deposit_api_key' => $deposit_api_key,
            ];

            $deposit = new PayBridgerpay();
            $deposit_fund = $deposit->deposit($deposit_details);
            $deposit_fund = json_decode($deposit_fund, true);

            if ($deposit_fund['status'] == 'success') {
                // add temp fund
                TemporaryFund::query()->create([
                    'user_id' => $user->id,
                    'application_id' => $user->application_id,
                    'payment_gateway_id' => $validated['payment_gateway_id'],
                    'app_payment_id' => $account_number,
                    'req_amount' => $amount,
                    'req_currency' => $currency,
                    'fund_token' => $fund_token,
                    'order_id' => $order_id,
                    'ip_address' => ip_address(),
                    'status' => '0',
                    'rec_mt_account_id' => $rec_mt_account_id,
                ]);

                // redirect to start fund
                if ($deposit_fund['data']) {
                    $cashier_token = $deposit_fund['data']['cashier_token'];
                    $cashier_key = $deposit_cashier_key;
                    $cashier_url = $deposit_cashier_url;

                    return view('templates.crm.members.deposit-bridgerpay-payment', compact('cashier_token', 'cashier_key', 'cashier_url'));
                } else {
                    $request->session()->flash('fail', trans('content.cant_transfer_now'));

                    return redirect()->back()->withInput();
                }
            } else {
                ErrorLog::create([
                    'user_id' => $user->id,
                    'application_id' => $user->application_id,
                    'table_name' => 'transactions',
                    'error' => $deposit_fund['message'],
                    'ip_address' => ip_address(),
                    'request' => json_encode($request->request->all()),
                ]);

                $request->session()->flash('fail', trans('content.cant_transfer_now'));

                return redirect()->back()->withInput();
            }
        } else {
            return view('templates.crm.members.restricted-agent-page');
        }
    }

    public function storeNganluongDeposit(UserPaymentRequest $request)
    {
        $user = $this->user;

        if ($user->can('auth-deposit')) {
            $validated = $request->validated();

            $amount = floatval($validated['amount']);
            $currency = $validated['currency'];
            $account_number = $validated['account_number'];
            $name = $validated['name'];
            $email = $validated['email'];
            $phone = $validated['post_code'] . '-' . $validated['phone_number'];
            $address = $validated['address'];
            $option_payment = $validated['ng_payment_options'];
            $bankcode = $validated['bankcode'];
            $rec_mt_account_id = $validated['mt_account'];

            // preparing data
            $pay_currency = Currency::query()->where('id', $currency)->value('code');
            $fund_token = generate_unique_token();
            $current_website = parse_url(url()->current());
            $current_website = $current_website['host'];

            $payment_config = [
                'url_api' => 'https:#www.nganluong.vn/checkout.api.nganluong.post.php',
                'reciver' => 'iyas@ingotbrokers.com',
                'merchent_id' => '55925',
                'merchent_pass' => '336cd496c40e1cd57186f5a0371bd12d',
                'cur_code' => $pay_currency,
                'lang' => 'vi',
            ];

            $deposit_details = [
                'option_payment' => $option_payment,
                'amount' => $amount,
                'currency' => $pay_currency,
                'item_name1' => 'Metatrader',
                'item_quantity1' => '1',
                'item_url1' => $current_website,
                'bankcode' => $bankcode,
                'order_code' => 'macode_' . date('YmdHis'),
                'payment_type' => '',
                'discount_amount' => '0',
                'order_description' => 'INGOT Brokers Online Funding',
                'tax_amount' => '0',
                'fee_shipping' => '0',
                'return_url' => route('success-deposit', $fund_token),
                'cancel_url' => route('failed-deposit', $fund_token),
                'name' => $name,
                'email' => $email,
                'phone' => $phone,
                'address' => $address,
            ];

            $deposit = new PayNicheckout();
            $deposit_fund = $deposit->deposit($deposit_details, $payment_config);
            $deposit_fund = json_decode($deposit_fund, true);

            if ($deposit_fund['status'] == 'success') {
                // add temp fund
                TemporaryFund::query()->create([
                    'user_id' => $user->id,
                    'application_id' => $user->application_id,
                    'payment_gateway_id' => $validated['payment_gateway_id'],
                    'app_payment_id' => $account_number,
                    'req_amount' => $amount,
                    'req_currency' => $currency,
                    'fund_token' => $fund_token,
                    'ip_address' => ip_address(),
                    'status' => '0',
                    'rec_mt_account_id' => $rec_mt_account_id,
                ]);

                // redirect to start fund
                if ($deposit_fund['data']) {
                    return redirect($deposit_fund['data'][0]);
                } else {
                    $request->session()->flash('fail', trans('content.cant_transfer_now'));

                    return redirect()->back()->withInput();
                }
            } else {
                ErrorLog::create([
                    'user_id' => $user->id,
                    'application_id' => $user->application_id,
                    'table_name' => 'transactions',
                    'error' => $deposit_fund['message'],
                    'ip_address' => ip_address(),
                    'request' => json_encode($request->request->all()),
                ]);

                $request->session()->flash('fail', trans('content.cant_transfer_now'));

                return redirect()->back()->withInput();
            }
        } else {
            return view('templates.crm.members.restricted-agent-page');
        }
    }

    public function storeAstropayDeposit(UserPaymentRequest $request)
    {
        $user = $this->user;
        $application_id = $user->application_id;

        if ($user->can('auth-deposit')) {
            $validated = $request->validated();
            $slug = $validated['slug'];

            $payment_config = PaymentGatewayConfig::getPaymentGatewayConfig($slug, affiliateName: $user->application->getLeadSource());
            if ($payment_config
                && array_key_exists('SANDBOX_BASE_URL', $payment_config)
                && array_key_exists('BASE_URL', $payment_config)
                && array_key_exists('MERCHANT_ID', $payment_config)
                && array_key_exists('SECRET_KEY', $payment_config)
                && array_key_exists('API_KEY', $payment_config)) {
                $amount = floatval($validated['amount']);
                $currency = $validated['currency'];

                $fund_token = generate_unique_token();
                $order_id = 'AstroPay-' . time();
                $pay_currency = Currency::query()->where('id', $currency)->value('code');

                // we have to set the mcc (merchant category code) & merchant code
                // mcc = 7995
                $request_param = [
                    'amount' => $amount,
                    'currency' => $pay_currency,
                    'country' => $user->country->country_code,
                    'merchant_deposit_id' => $order_id,
                    'callback_url' => route('astropay-transaction'),
                    'redirect_url' => route('view-success-deposit', $fund_token),
                    'user' => ['merchant_user_id' => $user->id . '-user'],
                    'product' => ['mcc' => $payment_config['MERCHANT_ID'], 'merchant_code' => $user->id, 'description' => 'merchant deposit'],
                    'visual_info' => ['merchant_name' => trans('content.ingot_brokers'), 'merchant_logo' => asset_local('templates/pub/imgs/dark_logo.png')],
                ];

                $api = new AstroPay($payment_config);
                $payment_result = $api->deposit($request_param);
                if (
                    !empty($payment_result)
                    && isset($payment_result->status)
                    && $payment_result->status == 'PENDING'
                    && isset($payment_result->url)
                    && $payment_result->url != ''
                ) {
                    $temp_data = [
                        'user_id' => $user->id,
                        'application_id' => $application_id,
                        'payment_gateway_id' => $validated['payment_gateway_id'],
                        'req_amount' => $amount,
                        'req_currency' => $currency,
                        'fund_token' => $fund_token,
                        'extra_transaction_id' => $payment_result->deposit_external_id,
                        'ip_address' => ip_address(),
                        'status' => '0',
                        'order_id' => $order_id,
                        'extra_data' => '',
                    ];
                    TemporaryFund::query()->create($temp_data);

                    $payment_url = $payment_result->url;

                    return redirect()->to($payment_url);
                } else {
                    ErrorLog::create([
                        'user_id' => $user->id,
                        'application_id' => $user->application_id,
                        'table_name' => 'transactions',
                        'error' => isset($payment_result->error) ? $payment_result->error : '',
                        'ip_address' => ip_address(),
                        'request' => json_encode($request->request->all()),
                    ]);
                    $request->session()->flash('fail', trans('content.cant_transfer_now'));

                    return redirect()->back()->withInput();
                }
            } else {
                $request->session()->flash('fail', trans('content.cant_process_your_transaction'));

                return redirect()->back();
            }
        } else {
            return view('templates.crm.members.restricted-agent-page');
        }
    }

    public function storeSticpayDeposit(UserPaymentRequest $request)
    {
        $user = $this->user;
        $application_id = $user->application_id;

        if ($user->can('auth-deposit')) {
            $validated = $request->validated();
            $slug = $validated['slug'];

            $payment_config = PaymentGatewayConfig::getPaymentGatewayConfig($slug, affiliateName: $user->application->getLeadSource());
            if ($payment_config
                && array_key_exists('API_KEY', $payment_config)
                && array_key_exists('MERCHANT_EMAIL', $payment_config)
                && array_key_exists('BASE_URL', $payment_config)) {
                $api_key = $payment_config['API_KEY'];
                $merchant_email = $payment_config['MERCHANT_EMAIL'];
                $gateway_base = $payment_config['BASE_URL'];
            } else {
                $request->session()->flash('fail', trans('content.cant_process_your_transaction'));

                return redirect()->back();
            }

            $amount = floatval($validated['amount']);
            $currency = $validated['currency'];

            // preparing data
            $pay_currency_code = Currency::query()->where('id', $currency)->value('code');
            $user_id = $user->id;
            $order_id = 'sticpay' . time();

            $signature_data = [
                'merchant_email' => $merchant_email,
                'order_no' => $order_id,
                'order_time' => date('Y-m-d H:i:s', time()),
                'order_amount' => $amount,
                'order_currency' => $pay_currency_code,
                'key' => $api_key,
            ];

            $calculated_signature = md5(urldecode(http_build_query($signature_data, '', '&')));
            $fund_token = generate_unique_token();

            if ($calculated_signature) {
                $data = $signature_data;
                unset($data['key']);

                $data['sign'] = $calculated_signature;
                $data['extra_return_param'] = $fund_token;
                $data['interface_version'] = config('app.env') == 'production' ? 'live' : 'sandbox';
                $redirect_url = $gateway_base;

                $temp_data = [
                    'user_id' => $user_id,
                    'application_id' => $application_id,
                    'payment_gateway_id' => $validated['payment_gateway_id'],
                    'req_amount' => $amount,
                    'req_currency' => $currency,
                    'fund_token' => $fund_token,
                    'ip_address' => ip_address(),
                    'status' => '0',
                    'order_id' => $order_id,
                ];

                TemporaryFund::query()->create($temp_data);

                // redirect to start fund
                return view('templates.crm.partials.post-redirect', compact('data', 'redirect_url'));
            } else {
                return view('templates.crm.members.restricted-agent-page');
            }
        } else {
            return view('templates.crm.members.restricted-agent-page');
        }
    }

    public function storeFasapayDeposit(UserPaymentRequest $request)
    {
        $user = $this->user;
        $application_id = $user->application_id;
        if ($user->can('auth-deposit')) {
            $validated = $request->validated();
            $slug = $validated['slug'];

            $account_number = $validated['account_number'];
            $app_payment_gateway = $user->application->appPaymentGateway->where('account_number', $account_number)->first();

            $payment_config = PaymentGatewayConfig::getPaymentGatewayConfig($slug, affiliateName: $user->application->getLeadSource());
            if ($payment_config
                && array_key_exists('FP_STORE', $payment_config)
                && array_key_exists('FP_ACC', $payment_config)
                && array_key_exists('BASE_URL', $payment_config)) {
                $fpAccount = $payment_config['FP_ACC'];
                $fpStore = $payment_config['FP_STORE'];
                $deposit_base_url = $payment_config['BASE_URL'];
            } else {
                $request->session()->flash('fail', trans('content.cant_process_your_transaction'));

                return redirect()->back();
            }

            $amount = floatval($validated['amount']);
            $currency = $validated['currency'];
            $rec_mt_account_id = $validated['mt_account'];

            // preparing data
            $pay_currency_code = Currency::query()->where('id', $currency)->value('code');
            $order_id = 'fasapay' . time();

            $fund_token = generate_unique_token();

            $data = [
                'fp_acc' => $fpAccount,
                'fp_acc_from' => $account_number,
                'fp_store' => $fpStore,
                'fp_amnt' => $amount,
                'fp_comments' => 'INGOT Brokers Online Funding',
                'fp_currency' => $pay_currency_code,
                'fp_success_url' => route('view-success-deposit'),
                'fp_success_method' => 'GET',
                'fp_fail_url' => route('view-failed-deposit'),
                'fp_fail_method' => 'GET',
                'fp_status_url' => route('fasapay-transaction'),
                'fp_status_method' => 'POST',
                'fp_item' => 'Deposit',
                'fp_fee_mode' => 'FiS',
                'item_number' => '1',
                'track_id' => $fund_token,
                'order_id' => $order_id,
            ];
            $redirect_url = $deposit_base_url;

            // add temp fund
            $temp_data = [
                'user_id' => $user->id,
                'application_id' => $user->application_id,
                'payment_gateway_id' => $validated['payment_gateway_id'],
                'req_amount' => $amount,
                'req_currency' => $currency,
                'ip_address' => ip_address(),
                'fund_token' => $fund_token,
                'rec_mt_account_id' => $rec_mt_account_id,
                'status' => '0',
                'order_id' => $order_id,
            ];

            if ($app_payment_gateway) {
                $temp_data['app_payment_id'] = $app_payment_gateway->id;
            } else {
                $temp_data['extra_data'] = [
                    'account_number' => $account_number,
                ];
            }
            TemporaryFund::query()->create($temp_data);

            // redirect to start fund
            return view('templates.crm.partials.post-redirect', compact('data', 'redirect_url'));
        } else {
            return view('templates.crm.members.restricted-agent-page');
        }
    }

    public function storeOzowDeposit(UserPaymentRequest $request)
    {
        $user = $this->user;
        if ($user->can('auth-deposit')) {
            $validated = $request->validated();
            $slug = $validated['slug'];

            # payment method config
            $payment_config = PaymentGatewayConfig::getPaymentGatewayConfig($slug, affiliateName: $user->application->getLeadSource());

            # getting requested data
            $amount = floatval($validated['amount']);
            $currency = $validated['currency'];
            $pay_currency = Currency::query()->where('id', $currency)->first();

            if ($pay_currency->code !== 'ZAR') {
                $request->session()->flash('info', trans('content.cant_transfer_now'));
            } else {
                $ozow = new Ozow();
                $redirectUrl = $ozow->generateRedirectUrl($amount, $pay_currency, $user, $payment_config);

                return redirect($redirectUrl);
            }
        } else {
            $request->session()->flash('info', trans('content.cant_transfer_now'));
        }

        return redirect()->back();
    }

    public function storePerfectMoney(UserPaymentRequest $request)
    {
        $user = $this->user;

        if ($user->can('auth-deposit')) {
            $validated = $request->validated();
            $slug = $validated['slug'];

            $rec_mt_account_id = $validated['mt_account'] ?? null;
            $fund_token = generate_unique_token();
            $amount = floatval($validated['amount']);
            $currency = $validated['currency'];
            $pay_currency = Currency::query()->where('id', $currency)->value('code');

            $payment_config = PaymentGatewayConfig::getPaymentGatewayConfig($slug, affiliateName: $user->application->getLeadSource());
            $data = [
                'PAYEE_ACCOUNT' => $payment_config['PAYEE_ACCOUNT'],
                'PAYEE_NAME' => 'INGOT Global Ltd',
                'PAYMENT_AMOUNT' => $amount,
                'PAYMENT_UNITS' => $pay_currency,
                'PAYMENT_ID' => $fund_token,
                'STATUS_URL' => route('perfect-money-webhook'),
                'PAYMENT_URL' => route('view-success-deposit'),
                'PAYMENT_URL_METHOD' => 'GET',
                'NOPAYMENT_URL' => route('view-failed-deposit'),
                'NOPAYMENT_URL_METHOD' => 'GET',
            ];

            $temp_data = [
                'user_id' => $user->id,
                'application_id' => $user->application_id,
                'payment_gateway_id' => $validated['payment_gateway_id'],
                'req_amount' => $amount,
                'req_currency' => $currency,
                'ip_address' => ip_address(),
                'fund_token' => $fund_token,
                'rec_mt_account_id' => $rec_mt_account_id,
                'status' => '0',
            ];

            TemporaryFund::query()->create($temp_data);

            return view('templates.crm.partials.post-redirect', [
                'data' => $data,
                'redirect_url' => $payment_config['BASE_URL'],
            ]);
        } else {
            $request->session()->flash('info', trans('content.cant_transfer_now'));
        }

        return redirect()->back();
    }

    public function storeZainCashIraqDeposit(UserPaymentRequest $request)
    {
        $user = $this->user;
        if ($user->can('auth-deposit')) {
            $validated = $request->validated();

            $rec_mt_account_id = $validated['mt_account'] ?? null;

            $ex_rate = ExchangeRateHelper::getExchangeRate([
                'transfer_amount' => $validated['amount'],
                'from_currency' => 'IQD',
                'to_currency' => 'USD',
            ], 'Ask');

            if ($ex_rate['status'] != 'success') {
                request()->session()->flash('fail', trans('content.cant_process_your_transaction'));

                return redirect()->back();
            }

            // store rate and get live exchange to avoide user changes
            $exchange_rate = $ex_rate['data']['exchange_rate'];
            $usd_amount = $ex_rate['data']['net_amount'];

            $req_currency = Currency::query()->where('code', 'IQD')->value('id');
            $rec_currency = Currency::query()->where('code', 'USD')->value('id');

            // add transaction atta
            $file_name = null;
            if ($request->hasFile('proof_of_payment')) {
                $receipt_file = $request->file('proof_of_payment');
                $file_name = file_upload('/storage/receipts/', $receipt_file);
            }

            $fund_token = generate_unique_token();

            TemporaryFund::query()->create([
                'user_id' => $user->id,
                'application_id' => $user->application_id,
                'payment_gateway_id' => $validated['payment_gateway_id'],
                'req_amount' => (float) $validated['amount'],
                'rec_amount' => (float) $usd_amount,
                'req_currency' => $req_currency,
                'rec_currency' => $rec_currency,
                'ip_address' => ip_address(),
                'status' => '0',
                'fund_token' => $fund_token,
                'attachment' => $file_name ?? null,
                'site_bank_id' => $validated['site_bank_id'],
                'rec_mt_account_id' => $rec_mt_account_id,
                'exchange_rate' => $exchange_rate,
                'extra_data' => [
                    'account_number' => $validated['phone_number'],
                ],
            ]);

            return redirect(route('success-deposit', $fund_token));
        } else {
            abort(403);
        }
    }

    public function storeUWalletDeposit(UserPaymentRequest $request)
    {
        $user = $this->user;

        if (!$user->can('auth-deposit')) {
            $request->session()->flash('info', trans('content.cant_transfer_now'));

            return redirect()->back();
        }

        $validated = $request->validated();

        # getting requested data
        $amount = floatval($validated['amount']);
        $currency = $validated['currency'];
        $pay_currency = Currency::query()->where('id', $currency)->value('code');

        if ($validated['type'] == 'mobile') {
            $raliasValue = $validated['phone_number'];
        } else {
            $raliasValue = $validated['alias_name'];
        }

        $transactionId = uniqid(random_int(0, getrandmax()), true);

        TemporaryFund::query()->create([
            'user_id' => $user->id,
            'application_id' => $user->application_id,
            'payment_gateway_id' => $validated['payment_gateway_id'],
            'req_amount' => $amount,
            'req_currency' => $currency,
            'ip_address' => ip_address(),
            'status' => '0',
            'fund_token' => $transactionId,
            'order_id' => null,
        ]);

        $u_wallet = new UWallet();

        try {
            $purchase = $u_wallet->purchase([
                'user' => $user,
                'amount' => $amount,
                'currency' => $pay_currency,
                'raliasType' => $validated['type'] == 'mobile' ? 'MOBL' : 'ALIAS',
                'raliasValue' => $raliasValue,
                'transactionId' => $transactionId,
            ]);
        } catch (Throwable $e) {
            // timeout
            session()->flash('status', __('content.uwallet_timeout_msg'));

            return redirect()->back()->withInput();
        }

        if (!array_key_exists('errorCode', $purchase)) {
            session()->flash('status', __('content.cant_transfer_now'));

            return redirect()->back()->withInput();
        }

        if ($purchase['errorCode'] == UWallet::SUCCESS) {
            return redirect()->route('view-success-deposit');
        }

        return redirect()->route('view-failed-deposit');
    }

    public function storeSkrillDeposit(UserPaymentRequest $request)
    {
        $user = $this->user;

        if ($user->can('auth-deposit')) {
            $validated = $request->validated();
            $slug = $validated['slug'];

            $account_number = $validated['account_number'];
            $app_payment_gateway = $user->application->appPaymentGateway->where('account_number', $account_number)->first();

            $payment_config = PaymentGatewayConfig::getPaymentGatewayConfig($slug, affiliateName: $user->application->getLeadSource());
            if ($payment_config && array_key_exists('MERCHANT_ID', $payment_config)) {
                $deposit_merchant_account = $payment_config['MERCHANT_ID'];
            } else {
                $request->session()->flash('fail', trans('content.cant_process_your_transaction'));

                return redirect()->back();
            }

            $amount = floatval($validated['amount']);
            $currency = $validated['currency'];
            $rec_mt_account_id = $validated['mt_account'] ?? null;

            $pay_currency = Currency::query()->where('id', $currency)->value('code');
            $fund_token = generate_unique_token();
            $transaction_id = 'Skrl-' . time();

            $deposit_details = [
                'pay_from_email' => $account_number,
                'amount' => $amount,
                'currency' => $pay_currency,
                'language' => 'EN',
                'pay_to_email' => $deposit_merchant_account,
                'status_url' => $deposit_merchant_account,
                'logo_url' => asset_local('/templates/pub/imgs/dark-logo.png'),
                'recipient_description' => 'INGOT Brokers Online Funding',
                'amount2_description' => 'Online Funding',
                'amount2' => $amount,
                'payment_methods' => 'ACC',
                'return_url' => route('skrill-callback'),
                'cancel_url' => route('skrill-callback', ['transaction_id' => $transaction_id]),
                'transaction_id' => $transaction_id,
                'prepare_only' => 1,
            ];

            $deposit = new PaySkrill();
            $deposit_fund = $deposit->deposit($deposit_details);
            $deposit_fund = json_decode($deposit_fund, true);

            if ($deposit_fund['status'] == 'success') {
                // add temp fund
                $temp_data = [
                    'user_id' => $user->id,
                    'application_id' => $user->application_id,
                    'payment_gateway_id' => $validated['payment_gateway_id'],
                    'req_amount' => $amount,
                    'req_currency' => $currency,
                    'ip_address' => ip_address(),
                    'fund_token' => $fund_token,
                    'order_id' => $transaction_id,
                    'rec_mt_account_id' => $rec_mt_account_id,
                    'status' => '0',
                ];

                if ($app_payment_gateway) {
                    $temp_data['app_payment_id'] = $app_payment_gateway->id;
                } else {
                    $temp_data['extra_data'] = [
                        'account_number' => $account_number,
                    ];
                }
                TemporaryFund::query()->create($temp_data);

                $redirect_url = $deposit_fund['data'];
                if ($redirect_url) {
                    return redirect($redirect_url);
                } else {
                    $request->session()->flash('fail', trans('content.cant_transfer_now'));

                    return redirect()->back()->withInput();
                }
            } else {
                ErrorLog::create([
                    'user_id' => $user->id,
                    'application_id' => $user->application_id,
                    'table_name' => 'transactions',
                    'error' => $deposit_fund['message'],
                    'ip_address' => ip_address(),
                    'request' => json_encode($request->request->all()),
                ]);

                $request->session()->flash('fail', trans('content.cant_transfer_now'));

                return redirect()->back()->withInput();
            }
        } else {
            return view('templates.crm.members.restricted-agent-page');
        }
    }

    public function storeTazapayDeposit(UserPaymentRequest $request)
    {
        $user = $this->user;

        if ($user->can('auth-deposit')) {
            $validated = $request->validated();
            $slug = $validated['slug'];
            $payment_gateway = PaymentGateway::query()->where('slug', $slug)->firstOrFail();

            $tazaPay = new TazaPay();
            $payment_config = PaymentGatewayConfig::getPaymentGatewayConfig($slug, affiliateName: $user->application->getLeadSource());
            $payCurrency = Currency::query()->where('id', request()->currency)->value('code');
            $user->country;

            // append country to user object
            // store buyer data  in payment config
            // instead of call api
            if (isset($payment_config['API_KEY'], $payment_config['API_SECRET'], $payment_config['EMAIL'], $payment_config['IDS_BUS_TYPE'], $payment_config['ACCOUNT_ID'], $payment_config['BASE_URL'])

            ) {
                $apiKey = $payment_config['API_KEY'];
                $apiSecret = $payment_config['API_SECRET'];
                $seller = [
                    'email' => $payment_config['EMAIL'],
                    'ids_bus_type' => $payment_config['IDS_BUS_TYPE'],
                    'account_id' => $payment_config['ACCOUNT_ID'],
                ];

                $tazaPay
                    ->setApiKey($apiKey)
                    ->setApiSecret($apiSecret)
                    ->setCurrency($payCurrency)
                    ->setSeller(json_decode(json_encode($seller)))
                    ->setBuyer($user)
                    ->setDepositFee($payment_gateway->deposit_fees)
                    ->setBaseUri($payment_config['BASE_URL']);
                // implementation TazaPay

                $response = $tazaPay->deposit();

                if ($response === false) {
                    $request->session()->flash('fail', trans('content.cant_transfer_now'));

                    return redirect()->back()->withInput();
                }

                $fund_token = generate_unique_token();
                TemporaryFund::query()->create([
                    'user_id' => $user->id,
                    'application_id' => $user->application->id,
                    'payment_gateway_id' => $validated['payment_gateway_id'],
                    'req_amount' => $validated['amount'],
                    'req_currency' => $validated['currency'],
                    'fund_token' => $fund_token,
                    'ip_address' => ip_address(),
                    'status' => '0',
                    'rec_mt_account_id' => $validated['mt_account'] ?? null,
                    'order_id' => $tazaPay->getTransaction()->txn_no,
                    'extra_transaction_id' => $tazaPay->getReference(),
                ]);

                return redirect($tazaPay->getPaymentResult()->redirect_url);
            }

            $request->session()->flash('fail', trans('content.cant_process_your_transaction'));

            return redirect()->back();
        }

        return view('templates.crm.members.restricted-agent-page');
    }

    public function storeNetellerDeposit(UserPaymentRequest $request)
    {
        $user = $this->user;

        if ($user->can('auth-deposit')) {
            $validated = $request->validated();
            $slug = $validated['slug'];

            $account_number = $validated['account_number'];
            $app_payment_gateway = $user->application->appPaymentGateway->where('account_number', $account_number)->first();

            $payment_config = PaymentGatewayConfig::getPaymentGatewayConfig($slug, affiliateName: $user->application->getLeadSource());
            if ($payment_config
                && array_key_exists('BASE_URL', $payment_config)
                && array_key_exists('MERCHANT_ID', $payment_config)
                && array_key_exists('MERCHANT_SECRET', $payment_config)) {
                $deposit_base_url = $payment_config['BASE_URL'];
                $deposit_merchant_id = $payment_config['MERCHANT_ID'];
                $deposit_merchant_secret = $payment_config['MERCHANT_SECRET'];
            } else {
                $request->session()->flash('fail', trans('content.cant_process_your_transaction'));

                return redirect()->back();
            }

            // getting requested data
            $amount = floatval($validated['amount']);
            $currency = $validated['currency'];
            $rec_mt_account_id = $validated['mt_account'];

            $pay_currency = Currency::query()->where('id', $currency)->value('code');

            $fund_token = generate_unique_token();
            $merchant_tx_id = (string) date('YmdHis');

            $deposit_details = [
                'account_number' => $account_number,
                'amount' => $amount,
                'currency' => $pay_currency,
                'base_url' => $deposit_base_url,
                'client_id' => $deposit_merchant_id,
                'client_secret' => $deposit_merchant_secret,
                'merchant_tx_id' => $merchant_tx_id,
                'on_completed_url' => route('success-deposit', $fund_token),
                'on_failed_url' => route('failed-deposit', $fund_token),
                'default_url' => route('deposit-fund'),
            ];

            $deposit = new PayPaysafe();
            $deposit_fund = $deposit->deposit($deposit_details);
            $deposit_fund = json_decode($deposit_fund, true);

            if ($deposit_fund && $deposit_fund['status'] == 'success') {
                $temp_data = [
                    'user_id' => $user->id,
                    'application_id' => $user->application_id,
                    'payment_gateway_id' => $validated['payment_gateway_id'],
                    'req_amount' => $amount,
                    'req_currency' => $currency,
                    'fund_token' => $fund_token,
                    'ip_address' => ip_address(),
                    'rec_mt_account_id' => $rec_mt_account_id,
                    'order_id' => $merchant_tx_id,
                    'status' => '0',
                ];

                if ($app_payment_gateway) {
                    $temp_data['app_payment_id'] = $app_payment_gateway->id;
                } else {
                    $temp_data['extra_data'] = [
                        'account_number' => $account_number,
                    ];
                }

                TemporaryFund::query()->create($temp_data);

                return redirect($deposit_fund['data']['href']);
            } else {
                $message = trans('content.cant_transfer_now');

                ErrorLog::create([
                    'user_id' => $user->id,
                    'application_id' => $user->application_id,
                    'table_name' => 'transactions',
                    'ip_address' => ip_address(),
                    'request' => json_encode($request->request->all()),
                ]);

                $request->session()->flash('fail', $message);

                return redirect()->back();
            }
        } else {
            return view('templates.crm.members.restricted-agent-page');
        }
    }

    public function storeBttpayDeposit(UserPaymentRequest $request)
    {
        $user = $this->user;

        if ($user->can('auth-deposit')) {
            $validated = $request->validated();
            $slug = $validated['slug'];

            $payment_config = PaymentGatewayConfig::getPaymentGatewayConfig($slug, affiliateName: $user->application->getLeadSource());
            if ($payment_config
                && array_key_exists('BASE_URL', $payment_config)
                && array_key_exists('API_KEY', $payment_config)) {
                $deposit_base_url = $payment_config['BASE_URL'];
                $deposit_api_key = $payment_config['API_KEY'];
            } else {
                $request->session()->flash('fail', trans('content.cant_process_your_transaction'));

                return redirect()->back();
            }

            $amount = floatval($validated['amount']);
            $currency = $validated['currency'];

            // preparing data
            $pay_currency_code = Currency::query()->where('id', $currency)->value('code');
            $fund_token = generate_unique_token();
            $user_id = $user->id;
            $application_id = $user->application_id;
            $merchant_tx_id = (string) date('YmdHis');

            // settings
            $redirect_url = $deposit_base_url;
            $data = [
                'apikey' => $deposit_api_key,
                'type' => 'payment',
                'price' => $amount,
                'currency' => $pay_currency_code,
                'quantity' => '1',
                'ureturn' => route('view-success-deposit'),
                'uerror' => route('view-failed-deposit'),
                'unotify' => route('bttpay-transaction'),
                'product' => 'INGOT Brokers Online Funding',
                // extra attributes
                'var1' => $user_id,
                'var2' => $application_id,
                'var3' => $merchant_tx_id,
            ];

            $temp_data = [
                'user_id' => $user_id,
                'application_id' => $application_id,
                'payment_gateway_id' => $validated['payment_gateway_id'],
                'req_amount' => $amount,
                'req_currency' => $currency,
                'fund_token' => $fund_token,
                'ip_address' => ip_address(),
                'status' => '0',
                'order_id' => $merchant_tx_id,
            ];

            TemporaryFund::query()->create($temp_data);

            // redirect to start fund
            return view('templates.crm.partials.post-redirect', compact('data', 'redirect_url'));
        } else {
            return view('templates.crm.members.restricted-agent-page');
        }
    }

    public function storeZotapayDeposit(UserPaymentRequest $request)
    {
        $user = $this->user;

        if ($user->can('auth-deposit')) {
            $validated = $request->validated();
            $slug = $validated['slug'];

            $account_number = $validated['account_number'];
            $app_payment_gateway = $user->application->appPaymentGateway->where('account_number', $account_number)->first();

            $payment_config = PaymentGatewayConfig::getPaymentGatewayConfig($slug, affiliateName: $user->application->getLeadSource());
            if ($payment_config
                && array_key_exists('BASE_URL', $payment_config)
                && array_key_exists('MERCHANT_ID', $payment_config)
                && array_key_exists('API_KEY', $payment_config)) {
                $deposit_base_url = $payment_config['BASE_URL'];
                $deposit_merchant_id = $payment_config['MERCHANT_ID'];
                $deposit_api_key = $payment_config['API_KEY'];
                $endpoint_ids = [
                    'USD' => '503732',
                    'EUR' => '503731',
                ];
            } else {
                $request->session()->flash('fail', trans('content.cant_process_your_transaction'));

                return redirect()->back();
            }

            $account_number = $validated['account_number'];
            $amount = number_format($validated['amount'], 2);
            $rec_mt_account_id = $validated['mt_account'];
            $currency_id = $validated['currency'];
            $currency_code = Currency::query()->where('id', $currency_id)->value('code');
            $order_id = (string) date('YmdHis');
            $fund_token = generate_unique_token();

            if (!array_key_exists($currency_code, $endpoint_ids)) {
                $request->session()->flash('fail', trans('content.cant_process_your_transaction'));

                return redirect()->back();
            }

            // INITIALIZE MERCHANT CONFIG
            $merchant = new Zotapay();
            $merchant::setMerchantId($deposit_merchant_id);
            $merchant::setMerchantSecretKey($deposit_api_key);
            $merchant::setEndpoint($endpoint_ids[$currency_code]);
            $merchant::setApiBase($deposit_base_url);

            // INITIALIZE USER ORDER
            $order = new ZotapayDepositOrder();
            $order->setMerchantOrderID($order_id);
            $order->setMerchantOrderDesc('INGOT Brokers Online Funding');
            $order->setOrderAmount($amount);
            $order->setOrderCurrency($currency_code);
            $order->setCustomerEmail($user->email);
            $order->setCustomerFirstName($user->first_name);
            $order->setCustomerLastName($user->last_name);
            $order->setCustomerPhone($user->phone);
            $order->setCustomerCountryCode($user->country->country_code);
            $order->setCustomerAddress($validated['address']);
            $order->setCustomerCity($validated['city']);
            $order->setCustomerState($validated['state']);
            $order->setCustomerZipCode($validated['zip_code']);
            $order->setCustomerIP(ip_address());
            $order->setRedirectUrl(route('zotapay-front'));
            $order->setCallbackUrl(route('zotapay-transaction'));
            $order->setCheckoutUrl(route('deposit-fund', 'zotapay'));

            // OPERATE USER REQUEST
            $operation = new ZotapayDeposit();
            $response = $operation->request($order);

            $responce_code = $response->getCode();
            $responce_message = $response->getMessage();
            $redirect_url = $response->getDepositUrl();

            if ($response && $redirect_url && $responce_code == 200) {
                $temp_data = [
                    'user_id' => $user->id,
                    'application_id' => $user->application_id,
                    'payment_gateway_id' => $validated['payment_gateway_id'],
                    'req_amount' => $amount,
                    'req_currency' => $currency_id,
                    'fund_token' => $fund_token,
                    'ip_address' => ip_address(),
                    'status' => '0',
                    'order_id' => $order_id,
                    'rec_mt_account_id' => $rec_mt_account_id,
                ];

                if ($app_payment_gateway) {
                    $temp_data['app_payment_id'] = $app_payment_gateway->id;
                } else {
                    $temp_data['extra_data'] = [
                        'account_number' => $account_number,
                    ];
                }

                TemporaryFund::query()->create($temp_data);

                // redirect to start fund
                return redirect($redirect_url);
            } else {
                ErrorLog::create([
                    'user_id' => $user->id,
                    'application_id' => $user->application_id,
                    'table_name' => 'transactions',
                    'error' => $responce_message,
                    'ip_address' => ip_address(),
                    'request' => json_encode($request->request->all()),
                ]);

                $request->session()->flash('fail', trans('content.cant_transfer_now'));

                return redirect()->back()->withInput();
            }
        } else {
            return view('templates.crm.members.restricted-agent-page');
        }
    }

    # additional support functions

    public function placeOrderCryptoDeposit(Request $request)
    {
        $user = $this->user;
        $crypto_end_time = null;
        $deposit_order = $request->session()->get('deposit_order');

        if ($user->can('auth-deposit') && $deposit_order) {
            $payment_gateway = PaymentGateway::query()->where('slug', $deposit_order['payment_gateway'])->firstOrFail();
            if (array_key_exists('crypto_end_time', $deposit_order)) {
                $crypto_end_time = $deposit_order['crypto_end_time'];
                $current_time = Carbon::now()->toDateTimeString();
                if ($current_time > $crypto_end_time) {
                    abort(419);
                }
            }

            if (!$user->can('access-app-wallet')
                && array_key_exists('rec_mt_account_id', $deposit_order)) {
                $rec_mt_account_id = $deposit_order['rec_mt_account_id'];
                $mt_account = MtAccount::query()->where('id', $rec_mt_account_id)->with('MtGroup.currency')->first();
                $wallet_currency = $mt_account->MtGroup->currency->code;
            } else {
                $wallet_currency = $user->application->mainAppWallet->currency->code;
            }

            $deposit_wallet_address = $deposit_order['deposit_wallet_address'];
            $from_amount = $deposit_order['from_amount'];
            $from_currency = $deposit_order['from_currency'];
            $to_amount = $deposit_order['to_amount'];
            $to_currency = $deposit_order['to_currency'];
            $origin_amount = $deposit_order['origin_amount'] ?? null;

            return view('templates.crm.members.deposit-crypto-place-order', compact(
                'deposit_wallet_address',
                'wallet_currency',
                'from_amount',
                'from_currency',
                'to_amount',
                'to_currency',
                'payment_gateway',
                'crypto_end_time',
                'origin_amount',
            ));
        } else {
            return view('templates.crm.members.restricted-agent-page');
        }
    }

    public function storePlaceOrderCryptoDeposit(Request $request)
    {
        $user = $this->user;

        $crypto_end_time = $deposit = $comment = null;
        $usd_amount = 0;
        $tx_status = false;
        $gas_fee = 0.05;

        $deposit_order = $request->session()->get('deposit_order');

        abort_if(!$deposit_order, 403);

        if ($user->can('auth-deposit')) {
            $payment_gateway = $deposit_order['payment_gateway'];

            $payment_gateways = PaymentGateway::query()->where('slug', $payment_gateway)->firstOrFail();

            if (array_key_exists('crypto_end_time', $deposit_order)) {
                $crypto_end_time = $deposit_order['crypto_end_time'];
                $current_time = Carbon::now()->toDateTimeString();
                if ($current_time > $crypto_end_time) {
                    abort(419);
                }
            }

            $checkTxHash = Transaction::query()
                ->where('extra_transaction_id', $request->tx_hash)
                ->whereNotNull('extra_transaction_id')
                ->where('source', $payment_gateways->id)
                ->first();

            if ($checkTxHash) {
                TransactionHashAttempt::query()->create([
                    'application_id' => $user->application_id,
                    'hash' => $request->tx_hash,
                    'ip_address' => ip_address(),
                    'transaction_id' => $checkTxHash->id,
                ]);
            }

            $to_currency = $deposit_order['to_currency'];
            $rules = [
                'tx_hash' => [
                    'required',
                    'string',
                    'unique:transactions,extra_transaction_id,NULL,id,deleted_at,NULL',
                    'unique:crypto_internal_transactions,tx_hash,NULL,id,deleted_at,NULL'
                ],
                'acknowledge_payments' => 'nullable',
            ];

            if ($to_currency == 'BTC') {
                $rules['tx_hash'][] = 'size:64';
            } elseif (in_array($to_currency, ['ETH', 'USDT'])) {
                $rules['tx_hash'][] = 'regex:/^(0x)?([A-Fa-f0-9]{64})$/';

                if (in_array($payment_gateways->slug, ['tron-usdt'])) {
                    $rules['tx_hash'][] = 'size:64';
                } else {
                    $rules['tx_hash'][] = 'size:66';
                }
            }

            $this->validate(request(), $rules);

            // USD
            $req_amount = $deposit_order['from_amount'];
            $req_currency = $deposit_order['from_currency'];
            $exchange_rate = $deposit_order['exchange_rate'];
            $paymentConfig = $deposit_order['config'] ?? null;

            $tx_hash = $request->tx_hash;

            if (array_key_exists('rec_mt_account_id', $deposit_order)) {
                $rec_mt_account_id = $deposit_order['rec_mt_account_id'];
            }

            $currency_id = Currency::query()->where('code', $req_currency)->value('id');
            $min_deposit = $payment_gateways->min_deposit;
            $double_spend = false;

            $deposit = [];

            if ($to_currency == 'BTC') {
                $deposit_wallet_address = $this->getBTCWalletAddress();
                $payment = new PayBitcoin();
                $deposit = $payment->deposit($tx_hash, strtoupper($deposit_wallet_address));
            } elseif ($to_currency == 'ETH') {
                $payment = new PayEthereum();
                $deposit = $payment->deposit($tx_hash, $deposit_order['from_amount']);
            } elseif ($to_currency == 'USDT') {
                if ($payment_gateway == 'tron-usdt') {
                    $payment = new PayTron();
                    $deposit = $payment->deposit($tx_hash, $deposit_order['from_amount']);
                } elseif ($payment_gateway == 'tether-usdt') {
                    $payment = new PayTether();
                    $deposit = $payment->deposit($tx_hash, $deposit_order['from_amount']);
                    $gas_fee = 0;
                } elseif ($payment_gateway == 'meta-mask-ethereum') {
                    $payment = new MetaMask();
                    $deposit = $payment->deposit($paymentConfig, $tx_hash);
                }
            }

            if ($deposit) {
                $deposit = json_decode((string) $deposit, true);
                if ($deposit['status'] == 'success') {
                    if ($to_currency == 'BTC') {
                        $usd_amount = $deposit['data']['amount'];
                        $cryp_amount = $deposit['data']['btc_amount'];
                        $double_spend = $deposit['data']['double_spend'];
                    } elseif ($to_currency == 'ETH') {
                        $fixed_fee = 0.01;
                        $cryp_amount = $deposit['data']['eth_amount'];
                        $usd_amount = round(($exchange_rate * $cryp_amount) * (1 - $fixed_fee), 2);
                    } elseif ($to_currency == 'USDT') {
                        $usd_amount = $deposit['data']['usdt_amount'];
                        $cryp_amount = $deposit['data']['usdt_amount'];
                    }

                    if ($double_spend) {
                        $comment = $payment::getMessages('DoubleSpend');
                        # check if transaction if deposited on time
                    } elseif (strtotime($deposit['data']['time']) < strtotime('-30 minutes', strtotime($crypto_end_time))) {
                        $comment = $payment::getMessages('ExpiredTxHash');
                        # check if the transaction above the min limit
                    } elseif ($usd_amount < ($min_deposit - ($min_deposit * $gas_fee))) {
                        $comment = $payment::getMessages('Limit');
                    } elseif (array_key_exists('message', $deposit)) {
                        $comment = $deposit['message'];
                    } else {
                        // confirmed
                        $tx_status = true;
                    }
                }
            }

            if (!$tx_status && !$comment) {
                if (array_key_exists('status', (array) $deposit)) {
                    $comment = $payment::getMessages('Amount');
                } else {
                    $comment = $payment::getMessages('InvalidTxHash');
                }
            }

            $fund_token = generate_unique_token();

            // to handel extra comment for overpayment and underpayment
            $extra_data = [];
            $extra_data['extra_comment'] = $deposit['data']['extra_comment'] ?? null;

            $data = [
                'user_id' => $user->id,
                'application_id' => $user->application_id,
                'payment_gateway_id' => $payment_gateways->id,
                'req_currency' => $currency_id,
                'req_amount' => $tx_status ? $usd_amount : $req_amount,
                'ip_address' => ip_address(),
                'status' => '0',
                'rec_mt_account_id' => $rec_mt_account_id,
                'extra_transaction_id' => $tx_hash,
                'exchange_rate' => $exchange_rate ?? 1,
                'fund_token' => $fund_token,
                'comment' => $comment,
                'extra_data' => $extra_data,
            ];

            TemporaryFund::query()->create($data);

            if ($tx_status) {
                return redirect()->route('success-deposit', $fund_token);
            } else {
                return redirect()->route('failed-deposit', $fund_token);
            }
        } else {
            return view('templates.crm.members.restricted-agent-page');
        }
    }

    public function storePlaceOrderNewAgeCryptoDeposit(Request $request)
    {
        $user = $this->user;

        $deposit_order = $request->session()->get('deposit_order_new_age_crypto');

        abort_if(!$deposit_order, 403);

        if ($user->can('auth-deposit')) {
            $payment_gateways = PaymentGateway::query()->where('slug', 'new-age-crypto')->firstOrFail();

            if (array_key_exists('crypto_end_time', $deposit_order)) {
                $crypto_end_time = $deposit_order['crypto_end_time'];
                if (now()->greaterThanOrEqualTo($crypto_end_time)) {
                    abort(419);
                }
            }

            $to_currency = $deposit_order['to_currency'];

            $rules = [
                'tx_hash' => ['required', 'string'],
                'acknowledge_payments' => 'nullable',
            ];

            if ($to_currency == 'BTC') {
                $rules['tx_hash'][] = 'size:64';
            } elseif (in_array($to_currency, ['ETH', 'USDT', 'USDT_TRON'])) {
                $rules['tx_hash'][] = 'regex:/^(0x)?([A-Fa-f0-9]{64})$/';
                if ($to_currency == 'USDT_TRON') {
                    $rules['tx_hash'][] = 'size:64';
                } else {
                    $rules['tx_hash'][] = 'size:66';
                }
            }

            $this->validate(request(), $rules);

            $paymentConfig = $deposit_order['config'] ?? null;
            $tx_hash = $request->tx_hash;
            $fund_token = $deposit_order['fund_token'];

            $tempFund = TemporaryFund::query()
                ->withTrashed()
                ->firstWhere([
                    'user_id' => $user->id,
                    'application_id' => $user->application_id,
                    'payment_gateway_id' => $payment_gateways->id,
                    'fund_token' => $fund_token,
                ]);

            if (!$tempFund) {
                return redirect()->route('failed-deposit', $fund_token);
            }

            $newAgePayment = new NewAgeCryptoPay($paymentConfig);

            $transactionResponse = $newAgePayment->getDepositTransactionStatus(
                fundToken: $fund_token
            );

            $request->session()->forget('deposit_order_new_age_crypto');

            if ($transactionResponse['status'] != 'success'
                || $transactionResponse['txid'] != $tx_hash
                || $transactionResponse['coin'] != $to_currency
                || !in_array($transactionResponse['payment_status'], ['Paid' , 'Pending'])
            ) {
                return redirect()->route('failed-deposit', $fund_token);
            }

            return redirect()->route('view-success-deposit');
        }

        return view('templates.crm.members.restricted-agent-page');
    }

    public function exchange()
    {
        if (request()->isMethod('post')) {
            $exchanger_contact_details = null ;

            # validate request data
            if (request()->has('email')) {
                # IB => Client
                # in case request contains an email => it's transfer from exchanger to client
                $validated = request()->validate([
                    'email' => 'required|email|max:191',
                    'transfer_amount' => 'required|numeric|min:1',
                ]);

                $receiver_app = Application::query()
                ->whereHas('mainUser', function ($user) use ($validated) {
                    $user->where('email', $validated['email']);
                })->with([
                    'mainAppWallet.currency:id,code',
                    'mainUser'
                ])->first();

                $sender_app = Application::query()
                    ->where('id', auth()->user()->application_id)
                    ->with([
                        'mainAppWallet.currency:id,code',
                        'mainUser'
                    ])
                    ->first();

                $automatic_withdrawal = 1;
                $withdrawal_transaction_type_id = TransactionType::query()->where('key', 'exchanger_withdrawal_to_client')->value('id');
                $deposit_transaction_type_id = TransactionType::query()->where('key', 'exchanger_deposit_to_client')->value('id');
            } else {
                # Client => IB
                # in case request contains an application_id => it's transfer from client to exchanger
                $validated = request()->validate([
                    'application_id' => 'required|numeric|exists:applications,id,deleted_at,NULL',
                    'transfer_amount' => 'required|numeric|min:1',
                ]);

                $sender_app = Application::query()->where('id', auth()->user()->application_id)->with([
                    'mainAppWallet.currency:id,code',
                    'mainUser'
                ])->first();

                $receiver_app = Application::query()->where('id', $validated['application_id'])->with([
                    'mainAppWallet.currency:id,code',
                    'mainUser'
                ])->first();

                $exchanger_contact_details = Exchanger::query()->where('application_id', $validated['application_id'])->first()->contact_details;
                $automatic_withdrawal = 0;
                $deposit_transaction_type_id = TransactionType::query()->where('key', 'client_deposit_to_exchanger')->value('id');
                $withdrawal_transaction_type_id = TransactionType::query()->where('key', 'client_withdrawal_to_exchanger')->value('id');
            }

            $amount_usd = $validated['transfer_amount'];

            $withdraw_balance = ExchangeRateHelper::getExchangeRate([
                'transfer_amount' => $amount_usd,
                'from_currency' => 'USD',
                'to_currency' => $sender_app->mainAppWallet->currency->code,
            ]);

            if ($withdraw_balance['status'] != 'success') {
                request()->session()->flash('fail', trans('content.cant_process_your_transaction'));

                return redirect()->back();
            }

            $rec_amount_net = $withdraw_balance['data']['net_amount'];
            $exchange_rate = $withdraw_balance['data']['exchange_rate'];

            if ($sender_app->mainAppWallet->balance < $amount_usd) {
                return redirect()->back()->withInput()->withErrors([
                    'transfer_amount' => trans('content.insufficient_balance'),
                ]);
            }

            $req_currency_id = Currency::query()->where('code', 'USD')->value('id');

            $role_id = Role::query()->where('name', 'hedging')->value('id');

            #######  withdrawal from sender #######
            if (!$automatic_withdrawal) {
                $automatic_withdrawal = Transaction::checkAutomaticWithdrawal($amount_usd, $sender_app->mainUser, ['withdrawal', 'client_withdrawal_to_exchanger']);
            }

            $withdraw_status = TransactionService::walletWithdraw($sender_app->mainAppWallet, $rec_amount_net);

            if ($withdraw_status != 'success') {
                request()->session()->flash('fail', trans('content.cant_process_your_transaction'));

                return redirect()->back();
            }

            $payment_gateway_id = PaymentGateway::query()->where('slug', 'exchanger')->value('id');

            Transaction::query()->create([
                'application_id' => $sender_app->id,
                'account_manager_id' => $sender_app?->getAccountManager()?->id,
                'user_id' => $sender_app->mainUser->id,
                'executed_by' => $sender_app->mainUser->id,
                'transaction_type_id' => $withdrawal_transaction_type_id,
                'status' => $automatic_withdrawal ? Transaction::STATUS_APPROVED : Transaction::STATUS_PENDING,
                'ip_address' => ip_address(),
                'req_amount' => $amount_usd,
                'req_currency' => $req_currency_id,
                'rec_amount' => $rec_amount_net,
                'rec_currency' => $sender_app->mainAppWallet->currency->id,
                'exchange_rate' => $exchange_rate,
                'role_id' => $automatic_withdrawal ? $sender_app->mainUser->role_id : $role_id,
                'fee' => 0,
                'source' => $payment_gateway_id ?? null
            ]);

            #######  deposit to client #######
            $withdraw_balance = ExchangeRateHelper::getExchangeRate([
                'transfer_amount' => $amount_usd,
                'from_currency' => 'USD',
                'to_currency' => $receiver_app->mainAppWallet->currency->code,
            ]);

            if ($withdraw_balance['status'] != 'success') {
                request()->session()->flash('fail', trans('content.cant_process_your_transaction'));

                return redirect()->back();
            }

            $rec_amount_net = $withdraw_balance['data']['net_amount'];
            $exchange_rate = $withdraw_balance['data']['exchange_rate'];

            if ($automatic_withdrawal) {
                TransactionService::walletDeposit($receiver_app->mainAppWallet, $rec_amount_net);

                Transaction::query()->create([
                    'application_id' => $receiver_app->id,
                    'account_manager_id' => $receiver_app?->getAccountManager()?->id,
                    'user_id' => $receiver_app->mainUser->id,
                    'executed_by' => $receiver_app->mainUser->id,
                    'transaction_type_id' => $deposit_transaction_type_id,
                    'status' => Transaction::STATUS_APPROVED,
                    'ip_address' => ip_address(),
                    'req_amount' => $amount_usd,
                    'req_currency' => $req_currency_id,
                    'rec_amount' => $rec_amount_net,
                    'rec_currency' => $receiver_app->mainAppWallet->currency->id,
                    'exchange_rate' => $exchange_rate,
                    'role_id' => $sender_app->mainUser->role_id,
                    'fee' => 0,
                    'source' => $payment_gateway_id ?? null
                ]);
            }

            # redirect back to the exchange view after successful transaction
            if ($exchanger_contact_details) {
                return redirect()->back()->with('success', trans('content.exchange_success_message_details', ['CONTACT_DETAILS' => $exchanger_contact_details]));
            } else {
                return redirect()->back()->with('success', trans('content.exchange_success_message'));
            }
        } else {
            # display the exchange form view
            return view('templates.crm.members.exchange');
        }
    }

    public function storeEfawateercomBill(Request $request)
    {
        $deposit_order = $request->session()->get('deposit_order');

        abort_if(!$this->user->can('auth-deposit') || !$deposit_order, 401);

        $amount = $deposit_order['amount'];
        $currency = $deposit_order['currency'];
        $slug = $deposit_order['payment_gateway'];

        $paymentGateway = PaymentGateway::query()->where('slug', $slug)->firstOrFail();

        $bill_num = AppPaymentGateway::query()->where([
            'application_id' => $this->user->application->id,
            'payment_gateway_id' => $paymentGateway?->id,
        ])->pluck('account_number')->first();

        return view('templates.crm.members.e-fawateercom-bill', compact('amount', 'currency', 'paymentGateway', 'bill_num'));
    }

    public function storeZainCash(Request $request)
    {
        $this->storeOrangeDeposit($request, 'zain-cash');
    }

    public function paypalCallback(Request $request)
    {
    }

    public function zotaPayFrontUri(Request $request)
    {
        $merchant_order_id = $request->post('merchantOrderID');
        $order_id = $request->post('orderID');
        $status = $request->post('status');
        $user_id = $this->user->id;
        $application_id = $this->user->application_id;
        $payment_gateway_id = PaymentGateway::query()->where('slug', 'zotapay')->value('id');

        $fund_token = TemporaryFund::query()->where([
            'user_id' => $user_id,
            'application_id' => $application_id,
            'payment_gateway_id' => $payment_gateway_id,
            'order_id' => $merchant_order_id,
            'status' => '0',
        ])->pluck('fund_token')->first();

        // Order Statuses
        // CREATED    Order was created.
        // PROCESSING    Order is being processed, continue polling until final status.
        // APPROVED    Order is approved, final status.
        // FILTERED    Order is declined by fraud-prevention system.
        // PENDING    Order is still in processing state, awaiting next step.
        // UNKNOWN    Order status is unknown, please inform our support team. not a final status.
        // ERROR    Order is declined due to a technical error, please inform our support team. final status

        if ($fund_token && in_array($status, ['APPROVED'])) {
            return redirect(route('success-deposit', $fund_token));
        } else {
            return redirect(route('failed-deposit', $fund_token));
        }
    }

    public function successDepositPendingRequest($fund_token)
    {
        $user = $this->user;

        if (!$user->can('auth-deposit')) {
            return view('templates.crm.members.restricted-agent-page');
        }

        abort_if(!$fund_token, 404);

        $temp_fund_data = TemporaryFund::query()->where([
            'fund_token' => $fund_token,
            'application_id' => $user->application_id,
        ])->with([
            'application',
            'reqCurrency',
            'paymentGateway',
            'recMtAccount.mtGroup.currency',
        ])->firstOrFail();

        // process if not confirmed
        $payment_gateway = $temp_fund_data->paymentGateway;
        $deposit_type = $payment_gateway->deposit_type;
        $url = request()->input('url');

        if ($payment_gateway && $temp_fund_data && !$temp_fund_data->status) {
            TransactionHelper::approve($temp_fund_data);
        }

        return view('templates.crm.members.deposit-success-pending-request', compact('temp_fund_data', 'deposit_type', 'url'));
    }

    public function successDeposit($fund_token = null)
    {
        $user = $this->user;

        if ($user->can('auth-deposit')) {
            $rec_amount = $rec_currency = $exchange_rate = null;
            $temp_fund_data = $deposit_type = null;

            abort_if(!$fund_token, 404);

            $temp_fund_data = TemporaryFund::query()->where([
                'fund_token' => $fund_token,
                'application_id' => $user->application_id,
            ])->with([
                'application',
                'reqCurrency',
                'paymentGateway',
                'recMtAccount.mtGroup.currency',
            ])->firstOrFail();

            // process if not confirmed
            $payment_gateway = $temp_fund_data->paymentGateway;
            if ($payment_gateway && $temp_fund_data && !$temp_fund_data->status) {
                $extraComment = $temp_fund_data->extra_data['extra_comment'] ?? [];
                $deposit_type = TransactionHelper::approve($temp_fund_data, (array) $extraComment);
            }

            return view('templates.crm.members.deposit-success', compact('temp_fund_data', 'deposit_type'));
        } else {
            return view('templates.crm.members.restricted-agent-page');
        }
    }

    public function successWithdraw($payment_name)
    {
        return view('templates.crm.members.withdraw-success', compact('payment_name'));
    }

    public function failedDeposit($fund_token = null)
    {
        $user = $this->user;

        if ($user->can('auth-deposit')) {
            abort_if(!$fund_token, 404);

            $temp_fund_data = TemporaryFund::query()->where([
                'fund_token' => $fund_token,
                'application_id' => $user->application_id,
            ])->with([
                'paymentGateway',
                'application',
            ])->firstOrFail();

            if ($temp_fund_data && !$temp_fund_data->status) {
                TransactionHelper::reject($temp_fund_data);
            }

            return view('templates.crm.members.deposit-failed');
        }

        return view('templates.crm.members.restricted-agent-page');
    }

    public function virwSuccessDeposit()
    {
        $user = $this->user;

        if ($user->can('auth-deposit')) {
            return view('templates.crm.members.view-deposit-success');
        }

        return view('templates.crm.members.restricted-agent-page');
    }

    public function viewFailedDeposit()
    {
        $user = $this->user;

        if ($user->can('auth-deposit')) {
            return view('templates.crm.members.view-deposit-failed');
        }

        return view('templates.crm.members.restricted-agent-page');
    }

    public function placeOrderNewAgeCryptoDeposit(Request $request)
    {
        $user = $this->user;
        $crypto_end_time = null;
        $deposit_order = $request->session()->get('deposit_order_new_age_crypto');

        if ($user->can('auth-deposit') && $deposit_order) {
            $payment_gateway = PaymentGateway::query()->where('slug', 'new-age-crypto')->firstOrFail();
            if (array_key_exists('crypto_end_time', $deposit_order)) {
                $crypto_end_time = $deposit_order['crypto_end_time'];
                if (now()->greaterThanOrEqualTo($crypto_end_time)) {
                    abort(419);
                }
            }

            if (!$user->can('access-app-wallet')
                && array_key_exists('rec_mt_account_id', $deposit_order)) {
                $rec_mt_account_id = $deposit_order['rec_mt_account_id'];
                $mt_account = MtAccount::query()->where('id', $rec_mt_account_id)->with('MtGroup.currency')->first();
                $wallet_currency = $mt_account->MtGroup->currency->code;
            } else {
                $wallet_currency = $user->application->mainAppWallet->currency->code;
            }

            $deposit_wallet_address = $deposit_order['deposit_wallet_address'];
            $from_amount = $deposit_order['from_amount'];
            $from_currency = $deposit_order['from_currency'];
            $to_amount = $deposit_order['to_amount'];
            $to_currency = $deposit_order['to_currency'];
            $deposit_wallet_tag = $deposit_order['deposit_wallet_tag'] ?? null;

            return view('templates.crm.members.deposit-new-age-crypto-place-order', compact(
                'deposit_wallet_address',
                'wallet_currency',
                'from_amount',
                'from_currency',
                'to_amount',
                'to_currency',
                'payment_gateway',
                'crypto_end_time',
                'deposit_wallet_tag',
            ));
        }

        return view('templates.crm.members.restricted-agent-page');
    }

    public function skrillCallback(Request $request)
    {
        $user = $this->user;
        $transactionId = $request->get('transaction_id');
        $msId = $request->get('msid');

        $slug = 'skrill';
        $skrillPayment = PaymentGateway::query()->where('slug', $slug)->first();

        if ($skrillPayment) {
            $paymentConfig = PaymentGatewayConfig::getPaymentGatewayConfig($slug, affiliateName: $user->application->getLeadSource());
            if ($paymentConfig &&
                array_key_exists('MERCHANT_NUMBER', $paymentConfig)
                && array_key_exists('MERCHANT_SECRET', $paymentConfig)) {
                $fundToken = TemporaryFund::query()->where([
                    'user_id' => $user->id,
                    'application_id' => $user->application_id,
                    'payment_gateway_id' => $skrillPayment->id,
                    'order_id' => $transactionId,
                ])->orderBy('id', 'desc')
                    ->pluck('fund_token')
                    ->first();

                if ($fundToken) {
                    if ($transactionId && $msId) {
                        // confirmed deposit
                        $merchentId = $paymentConfig['MERCHANT_NUMBER'];
                        $secretId = $paymentConfig['MERCHANT_SECRET'];

                        $signature = strtoupper(md5($merchentId . $transactionId . strtoupper(md5($secretId))));
                        if ($signature == $msId) {
                            return $this->successDeposit($fundToken);
                        }
                    } else {
                        return $this->failedDeposit($fundToken);
                    }
                }
            }
        }

        abort(404);
    }

    private function getBTCWalletAddress()
    {
        $user = $this->user;
        $application_id = $user->application_id;

        // get ingot bitcoin payment id
        $ingot_btc_gateway_id = PaymentGateway::query()->where('slug', 'ingot-bitcoin')->value('id');
        $btc_wlt_address = AppPaymentGateway::query()
            ->where('application_id', $application_id)
            ->where('payment_gateway_id', $ingot_btc_gateway_id)
            ->pluck('account_number')
            ->first();

        if (!$btc_wlt_address) {
            $btc_wlt_address = BitcoinAddress::query()->first();
            if ($btc_wlt_address) {
                $new_address = AppPaymentGateway::query()->create([
                    'account_number' => $btc_wlt_address->address,
                    'payment_gateway_id' => $ingot_btc_gateway_id,
                    'application_id' => $application_id,
                ]);

                $btc_wlt_address->delete();

                $btc_wlt_address = $new_address->account_number;
            }
        }

        return $btc_wlt_address;
    }

    public function polipayCallback($fund_token, Request $request)
    {
        $user = $this->user;

        $payment_token = $request->get('token');
        abort_if(!$payment_token, 404);

        $slug = 'polipay';
        $payment_gateway = PaymentGateway::query()->where('slug', $slug)->with(['paymentGatewayConfigs'])->first();
        $temp_fund = TemporaryFund::query()->where([
            'user_id' => $user->id,
            'application_id' => $user->application_id,
            'payment_gateway_id' => $payment_gateway?->id,
            'fund_token' => $fund_token,
        ])->first();

        if ($temp_fund) {
            $payment_config = PaymentGatewayConfig::getPaymentGatewayConfig($slug, affiliateName: $user->application->getLeadSource());
            if ($payment_config
                && array_key_exists('BASE_URL', $payment_config)
                && array_key_exists('MERCHANT_CODE', $payment_config)
                && array_key_exists('AUTHENTICATION_CODE', $payment_config)) {
                $deposit_base_url = $payment_config['BASE_URL'];
                $deposit_merchant_code = $payment_config['MERCHANT_CODE'];
                $deposit_authentication_code = $payment_config['AUTHENTICATION_CODE'];

                $transaction = new PoliPay();
                $transaction->setApiCredentials($deposit_base_url, $deposit_merchant_code, $deposit_authentication_code);
                $transaction_status = $transaction->getTransaction($payment_token);
                $transaction_status = json_decode($transaction_status, true);
                if ($transaction_status['status'] == 'success') {
                    return redirect()->route('view-success-deposit');
                }
            }
        }

        return redirect()->route('view-failed-deposit');
    }
}
