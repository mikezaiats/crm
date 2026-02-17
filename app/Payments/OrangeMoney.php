<?php

namespace App\Payments;

use App\Helpers\TransactionHelper;
use App\Models\PaymentGateway;
use App\Models\PaymentMethodWebhookLog;
use App\Models\TemporaryFund;
use Illuminate\Support\Facades\Http;
use Exception;

class OrangeMoney
{
    public const slug = 'orange-money';

    protected $paymentGateway;

    protected $paymentGatewayConfig;

    protected $user;

    protected $amount;

    protected $currency;

    protected $alias;

    protected $otp;

    public function __construct($data)
    {
        $this->paymentGateway = PaymentGateway::query()->where('slug', self::slug)->firstOrFail();

        $this->paymentGatewayConfig = $this->paymentGateway->paymentGatewayConfigs;

        $this->paymentGatewayConfig = $this->paymentGatewayConfig->mapWithKeys(function ($item) {
            return [$item['key'] => $item['value']];
        });

        $this->user = $data['user'];

        $this->amount = $data['amount'];

        $this->currency = $data['currency'];

        $this->alias = $data['alias'];

        $this->otp = $data['otp'];
    }

    public function authorizePayment()
    {
        $responseBody = [];

        try {
            $body = $this->postBody();

            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
            ])->post($this->paymentGatewayConfig['END_POINT'], $body);

            $responseBody = $response->json();

            PaymentMethodWebhookLog::query()->create([
                'payment_gateway_id' => $this->paymentGateway->id,
                'response' => [
                    'request' => request()->all(),
                    'header' => request()->headers->all(),
                    'method' => request()->method(),
                    'type' => 'authorize',
                ],
            ]);

            if (array_key_exists('isSuccess', (array) $responseBody) && $responseBody['isSuccess']) {
                $this->createTempFund();
            }
        } catch (Exception $e) {
            report_error(['table_name' => 'orange_money_payment'], $e);
        }

        return $responseBody;
    }

    public function confirmOtp()
    {
        try {
            $body = $this->postBody();

            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
            ])->post($this->paymentGatewayConfig['END_POINT'], $body);

            $responseBody = $response->json();

            PaymentMethodWebhookLog::query()->create([
                'payment_gateway_id' => $this->paymentGateway->id,
                'response' => [
                    'request' => request()->all(),
                    'header' => request()->headers->all(),
                    'method' => request()->method(),
                    'type' => 'otp',
                ],
            ]);

            $tempFund = $this->createTempFund();

            if (is_array($responseBody) && array_key_exists('isSuccess', $responseBody) && $responseBody['isSuccess']) {
                if ($tempFund) {
                    $tempFund->extra_transaction_id = $responseBody['transactionReference'] ?? null;
                    $tempFund->req_amount = $responseBody['TransactionAmount'];
                    $tempFund->save();

                    TransactionHelper::approve($tempFund);

                    return true;
                }
            } else {
                $tempFund->comment = $responseBody['errorDescription'] ?? null;

                TransactionHelper::reject($tempFund);
            }
        } catch (Exception $e) {
            report_error(['table_name' => 'orange_money_otp'], $e);
        }

        return false;
    }

    private function postBody()
    {
        $body = [
            'AgentUserName' => $this->encryptString($this->paymentGatewayConfig['MERCHANT_ID']),
            'AgentUserPassword' => $this->encryptString($this->paymentGatewayConfig['MERCHANT_SECRET']),
            'transactionTypeCode' => $this->encryptString('21'),
            'SenderWallet' => $this->encryptString($this->alias),
            'amount' => $this->encryptString($this->amount),
            'IsConfirmed' => false,
            'signature' => $this->generateSignature(),
        ];

        if ($this->otp) {
            $body['OTP'] = $this->encryptString($this->otp);
            $body['IsConfirmed'] = true;
        }

        return $body;
    }

    private function generateSignature()
    {
        $hashtext = hash('sha256', $this->getConcatenatedString());

        return $hashtext;
    }

    private function getConcatenatedString(): string
    {
        $concatenated_string = '';
        $concatenated_string .= $this->paymentGatewayConfig['API_KEY'];
        $concatenated_string .= $this->amount;
        if ($this->otp) {
            $concatenated_string .= 'True';
        } else {
            $concatenated_string .= 'False';
        }
        $concatenated_string .= $this->alias;
        if ($this->otp) {
            $concatenated_string .= $this->otp;
        }
        $concatenated_string .= $this->paymentGatewayConfig['MERCHANT_ID'];
        $concatenated_string .= $this->paymentGatewayConfig['MERCHANT_SECRET'];
        $concatenated_string .= $this->paymentGatewayConfig['API_KEY'];

        return $concatenated_string;
    }

    private function encryptString($string)
    {
        $algo_secret_key = $this->paymentGatewayConfig['SECRET_KEY'];
        $algo_iv = $this->paymentGatewayConfig['IV'];
        $encrypt = openssl_encrypt($string, 'aes-256-cbc', $algo_secret_key, 0, $algo_iv);

        return $encrypt;
    }

    private function createTempFund()
    {
        return TemporaryFund::query()->create([
            'user_id' => $this->user->id,
            'application_id' => $this->user->application_id,
            'payment_gateway_id' => $this->paymentGateway->id,
            'req_amount' => $this->amount,
            'req_currency' => $this->currency->id,
            'ip_address' => ip_address(),
            'status' => '0',
            'rec_mt_account_id' => request()->get('mt_account'),
            'fund_token' => md5($this->user->id . time()),
        ]);
    }
}
