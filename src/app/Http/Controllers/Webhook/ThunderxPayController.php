<?php

namespace App\Http\Controllers\Webhook;

use App\Helpers\TransactionHelper;
use App\Http\Controllers\Controller;
use App\Models\PaymentGateway;
use App\Models\PaymentMethodWebhookLog;
use App\Models\TemporaryFund;

/**
 * Transaction Approved:
 * {
 * "provider":"thunderxpay",
 * "transaction_code":"20190513062853",
 * "verify_date":"2019-05-16 12:59:59",
 * "deposit_amount":"1000.00",
 * "status" : "AP",
 * "trace_id" : "trrtrtrt1111111"
 * "message" : "Approve Transaction" ,
 * "remark" : "",
 * "signature" : hash('sha256',thunderxpay+transaction_code+trace_id+status+auth_password),
 * }
 * Transaction Rejected:
 * {
 * "provider":"thunderxpay",
 * "transaction_code":"20190513062853",
 * "deposit_amount":"1000.00",
 * "verify_date":"2019-05-16 12:59:59",
 * "status" : "RJ",
 * "trace_id" : "trrtrtrt1111111"
 * "message" : " Transaction Rejected " ,
 * "remark" : "Your balance incorrect, slip payment is duplicate",
 * "signature" : hash('sha256',thunderXpay+transaction_code+trace_id+status+auth_password),
 * }
 * NOTE: this controller URL is saved on ThunderXPay side, if there's any modification on the URL please make sure to inform the 3rd party
 */
class ThunderxPayController extends Controller
{
    /**
     * this controller handels one payment method with two different slugs
     */
    private $paymentSlug = 'thunderx';

    private $paymentSlug1 = 'thunderx-qr';

    private $paymentSlug2 = 'thunderx-instant';

    private $approvedStatues = ['AP'];

    private $rejectedStatues = ['RJ'];

    public function status()
    {
        // This controller will handle the thunderx QR & thunderx instant bank payments

        $appRequest = app('request');
        $request = $appRequest->request;
        $fpSecurityWord = null;

        // Retrieve data returned in payment gateway callback
        // Varies per payment gateway
        $provider = $request->get('provider');
        $transactionCode = $request->get('transaction_code');
        $depositAmount = $request->get('deposit_amount');
        $verifyDate = $request->get('verify_date');
        $status = $request->get('status');
        $traceId = $request->get('trace_id');
        $message = $request->get('message');
        $remark = $request->get('remark');
        $signature = $request->get('signature');

        $paymentGateways = PaymentGateway::query()->whereIn('slug', [$this->paymentSlug1, $this->paymentSlug2])->with(['paymentGatewayConfigs'])->get();
        if (!$paymentGateways->first()) {
            return;
        }

        $paymentGateway = $paymentGateways->first();
        /**
         * all payment requests will be logs as one payment for both QR and Instant payments
         */
        PaymentMethodWebhookLog::query()->create([
            'payment_gateway_id' => $paymentGateway?->id,
            'response' => [
                'request' => request()->all(),
                'header' => request()->headers->all(),
                'method' => request()->method(),
                'type' => 'webhook',
            ],
        ]);

        $payment_config = $paymentGateway->paymentGatewayConfigs->pluck('value', 'key')->toArray();
        if (!$payment_config || ($payment_config['AUTH_PASSWORD'] ?? null) == null) {
            return;
        }

        $authPassword = $payment_config['AUTH_PASSWORD'];

        /**
         * Validate callback authenticity.
         *  hash('sha256',thunderxpay+transaction_code+trace_id+status+auth_password),
         */
        $sha256 = hash('sha256', 'thunderxpay'.$transactionCode.$traceId.$status.$authPassword);
        if ($signature == $sha256) {
            if (!in_array($status, $this->rejectedStatues) && !in_array($status, $this->approvedStatues)) {
                //# DO nothing payment status still pending
                return;
            }

            $paymentGatewayIds = $paymentGateways->pluck('id')->toArray();

            if (in_array($status, $this->rejectedStatues)) {
                $this->updateTransaction('reject', $paymentGatewayIds, $transactionCode, $traceId, $remark);

                return;
            }

            if (in_array($status, $this->approvedStatues)) {
                // approve the transaction
                $this->updateTransaction('approved', $paymentGatewayIds, $transactionCode, $traceId, $remark);

                return 1;
            }
        } else {
        }

        return;
    }

    private function updateTransaction($status, $paymentGatewayIds, $orderId, $trackId, $comment = null)
    {
        if (!is_array($paymentGatewayIds)) {
            $paymentGatewayIds = [$paymentGatewayIds];
        }

        $tempFundsObj = TemporaryFund::query()->where([
            'order_id' => $orderId,
            'status' => '0',
            'fund_token' => $trackId,
        ])->whereIn('payment_gateway_id', $paymentGatewayIds)
        ->with([
            'user.language',
            'application.appWallet',
            'application.affiliateWebsite',
            'reqCurrency',
            'paymentGateway',
            'recMtAccount.mtGroup.currency',
        ])->first();

        $tempFundsObj?->increment('attempts');

        if ($tempFundsObj && $tempFundsObj->attempts == 1) {
            if (!empty($comment)) {
                $tempFundsObj->comment = $comment;
            }

            if ($status == 'approved') {
                TransactionHelper::approve($tempFundsObj);
            } elseif ($status == 'reject') {
                TransactionHelper::reject($tempFundsObj);
            }
        }
    }
}
