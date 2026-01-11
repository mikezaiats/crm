<?php

namespace App\Http\Controllers\Webhook;

use App\Helpers\TransactionHelper;
use App\Http\Controllers\Controller;
use App\Models\PaymentGateway;
use App\Models\PaymentGatewayConfig;
use App\Models\TemporaryFund;
use App\Models\PaymentMethodWebhookLog;

class PerfectMoneyController extends Controller
{
    protected $paraphrase;

    protected const SLUG = 'perfect-money';

    public function __construct(protected PaymentGatewayConfig $paymentConfig, protected PaymentGateway $paymentGateway)
    {
        $paymentConfig = $paymentConfig->getPaymentGatewayConfig(self::SLUG);

        if (!$paymentConfig) {
            return;
        }

        $this->paymentGateway = $paymentGateway->where('slug', self::SLUG)->first();

        $this->paraphrase = $paymentConfig['ALTERNATE_PARAPHRASE'];
    }

    public function status()
    {
        $data = \request()->all();

        PaymentMethodWebhookLog::query()->create([
            'payment_gateway_id' => $this->paymentGateway?->id,
            'response' => [
                'request' => request()->all(),
                'header' => request()->headers->all(),
                'method' => request()->method(),
                'type' => 'webhook',
            ],
        ]);

        if (!$this->paymentGateway) {
            return;
        }

        if (!isset($data['PAYEE_ACCOUNT']) ||
            !isset($data['PAYMENT_ID']) ||
            !isset($data['PAYMENT_AMOUNT']) ||
            !isset($data['PAYMENT_UNITS']) ||
            !isset($data['PAYMENT_BATCH_NUM']) ||
            !isset($data['PAYER_ACCOUNT']) ||
            !isset($data['TIMESTAMPGMT']) ||
            !isset($data['V2_HASH'])
        ) {
            return;
        }
        if (!$this->checkHash($data)) {
            return;
        }
        $tempFundsObj = TemporaryFund::query()->where([
            'status' => '0',
            'fund_token' => $data['PAYMENT_ID'],
        ])->first();

        if (!$tempFundsObj) {
            return;
        }

        $this->updateTransaction($tempFundsObj);
    }

    private function checkHash($data)
    {
        $alternate_paraphrase = strtoupper(md5($this->paraphrase));
        $hash = strtoupper(md5(
            $data['PAYMENT_ID'] . ':' .
            $data['PAYEE_ACCOUNT'] . ':' .
            $data['PAYMENT_AMOUNT']  . ':' .
            $data['PAYMENT_UNITS'] . ':' .
            $data['PAYMENT_BATCH_NUM'] . ':' .
            $data['PAYER_ACCOUNT'] . ':' .
            $alternate_paraphrase . ':' .
            $data['TIMESTAMPGMT']
        ));

        return $hash === $data['V2_HASH'];
    }

    private function updateTransaction($tempFundsObj)
    {
        $tempFundsObj?->increment('attempts');
        if ($tempFundsObj->attempts == 1) {
            TransactionHelper::approve($tempFundsObj);

            return true;
        }
    }
}
