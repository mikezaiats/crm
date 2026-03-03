<?php

namespace App\Http\Controllers;

use App\Helpers\TransactionHelper;
use App\Models\Currency;
use App\Models\ErrorLog;
use App\Models\PaymentGateway;
use App\Models\Order;
use App\Models\PaymentGatewayConfig;
use App\Models\PaymentMethodWebhookLog;
use App\Models\TemporaryFund;
use App\Payments\Cellulant;
use App\Payments\Help2Pay;
use App\Payments\NewMepsPay;
use App\Payments\Ozow;
use App\Payments\Praxis;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Http;
use Throwable;

class PaymentConfirmationController extends Controller
{
    public function help2pay(Request $request)
    {
        $slug = 'help2pay';

        $paymentGateway = PaymentGateway::query()->where('slug', $slug)->first();

        PaymentMethodWebhookLog::query()->create([
            'payment_gateway_id' => $paymentGateway?->id,
            'response' => [
                'request' => request()->all(),
                'header' => request()->headers->all(),
                'method' => request()->method(),
                'type' => 'return',
            ],
        ]);

        $payment_config = PaymentGatewayConfig::getPaymentGatewayConfig($slug);
        if ($payment_config && array_key_exists('MERCHANT_ID', $payment_config) && array_key_exists('SECURITY_CODE', $payment_config)) {
            $security_code = $payment_config['SECURITY_CODE'];
            $merchant_id = $payment_config['MERCHANT_ID'];

            $merchant = $request->post('Merchant');
            $customer = $request->post('Customer');
            $reference = $request->post('Reference');
            $currency = $request->post('Currency');
            $amount = $request->post('Amount');
            $key = $request->post('Key');
            $status = $request->post('Status');

            $validated_key = md5($merchant . $reference . $customer . $amount . $currency . $status . $security_code);

            if ($merchant_id == $merchant && strtoupper($validated_key) == strtoupper($key)) {
                $req_currency_id = Currency::query()->where('code', $currency)->value('id');
                $payment_gateway_id = PaymentGateway::query()->where('slug', $slug)->value('id');

                // get the transaction hash for this order
                $fund_token = TemporaryFund::query()
                    ->where([
                        'extra_transaction_id' => $reference,
                        'user_id' => $customer,
                        'req_currency' => $req_currency_id,
                        'req_amount' => $amount,
                        'payment_gateway_id' => $payment_gateway_id,
                    ])
                    ->pluck('fund_token')
                    ->first();

                if ($fund_token) {
                    if (!auth()->check()) {
                        auth()->loginUsingId($customer);
                    }

                    if (in_array($status, Help2Pay::$approvedStatues)) {
                        return redirect()->route('view-success-deposit', $fund_token);
                    } elseif (in_array($status, Help2Pay::$rejectedStatues)) {
                        return redirect()->route('view-failed-deposit', $fund_token);
                    }
                }
            }
        }

        abort(404);
    }

    public function cellulant(Request $request)
    {
        $slug = 'cellulant';

        $data = $request->all();

        $paymentGateway = PaymentGateway::query()->where('slug', $slug)->first();

        PaymentMethodWebhookLog::query()->create([
            'payment_gateway_id' => $paymentGateway?->id,
            'response' => [
                'request' => request()->all(),
                'header' => request()->headers->all(),
                'method' => request()->method(),
                'type' => 'return',
            ],
        ]);

        if (!isset($data['accountNumber']) ||
            !isset($data['merchantTransactionID']) ||
            !isset($data['checkoutRequestID']) ||
            !isset($respStatus)) {
            return;
        }

        if (!$paymentGateway) {
            return;
        }

        $tempFund = TemporaryFund::query()
            ->where([
                'order_id' => $data['merchantTransactionID'],
                'payment_gateway_id' => $paymentGateway?->id,
                'fund_token' => $data['accountNumber'],
            ])->first();

        if (!$tempFund) {
            return;
        }

        if (!auth()->check()) {
            auth()->loginUsingId($tempFund->user_id);
        }

        if (in_array($respStatus, array_merge(Cellulant::$approvedStatues, Cellulant::$acceptedPayment))) {
            return redirect()->route('view-success-deposit', $tempFund->fund_token);
        } elseif (in_array($respStatus, Cellulant::$rejectedStatues)) {
            return redirect()->route('view-failed-deposit', $tempFund->fund_token);
        }

        return;
    }

