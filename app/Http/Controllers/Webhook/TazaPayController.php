<?php

namespace App\Http\Controllers\Webhook;

use App\Helpers\TransactionHelper;
use App\Http\Controllers\Controller;
use App\Models\PaymentGateway;
use App\Models\PaymentGatewayConfig;
use App\Models\PaymentMethodWebhookLog;
use App\Models\TemporaryFund;
use App\Payments\TazaPay;
use Exception;

class TazaPayController extends Controller
{
    protected TazaPay $tazaPay;

    private string $paymentSlug = 'tazapay';

    private array $approvedStatues = ['Payment_Received', 'Payout_Completed'];

    private array $rejectedStatues = ['Payment_NoResponse'];

    private array $rejectedSubStatues = [
        'Payment_Failed',
        'Payment_Shortfall',
        'Doc_Verification_Failed',
        'Requested_Additional_Doc',
    ];

    private $paymentGateway;

    private $payment_config;

    public function __construct()
    {
        $this->tazaPay = new TazaPay();
        $this->paymentGateway = PaymentGateway::query()->where('slug', $this->paymentSlug)
            ->with(['paymentGatewayConfigs'])
            ->first();
        $this->payment_config = PaymentGatewayConfig::getPaymentGatewayConfig($this->paymentSlug);
    }

    public function status(): bool
    {
        $appRequest = app('request');
        $request = $appRequest->request;
        $transactionId = $request->get('txn_no');

        PaymentMethodWebhookLog::query()->create([
            'payment_gateway_id' => $this->paymentGateway?->id,
            'response' => [
                'request' => request()->all(),
                'header' => request()->headers->all(),
                'method' => request()->method(),
                'type' => 'webhook',
            ],
        ]);

        // for debugging puropses
        // $transactionState = $request->get('state');

        if (!$this->paymentGateway) {
            return false;
        }

        if (!isset($this->payment_config['API_KEY']) || !isset($this->payment_config['API_SECRET'])) {
            return false;
        }

        try {
            //we need to initialize the api key & secret to
            // complete tapzapay process correctly
            $this->tazaPay
                ->setApiKey($this->payment_config['API_KEY'])
                ->setApiSecret($this->payment_config['API_SECRET'])
                ->setBaseUri($this->payment_config['BASE_URL']);

            // call taza pay transaction API
            $this->tazaPay->callGetEscrowApi($transactionId);
        } catch (Exception $e) {
            report_error(['table_name' => 'tazapay_get_escrow'], $e);

            return false;
        }

        $transactionObj = $this->tazaPay->getTransaction();

        if (in_array($transactionObj->state, $this->rejectedStatues) ||
            in_array($transactionObj->sub_state, $this->rejectedSubStatues)) {
            $this->updateTransaction('reject');

            return false;
        }

        if ($transactionObj->txn_no === $transactionId && in_array($transactionObj->state, $this->approvedStatues)) {
            $this->updateTransaction('approved');

            return true;
        }

        return false;
    }

    /**
     * @param  string  $status
     */
    private function updateTransaction(string $status)
    {
        $refId = $this->tazaPay->getTransaction()->reference_id;
        $transactionId = $this->tazaPay->getTransaction()->txn_no;

        $tempFundsObj = TemporaryFund::query()->where([
            'order_id' => $transactionId,
            'payment_gateway_id' => $this->paymentGateway->id,
            'status' => '0',
            'extra_transaction_id' => $refId,
        ])->with([
            'user.language',
            'application.appWallet',
            'application.affiliateWebsite',
            'reqCurrency',
            'paymentGateway',
            'recMtAccount.mtGroup.currency',
        ])->first();

        $tempFundsObj?->increment('attempts');

        if (!$tempFundsObj || $tempFundsObj->attempts > 1) {
            return false;
        }

        if (!$tempFundsObj) {
            TransactionHelper::reject($tempFundsObj);
        } elseif ($status == 'reject') {
            TransactionHelper::reject($tempFundsObj);
        } elseif ($status == 'approved') {
            TransactionHelper::approve($tempFundsObj);
        }
    }
}
