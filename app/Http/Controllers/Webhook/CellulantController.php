<?php

namespace App\Http\Controllers\Webhook;

use App\Helpers\TransactionHelper;
use App\Models\Currency;
use App\Models\PaymentGateway;
use App\Models\PaymentGatewayConfig;
use App\Models\PaymentMethodWebhookLog;
use App\Models\TemporaryFund;
use App\Payments\Cellulant;
use Exception as ErrorException;

class CellulantController
{
    protected Cellulant $cellulant;

    private $paymentSlug = 'cellulant';

    private $paymentGateway;

    private $payment_config;

    public function __construct()
    {
        $this->paymentGateway = PaymentGateway::query()->where('slug', $this->paymentSlug)->with(['paymentGatewayConfigs'])->first();

        $this->payment_config = PaymentGatewayConfig::getPaymentGatewayConfig($this->paymentSlug);

        $this->cellulant = new Cellulant($this->payment_config);
    }

    public function status()
    {
        $appRequest = app('request');

        $request = $appRequest->request;

        $data = $request->all();

        PaymentMethodWebhookLog::query()->create([
            'payment_gateway_id' => $this->paymentGateway?->id,
            'response' => [
                'request' => request()->all(),
                'header' => request()->headers->all(),
                'method' => request()->method(),
                'type' => 'webhook',
            ],
        ]);

        // webhook valid response to cellulant
        $webhookResponse = [
            'checkoutRequestID' => $data['checkoutRequestID'] ?? '',
            'merchantTransactionID' => $data['merchantTransactionID'] ?? '',
            'statusCode' => Cellulant::$rejectedWebhookStatues,
            'statusDescription' => $data['status']['statusDescription'] ?? '',
            'receiptNumber' => null,
        ];

        try {
            if (!$this->paymentGateway) {
                return response()->json($webhookResponse);
            }

            if (!isset($data['accountNumber']) ||
                !isset($data['merchantTransactionID']) ||
                !isset($data['checkoutRequestID']) ||
                !isset($data['requestStatusCode']) ||
                !isset($data['amountPaid'])) {
                return response()->json($webhookResponse);
            }

            $currencyCode = $data['currencyCode'] ?? null;
            $originalRequestCurrencyCode = $data['originalRequestCurrencyCode'] ?? null;

            $tempFundsObj = TemporaryFund::query()
                ->where([
                    'order_id' => $data['merchantTransactionID'],
                    'fund_token' => $data['accountNumber'],
                    'payment_gateway_id' => $this->paymentGateway->id,
                    'status' => '0',
                ])
                ->with([
                    'user.language',
                    'application.appWallet',
                    'application.affiliateWebsite',
                    'reqCurrency',
                    'paymentGateway',
                    'recMtAccount.mtGroup.currency',
                ])
                ->first();

            if (!$tempFundsObj) {
                return response()->json($webhookResponse);
            }

            // Status 99 is an intermediate failure notification (e.g. M-Pesa timeout).
            // Don't reject — a success webhook (178) may follow.
            if ($data['requestStatusCode'] == 99) {
                $failedPayments = $data['failedPayments'][0] ?? [];
                $tempFundsObj->comment = $failedPayments['payerNarration'] ?? null;
                $tempFundsObj->extra_transaction_id = $failedPayments['cpgTransactionID'] ?? null;
                $tempFundsObj->save();

                return response()->json($webhookResponse);
            }

            $tempFundsObj?->increment('attempts');

            if ($tempFundsObj->attempts == 1) {
                // handle rejected request
                if (in_array($data['requestStatusCode'], Cellulant::$rejectedStatues) || $originalRequestCurrencyCode != $currencyCode) {
                    $failedPayments = $data['failedPayments'][0] ?? [];

                    $tempFundsObj->comment = $failedPayments['payerNarration'] ?? null;
                    $tempFundsObj->extra_transaction_id = $failedPayments['cpgTransactionID'] ?? null;

                    TransactionHelper::reject($tempFundsObj);

                    return response()->json($webhookResponse);
                }

                // only success request state
                $response = $this->cellulant->capturePayments($data['merchantTransactionID'], $data['checkoutRequestID'], $data['requestStatusCode']);

                if ($response && isset($data['payments']) && count($data['payments']) > 0) {
                    $tempFundsObj->extra_transaction_id = $data['payments'][0]['cpgTransactionID'] ?? null;

                    // partial payment
                    if (count($data['payments']) > 1) {
                        foreach ($data['payments'] as $payment) {
                            $tempFundsObj->increment('partial_amount', $payment['amountPaid']);
                            $tempFundsObj->partial_currency = Currency::query()->where('code', $payment['currencyCode'])->value('id');
                            $tempFundsObj->save();
                        }

                        if ($tempFundsObj->partial_amount == $tempFundsObj->req_amount) {
                            TransactionHelper::approve($tempFundsObj);
                            $webhookResponse['statusCode'] = Cellulant::$approvedWebhookStatues;

                            return response()->json($webhookResponse);
                        }
                    } else {
                        // full payment
                        $tempFundsObj->req_amount = $data['amountPaid'];
                        $tempFundsObj->req_currency = Currency::query()->where('code', $data['currencyCode'])->value('id');
                        $tempFundsObj->save();
                    }

                    TransactionHelper::approve($tempFundsObj);

                    $webhookResponse['statusCode'] = Cellulant::$approvedWebhookStatues;
                } else {
                    $webhookResponse['statusCode'] = Cellulant::$errorWebhookStatues;

                    TransactionHelper::reject($tempFundsObj);
                }
            }

            return response()->json($webhookResponse);
        } catch (ErrorException $e) {
            $webhookResponse['statusCode'] = Cellulant::$errorWebhookStatues;

            report_error(['table_name' => 'payment_method_webhook_logs', 'error' => 'Cellulant webhook processing failed'], $e);

            return response()->json($webhookResponse);
        }
    }
}
