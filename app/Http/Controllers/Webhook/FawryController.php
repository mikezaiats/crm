<?php

namespace App\Http\Controllers\Webhook;

use Illuminate\Http\Request;
use App\Models\TemporaryFund;
use App\Models\PaymentGateway;
use App\Helpers\TransactionHelper;
use App\Http\Controllers\Controller;
use App\Models\PaymentMethodWebhookLog;

class FawryController extends Controller
{
    private $approvedStatuses = ['PAID'];

    private $rejectedStatuses = ['CANCELED', 'FAILED', 'FAILD', 'EXPIRED'];

    private $refundStatuses = ['REFUNDED', 'PARTIAL_REFUNDED'];

    public function status(Request $request)
    {
        $slug = 'fawry';

        $request = $request->all();

        $paymentGateway = PaymentGateway::query()->where('slug', $slug)->first();

        PaymentMethodWebhookLog::query()->create([
            'payment_gateway_id' => $paymentGateway?->id,
            'response' => [
                'request' => request()->all(),
                'header' => request()->headers->all(),
                'method' => request()->method(),
                'type' => 'webhook',
            ],
        ]);

        $orderStatus = $request['orderStatus'] ?? null;

        if (in_array($orderStatus, $this->approvedStatuses)) {
            $this->processApprovedPayment($request);
        } elseif (in_array($orderStatus, $this->rejectedStatuses)) {
            $this->processRejectedPayment($request);
        } else {
            return response()->json([
                'message' => 'Order received with status: ' . $orderStatus,
            ]);
        }

        return response()->json([
            'message' => 'Callback processed successfully',
        ]);
    }

    private function processApprovedPayment($request)
    {
        $merchantRefNumber = $request['merchantRefNumber'] ?? null;

        $tempFundsObj = TemporaryFund::query()->where('extra_transaction_id', $merchantRefNumber)->first();
        if (!$tempFundsObj) {
            return response()->json([
                'message' => 'Order not found',
            ], 400);
        }

        $tempFundsObj?->increment('attempts');

        if ($tempFundsObj->attempts > 1) {
            return response()->json([
                'message' => 'Transaction already being processed',
            ]);
        }

        TransactionHelper::approve($tempFundsObj);

        return response()->json([
            'message' => 'Success approved',
        ], 200);
    }

    private function processRejectedPayment($request)
    {
        $merchantRefNumber = $request['merchantRefNumber'] ?? null;

        $tempFundsObj = TemporaryFund::query()->where('extra_transaction_id', $merchantRefNumber)->first();
        if (!$tempFundsObj) {
            return response()->json([
                'message' => 'Order not found',
            ], 400);
        }

        $tempFundsObj?->increment('attempts');

        if ($tempFundsObj->attempts > 1) {
            return response()->json([
                'message' => 'Transaction already being processed',
            ]);
        }

        $tempFundsObj->extra_transaction_id = $request['fawryRefNumber'] ?? null;

        TransactionHelper::reject($tempFundsObj);

        return response()->json([
            'message' => 'Success rejected',
        ], 200);
    }
}
