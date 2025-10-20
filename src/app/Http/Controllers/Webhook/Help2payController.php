<?php

namespace App\Http\Controllers\Webhook;

use App\Helpers\TransactionHelper;
use App\Http\Controllers\Controller;
use App\Models\Currency;
use App\Models\PaymentGateway;
use App\Models\PaymentGatewayConfig;
use App\Models\PaymentMethodWebhookLog;
use App\Models\TemporaryFund;
use App\Models\Transaction;
use App\Payments\Help2Pay;
use Illuminate\Http\Request;

/*
(
[ID] => 091570373
[Amount] => 5000000.00
[Currency] => VND
[Customer] => 26809
[Language] => en-us
[Merchant] => M0361
[Reference] => INGOT-HELP2PAY-1617254563
[Datetime] => 2021-04-01 01:22:43PM
[Status] => 000
[Key] => 5E481667E8E3C4467463F38F4D42791C
[Note] => INGOT Brokers Online Funding
[StatementDate] => 2021-04-01 05:26:23AM
[DepositFee] => 125000.00
[ErrorCode] =>
)
 */

class Help2payController extends Controller
{
    public function status()
    {
        $slug = 'help2pay';
        $request = app('request');
        $request = $request->request;

        if (!empty($request)) {
            $payment_gateway = PaymentGateway::query()->where('slug', $slug)->first();
            PaymentMethodWebhookLog::query()->create([
                'payment_gateway_id' => $payment_gateway?->id,
                'response' => [
                    'request' => request()->all(),
                    'header' => request()->headers->all(),
                    'method' => request()->method(),
                    'type' => 'deposit webhook',
                ],
            ]);

            if (empty($payment_gateway)) {
                return false;
            }

            $payment_config = PaymentGatewayConfig::getPaymentGatewayConfig($slug);
            if ($payment_config
                && array_key_exists('MERCHANT_ID', $payment_config)
                && array_key_exists('SECURITY_CODE', $payment_config)) {
                $security_code = $payment_config['SECURITY_CODE'];
                $merchant_id = $payment_config['MERCHANT_ID'];

                $merchant = $request->get('Merchant');
                $customer = $request->get('Customer');
                $reference = $request->get('Reference');
                $currency = $request->get('Currency');
                $amount = $request->get('Amount');
                $status = $request->get('Status');
                $key = $request->get('Key');
                $errorCode = $request->get('ErrorCode');

                $validated_key = md5($merchant . $reference . $customer . $amount . $currency . $status . $security_code);

                if ($merchant_id == $merchant && strtoupper($validated_key) == strtoupper($key)) {
                    $reqCurrencyId = Currency::query()->where('code', $currency)->value('id');

                    $tempFundsObj = TemporaryFund::query()->where([
                        'extra_transaction_id' => $reference,
                        'user_id' => $customer,
                        'req_currency' => $reqCurrencyId,
                        'req_amount' => $amount,
                        'payment_gateway_id' => $payment_gateway?->id,
                        'status' => '0',
                    ])->with([
                        'application',
                        'reqCurrency',
                        'paymentGateway',
                        'recMtAccount.mtGroup.currency',
                    ])->first();

                    $tempFundsObj?->increment('attempts');

                    if ($tempFundsObj && $tempFundsObj->attempts == 1) {
                        if (in_array($status, Help2Pay::$approvedStatues)) {
                            TransactionHelper::approve($tempFundsObj);
                            echo 'true';
                        } elseif (in_array($status, Help2Pay::$rejectedStatues)) {
                            $tempFundsObj->comment = Help2Pay::getMessages($errorCode);
                            TransactionHelper::reject($tempFundsObj);
                            echo 'true';
                        }
                    } else {
                        echo 'false';
                    }
                } else {
                    echo 'false';
                }
            } else {
                echo 'false';
            }
        } else {
            echo 'false';
        }
    }

