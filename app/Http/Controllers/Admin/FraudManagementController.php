<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\ExchangeRateHelper;
use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\AppPaymentGateway;
use App\Models\DisableApplicationFeature;
use App\Models\DisableApplicationFeatureType;
use App\Models\FlagType;
use App\Models\MtAccount;
use App\Models\PaymentGateway;
use App\Models\PaymentMethodWebhookLog;
use App\Models\Role;
use App\Models\SuspendedApplication;
use App\Models\Transaction;
use App\Models\TransactionType;
use App\Models\User;
use App\Models\UserLoginLog;
use App\Services\FraudScoreService;
use App\Services\TransactionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class FraudManagementController extends Controller
{
    public function show($app_id)
    {
        $user = User::query()
            ->where('application_id', $app_id)
            ->whereHas('role', function ($query) {
                $query->whereIn('name', Role::$client_roles);
            })
            ->with([
                'application.disableApplicationFeature.disableType',
                'application.appWallet',
                'application.appMtWallet',
                'application.disabledApplication',
                'application.lastFlagType',
            ])
            ->firstOrFail();

        abort_if(!Application::isMyApplication($user->application_id), 403);

        $disabledWithdrawals = optional($user->application->disableApplicationFeature)
            ->where('disableType.key', 'disable_withdraw')
            ->sortByDesc('created_at')
            ->first()?->active ? 'confirmation' : 'dialog';

        $disabledAutomation = optional($user->application->disableApplicationFeature)
            ->where('disableType.key', 'disable_automation')
            ->sortByDesc('created_at')
            ->first()?->active ? 'confirmation' : 'dialog';

        $unFreeze = $user->application->suspendedApplication ? 'confirmation' : 'dialog';

        return view('templates.crm.admin.fraud_dashboard.index', compact('app_id', 'user', 'disabledWithdrawals', 'disabledAutomation', 'unFreeze'));
    }

    public function userFraudScore($applicationId, FraudScoreService $fraudScoreService)
    {
        return response()->json($fraudScoreService->calculate($applicationId));
    }

    public function creditCardUsed($app_id)
    {
        $creditCardsUsed = AppPaymentGateway::query()
            ->where('application_id', $app_id)
            ->whereHas('paymentGateway', function ($p) {
                $p->whereIn('slug', PaymentGateway::$credit_cards);
            })
            ->count();

        return response()->json(['creditCardsUsed' => $creditCardsUsed]);
    }

    public function rejectedTransactions($app_id)
    {
        $rejectedTransactions = Transaction::query()
            ->where('application_id', $app_id)
            ->where('status', Transaction::STATUS_REJECTED)
            ->count();

        return response()->json(['rejectedTransactions' => $rejectedTransactions]);
    }

    public function tradingActivity($app_id)
    {
        $depositTypeId = TransactionType::query()->where('name', Transaction::DEPOSIT)->value('id');

        $depositTransactions = Transaction::query()->where('application_id', $app_id)
            ->where('transaction_type_id', $depositTypeId)
            ->whereBetween('created_at', [date('Y-m-d H:i:s', strtotime('-1 hour')), date('Y-m-d H:i:s')])
            ->first();

        $mtAccounts = MtAccount::query()->with([
            'metaTraderRealAccount.mt5Positions',
            'metaTraderRealAccount.mt4Trades',
        ])->where('application_id', $app_id)->get();

        $positionsCountFlag = false;

        foreach ($mtAccounts as $mtAccount) {
            if ($mtAccount->metaTraderRealAccount) {
                if ($mtAccount->metaTraderRealAccount?->isMt5()) {
                    $positions = $mtAccount
                        ->metaTraderRealAccount
                        ->mt5Positions
                        ->whereBetween('created_at', [date('Y-m-d H:i:s', strtotime('-1 hour')), date('Y-m-d H:i:s')]);
                } else {
                    $positions = $mtAccount
                        ->metaTraderRealAccount
                        ->mt4Trades()
                        ->where('close_time', '1970-01-01 00:00:00')
                        ->where('open_time', '>=', date('Y-m-d H:i:s', strtotime('-1 hour')))->get();
                }

                if (count($positions) > 2) {
                    $positionsCountFlag = true;

                    break;
                }
            }
        }

        $withdrawalTypeId = TransactionType::query()->where('name', Transaction::WITHDRAW)->value('id');

        $withdrawTransactions = Transaction::query()->where('application_id', $app_id)
            ->where('transaction_type_id', $withdrawalTypeId)
            ->whereBetween('created_at', [date('Y-m-d H:i:s', strtotime('-1 hour')), date('Y-m-d H:i:s')])
            ->first();

        // deposited, has open positions, withdrawal
        if ($depositTransactions && $positionsCountFlag && $withdrawTransactions) {
            return response()->json(['tradingActivity' => 1]);
        } else {
            return response()->json(['tradingActivity' => 0]);
        }
    }

    public function clientLocations($app_id)
    {
        $clientLocations = UserLoginLog::query()->select('ip_address')
            ->where('application_id', $app_id)
            ->distinct()
            ->get();

        return response()->json(['clientLocations' => count($clientLocations)]);
    }

    public function lastDepositWithdraw($app_id)
    {
        $depositTypeId = TransactionType::query()->where('name', Transaction::DEPOSIT)->value('id');

        $withdrawalTypeId = TransactionType::query()->where('name', Transaction::WITHDRAW)->value('id');

        $depositTransaction = Transaction::query()->where('application_id', $app_id)
            ->where('transaction_type_id', $depositTypeId)
            ->orderBy('created_at', 'desc')
            ->first();

        $withdrawTransaction = Transaction::query()->where('application_id', $app_id)
            ->where('transaction_type_id', $withdrawalTypeId)
            ->orderBy('created_at', 'desc')
            ->first();

        $lastDeposit = $depositTransaction ? $depositTransaction->created_at : null;

        $lastWithdraw = $withdrawTransaction ? $withdrawTransaction->created_at : null;

        // convert dates to only date
        if ($lastDeposit) {
            $lastDeposit = date('Y-m-d', strtotime($lastDeposit));
        }

        if ($lastWithdraw) {
            $lastWithdraw = date('Y-m-d', strtotime($lastWithdraw));
        }

        return response()->json(['lastDeposit' => $lastDeposit, 'lastWithdraw' => $lastWithdraw]);
    }

    public function registeredIpAddress($app_id)
    {
        $user = UserLoginLog::query()
            ->where('application_id', $app_id)
            ->first();

        return response()->json(['registeredIpAddress' => $user?->ip_address]);
    }

    public function registeredCountry($app_id)
    {
        $affiliate_website_id = Application::query()->where('id', $app_id)->pluck('affiliate_website_id')->first();

        $user = User::query()->where('application_id', $app_id)
        ->with(['country.riskLevels' => function ($r) use ($affiliate_website_id) {
            $r->where('affiliate_website_id', $affiliate_website_id);
        }])->first();

        return response()->json(['registeredCountry' => $user?->country]);
    }

    public function creditCardsUsedTable($app_id)
    {
        $mepsPaymentGateway = PaymentGateway::query()->where('slug', 'mepspay')->first();

        $creditCardsUsed = AppPaymentGateway::query()
            ->where('application_id', $app_id)
            ->where('payment_gateway_id', $mepsPaymentGateway->id)
            ->get();

        foreach ($creditCardsUsed as $creditCardUsed) {
            $webhook = PaymentMethodWebhookLog::query()->where('payment_gateway_id', $mepsPaymentGateway->id)
                ->where('response->request->sourceOfFunds_provided_card_number', $creditCardUsed->account_number)
                ->orWhere('response->request->payment_info->payment_description', $creditCardUsed->account_number)
                ->first();

            if ($webhook) {
                if (array_key_exists('payment_info', $webhook->response['request'])) {
                    $creditCardUsed->issuerCountry = $webhook->response['request']['payment_info']['issuerCountry'] ?? '-';
                    $creditCardUsed->CardHolderName = $webhook->response['request']['customer_details']['name'] ?? '-';
                } else {
                    if ($webhook->response
                    && array_key_exists('request', $webhook->response)
                    && array_key_exists('device_ipAddress', $webhook->response['request'])) {
                        $ipAddress = $webhook->response['request']['device_ipAddress'];
                        $location = geo_location($ipAddress);
                        $creditCardUsed->issuerCountry = $location?->country_code ?? '-';
                    } else {
                        $creditCardUsed->issuerCountry = '-';
                    }

                    $creditCardUsed->CardHolderName = $webhook->response['request']['sourceOfFunds_provided_card_nameOnCard'] ?? '-';
                }
            }
        }

        return response()->json(['creditCardsUsed' => $creditCardsUsed]);
    }

    public function rejectedTransactionsTable($app_id)
    {
        $rejectedTransactions = Transaction::query()
            ->where('application_id', $app_id)
            ->where('status', Transaction::STATUS_REJECTED)
            ->with('paymentGateway')
            ->get();

        return response()->json(['rejectedTransactions' => $rejectedTransactions]);
    }

    public function freezeAccount(Request $request, $app_id)
    {
        $user = User::query()
            ->where('application_id', $app_id)
            ->with('application.suspendedApplication')
            ->first();

        if (!$user) {
            return redirect()->back();
        }

        abort_if(!Application::isMyApplication($user->application_id), 403);

        if ($user->application?->suspendedApplication) {
            SuspendedApplication::query()
                ->where('application_id', $app_id)
                ->delete();

            return response()->json(['freeze_account' => false]);
        }

        $validator = Validator::make($request->all(), [
            'comment' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'comment is required',
                'data' => $validator->messages(),
            ], 422);
        }

        SuspendedApplication::query()
            ->create([
                'application_id' => $app_id,
                'comment' => $request->comment ?? null,
            ]);

        return response()->json(['freeze_account' => true]);
    }

    public function flagAccount($app_id)
    {
        $user = User::query()
            ->where('application_id', $app_id)
            ->with('application.lastFlagType')
            ->first();

        if (!$user) {
            return redirect()->back();
        }

        if ($user->application?->lastFlagType) {
            FlagType::query()
                ->where('model_id', $app_id)
                ->delete();

            return response()->json(['flag_account' => false]);
        }

        FlagType::query()->create([
            'model_id' => $app_id,
            'title' => 'Fraud',
            'admin_user_id' => auth()->user()->id,
            'comment' => 'Fraud',
            'color' => 2,
            'model_type' => "App\Models\Application",
        ]);

        return response()->json(['flag_account' => true]);
    }

    public function clientLocationsMap($app_id)
    {
        // Retrieve distinct IP addresses for the given application ID
        $ipAddresses = UserLoginLog::query()
            ->where('application_id', $app_id)
            ->distinct()
            ->pluck('ip_address');

        $locationData = [];

        foreach ($ipAddresses as $ipAddress) {
            if (str_contains($ipAddress, ',')) {
                $ipAddress = explode(',', $ipAddress)[0];
            }

            $ipAddress = trim((string) $ipAddress) ?? null;
            if (!$ipAddress) {
                continue;
            }

            $location = geo_location($ipAddress);

            // Ensure geoLocation has the required properties and avoid duplicate entries
            if ($location &&
                property_exists($location, 'country_name') &&
                property_exists($location, 'latitude') &&
                property_exists($location, 'longitude') &&
                !array_key_exists($location->country_code2, $locationData)
            ) {
                $locationData[$location->country_code2] = [
                    'latLng' => [$location->latitude, $location->longitude],
                    'name' => $location->country_name,
                ];
            }
        }

        return response()->json(['clientLocations' => array_values($locationData)]);
    }

    public function addHeldAmount(Request $request, $app_id)
    {
        $validator = Validator::make($request->all(), [
            'amount' => 'required|numeric|min:1',
            'comment' => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'invalid data found when processing input',
                'data' => $validator->messages(),
            ], 422);
        }

        $user = User::query()->where('application_id', $app_id)
        ->with([
            'application.mainAppWallet.currency',
            'application.appMtWallet.mtGroup.currency',
        ])->first();

        $transactionType = TransactionType::query()->where('key', 'held')->first();

        if ($user->can('access-jsc-regulation')) {
            $wallet = $user->application->appMtWallet;
            $currency = $wallet->mtGroup->currency;
            $account_balance = MtAccount::getMtAvailableMargin($wallet->id);
        } else {
            $wallet = $user->application->mainAppWallet;
            $currency = $wallet->currency;
            $account_balance = $wallet->balance;
        }

        if ($account_balance < $request->amount) {
            return response()->json([
                'success' => false,
                'message' => 'insufficient funds',
                'data' => [
                    'amount' => ['insufficient funds'],
                ],
            ], 422);
        }

        if ($currency->code != 'USD') {
            $dataRequest = [
                'transfer_amount' => $request->amount,
                'from_currency' => $currency->code,
                'to_currency' => 'USD',
            ];
            $pairDetails = ExchangeRateHelper::getExchangeRate($dataRequest);
            if ($pairDetails['status'] == 'success') {
                $usdAmount = $pairDetails['data']['net_amount'];
                $exchangeRate = $pairDetails['data']['exchange_rate'];
            }
        } else {
            $usdAmount = $request->amount;
            $exchangeRate = 1;
        }

        Transaction::query()->create([
            'application_id' => $app_id,
            'user_id' => $user->id,
            'executed_by' => auth()->user()->id,
            'account_manager_id' => $user->application->getAccountManager()?->id,
            'executed_at' => now(),
            'transaction_type_id' => $transactionType->id,
            'req_amount' => $request->amount,
            'req_currency' => $currency->id,
            'ip_address' => ip_address(),
            'status' => Transaction::STATUS_APPROVED,
            'rec_amount' => $request->amount,
            'rec_currency' => $currency->id,
            'exchange_rate' => $exchangeRate,
            'role_id' => auth()->user()->role_id,
            'comment' => $request->comment,
            'usd_amount' => $usdAmount,
            'fee' => 0,
        ]);

        if ($user->can('access-jsc-regulation')) {
            TransactionService::mtWithdraw($user->application->appMtWallet->id, $request->amount);
        } else {
            TransactionService::walletWithdraw($user->application->appWallet()->first(), $request->amount);
        }

        return response()->json(['success' => true]);
    }

    public function toggleFeature(Request $request, $app_id)
    {
        $user = User::query()->where('application_id', $app_id)->first();

        $disableApplicationFeatureTypeId = DisableApplicationFeatureType::query()->where('key', $request->feature)->value('id');

        $disabledFeature = $user->application->disableApplicationFeature()->whereHas('disableType', function ($t) use ($request) {
            $t->where('key', $request->feature);
        })->orderBy('created_at', 'desc')->first();

        if ($user) {
            if ($disabledFeature && $disabledFeature->active) {
                DisableApplicationFeature::query()
                    ->create([
                        'application_id' => $app_id,
                        'app_feature_type_id' => $disableApplicationFeatureTypeId,
                        'comment' => $request->comment ?? null,
                        'active' => false,
                        'executed_by' => auth()->user()->id,
                    ]);

                return response()->json([
                    'feature' => false,
                    'success' => true,
                ]);
            } else {
                DisableApplicationFeature::query()
                    ->create([
                        'application_id' => $app_id,
                        'app_feature_type_id' => $disableApplicationFeatureTypeId,
                        'comment' => $request->comment ?? null,
                        'active' => true,
                        'executed_by' => auth()->user()->id,
                    ]);

                return response()->json([
                    'feature' => true,
                    'success' => true,
                ]);
            }
        }

        return response()->json([
            'success' => false,
        ]);
    }

    public function heldTransactions($app_id)
    {
        $heldTransactions = Transaction::select('id', 'req_amount', 'usd_amount', 'created_at', 'executed_at', 'comment')
            ->where('transaction_type_id', TransactionType::query()->where('key', 'held')->value('id'))
            ->where('application_id', $app_id)
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json(['heldTransactions' => $heldTransactions]);
    }

    public function getDisabledApplicationFeatures($app_id)
    {
        $application_features = DisableApplicationFeature::select('id', 'app_feature_type_id', 'comment', 'active', 'created_at')
            ->where('application_id', $app_id)
            ->with('disableType')
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json(['application_features' => $application_features]);
    }

    public function removeHeldAmount(Request $request, $app_id)
    {
        $validator = Validator::make($request->all(), [
            'remove_amount' => 'required|numeric|min:1',
            'comment' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'invalid data found when processing input',
                'data' => $validator->messages(),
            ], 422);
        }

        $user = User::query()->where('application_id', $app_id)
        ->with([
            'application.appMtWallet.mtGroup.currency',
            'application.mainAppWallet.currency',
        ])->first();

        if ($user->can('access-jsc-regulation')) {
            $wallet = $user->application->appMtWallet;
            $currency = $wallet->mtGroup->currency;
        } else {
            $wallet = $user->application->mainAppWallet;
            $currency = $wallet->currency;
        }

        $held_amount = $user->application->transaction()
            ->whereHas('transactionType', function ($type) {
                $type->where('key', 'held');
            })->sum('req_amount');

        $unheld_amount = $user->application->transaction()
            ->whereHas('transactionType', function ($type) {
                $type->where('key', 'unheld');
            })->sum('rec_amount');

        $total_of_held = $held_amount - $unheld_amount;

        if ($total_of_held < $request->remove_amount) {
            return response()->json([
                'success' => false,
                'message' => 'insufficient funds',
                'data' => [
                    'remove_amount' => ['Requested amount is greater than held amount'],
                    'amounts' => [
                        'held_amount' => $held_amount,
                        'unheld_amount' => $unheld_amount,
                    ],
                ],
            ], 422);
        }

        if ($currency->code != 'USD') {
            $dataRequest = [
                'transfer_amount' => $request->remove_amount,
                'from_currency' => $currency->code,
                'to_currency' => 'USD',
            ];
            $pairDetails = ExchangeRateHelper::getExchangeRate($dataRequest);
            if ($pairDetails['status'] == 'success') {
                $usdAmount = $pairDetails['data']['net_amount'];
                $exchangeRate = $pairDetails['data']['exchange_rate'];
            }
        } else {
            $usdAmount = $request->remove_amount;
            $exchangeRate = 1;
        }

        if ($user->can('access-jsc-regulation')) {
            $status = TransactionService::mtDeposit($user->application->appMtWallet->id, $request->remove_amount);
            if ($status && array_key_exists('status', $status)) {
                $status = $status['status'];
            }
        } else {
            $status = TransactionService::walletDeposit($user->application->appWallet()->first(), $request->remove_amount);
        }

        if ($status == 'success') {
            $transactionType = TransactionType::query()->where('key', 'unheld')->first();

            $assignedRole = Role::assigneeBasedWorkflow(
                category: 'transaction',
                type: $transactionType->name,
                affiliate_website_id: $user->application?->affiliate_website_id,
            );

            Transaction::query()->create([
                'application_id' => $app_id,
                'user_id' => $user->id,
                'executed_by' => auth()->user()->id,
                'account_manager_id' => $user->application->getAccountManager()?->id,
                'executed_at' => now(),
                'transaction_type_id' => $transactionType->id,
                'req_amount' => $request->remove_amount,
                'req_currency' => $currency->id,
                'ip_address' => ip_address(),
                'status' => Transaction::STATUS_APPROVED,
                'rec_amount' => $request->remove_amount,
                'rec_currency' => $currency->id,
                'exchange_rate' => $exchangeRate,
                'role_id' => $assignedRole->id,
                'comment' => $request->comment,
                'usd_amount' => $usdAmount,
                'fee' => 0,
            ]);

            return response()->json(['success' => true]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Something went wrong',
        ], 422);
    }
}
