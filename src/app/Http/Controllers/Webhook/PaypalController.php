<?php

namespace App\Http\Controllers\Webhook;

use App\Helpers\TransactionHelper;
use App\Http\Controllers\Controller;
use App\Models\PaymentGateway;
use App\Models\PaymentMethodWebhookLog;
use App\Models\TemporaryFund;
use Exception;

/*
[2021-11-11 09:26:29] staging.INFO: Symfony\Component\HttpFoundation\InputBag Object
(
[parameters:protected] => Array
(
[payment_status] => Completed
[custom] => hgsdgfjdkgldfgmblkfghl
[business] => paypal@ingotbrokers.com.jo
[payer_email] => e.aboushi@ingotbrokers.com
[mc_currency] => USD
[verify_sign] => AYvApQjPaEK2tFXuE1zKCJB4vLEIApcrivJfdf7xCqw2nYOPy7GQtNzT
[mc_gross] => 3.00
[ipn_track_id] => a3f9ff2eea007
[txn_id] => 3J324682KT338072D
[payment_type] => instant

[protection_eligibility] => Ineligible
[address_status] => confirmed
[payer_id] => TVTWYSWCA4FX8
[address_street] => Amman
[payment_date] => 23:26:18 Nov 10, 2021 PST
[charset] => UTF-8
[address_zip] =>
[first_name] => Ehab
[mc_fee] => 0.45
[address_country_code] => JO
[address_name] => Ehab Aboushi
[notify_version] => 3.9
[payer_status] => unverified
[address_country] => Jordan
[address_city] => Amman
[quantity] => 1
[last_name] => Aboushi
[address_state] =>
[payment_fee] => 0.45
[shipping_discount] => 0.00
[insurance_amount] => 0.00
[receiver_id] => 939ASDNXJ9A6L
[txn_type] => web_accept
[item_name] => INGOT Brokers Online Funding
[discount] => 0.00
[item_number] => 1
[residence_country] => JO
[receipt_id] => 0524-7712-5042-0372
[shipping_method] => Default
[transaction_subject] =>
[payment_gross] => 3.00
)
)

 */
class PaypalController extends Controller
{
    private $approvedStatues = ['VERIFIED'];

    private $rejectedStatues = ['INVALID'];

    public function status()
    {
        $request = app('request');
        $request = $request->request->all();

        $paymentGateway = PaymentGateway::query()->where('slug', 'paypal')->with(['paymentGatewayConfigs'])->first();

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
            $paymentConfig = $paymentGateway->paymentGatewayConfigs->pluck('value', 'key')->toArray();
            if ($paymentConfig && array_key_exists('BASE_URL', $paymentConfig)
                && array_key_exists('MERCHANT_ID', $paymentConfig)
                && array_key_exists('business', $request)
                && $request['business'] == $paymentConfig['MERCHANT_ID']) {
                $depositMerchantUrl = $paymentConfig['BASE_URL'];
                $depositAuthenticationCode = $paymentConfig['MERCHANT_ID'];

                $tx_hash = $request['custom'] ?? null;
                $txn_id = $request['txn_id'] ?? null;
                $payment_status = $request['payment_status'] ?? null;
                $mc_gross = $request['mc_gross'] ?? null;
                $mc_currency = $request['mc_currency'] ?? null;
                $business = $request['business'] ?? null;
                $payer_email = $request['payer_email'] ?? null;
                $verify_sign = $request['verify_sign'] ?? null;

                $status = $this->verifyPayment($request);

                if ($status && $tx_hash) {
                    $tempFundsObj = TemporaryFund::query()->where([
                        'payment_gateway_id' => $paymentGateway?->id,
                        'fund_token' => $tx_hash,
                        'status' => '0',
                    ])->with([
                        'application',
                        'reqCurrency',
                        'paymentGateway',
                        'recMtAccount.mtGroup.currency',
                    ])->first();

                    $tempFundsObj?->increment('attempts');

                    if (!$tempFundsObj || $tempFundsObj->attempts > 1) {
                        return false;
                    }

                    if (in_array($status, $this->approvedStatues)) {
                        if ($txn_id) {
                            $tempFundsObj->extra_transaction_id = $txn_id;
                        }

                        TransactionHelper::approve($tempFundsObj);
                    } elseif (in_array($status, $this->rejectedStatues)) {
                        TransactionHelper::reject($tempFundsObj);
                    }
                }
            }
        }
    }

    private function verifyPayment($data)
    {
        $req = 'cmd=_notify-validate';
        foreach ($data as $key => $value) {
            $value = urlencode(stripslashes($value));
            $value = preg_replace('/(.*[^%^0^D])(%0A)(.*)/i', '${1}%0D%0A${3}', $value); // IPN fix
            $req .= "&$key=$value";
        }

        $ch = curl_init('https://ipnpb.paypal.com/cgi-bin/webscr');
        curl_setopt($ch, CURLOPT_HTTP_VERSION, CURL_HTTP_VERSION_1_1);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $req);
        curl_setopt($ch, CURLOPT_SSLVERSION, 6);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, !is_local_env());
        curl_setopt($ch, CURLOPT_FORBID_REUSE, 1);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 30);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Connection: Close']);
        $responce = curl_exec($ch);

        if (!$responce) {
            return false;
        }

        $info = curl_getinfo($ch);
        $httpCode = $info['http_code'];
        if ($httpCode != 200) {
            throw new Exception("PayPal responded with http code $httpCode");
        }
        curl_close($ch);

        return $responce;
    }
}
