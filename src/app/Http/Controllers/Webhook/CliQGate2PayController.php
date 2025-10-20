<?php

namespace App\Http\Controllers\Webhook;

use App\Models\Application;
use Illuminate\Http\Request;
use App\Models\TemporaryFund;
use App\Models\PaymentGateway;
use App\Helpers\TransactionHelper;
use App\Http\Controllers\Controller;
use App\Models\Currency;
use App\Models\PaymentMethodWebhookLog;
use Illuminate\Support\Facades\Validator;

class CliQGate2PayController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        $slug = 'cliq-g2p';

        $data = $request->all();

        $paymentGateway = PaymentGateway::query()->where('slug', $slug)->first();

        if (!$paymentGateway) {
            return response()->json([
                'isSuccess' => false,
                'errors' => 'Payment gateway not found',
            ]);
        }

        PaymentMethodWebhookLog::query()->create([
            'payment_gateway_id' => $paymentGateway->id,
            'response' => [
                'request' => request()->all(),
                'header' => request()->headers->all(),
                'method' => request()->method(),
                'type' => 'webhook',
            ],
        ]);

        // validate the request
        $deposit = $paymentGateway->getPaymentGatewayException();

        $minDepositCondition = 'min:1';
        $maxDepositCondition = $deposit['max_deposit'] ? 'max:' . $deposit['max_deposit'] : '';

        $rules = [
            'customerId' => ['required', 'exists:applications,id,deleted_at,NULL'],
            'depositAmount' => ['required', 'numeric'],
            'currency' => ['required', 'exists:currencies,code,deleted_at,NULL'],
            'transactionId' => ['required', 'string', 'max:191'],
        ];

        if (!empty($minDepositCondition)) {
            $rules['depositAmount'][] = $minDepositCondition;
        }

        if (!empty($maxDepositCondition)) {
            $rules['depositAmount'][] = $maxDepositCondition;
        }

        $validator = Validator::make($data, $rules);

        if ($validator->fails()) {
            return response()->json([
                'isSuccess' => false,
                'errors' => $validator->messages(),
            ]);
        }

        // check the receiver user
        $application = Application::query()
            ->active()
            ->where('id', $data['customerId'])
            ->with([
                'mainUser:id,users.application_id'
            ])
            ->first();

        $jodCurrencyId = Currency::query()->where('code', $data['currency'])->value('id');

        $tempFund = TemporaryFund::query()->updateOrCreate([
            'user_id' => $application->mainUser->id,
            'application_id' => $application->id,
            'payment_gateway_id' => $paymentGateway->id,
            'extra_transaction_id' => $data['transactionId'],
            'status' => '0',
        ], [
            'req_amount' => $data['depositAmount'],
            'req_currency' => $jodCurrencyId ?? null,
            'ip_address' => ip_address(),
            'fund_token' => generate_unique_token(),
        ]);

        TransactionHelper::approve($tempFund);

        return response()->json([
            'isSuccess' => true,
            'errors' => [],
        ]);
    }
}
