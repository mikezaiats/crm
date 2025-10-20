<?php

namespace App\Payments;

use App\Models\AppPaymentGateway;
use App\Models\TemporaryFund;

class EfawateercomNew
{
    private $paymentGateway;

    private $user;

    public function __construct($paymentGateway, $user)
    {
        $this->paymentGateway = $paymentGateway;
        $this->user = $user;
    }

    public function generateBill($amount, $currencyId)
    {
        $bill = AppPaymentGateway::query()->where([
            'application_id' => $this->user->application->id,
            'payment_gateway_id' => $this->paymentGateway->id,
        ])->first();

        // create one if isn't exits
        $bill_num = $bill->account_number ?? null;
        if (!$bill) {
            $bill_num = $this->generateBillingId();
            $bill = AppPaymentGateway::query()->create([
                'account_number' => $bill_num,
                'payment_gateway_id' => $this->paymentGateway->id,
                'application_id' => $this->user->application->id,
            ]);
        }

        // delete all the previous transactions before creating a new one
        TemporaryFund::query()->where([
            'payment_gateway_id' => $this->paymentGateway->id,
            'app_payment_id' => $bill->id,
        ])->delete();

        $fund_token = generate_unique_token();

        TemporaryFund::query()->create([
            'user_id' => $this->user->id,
            'application_id' => $this->user->application->id,
            'payment_gateway_id' => $this->paymentGateway->id,
            'app_payment_id' => $bill->id,
            'req_amount' => $amount,
            'status' => '0',
            'ip_address' => ip_address(),
            'req_currency' => $currencyId,
            'fund_token' => $fund_token,
        ]);

        return $bill_num;
    }

    private function generateBillingId(): string
    {
        if (function_exists('com_create_guid') === true) {
            return trim(com_create_guid(), '{}');
        }

        return sprintf('%s%s%s', random_int(1000, 9999), random_int(1000, 9999), random_int(1000, 9999));
    }
}
