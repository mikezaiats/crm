<?php

namespace App\Libraries\PaymentsApi\Neteller;

class LookupPayment extends Neteller
{
    public $transactionId;

    public $merchantRefId;

    public $expandObjects;

    public $executionErrors;

    public function __construct()
    {
        $this->setApiCredentials(NETELLER_BASE_URL, NETELLER_CLIENT_ID, NETELLER_CLIENT_SECRET);
    }

    public function setTransactionId($transactionId)
    {
        $this->transactionId = "$transactionId";

        return $this;
    }

    public function setMerchantRefId($merchantRefId)
    {
        $this->merchantRefId = $merchantRefId;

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

        if (isset($this->expandObjects)) {
            $queryParams = ['expand' => $this->expandObjects];
        } else {
            $queryParams = [];
        }

        if (isset($this->transactionId)) {
            $response = $this->get('v1/payments/'.$this->transactionId, $queryParams, $headers, []);
        }

        if (isset($this->merchantRefId)) {
            $queryParams['refType'] = 'merchantRefId';
            $response = $this->get('v1/payments/'.$this->merchantRefId, $queryParams, $headers, []);
        }
        $responseInfo = $response['info'];
        $responseBody = json_decode($response['body']);

        if ($responseInfo['http_code'] == 200) {
            return $responseBody;
        } elseif ($responseInfo['http_code'] >= 400) {
            $this->executionErrors = [
                'http_status_code' => $responseInfo['http_code'],
                'api_error_code' => $responseBody->error->code,
                'api_error_message' => $responseBody->error->message,
                'api_resource_used' => 'GET /v1/payments/{}',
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
