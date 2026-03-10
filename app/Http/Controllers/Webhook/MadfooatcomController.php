<?php

namespace App\Http\Controllers\Webhook;

use App\Helpers\TransactionHelper;
use App\Http\Controllers\Controller;
use App\Models\Currency;
use App\Models\MtAccount;
use App\Models\PaymentGateway;
use App\Models\PaymentMethodWebhookLog;
use App\Models\TemporaryFund;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;

class MadfooatcomController extends Controller
{
    private $paymentGateway;

    public function __construct()
    {
        $this->paymentGateway = PaymentGateway::query()
            ->where('slug', 'madfooatcom')
            ->first();
    }

    public function prepaidValidation(Request $request): JsonResponse
    {
        $data = $request->all();

        PaymentMethodWebhookLog::query()->create([
            'payment_gateway_id' => $this->paymentGateway?->id,
            'response' => [
                'request' => $request->all(),
                'header' => request()->headers->all(),
                'method' => request()->method(),
                'type' => 'validate webhook',
            ],
        ]);

        if (!$this->paymentGateway) {
            return response()->json([
                'status' => 0,
                'customerName' => '',
            ]);
        }

        $deposit = $this->paymentGateway->getPaymentGatewayException();
        $minDepositCondition = $deposit['min_deposit'] ?? 1;
        $maxDepositCondition = $deposit['max_deposit'] ?? 1000000;

        $rules = [
            'billingNumber' => ['required', 'string', 'regex:/^\d{4}\d+$/'],
            'serviceType' => ['required', 'string'],
            'dueAmt' => ['required', 'numeric'],
        ];

        $validator = Validator::make($data, $rules);

        if ($validator->fails()) {
            return response()->json([
                'status' => 0,
                'customerName' => '',
                'message' => $validator->errors(),
            ]);
        }

        if ($data['dueAmt'] < $minDepositCondition || $data['dueAmt'] > $maxDepositCondition) {
            return response()->json([
                'status' => -1,
                'customerName' => '',
            ]);
        }

        $birthYear = substr($data['billingNumber'], 0, 4);
        $loginNumber = substr($data['billingNumber'], 4);

        $countries = json_decode($this->paymentGateway->countries, true) ?: [];
        $websites = json_decode($this->paymentGateway->websites, true) ?: [];

        $mtAccount = MtAccount::query()->activeAccount()->realAccounts()
            ->whereHas('application', function ($app) use ($birthYear, $websites, $countries) {
                $app->whereHas('mainUser', function ($user) use ($birthYear, $countries) {
                    $user->whereYear('birthdate', $birthYear)
                        ->when(!in_array('all', $countries), fn ($query) => $query->whereIn('country_id', $countries));
                })->whereIn('affiliate_website_id', $websites);
            })
            ->where('login', $loginNumber)
            ->with([
                'application.mainUser',
            ])
            ->first();

        if (!$mtAccount) {
            return response()->json([
                'status' => 0,
                'customerName' => '',
                'message' => 'User not found',
            ]);
        }

        $deposit = $request->dueAmt;
        $application = $mtAccount->application;

        // Also allow if the user has approved account regardless of the deposit amount
        if ($application?->mainUser?->can('approved-account')) {
            return response()->json([
                'status' => 1,
                'customerName' => $mtAccount->application->mainUser->getUserHolderName(),
            ]);
        }

        $max_deposit_cap = PaymentGateway::MAX_DEPOSIT_PRE_APPROVED;
        $canDirectDeposit = $application?->mainUser?->can('direct-deposit-account');

        // Allow deposit if user is eligible for direct deposit and the deposit amount is less than the max deposit cap
        if ($canDirectDeposit && $deposit < $max_deposit_cap) {
            return response()->json([
                'status' => 1,
                'customerName' => $mtAccount->application->mainUser->getUserHolderName(),
            ]);
        }

        return response()->json([
            'status' => 0,
            'customerName' => '',
            'message' => 'User is not eligible for deposit.',
        ]);
    }

    public function processPayment(Request $request): JsonResponse
    {
        $data = $request->all();

        PaymentMethodWebhookLog::query()->create([
            'payment_gateway_id' => $this->paymentGateway?->id,
            'response' => [
                'request' => request()->all(),
                'header' => request()->headers->all(),
                'method' => request()->method(),
                'type' => 'payment webhook',
            ],
        ]);

        $rules = [
            'bankTransactionId' => 'required|string',
            'processTransactionDate' => 'required|string',
            'joebpTransactionNumber' => 'required|string',
            'paidAmount' => 'required|numeric',
            'billingNumber' => ['required', 'string', 'regex:/^\d{4}\d+$/'],
        ];

        $validator = Validator::make($data, $rules);

        if ($validator->fails()) {
            return response()->json([
                'status' => 0,
                'message' => $validator->errors(),
            ]);
        }

        $bankTransactionId = $data['bankTransactionId'];
        $processDate = $data['processTransactionDate'];
        $billingNumber = $data['billingNumber'];

        $transactionNumber = $data['joebpTransactionNumber'];
        $paidAmount = $data['paidAmount'];

        // first birth year followed by trading account number
        $loginNumber = substr($billingNumber, 4);
        $birthYear = substr($billingNumber, 0, 4);

        $mtAccount = MtAccount::query()->activeAccount()
            ->whereHas('application.mainUser', function ($query) use ($birthYear) {
                $query->whereYear('birthdate', $birthYear);
            })
            ->where('login', $loginNumber)
            ->first();

        if (!$mtAccount) {
            return response()->json([
                'status' => 0,
                'message' => 'User not found',
            ]);
        }

        $jodCurrencyId = Currency::query()->where('code', 'JOD')->value('id');

        $tempFund = TemporaryFund::query()->updateOrCreate([
            'user_id' => $mtAccount->application->mainUser->id,
            'application_id' => $mtAccount->application_id,
            'payment_gateway_id' => $this->paymentGateway->id,
            'rec_mt_account_id' => $mtAccount->id,
            'status' => '0',
        ], [
            'req_amount' => $paidAmount,
            'req_currency' => $jodCurrencyId,
            'ip_address' => ip_address(),
            'extra_transaction_id' => $transactionNumber,
            'fund_token' => md5($mtAccount->application->mainUser->id . time()),
        ]);

        TransactionHelper::approve($tempFund);

        return response()->json([
            'status' => 1
        ]);
    }
}