    public function meps(Request $request)
    {
        $slug = 'mepspay';

        $data = $request->all();

        $paymentGateway = PaymentGateway::query()->where('slug', $slug)->first();

        PaymentMethodWebhookLog::query()->create([
            'payment_gateway_id' => $paymentGateway?->id,
            'response' => [
                'request' => request()->all(),
                'header' => request()->headers->all(),
                'method' => request()->method(),
                'type' => 'return',
            ],
        ]);

        if (!$paymentGateway) {
            return redirect()->route('view-failed-deposit');
        }

        /*
            Check Signature
        */
        $signature = null;
        if ($data && array_key_exists('signature', $data)) {
            $signature = $data['signature'];
            unset($data['signature']);
        }

        $respStatus = $data['respStatus'] ?? null;
        $cartId = $data['cartId'] ?? null;
        $respMessage = $data['respMessage'] ?? null;

        if (!$cartId || !$respStatus) {
            return redirect()->route('view-failed-deposit');
        }

        $tempFundsObj = TemporaryFund::query()->where([
            'order_id' => $cartId,
            'payment_gateway_id' => $paymentGateway?->id,
        ])
        ->with([
            'user.language',
            'application.appWallet',
            'application.affiliateWebsite',
            'reqCurrency',
            'paymentGateway',
            'recMtAccount.mtGroup.currency',
        ])
        ->withTrashed()
        ->first();

        if (!$tempFundsObj) {
            return redirect()->route('view-failed-deposit');
        }

        $payment_config = PaymentGatewayConfig::getPaymentGatewayConfig(
            slug: $slug,
            affiliateName: $tempFundsObj->application->affiliateWebsite->name
        );

        if (!$payment_config) {
            return redirect()->route('view-failed-deposit');
        }

        $signature_check = NewMepsPay::generateSignature($data, $payment_config['API_PASSWORD']);

        // This is just to check the signature
        if ($signature != $signature_check) {
            return redirect()->route('view-failed-deposit');
        }

        $tempFundsObj->comment = $respMessage;
        $tempFundsObj->save();

        if (!auth()->check()) {
            auth()->loginUsingId($tempFundsObj->user_id);
        }

        $requireVerification = 0;
        if (!$tempFundsObj->appPaymentGateway || !$tempFundsObj->appPaymentGateway->verified) {
            $requireVerification = 1;
        }

        if (in_array($respStatus, NewMepsPay::$approvedStatues)) {
            return redirect()->route('view-success-deposit', ['verification' => $requireVerification]);
        }

        return redirect()->route('view-failed-deposit');
    }

    public function networkPay(Request $request)
    {
        $slug = 'network-pay';
        $data = $request->all();
        $user = auth()->user();

        $paymentGateway = PaymentGateway::query()->where('slug', $slug)->first();

        PaymentMethodWebhookLog::query()->create([
            'payment_gateway_id' => $paymentGateway?->id,
            'response' => [
                'request' => request()->all(),
                'header' => request()->headers->all(),
                'method' => request()->method(),
                'type' => 'return',
            ],
        ]);

        if (!$paymentGateway) {
            ErrorLog::query()->create([
                'user_id' => $user?->id ?? null,
                'application_id' => $user?->application_id ?? null,
                'table_name' => 'transactions',
                'error' => 'Network Pay : Payment Method not found',
                'ip_address' => ip_address(),
                'request' => json_encode($data),
            ]);

            return redirect()->route('view-failed-deposit');
        }

        $fundToken = $data['fund_token'] ?? null;

        $tempFundsObj = TemporaryFund::query()
        ->where([
            'fund_token' => $fundToken,
            'payment_gateway_id' => $paymentGateway?->id,
        ])
        ->withTrashed()
        ->first();

        if (!$tempFundsObj) {
            ErrorLog::query()->create([
                'user_id' => $user?->id ?? null,
                'application_id' => $user?->application_id ?? null,
                'table_name' => 'transactions',
                'error' => 'Network Pay : Temporary Fund not found',
                'ip_address' => ip_address(),
                'request' => json_encode($data),
            ]);

            return redirect()->route('view-failed-deposit');
        }

        $success_indicator = $request->session()->pull('network_success_indicator');

        if (!array_key_exists('resultIndicator', $data) || !$success_indicator) {
            ErrorLog::query()->create([
                'user_id' => $user?->id ?? null,
                'application_id' => $user?->application_id ?? null,
                'table_name' => 'transactions',
                'error' => 'Network Pay : Result Indicator not found',
                'ip_address' => ip_address(),
                'request' => json_encode($data),
            ]);

            return redirect()->route('view-failed-deposit');
        }

        $result_indicator = $data['resultIndicator'];

        if ($success_indicator !== $result_indicator) {
            ErrorLog::query()->create([
                'user_id' => $user?->id ?? null,
                'application_id' => $user?->application_id ?? null,
                'table_name' => 'transactions',
                'error' => 'Network Pay : Result Indicator mismatch',
                'ip_address' => ip_address(),
                'request' => json_encode($data),
            ]);

            return redirect()->route('view-failed-deposit');
        }

        $tempFundsObj->extra_transaction_id = $tempFundsObj->order_id;
        $tempFundsObj->save();

        return redirect()->route('success-deposit', ['fund_token' => $fundToken]);
    }

