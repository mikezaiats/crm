<?php

namespace App\Http\Controllers\Webhook;

use App\Models\TemporaryFund;
use App\Models\PaymentGateway;
use App\Helpers\TransactionHelper;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use App\Models\PaymentMethodWebhookLog;

class AstroPayController extends Controller
{
    private $approvedStatues = ['APPROVED'];

    private $rejectedStatues = ['CANCELLED'];

    private $pendingStatues = ['PENDING'];

    public function validateSignature($callback_request, $received_signature, $secret_key)
    {
        $signature = hash_hmac('sha256', json_encode($callback_request), $secret_key, false);

        if ($signature === $received_signature[0]) {
            return true;
        }

        return false;
    }

    public function status()
    {
        $paymentGateway = PaymentGateway::query()->where('slug', 'astropay')->with([
            'paymentGatewayConfigs'
        ])->first();

        PaymentMethodWebhookLog::query()->create([
            'payment_gateway_id' => $paymentGateway?->id,
            'response' => [
                'request' => request()->request->all(),
                'header' => request()->headers->all(),
                'method' => request()->method(),
                'type' => 'webhook',
            ],
        ]);

        if (!$paymentGateway) {
            Log::channel('payments')->warning('AstroPay payment gateway not found!');

            return;
        }

        $paymentConfig = $paymentGateway->paymentGatewayConfigs->pluck('value', 'key')->toArray();

        if ($paymentConfig
            && array_key_exists('SANDBOX_BASE_URL', $paymentConfig)
            && array_key_exists('BASE_URL', $paymentConfig)
            && array_key_exists('MERCHANT_ID', $paymentConfig)
            && array_key_exists('SECRET_KEY', $paymentConfig)
            && array_key_exists('API_KEY', $paymentConfig)) {
            $request = app('request');
            $callback_request = $request->request->all();
            $callback_header_request = $request->headers->all();

            $status = $callback_request['status'];
            $deposit_external_id = $callback_request['deposit_external_id'];
            $merchant_deposit_id = $callback_request['merchant_deposit_id'];
            $deposit_user_id = $callback_request['deposit_user_id'];
            $end_status_date = $callback_request['end_status_date'];
            $received_signature = $callback_header_request['signature'];

            $secret_key = $paymentConfig['SECRET_KEY'];
            $validate = $this->validateSignature($callback_request, $received_signature, $secret_key);
            if ($validate) {
                if (in_array($status, array_merge($this->approvedStatues, $this->rejectedStatues))) {
                    $tempFundsObj = TemporaryFund::query()->where([
                        'order_id' => $merchant_deposit_id,
                        'payment_gateway_id' => $paymentGateway?->id,
                        'extra_transaction_id' => $deposit_external_id,
                        'status' => '0',
                    ])->with([
                        'user.language',
                        'application.appWallet',
                        'application.affiliateWebsite',
                        'reqCurrency',
                        'paymentGateway',
                        'recMtAccount.mtGroup.currency',
                    ])->first();

                    $tempFundsObj?->increment('attempts');

                    if ($tempFundsObj && $tempFundsObj->attempts == 1) {
                        if (in_array($status, $this->approvedStatues)) {
                            TransactionHelper::approve($tempFundsObj);
                        } elseif (in_array($status, $this->rejectedStatues)) {
                            TransactionHelper::reject($tempFundsObj);
                        }
                    } else {
                    }
                }
            }
        }
    }
}
