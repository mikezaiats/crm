<?php

namespace App\Libraries\PaymentsApi\Neteller;

class RequestPayment extends Neteller
{
    public $paymentMethodValue;

    public $transactionMerchantRefId;

    public $transactionAmount;

    public $transactionCurrency;

    public $verificationCode;

    public $expandObjects;

    public $executionErrors = [];

    public function __construct()
    {
        $this->setApiCredentials(NETELLER_BASE_URL, NETELLER_CLIENT_ID, NETELLER_CLIENT_SECRET);
    }

    public function setPaymentMethodValue($paymentMethodValue)
    {
        $this->paymentMethodValue = $paymentMethodValue;

        return $this;
    }

    public function setTransactionMerchantRefId($transactionMerchantRefId)
    {
        $this->transactionMerchantRefId = $transactionMerchantRefId;

        return $this;
    }

    public function setTransactionAmount($transactionAmount)
    {
        $this->transactionAmount = $transactionAmount;

        return $this;
    }

    public function setTransactionCurrency($transactionCurrency)
    {
        $this->transactionCurrency = $transactionCurrency;

        return $this;
    }

    public function setVerificationCode($verificationCode)
    {
        $this->verificationCode = $verificationCode;

        return $this;
    }

    public function setExpand($expandObjects)
    {
        $this->expandObjects = $expandObjects;

        return $this;
    }

    public function doRequest()
    {
        $token = $this->getToken_ClientCredentials();

        if ($token == false) {
            return false;
        }

        $headers = [
            'Content-type' => 'application/json',
            'Authorization' => 'Bearer '.$token,
        ];

        $requestParams = [
            'paymentMethod' => [
                'type' => 'neteller',
                'value' => $this->paymentMethodValue,
            ],
            'transaction' => [
                'merchantRefId' => $this->transactionMerchantRefId,
                'amount' => $this->transactionAmount,
                'currency' => $this->transactionCurrency,
            ],
            'verificationCode' => $this->verificationCode,
        ];

        if (isset($this->expandObjects)) {
            $queryParams = ['expand' => $this->expandObjects];
        } else {
            $queryParams = [];
        }

        $response = $this->post('v1/transferIn', $queryParams, $headers, $requestParams);
        $responseInfo = $response['info'];
        $responseBody = json_decode($response['body']);

        if ($responseInfo['http_code'] == 200) {
            return $responseBody;
        } elseif ($responseInfo['http_code'] >= 400) {
            $this->executionErrors = [
                'http_status_code' => $responseInfo['http_code'],
                'api_error_code' => $responseBody->error->code,
                'api_error_message' => $responseBody->error->message,
                'api_resource_used' => 'POST /v1/transferIn',
            ];

            return false;
        } else {
            return false;
        }
    }

    public function getExecutionErrors()
    {
        return $this->executionErrors;
    }
}
