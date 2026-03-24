<?php

namespace App\Libraries\PaymentsApi\Paysafe;

class Paysafe
{
    private $baseUrl;

    private $clientId;

    private $clientSecret;

    private $paymentMethodValue;

    private $transactionMerchantRefId;

    private $transactionAmount;

    private $transactionCurrency;

    private $transactionUserFirstName;

    private $transactionUserLasttName;

    private $transactionUserEmail;

    private $transactionUserPhone;

    private $transactionCompleteUrl;

    private $transactionFailedeUrl;

    private $transactionDefaultUrl;

    public function __construct($baseUrl, $clientId, $clientSecret)
    {
        $this->setApiCredentials($baseUrl, $clientId, $clientSecret);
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

    public function setTransactionUserFirstName($transactionUserFirstName)
    {
        $this->transactionUserFirstName = $transactionUserFirstName;

        return $this;
    }

    public function setTransactionUserLastName($transactionUserLasttName)
    {
        $this->transactionUserLasttName = $transactionUserLasttName;

        return $this;
    }

    public function setTransactionUserEmail($transactionUserEmail)
    {
        $this->transactionUserEmail = $transactionUserEmail;

        return $this;
    }

    public function setTransactionUserPhone($transactionUserPhone)
    {
        $this->transactionUserPhone = $transactionUserPhone;

        return $this;
    }

    public function setTransactionCompleteUrl($transactionCompleteUrl)
    {
        $this->transactionCompleteUrl = $transactionCompleteUrl;

        return $this;
    }

    public function setTransactionFailedeUrl($transactionFailedeUrl)
    {
        $this->transactionFailedeUrl = $transactionFailedeUrl;

        return $this;
    }

    public function setTransactionDefaultUrl($transactionDefaultUrl)
    {
        $this->transactionDefaultUrl = $transactionDefaultUrl;

        return $this;
    }

    public function doRequest()
    {
        $request = $this->paymentHandles();
        $request = json_decode($request, true);

        if ($request['status'] == 'success') {
            $data = json_decode($request['data']);

            $status = $data->status;
            $redirect_link = $data->links;

            if ($status == 'INITIATED' && $redirect_link) {
                return array_first($redirect_link);
            } else {
                return false;
            }
        } else {
            return false;
        }
    }

    private function setApiCredentials($baseUrl, $clientId, $clientSecret)
    {
        $this->baseUrl = $baseUrl;
        $this->clientId = $clientId;
        $this->clientSecret = $clientSecret;
    }

    private function getIP()
    {
        return file_get_contents('https://whatismyip.akamai.com');
    }

    private function authorizationHeader()
    {
        return base64_encode($this->clientId.':'.$this->clientSecret);
    }

    /**
     * Creation of a payment handle
     *
     * @return json
     */
    private function paymentHandles()
    {
        $token = $this->authorizationHeader();
        $url = $this->baseUrl.'/paymenthub/v1/paymenthandles';

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_ENCODING, 'UTF-8');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);

        $headers = [
            'Content-Type: application/json',
            'Accept: application/json',
            'Authorization: Basic '.$token,
        ];
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

        $data = [
            'merchantRefNum' => 'INGOT-'.$this->transactionMerchantRefId,
            'transactionType' => 'PAYMENT',
            'neteller' => [
                'consumerId' => $this->paymentMethodValue,
            ],
            'customer' => [
                'firstName' => $this->transactionUserFirstName,
                'last_name' => $this->transactionUserLasttName,
                'email' => $this->transactionUserEmail,
                'phone' => $this->transactionUserPhone,
            ],
            'canEditAmount' => false,
            'locale' => app()->getLocale(),
            'paymentType' => 'NETELLER',
            'amount' => $this->transactionAmount,
            'currencyCode' => $this->transactionCurrency,
            'customerIp' => $this->getIP(),
            'environment' => 'LIVE',
            'returnLinks' => [
                [
                    'rel' => 'on_completed',
                    'href' => $this->transactionCompleteUrl,
                ], [
                    'rel' => 'on_failed',
                    'href' => $this->transactionFailedeUrl,
                ], [
                    'rel' => 'default',
                    'href' => $this->transactionDefaultUrl,
                ],
            ],
        ];

        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

        $result = curl_exec($ch);
        $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($result != '' && $status >= '200' && $status <= '206') {
            $response['status'] = 'success';
            $response['data'] = $result;
        } else {
            $response['status'] = 'failed';
        }

        return json_encode($response);
    }
}
