<?php

namespace App\Payments;

use Exception;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Support\Facades\Http;

class MPesaPay
{
    public static $approvedStatues = [0];

    protected $client;

    protected $accessToken;

    protected $baseUrl;

    protected $businessShortCode;

    protected $passKey;

    protected $consumerKey;

    protected $consumerSecret;

    protected $password;

    protected $certificate;

    public function __construct(protected array $paymentConfig)
    {
        $this->client = new Client([
            'verify' => !is_local_env(),
        ]);
        $this->baseUrl = $paymentConfig['BASE_URL'];
        $this->passKey = $paymentConfig['PASS_KEY'];
        $this->certificate = $paymentConfig['CERTIFICATE'];
    }

    /**
     * @return $this|false
     * @throws GuzzleException
     */
    public function authentication($path): bool | static
    {
        if ($path == 'c2b') {
            $consumerKey = $this->paymentConfig['CLIENT_KEY_C2B'];
            $consumerSecret = $this->paymentConfig['SECRET_KEY_C2B'];
        } else {
            $consumerKey = $this->paymentConfig['CLIENT_KEY_B2C'];
            $consumerSecret = $this->paymentConfig['SECRET_KEY_B2C'];
        }

        try {
            $token = base64_encode($consumerKey . ':' . $consumerSecret);

            $response = $this->client->get($this->baseUrl . '/oauth/v1/generate?grant_type=client_credentials', [
                'headers' => [
                    'Authorization' => 'Basic ' . $token,
                    'accept' => 'application/json'
                ],
                'query' => [
                    'grant_type' => 'client_credentials',
                ],
            ]);

            $auth = json_decode($response->getBody()->getContents(), true);

            $this->accessToken = $auth['access_token'];

            return $this;
        } catch (Exception $e) {
            report_error(['table_name' => 'mpesa_oauth_token'], $e);

            return false;
        }
    }

    public function sendPayBillOnline($clientPhoneNumber, $amount, $reference)
    {
        $businessShortCode = $this->paymentConfig['CLIENT_CODE_C2B'];

        try {
            $timestamp = date('YmdHis');

            $password = base64_encode($businessShortCode . $this->paymentConfig['PASSWORD_C2B'] . $timestamp);

            $response = Http::withToken($this->accessToken)
            ->when(is_local_env(), function ($v) {
                return $v->withoutVerifying();
            })
                ->post($this->baseUrl . '/mpesa/stkpush/v1/processrequest', [
                    'Password' => $password,
                    'Timestamp' => $timestamp,
                    'TransactionType' => 'CustomerPayBillOnline',
                    'Amount' => $amount,
                    'PhoneNumber' => $clientPhoneNumber,
                    'PartyA' => $clientPhoneNumber,
                    'PartyB' => $businessShortCode,
                    'BusinessShortCode' => $businessShortCode,
                    'CallBackURL' => route('mpesapay-transaction'),
                    'AccountReference' => $reference,
                    'TransactionDesc' => 'charge',
                ]);

            if ($response->failed()) {
                $response->throw();

                return false;
            }

            return $response->json();
        } catch (Exception $e) {
            report_error(['table_name' => 'mpesa_stk_push'], $e);

            return false;
        }
    }

    public function withdraw($amount, $clientPhoneNumber)
    {
        try {
            $response = Http::withToken($this->accessToken)
            ->when(is_local_env(), function ($v) {
                return $v->withoutVerifying();
            })
                ->post($this->baseUrl . '/mpesa/b2c/v1/paymentrequest', [
                    'InitiatorName' => $this->paymentConfig['INITIATOR_NAME_B2C'],
                    'SecurityCredential' => $this->paymentConfig['SECURITY_CREDENTIAL_B2C'],
                    'CommandID' => 'BusinessPayment',
                    'Amount' => (int) $amount,
                    'PartyA' => $this->paymentConfig['CLIENT_CODE_B2C'],
                    'PartyB' => $clientPhoneNumber,
                    'Remarks' => 'Client Wallet Withdraw',
                    'QueueTimeOutURL' => route('mpesapay-withdraw-status'),
                    'ResultURL' => route('mpesapay-withdraw-status'),
                    'Occassion' => '',
                ]);

            if ($response->failed()) {
                return false;
            }

            return $response->json();
        } catch (Exception $e) {
            report_error(['table_name' => 'mpesa_b2c_payment'], $e);

            return false;
        }
    }
}