    public function ozow(Request $request)
    {
        $slug = 'ozow';

        $data = $request->all();

        $paymentGateway = PaymentGateway::query()->where('slug', $slug)->first();

        PaymentMethodWebhookLog::query()->create([
            'payment_gateway_id' => $paymentGateway?->id,
            'response' => [
                'request' => request()->all(),
                'header' => request()->headers->all(),
                'method' => request()->method(),
                'type' => 'return',
            ],
        ]);

        if (!$paymentGateway) {
            return redirect()->route('view-failed-deposit');
        }

        $respStatus = $data['Status'] ?? null;

        if (in_array($respStatus, Ozow::$approvedStatus)) {
            return redirect()->route('view-success-deposit');
        } elseif (in_array($respStatus, Ozow::$failedStatus)) {
            return redirect()->route('view-failed-deposit');
        }

        return;
    }

    public function praxis(Request $request)
    {
        $slug = 'praxis-cashier';

        $data = $request->all();

        $paymentGateway = PaymentGateway::query()->where('slug', $slug)->first();

        PaymentMethodWebhookLog::query()->create([
            'payment_gateway_id' => $paymentGateway?->id,
            'response' => [
                'request' => request()->all(),
                'header' => request()->headers->all(),
                'method' => request()->method(),
                'type' => 'return',
            ],
        ]);

        if (!$paymentGateway) {
            return;
        }

        $respStatus = $data['status'] ?? null;
        $transaction_reference = $data['order_id'] ?? null;

        if (!$respStatus || !$transaction_reference) {
            return redirect()->route('login');
        }

        $tempFundsObj = TemporaryFund::query()
            ->where([
                'fund_token' => $transaction_reference,
                'payment_gateway_id' => $paymentGateway?->id,
            ])
            ->withTrashed()
            ->first();

        if (!$tempFundsObj) {
            return redirect()->route('login');
        }

        $tempFundsObj->comment = $respStatus;
        $tempFundsObj->save();

        if (!auth()->check()) {
            auth()->loginUsingId($tempFundsObj->user_id);
        }

        if (in_array($respStatus, Praxis::$approvedStatus)) {
            return redirect()->route('view-success-deposit');
        }

        return redirect()->route('view-failed-deposit');
    }

