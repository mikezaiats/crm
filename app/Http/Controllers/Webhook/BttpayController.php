<?php

namespace App\Http\Controllers\Webhook;

use App\Helpers\TransactionHelper;
use App\Http\Controllers\Controller;
use App\Models\PaymentGateway;
use App\Models\PaymentMethodWebhookLog;
use App\Models\TemporaryFund;

/*
[parameters:protected] => Array
(
[success] => 1
[status] => captured
- [error] => . Your card was declined.
[transaction_id] => 1611659243
[time] => 1611659551
[info] => Array
(
info[amt] => 250
info[curr] => USD
info[var1] => 22510
info[var2] => 22535
info[var3] => 20210201235331
info[var4] => 0
info[name] => MOHEMMED ALI MOHEMMED
info[phone] => (964) 7504162448
info[email] => nasrawyay@gmail.com
info[address] => 24-01 44th Road
info[zipcode] => 11101
info[country] => US
info[city] => Long Island City
info[state] => NY
info[mode] => live
info[fee] => 32.11
)info
)
)
 */
class BttpayController extends Controller
{
    private $approvedStatues = ['captured'];

    private $rejectedStatues = ['pending', 'failed'];

    public function status()
    {
        $request = app('request');
        $request = $request->request;

        // enable webhook during weekends and after working hours
        $paymentGateway = PaymentGateway::query()->where('slug', 'bttpay')->first();

        PaymentMethodWebhookLog::query()->create([
            'payment_gateway_id' => $paymentGateway?->id,
            'response' => [
                'request' => request()->all(),
                'header' => request()->headers->all(),
                'method' => request()->method(),
                'type' => 'webhook',
            ],
        ]);

        if ($paymentGateway) {
            $success = $request->get('success');
            $status = $request->get('status');
            $error = $request->get('error');
            $transaction_id = $request->get('transaction_id');

            // Array: amt, curr, mode,..
            $info = $request->get('info');

            if (array_key_exists('amt', $info)) {
                $amount = $info['amt'];
            }

            // supported currencies  USD, GBP, MYR, SGD, IND, THB, PHP
            if (array_key_exists('curr', $info)) {
                $currency = $info['curr'];
            }

            // test, live
            if (array_key_exists('mode', $info)) {
                $mode = $info['mode'];
            }

            if (array_key_exists('var1', $info)) {
                $userId = $info['var1'];
            }

            if (array_key_exists('var2', $info)) {
                $applicationId = $info['var2'];
            }

            if (array_key_exists('var3', $info)) {
                $merchantReference = $info['var3'];
            }

            //  && ($amount && $amount <= 100)
            if ($merchantReference && $userId && $applicationId) {
                $tempFundsObj = TemporaryFund::query()->where([
                    'user_id' => $userId,
                    'application_id' => $applicationId,
                    'order_id' => $merchantReference,
                    'payment_gateway_id' => $paymentGateway?->id,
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
                    // payment transaction ID
                    $tempFundsObj->extra_transaction_id = $transaction_id;
                    $tempFundsObj->comment = $error;

                    if (in_array($status, $this->approvedStatues) && $success == '1' && ($mode && $mode == 'live')) {
                        TransactionHelper::approve($tempFundsObj);
                    } elseif (in_array($status, $this->rejectedStatues)) {
                        // comment on failed
                        TransactionHelper::reject($tempFundsObj);
                    }
                }
            }
        }
    }
}
