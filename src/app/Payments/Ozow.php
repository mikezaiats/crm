<?php

namespace App\Payments;

use App\Models\PaymentGateway;
use App\Models\TemporaryFund;
use App\Models\PaymentGatewayConfig;

class Ozow
{
    public static array $approvedStatus = [
        'Complete',
        'Pending',
        'PendingInvestigation'
    ];

    public static array $failedStatus = [
        'Cancelled',
        'Error',
        'Abandoned',
    ];

    public const SLUG = 'ozow';

    protected $paymentGateway;

    public function __construct()
    {
        $this->paymentGateway = PaymentGateway::query()->where('slug', self::SLUG)->firstOrFail();
    }

    public static function generateSignature($data)
    {
        $slug = 'ozow';
        $payment_config = PaymentGatewayConfig::getPaymentGatewayConfig($slug);
        $concatenatedString = '';
        foreach ($data as $key => $value) {
            if ($key == 'BankName') {
                continue;
            }
            $concatenatedString .= $value;
        }
        $concatenatedString .= $payment_config['PRIVATE_KEY'];
        $hash = strtolower($concatenatedString);
        $hash = hash('sha512', $hash);

        return $hash;
    }

    public function generateRedirectUrl($amount, $pay_currency, $user, $payment_config)
    {
        $countryCode = 'ZA';
        $fund_token = generate_unique_token();
        $bankReference = 'Ozow-' . time();
        $isTest = is_local_env() ? 'true' : 'false';
        $notify_url = route('ozow-webhook');
        $error_url = route('ozow-status-check');
        $success_url = route('ozow-status-check');
        $hash = $payment_config['SITE_CODE'] . $countryCode . $pay_currency->code . $amount . $fund_token . $bankReference . $error_url . $error_url . $success_url . $notify_url . $isTest . $payment_config['PRIVATE_KEY'];
        $hash = strtolower($hash);
        $hash = hash('sha512', $hash);
        $redirectUrl = $payment_config['END_POINT'] . '?SiteCode=' . $payment_config['SITE_CODE'] . '&CountryCode=' . $countryCode . '&CurrencyCode=' . $pay_currency->code .'&Amount=' . $amount . '&TransactionReference='. $fund_token . '&BankReference=' . $bankReference . '&CancelUrl=' .$error_url . '&ErrorUrl=' . $error_url . '&SuccessUrl=' . $success_url . '&NotifyUrl=' . $notify_url . '&IsTest=' . $isTest . '&HashCheck=' . $hash;

        // add temp fund
        TemporaryFund::query()->create([
            'user_id' => $user->id,
            'application_id' => $user->application_id,
            'payment_gateway_id' => $this->paymentGateway->id,
            'req_amount' => $amount,
            'req_currency' => $pay_currency->id,
            'ip_address' => ip_address(),
            'fund_token' => $fund_token,
            'order_id' => $bankReference,
            'status' => '0',
            'extra_transaction_id' => $fund_token
        ]);

        return $redirectUrl;
    }
}
