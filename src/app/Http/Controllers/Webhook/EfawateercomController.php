<?php

namespace App\Http\Controllers\Webhook;

use App\Helpers\TransactionHelper;
use App\Http\Controllers\Controller;
use App\Models\AppPaymentGateway;
use App\Models\PaymentGateway;
use App\Models\PaymentMethodWebhookLog;
use App\Models\TemporaryFund;
use App\Models\User;
use Illuminate\Http\Request;

class EfawateercomController extends Controller
{
    private $slug = 'e-fawateercom';

    private $paymentGateway;

    public function __construct()
    {
        $this->paymentGateway = PaymentGateway::query()->where('slug', $this->slug)->first();
    }

    public function inquiry(Request $request)
    {
        PaymentMethodWebhookLog::query()->create([
            'payment_gateway_id' => $this->paymentGateway?->id,
            'response' => [
                'request' => request()->all(),
                'header' => request()->headers->all(),
                'method' => request()->method(),
                'type' => 'inquiry webhook',
            ],
        ]);

        $request->validate([
            'billing_number' => 'required|string',
            'service_type' => 'required|string',
        ]);

        $response = [
            'due_amount' => null,
            'customer_name' => null,
            'customer_email' => null,
            'customer_mobile' => null,
            'status' => 1,
        ];

        $bill = AppPaymentGateway::query()->where([
            'account_number' => $request->billing_number,
            'payment_gateway_id' => $this->paymentGateway->id,
        ])->first();

        if (!$bill) {
            $response['status'] = 0;

            return response()->json($response);
        }

        $tempFundsObj = TemporaryFund::query()->where([
            'payment_gateway_id' => $this->paymentGateway->id,
            'app_payment_id' => $bill->id,
            'status' => '0',
        ])->orderBy('id', 'desc')->first();

        if ($tempFundsObj && $tempFundsObj->status == 1) {
            $response['status'] = -1;

            return response()->json($response);
        } elseif (!$tempFundsObj) {
            $response['status'] = 0;

            return response()->json($response);
        }

        $user = User::find($tempFundsObj->user_id);

        $response['due_amount'] = (float) $tempFundsObj->req_amount;
        $response['customer_name'] = $user->full_name;
        $response['customer_email'] = $user->email;
        $response['customer_mobile'] = $user->phone;

        return response()->json($response);
    }

    public function payment(Request $request)
    {
        PaymentMethodWebhookLog::query()->create([
            'payment_gateway_id' => $this->paymentGateway?->id,
            'response' => [
                'request' => request()->all(),
                'header' => request()->headers->all(),
                'method' => request()->method(),
                'type' => 'payment webhook',
            ],
        ]);

        $request->validate([
            'billing_number' => 'required|string',
            'bank_transaction_id' => 'string',
            'joebp_transaction_number' => 'required|string',
            'paid_amount' => 'required|numeric',
            'process_transaction_date' => 'required|date',
        ]);

        $data = $request->all();

        $bill = AppPaymentGateway::query()->where([
            'account_number' => $request->billing_number,
            'payment_gateway_id' => $this->paymentGateway->id,
        ])->first();

        if (!$bill) {
            return response()->json(['status' => 0]);
        }

        $tempFundsObj = TemporaryFund::query()->where([
            'payment_gateway_id' => $this->paymentGateway->id,
            'app_payment_id' => $bill->id,
            'status' => '0',
        ])->orderBy('id', 'desc')->first();

        $tempFundsObj?->increment('attempts');

        if (!$bill || !$tempFundsObj || $data['paid_amount'] != $tempFundsObj->req_amount) {
            TransactionHelper::reject($tempFundsObj);

            return response()->json(['status' => 0]);
        }

        $tempFundsObj->extra_transaction_id = $data['joebp_transaction_number'];
        $tempFundsObj->save();

        if ($tempFundsObj->attempts == 1) {
            TransactionHelper::approve($tempFundsObj);
        }

        return response()->json(['status' => 1]);
    }
}
