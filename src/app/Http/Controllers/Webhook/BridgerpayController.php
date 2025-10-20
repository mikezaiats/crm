<?php

namespace App\Http\Controllers\Webhook;

use App\Models\TemporaryFund;
use App\Models\PaymentGateway;
use App\Helpers\TransactionHelper;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use App\Models\PaymentMethodWebhookLog;

class BridgerpayController extends Controller
{
    private $approvedStatues = ['approved'];

    private $rejectedStatues = ['declined'];

    public function status()
    {
        $paymentGateway = PaymentGateway::query()->where('slug', 'bridgerpay')->first();

        PaymentMethodWebhookLog::query()->create([
            'payment_gateway_id' => $paymentGateway?->id,
            'response' => [
                'request' => request()->all(),
                'header' => request()->headers->all(),
                'method' => request()->method(),
                'type' => 'webhook',
            ],
        ]);

        if (!$paymentGateway) {
            Log::channel('payments')->warning('bridgerpay payment gateway not found!');

            return;
        }

        $request = app('request');
        $request = $request->request;

        $requestWebhook = $request->get('webhook');
        $requestData = $request->get('data');
        $requestMeta = $request->get('meta');

        // transaction data
        $hookType = $requestWebhook['type'];
        $orderId = $requestData['order_id'];
        $payload = $requestMeta['payload'];

        if (in_array($hookType, ['approved', 'declined'])) {
            $tempFundsObj = TemporaryFund::query()->where([
                'fund_token' => $payload,
                'order_id' => $orderId,
                'status' => '0',
            ])->with([
                'application',
                'reqCurrency',
                'paymentGateway',
                'recMtAccount.mtGroup.currency',
            ])->first();

            $tempFundsObj?->increment('attempts');

            if ($tempFundsObj && $tempFundsObj->attempts == 1) {
                // Bridgerpay data
                $status = $requestData['charge']['attributes']['status'];
                $amount = $requestData['charge']['attributes']['amount'];
                $currencyCode = $requestData['charge']['attributes']['currency'];
                $ipAddress = $requestData['charge']['attributes']['source']['ip_address'];

                if ($tempFundsObj) {
                    if (in_array($status, $this->approvedStatues)) {
                        TransactionHelper::approve($tempFundsObj);
                    } elseif (in_array($status, $this->rejectedStatues)) {
                        TransactionHelper::reject($tempFundsObj);
                    }
                }
            }
        }
    }
}
