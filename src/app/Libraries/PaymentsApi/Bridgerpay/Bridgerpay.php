<?php

namespace App\Libraries\PaymentsApi\Bridgerpay;

class Bridgerpay
{
    public $cashierKey;

    public $cashierUrl;

    private $username;

    private $password;

    private $apiKey;

    private $transactionUserFirstName;

    private $transactionUserLasttName;

    private $transactionUserEmail;

    private $transactionUserPhone;

    private $transactionUserCountry;

    private $transactionUserAddress;

    private $transactionUserCity;

    private $transactionAmount;

    private $transactionCurrency;

    private $transactionPayload;

    private $transactionId;

    private $serviceUrl;

    public function __construct()
    {
        // sandbox account
        // $this->serviceUrl = "https://api-sandbox.bridgerpay.com";
        // $this->cashierUrl = "https://embed-sandbox.bridgerpay.com";
        // $this->username = "ingot-api@bridgerpay.com";
        // $this->password = "yDm63eY*lEyA";
        // $this->apiKey = "9b082bd1-7e59-41d4-9d10-809622ca5473";
        // $this->cashierKey = "8f2e2e3a-7bc8-4ef0-ade3-1a18ed9b1330";

        $this->setApiCredentials(BRIDGER_BASE_URL, BRIDGER_CASHIER_URL, BRIDGER_CASHIER_KEY, BRIDGER_MERCHANT_ID, BRIDGER_MERCHANT_SECRET, BRIDGER_API_KEY);
    }

    /**
     * Authorization
     *
     * @return mixed
     *  +"access_token": {}
     *  +"refresh_token": ""
     *  +"permissions": {}
     *  +"roles": array:1 []
     */
    public function authorization()
    {
        $response = [];
        $serviceUrl = $this->serviceUrl;

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $serviceUrl.'/v1/auth/login');
        curl_setopt($ch, CURLOPT_ENCODING, 'UTF-8');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);

        $headers = [
            'Content-Type: application/json',
            'Accept: application/json',
        ];
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

        $data = [
            'user_name' => $this->username,
            'password' => $this->password,
        ];
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

        $response = curl_exec($ch);
        $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($response != '' && $status == 200) {
            $response = json_decode($response);
            if ($response->response->status == 'OK' && $response->response->code == 200) {
                return $response->result;
            }
        }
    }

    /**
     * Creating a Cashier Session
     * +"cashier_token": "xxx-xxx-xxx-xxx-xxx"
     *
     * @return mixed
     */
    public function creatingCashierSession()
    {
        $bearerToken = null;
        $serviceUrl = $this->serviceUrl;
        $apiKey = $this->apiKey;

        $authorization = $this->authorization();

        if ($authorization && $authorization->access_token) {
            $bearerToken = $authorization->access_token->token;
        }

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $serviceUrl.'/v1/cashier/session/create/'.$apiKey);
        curl_setopt($ch, CURLOPT_ENCODING, 'UTF-8');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);

        $headers = [
            'Content-Type: application/json',
            'Accept: application/json',
            'Authorization: Bearer '.$bearerToken,
        ];
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

        $data = [
            'first_name' => $this->transactionUserFirstName,
            'last_name' => $this->transactionUserLasttName,
            'email' => $this->transactionUserEmail,
            'country' => $this->transactionUserCountry,
            'phone' => $this->transactionUserPhone,
            'address' => $this->transactionUserAddress,
            'city' => $this->transactionUserCity,
            'currency' => $this->transactionCurrency,
            'amount' => $this->transactionAmount,
            'order_id' => $this->transactionId,
            'cashier_key' => $this->cashierKey,
            'payload' => $this->transactionPayload,
            'amount_lock' => true,
            'currency_lock' => true,
        ];

        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

        $response = curl_exec($ch);
        $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($response != '' && $status == 200) {
            $response = json_decode($response);
            if ($response->response->status == 'OK' && $response->response->code == 200) {
                return $response->result;
            }
        }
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

    public function setTransactionUserCountry($transactionUserCountry)
    {
        $this->transactionUserCountry = $transactionUserCountry;

        return $this;
    }

    public function setTransactionAmount($transactionAmount)
    {
        $this->transactionAmount = sprintf('%.2f', $transactionAmount);

        return $this;
    }

    public function setTransactionCurrency($transactionCurrency)
    {
        $this->transactionCurrency = $transactionCurrency;

        return $this;
    }

    public function setOrderId($transactionId)
    {
        $this->transactionId = $transactionId;

        return $this;
    }

    public function setTransactionUserAddress($transactionUserAddress)
    {
        $this->transactionUserAddress = $transactionUserAddress;

        return $this;
    }

    public function setTransactionUserCity($transactionUserCity)
    {
        $this->transactionUserCity = $transactionUserCity;

        return $this;
    }

    public function setTransactionPayload($transactionPayload)
    {
        $this->transactionPayload = $transactionPayload;

        return $this;
    }

    /**
     * Set Api Credentials
     */
    private function setApiCredentials($serviceUrl, $cashierUrl, $cashierKey, $username, $password, $apiKey)
    {
        $this->serviceUrl = $serviceUrl;
        $this->cashierUrl = $cashierUrl;
        $this->cashierKey = $cashierKey;
        $this->username = $username;
        $this->password = $password;
        $this->apiKey = $apiKey;
    }
}