    public function ipay(Request $request)
    {
        $paymentGateway = PaymentGateway::query()
            ->where('slug', 'ipay')
            ->first();

        PaymentMethodWebhookLog::query()->create([
            'payment_gateway_id' => $paymentGateway?->id,
            'response' => [
                'request' => $request->all(),
                'header' => $request->headers->all(),
                'method' => $request->method(),
                'type' => 'webhook',
            ],
        ]);

        // Hard fail if gateway missing
        if (!$paymentGateway) {
            return response()->json([
                'message' => 'Payment gateway not found',
            ]);
        }

        // Load config and validate required keys
        $config = PaymentGatewayConfig::getPaymentGatewayConfig($paymentGateway->slug);
        if (empty($config['IPAY_VENDOR_ID']) ||
            empty($config['IPAY_IPN_URL'])
        ) {
            return response()->json([
                'message' => 'Payment gateway configuration incomplete',
            ], Response::HTTP_BAD_REQUEST);
        }

        $vendorId = $config['IPAY_VENDOR_ID'];
        $ipnUrl = rtrim($config['IPAY_IPN_URL'], '/');

        // Extract only what we actually need from the callback
        $data = $request->only([
            'id', 'ivm', 'qwh', 'afd', 'poi', 'uyt', 'ifd', 'p2', 'txncd'
        ]);

        // Guard: must have order id and fund token to proceed later
        if (empty($data['id']) || empty($data['p2'])) {
            return response()->json([
                'message' => 'Invalid callback data',
            ]);
        }

        // 1) Validate callback authenticity with iPay IPN
        $query = [
            'vendor' => $vendorId,
            'id' => $data['id'] ?? null,
            'ivm' => $data['ivm'] ?? null,
            'qwh' => $data['qwh'] ?? null,
            'afd' => $data['afd'] ?? null,
            'poi' => $data['poi'] ?? null,
            'uyt' => $data['uyt'] ?? null,
            'ifd' => $data['ifd'] ?? null,
        ];

        try {
            $ipnResponse = Http::timeout(10)
                ->retry(3, 10000, function ($exception, $response) {
                    // Retry when iPay's IPN hasn't confirmed the transaction yet.
                    // 'fe2707etr5s4wq' means "not all parameters fulfilled" which
                    // happens when the callback fires before iPay's backend is ready.
                    if ($response) {
                        $body = is_array($response->json())
                            ? ($response->json()['status'] ?? $response->body())
                            : trim($response->body());

                        return $body === 'fe2707etr5s4wq';
                    }

                    return $exception !== null;
                }, throw: false)
                ->acceptJson()
                ->when(is_local_env(), function ($http) {
                    return $http->withoutVerifying();
                })
                ->get($ipnUrl, $query);

            // iPay returns a status code string (e.g., 'aei7p7yrx4ae34').
            $status = is_array($ipnResponse->json())
                ? ($ipnResponse->json()['status'] ?? $ipnResponse->body())
                : trim($ipnResponse->body());
        } catch (Throwable $e) {
            // On any connectivity/timeout error, fail closed
            $status = null;
        }

        // Status map from iPay docs
        $statusMessages = [
            'aei7p7yrx4ae34' => 'Success: The transaction is valid. Therefore you can update this transaction.',
            'fe2707etr5s4wq' => 'Failed transaction. Not all parameters fulfilled. A notification of this transaction sent to the merchant.',
            'cr5i3pgy9867e1' => 'Used: This code has been used already. A notification of this transaction sent to the merchant.',
            'bdi6p2yy76etrs' => 'Pending: Incoming Mobile Money Transaction Not found. Please try again in 5 minutes.',
            'dtfi4p7yty45wq' => 'Less: The amount sent is LESS than required to validate this transaction.',
            'eq3i7p5yt7645e' => 'More: The amount sent is MORE than required to validate this transaction.',
        ];

        $comment = $statusMessages[$status] ?? '';

        $transactionStatus = match ($status) {
            'aei7p7yrx4ae34' => 'approve',
            // Pending: mobile money not found yet — iPay says "try again in 5 minutes"
            'bdi6p2yy76etrs' => 'pending',
            default => 'reject',
        };

        // 2) Locate the pending temp fund using order + gateway + token
        $tempFund = TemporaryFund::query()
            ->where([
                'order_id' => $data['id'],
                'payment_gateway_id' => $paymentGateway->id,
                'fund_token' => $data['p2'],
                'status' => Order::STATUS_PENDING,
            ])
            ->with([
                'user.language',
                'application.appWallet',
                'application.affiliateWebsite',
                'reqCurrency',
                'paymentGateway',
                'recMtAccount.mtGroup.currency',
            ])
            ->withTrashed() // it might get the response before the return URL is hit
            ->first();

        if (!$tempFund) {
            return response()->json([
                'message' => 'Temporary fund not found',
            ], Response::HTTP_BAD_REQUEST);
        }

        if ($transactionStatus === 'pending') {
            return response()->json([
                'message' => 'Transaction pending, awaiting mobile money confirmation',
            ]);
        }

        if ($transactionStatus === 'approve') {
            TransactionHelper::approve($tempFund);

            return response()->json([
                'message' => 'Deposit approved',
            ]);
        }

        if ($comment) {
            $tempFund->comment = $comment;
        }

        TransactionHelper::reject($tempFund);

        return response()->json([
            'message' => 'Deposit rejected',
        ]);
    }
}