    public function verifyWithdraw(Request $request)
    {
        $slug = 'help2pay';
        $payment_gateway = PaymentGateway::query()->where('slug', $slug)->first();

        PaymentMethodWebhookLog::query()->create([
            'payment_gateway_id' => $payment_gateway?->id,
            'response' => [
                'request' => request()->all(),
                'header' => request()->headers->all(),
                'method' => request()->method(),
                'type' => 'verify withdrawal webhook',
            ],
        ]);

        if (!$request->has('transId') || !$request->has('key')) {
            echo 'false';

            return;
        }

        $payment_config = PaymentGatewayConfig::getPaymentGatewayConfig($slug);

        if ($payment_config
            && array_key_exists('MERCHANT_ID', $payment_config)
            && array_key_exists('SECURITY_CODE', $payment_config)
        ) {
            $key = $request->query('key');
            $transactionID = $request->query('transId');

            // 'extra_transaction_id' => $key,
            $tempFundsObj = Transaction::query()->where([
                'extra_transaction_id' => $transactionID,
                'source' => $payment_gateway->id,
                'status' => Transaction::STATUS_APPROVED,
            ])
                ->first();

            if (!$tempFundsObj) {
                echo 'false';

                return;
            } else {
                $currencyCode = Currency::id($tempFundsObj->rec_currency)->first()?->code;

                $encodedKey = md5(
                    $payment_config['MERCHANT_ID'] . $transactionID . $tempFundsObj->user_id . number_format($tempFundsObj->rec_amount, 2, '.', '') .
                    $currencyCode . date('YmdHis', $tempFundsObj->created_at->timestamp) . $tempFundsObj->appPaymentBank->account_number . $payment_config['SECURITY_CODE']
                );

                if (strtoupper($encodedKey) == strtoupper($key)) {
                    echo 'true';

                    return;
                } else {
                    echo 'false';

                    return;
                }
            }
        } else {
            echo 'false';

            return;
        }

        echo 'false';
    }

    public function withdrawStatus(Request $request)
    {
        $slug = 'help2pay';

        if (!$request->has('MerchantCode')) {
            echo 'false';

            return;
        }

        $payment_gateway = PaymentGateway::query()->where('slug', $slug)->first();

        PaymentMethodWebhookLog::query()->create([
            'payment_gateway_id' => $payment_gateway?->id,
            'response' => [
                'request' => request()->all(),
                'header' => request()->headers->all(),
                'method' => request()->method(),
                'type' => 'withdrawal status webhook',
            ],
        ]);

        if (empty($payment_gateway)) {
            echo 'false';

            return;
        }

        $payment_config = PaymentGatewayConfig::getPaymentGatewayConfig($slug);
        if ($payment_config
            && array_key_exists('MERCHANT_ID', $payment_config)
            && array_key_exists('SECURITY_CODE', $payment_config)
        ) {
            $security_code = $payment_config['SECURITY_CODE'];
            $merchant_id = $payment_config['MERCHANT_ID'];

            $merchant = $request->get('MerchantCode');
            $memberCode = $request->get('MemberCode');
            $transactionID = $request->get('TransactionID');
            $amount = $request->get('Amount');
            $currencyCode = $request->get('CurrencyCode');
            $status = $request->get('Status');
            $key = $request->get('Key');

            $validatedKey = md5($merchant . $transactionID . $memberCode . $amount . $currencyCode . $status . $security_code);

            if ($merchant_id == $merchant && strtoupper($validatedKey) == strtoupper($key)) {
                $tempFundsObj = Transaction::query()->where([
                    'extra_transaction_id' => $transactionID,
                    'source' => $payment_gateway->id,
                    'status' => Transaction::STATUS_APPROVED,
                ])->with([
                    'application',
                    'reqCurrency',
                    'paymentGateway',
                    'recMtAccount.mtGroup.currency',
                ])->first();

                if ($tempFundsObj) {
                    if (in_array($status, Help2Pay::$approvedStatues)) {
                        echo 'true';
                    } elseif (in_array($status, Help2Pay::$rejectedStatues)) {
                        echo 'true';
                        Transaction::id($tempFundsObj->id)
                            ->status(Transaction::STATUS_APPROVED)
                            ->update([
                                'status' => 0,
                                'comment' => 'system log, Help2Pay response : ' . $request->get('Message') . ' Status is ' . $status,
                            ]);
                    }
                } else {
                    echo 'false';
                }
            } else {
                echo 'false';
            }
        } else {
            echo 'false';
        }
    }
}
