<?php

namespace App\Payments;

use App\Models\PaymentGateway;
use Illuminate\Support\Facades\Http;

class UWallet
{
    protected $paymentGateway;

    protected $paymentGatewayConfig;

    public const slug = 'u-wallet';

    public const SUCCESS = 0;

    public function __construct()
    {
        $this->paymentGateway = PaymentGateway::query()->where('slug', self::slug)->with([
            'paymentGatewayConfigs'
        ])->firstOrFail();

        $this->paymentGatewayConfig = $this->paymentGateway->paymentGatewayConfigs->mapWithKeys(function ($item) {
            return [$item['key'] => $item['value']];
        });
    }

    public function getToken()
    {
        $correlationId = $this->paymentGatewayConfig['CorrelationID'];
        $merchantId = $this->paymentGatewayConfig['MerchantID'];
        $userId = $this->paymentGatewayConfig['UserID'];
        $password = $this->paymentGatewayConfig['Password'];

        $body = [
            'SecurityKey' => $this->paymentGatewayConfig['SecurityKey'],
        ];

        $response = Http::withHeaders([
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
            'CorrelationID' => $correlationId,
            'MerchantID' => $merchantId,
            'UserID' => $userId,
            'Password' => $password,
        ])->post($this->paymentGatewayConfig['API_URL']. '/GetToken', $body);

        $responseBody = $response->json();

        return $responseBody;
    }

    public function purchase(array $data)
    {
        $token = $this->getToken();

        if ($token['Result']['errorCode'] == UWallet::SUCCESS && $token['Result']['description'] == 'Success') {
            $token = $token['TokenInfo']['Token'];
        } else {
            return $this->getMessagesToken($token['Result']);
        }

        $body = [
            'MessageTrxID' => $data['transactionId'],
            'MerchantID' => $this->paymentGatewayConfig['MerchantID'],
            'RAliasType' => $data['raliasType'],
            'RAliasValue' => $data['raliasValue'],
            'Amount' => $data['amount'],
            'CallBackURL' => route('uwallet-webhook')
        ];

        $response = Http::withToken($token, 'Bearer')->withHeaders([
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
            'CorrelationID' => $this->paymentGatewayConfig['CorrelationID'],
            'MerchantID' => $this->paymentGatewayConfig['MerchantID'],
        ])->post($this->paymentGatewayConfig['API_URL']. '/Purchase', $body);

        $responseBody = $response->json();

        return $responseBody;
    }

    public function merchantPayment($transactionId)
    {
        $token = $this->getToken();

        if ($token['Result']['errorCode'] == UWallet::SUCCESS && $token['Result']['description'] == 'Success') {
            $token = $token['TokenInfo']['Token'];
        } else {
            return $token['Result']['description'];
        }

        $body = [
            'MessageTrxID' => $transactionId
        ];

        $response = Http::withToken($token, 'Bearer')->withHeaders([
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
            'CorrelationID' => $this->paymentGatewayConfig['CorrelationID'],
            'MerchantID' => $this->paymentGatewayConfig['MerchantID'],
        ])->post($this->paymentGatewayConfig['API_URL']. '/PaymentInquiry', $body);

        $responseBody = $response->json();

        return $responseBody;
    }

    public static function getMessagesToken($messageCode)
    {
        $messages = [
            655 => 'Internal server error',
            650 => 'Service is unavailable',
        ];

        if ($messageCode && in_array($messageCode['description'], $messages)) {
            return $messages[$messageCode['errorCode']];
        }

        return $messageCode['description'];
    }

    public static function getMessagespurchase($errorCode)
    {
        $messages = [
            300 => 'WRAM Wrong Amount (Rejected)',
            305 => 'Invalid Amount',
            306 => 'Duplicate MessageTrxID',
            307 => 'PSP profile is not defined',
            302 => 'Internal error',
            350 => 'Timeout',
            310 => 'Rejected - No response from PSP',
        ];

        if ($errorCode && array_key_exists($errorCode, $messages)) {
            return $messages[$errorCode];
        }

        return trans('content.failed');
    }

    public function getMessagesMerchantPayment($errorCode)
    {
        $messages = [
            302 => 'Internal error',
        ];

        if ($errorCode && array_key_exists($errorCode, $messages)) {
            return $messages[$errorCode];
        }

        return trans('content.failed');
    }
}
