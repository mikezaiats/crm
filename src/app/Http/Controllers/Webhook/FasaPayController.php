<?php

namespace App\Http\Controllers\Webhook;

use App\Helpers\TransactionHelper;
use App\Http\Controllers\Controller;
use App\Models\PaymentGateway;
use App\Models\PaymentMethodWebhookLog;
use App\Models\TemporaryFund;

/**
 * return success parameters sample is:
 * /?fp_paidto=FPX2699
 * &fp_paidby=FPX2993
 * &fp_amnt=10000.00
 * &fp_fee_amnt=100.00
 * &fp_fee_mode=FiS
 * &fp_total=10000.00
 * &fp_currency=IDR
 * &fp_batchnumber=TR2021113096733
 * &fp_store=INGOT+BROKERS
 * &fp_timestamp=2021-11-30+15%3A34%3A03
 * &item_number=1
 * &track_id=1be991cc1252358169145f50b0b49099
 * &order_id=fasapay1638261212
 * &yt0=Return+to+Merchant
 *
 * # webhook parameters
 * [fp_paidto] => FPX3209
 * [fp_paidby] => FPX3858
 * [fp_amnt] => 1000.00
 * [fp_fee_amnt] => 100.00
 * [fp_fee_mode] => FiS
 * [fp_total] => 1000.00
 * [fp_currency] => IDR
 * [fp_batchnumber] => TR2021113049089
 * [fp_store] => INGOT BROKERS
 * [fp_timestamp] => 2021-11-30 16:20:33
 * [fp_unix_time] => 1638264033
 * [fp_merchant_ref] =>
 * [fp_sec_field] =>
 * [item_number] => 1
 * [track_id] => 7eb2376dfcf83c7e4d9b561845b8a5ca
 * [order_id] => fasapay1638264008
 * [fp_hash] => ab36db0272aa831b38891f513d9807221445310181d6f202ea07006d64058c59
 * [fp_hash_2] => bff3935e90698ac53800e7def5375f0ae2121f0dacbc74d5ba3f54bb56c179d5
 *
 * [fp_hash_list] => fp_amnt|fp_batchnumber|fp_currency|fp_fee_amnt|fp_fee_mode|fp_merchant_ref|fp_paidby|fp_paidto|fp_sec_field|fp_store|fp_timestamp|
 * fp_total|fp_unix_time|item_number|order_id|track_id|SCI_SECURITY_WORD
 *
 * [fp_hash_all] => b45f72742a693880624c03b0e617ae8e3c78df7ab682c3e3b4b9b6dfe84cd958
 * [fp_hmac] => cb68abb9550764e71f5a40033280c5c544c20aebc5c2c74ab670826bbd32bb251000.00|TR2021113049089|IDR|100.00|FiS||FPX3858|FPX3209||INGOT BROKERS|
 * 2021-11-30 16:20:33|1000.00|1638264033|1|fasapay1638264008|7eb2376dfcf83c7e4d9b561845b8a5ca|
 */
class FasaPayController extends Controller
{
    public function status()
    {
        $slug = 'fasapay';
        $request = app('request');
        $request = $request->request;
        $fpSecurityWord = null;

        $paymentGateway = PaymentGateway::query()->where('slug', $slug)->with(['paymentGatewayConfigs'])->first();

        PaymentMethodWebhookLog::query()->create([
            'payment_gateway_id' => $paymentGateway?->id,
            'response' => [
                'request' => request()->all(),
                'header' => request()->headers->all(),
                'method' => request()->method(),
                'type' => 'webhook',
            ],
        ]);

        // Retrieve data returned in payment gateway callback
        // Varies per payment gateway
        $fp_paidto = $request->get('fp_paidto');
        $fp_paidby = $request->get('fp_paidby');
        $fp_amnt = $request->get('fp_amnt');
        $fp_fee_amnt = $request->get('fp_fee_amnt');
        $fp_fee_mode = $request->get('fp_fee_mode');
        $fp_total = $request->get('fp_total');
        $fp_currency = $request->get('fp_currency');
        $fp_batchnumber = $request->get('fp_batchnumber');
        $fp_store = $request->get('fp_store');
        $order_id = $request->get('order_id');
        $track_id = $request->get('track_id');
        $fp_merchant_ref = $request->get('fp_merchant_ref');
        $fp_timestamp = $request->get('fp_timestamp');
        $fp_unix_time = $request->get('fp_unix_time');
        $fp_hash_list = $request->get('fp_hash_list');
        $fp_sec_field = $request->get('fp_sec_field');
        $item_number = $request->get('item_number');

        $hash = $request->get('fp_hash');
        $fp_hash_2 = $request->get('fp_hash_2');
        $fp_hash_all = $request->get('fp_hash_all');

        $payment_config = $paymentGateway->paymentGatewayConfigs->pluck('value', 'key')->toArray();
        if ($payment_config
            && array_key_exists('SECURITY_WORD', $payment_config)) {
            $fpSecurityWord = $payment_config['SECURITY_WORD'];

            /**
             * Validate callback authenticity.
             * Most payment gateways provide a method of verifying that a callback originated from them. In the case of our example here, this is achieved by
             * way of a shared secret which is used to build and compare a hash.
             */
            $dataArr = [];
            $dataArr['fp_amnt'] = $fp_amnt;
            $dataArr['fp_batchnumber'] = $fp_batchnumber;
            $dataArr['fp_currency'] = $fp_currency;
            $dataArr['fp_fee_amnt'] = $fp_fee_amnt;
            $dataArr['fp_fee_mode'] = $fp_fee_mode;
            $dataArr['fp_merchant_ref'] = $fp_merchant_ref;
            $dataArr['fp_paidby'] = $fp_paidby;
            $dataArr['fp_paidto'] = $fp_paidto;
            $dataArr['fp_sec_field'] = $fp_sec_field;
            $dataArr['fp_store'] = $fp_store;
            $dataArr['fp_timestamp'] = $fp_timestamp;
            $dataArr['fp_total'] = $fp_total;
            $dataArr['fp_unix_time'] = $fp_unix_time;
            $dataArr['item_number'] = $item_number;
            $dataArr['order_id'] = $order_id;
            $dataArr['track_id'] = $track_id;

            $stringToHash = '';
            foreach ($dataArr as $value) {
                $stringToHash .= $value.'|';
            }

            $stringToHash .= $fpSecurityWord;

            $sha256 = hash('sha256', $stringToHash);

            if ($fp_hash_all == $sha256) {
                // approve the transaction
                $tempFundsObj = TemporaryFund::query()->where([
                    'order_id' => $order_id,
                    'payment_gateway_id' => $paymentGateway?->id,
                    'status' => '0',
                    'fund_token' => $track_id,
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
                    TransactionHelper::approve($tempFundsObj);

                    return response('OK', 200);
                } else {
                }
            }
        }
    }
}
