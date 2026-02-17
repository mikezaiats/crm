<?php

namespace App\Http\Controllers\Webhook;

use Exception;
use App\Models\User;
use App\Models\Transaction;
use App\Models\TemporaryFund;
use App\Models\PaymentGateway;
use App\Mail\ApproveWithdrawal;
use App\Helpers\TransactionHelper;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Mail;
use App\Models\PaymentMethodWebhookLog;

class InteracController extends Controller
{
    private $approvedStatues = ['successful'];

    private $rejectedStatues = ['failed'];

    public function validateCallback($payment_config)
    {
        $status = false;

        if ($payment_config
            && array_key_exists('HEXO_INTERAC_SHOP_ID', $payment_config)
            && array_key_exists('HEXO_INTERAC_SECRET_KEY', $payment_config)) {
            $request = app('request');
            $header_accept = $request->headers->all();

            if (!isset($header_accept)) {
                return false;
            }

            $shop_id = $payment_config['HEXO_INTERAC_SHOP_ID'];
            $secret_key = $payment_config['HEXO_INTERAC_SECRET_KEY'];
            $request_shop_id = $header_accept['php-auth-user'][0];
            $request_secret_key = $header_accept['php-auth-pw'][0];

            if ($request_shop_id == $shop_id && $secret_key == $request_secret_key) {
                $status = true;
            }
        }

        return $status;
    }

    public function status()
    {
        $request = app('request');

        $callback_request = $request->request->all();
        $transaction = $callback_request['transaction'];
        $status = $transaction['status'];
        $type = $transaction['type'];

        $payment_gateway = PaymentGateway::query()->where('slug', 'interac')->first();

        PaymentMethodWebhookLog::query()->create([
            'payment_gateway_id' => $payment_gateway?->id,
            'response' => [
                'request' => request()->all(),
                'header' => request()->headers->all(),
                'method' => request()->method(),
                'type' => 'webhook',
            ],
        ]);

        if (in_array($status, array_merge($this->approvedStatues, $this->rejectedStatues))) {
            if ($payment_gateway && $type == 'payment') {
                $payment_config = $payment_gateway->paymentGatewayConfigs->pluck('value', 'key')->toArray();
                $validate_request = $this->validateCallback($payment_config);
                if ($validate_request) {
                    $transaction_id = $transaction['tracking_id'];
                    $fund_token = $transaction['additional_data']['fund_token'];

                    $tempFundsObj = TemporaryFund::query()->where([
                        'order_id' => $transaction_id,
                        'payment_gateway_id' => $payment_gateway?->id,
                        'status' => '0',
                        'fund_token' => $fund_token,
                    ])->with([
                        'user.language',
                        'application.appWallet',
                        'application.affiliateWebsite',
                        'reqCurrency',
                        'paymentGateway',
                        'recMtAccount.mtGroup.currency',
                    ])->first();

                    $tempFundsObj?->increment('attempts');

                    $tempFundsObj->extra_transaction_id = $transaction_id;

                    if ($tempFundsObj && $tempFundsObj->attempts == 1) {
                        if (in_array($status, $this->approvedStatues)) {
                            TransactionHelper::approve($tempFundsObj);
                        } elseif (in_array($status, $this->rejectedStatues)) {
                            TransactionHelper::reject($tempFundsObj);
                        }
                    }
                }
            } elseif ($payment_gateway && $type == 'payout') {
                $email_data = $transaction['billing_address'];
                $email = $email_data['email'];

                $transaction_id = $transaction['tracking_id'];
                $user = User::exactEmail($email)->first();

                if (!empty($user) && in_array($status, $this->approvedStatues)) {
                    $user_email = $user->email;
                    $user_locale = $user_email->language->abbreviation ?? 'en';

                    try {
                        Mail::to($user_email)->locale($user_locale)->send(new ApproveWithdrawal(
                            userObj:$user,
                            lang:$user_locale
                        ));
                    } catch (Exception $e) {
                        report_error(['table_name' => 'interac_approval_mail'], $e);
                    }
                } else {
                    Transaction::id($transaction_id)
                        ->status(Transaction::STATUS_APPROVED)
                        ->update([
                            'status' => 0,
                            'comment' => 'system log, interac response : '.$transaction['payout']['status'].' '.$transaction['payout']['message'],
                        ]);
                }
            }
        }
    }
}
