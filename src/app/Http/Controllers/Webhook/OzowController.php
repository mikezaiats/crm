<?php

namespace App\Http\Controllers\Webhook;

use App\Helpers\TransactionHelper;
use App\Http\Controllers\Controller;
use App\Models\PaymentGateway;
use App\Models\PaymentMethodWebhookLog;
use App\Models\TemporaryFund;
use App\Payments\Ozow;

class OzowController extends Controller
{
    public function status()
    {
        $data = \request()->all();

        $paymentGateway = PaymentGateway::query()->where('slug', 'ozow')->first();

        PaymentMethodWebhookLog::query()->create([
            'payment_gateway_id' => $paymentGateway?->id,
            'response' => [
                'request' => request()->all(),
                'header' => request()->headers->all(),
                'method' => request()->method(),
                'type' => 'webhook',
            ],
        ]);

        if (!isset($data['SiteCode']) ||
            !isset($data['TransactionId']) ||
            !isset($data['TransactionReference']) ||
            !isset($data['Amount']) ||
            !isset($data['Status']) ||
            !isset($data['CurrencyCode']) ||
            !isset($data['Hash'])
        ) {
            return;
        }

        if (!$this->checkHash($data)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Hash not valid',
            ]);
        }

        $tempFundsObj = $this->getTransaction($data['TransactionReference']);
        if (!$tempFundsObj || !$paymentGateway) {
            return response()->json([
                'status' => 'error',
                'message' => 'No payment found',
            ]);
        }

        $updated_transaction = $this->updateTransaction($tempFundsObj, $data['Status']);

        if ($updated_transaction) {
            return response()->json([
                'status' => 'success',
                'message' => 'Payment updated successfully',
            ]);
        } else {
            return response()->json([
                'status' => 'error',
                'message' => 'Payment failed',
            ]);
        }
    }

    protected function checkHash($data): bool
    {
        $incoming_hash = $data['Hash'];
        unset($data['Hash']);
        $signature_check = Ozow::generateSignature($data);
        if ($incoming_hash !== $signature_check) {
            return false;
        }

        return true;
    }

    protected function updateTransaction($tempFundsObj, $status)
    {
        $tempFundsObj?->increment('attempts');

        if ($status === 'Complete' && $tempFundsObj->attempts == 1) {
            TransactionHelper::approve($tempFundsObj);

            return true;
        }

        TransactionHelper::reject($tempFundsObj);

        return false;
    }

    protected function getTransaction($token)
    {
        return TemporaryFund::query()->where([
            'status' => '0',
            'fund_token' => $token,
        ])->first();
    }
}
