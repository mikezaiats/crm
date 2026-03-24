<?php

namespace App\Payments;

use App\Models\ErrorLog;
use App\Models\Gender;
use App\Models\PaymentGatewayConfig;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Fluent;
use Illuminate\Support\Str;

/**
 *
 * transactionId = referenceTransaction Key
 *
 */
class GateToPay
{
    private string $appId;

    private string $publicKey;

    private string $cardId;

    private string $customerId;

    private string $baseUrl;

    private string $cardExpiryDate;

    private string $referenceTransactionId;

    private string $currencyCode;

    private string $amount;

    private $otp;

    private array $errorsBag = [];

    /**
     * Key Generator
     * Formula : (AppId + number of minutes from 1/1/1990) -> RSA 2048 Encryption -> Base64
     * @return string
     */
    public function generateKey()
    {
        $appId = $this->getAppId();

        $minutes = now()->diffInMinutes('1990-01-01 00:00:00');

        $key = $appId . $minutes;

        $encrypted = $this->encrypt($key);

        return base64_encode($encrypted);
    }

    /**
     * Encrypt the key
     *
     * @param $key
     * @return false|string
     */
    public function encrypt($key)
    {
        openssl_public_encrypt($key, $encrypted, $this->getPublicKey(), OPENSSL_PKCS1_OAEP_PADDING);

        return $encrypted;
    }

    /**
     * 1. call get token
     * 2. call getCardListAPI
     * @return mixed
     * response
     * {
     * "allCards": [],
     * "isSuccess": true,
     * "message": null,
     * "errors": []
     * }
     */
    public function getCardListAPI(): mixed
    {
        // first check gt the card list for the customer with prefix N
        $data = $this->call('api/Broker/GetCustomerCards?customerId=' . $this->getCustomerId());
        if (!$this->isResponseOk($data)) {
            return false;
        }

        return $data['allCards'] ?? [];
    }

    /**
     * @return false|mixed
     */
    public function depositAPI(): mixed
    {
        $data = $this->call(
            'api/Broker/CardDepositWithOTP',
            'POST',
            [
                'customerId' => $this->getCustomerId(),
                'cardId' => $this->getCardId(),
                'depositAmount' => $this->getAmount(),
                'currency' => $this->getCurrencyCode(),
                'transactionId' => $this->getReferenceTransactionId(),
                'cardExpiryDate' => $this->getCardExpiryDate(),
                // First Request Without OTP, Second Request Without OTP
                'OTP' => $this->getOtp(),
            ]
        );

        return $this->isResponseOk($data);
    }

    /**
     * @return mixed
     */
    public function withdrawAPI(): mixed
    {
        $data = $this->call(
            'api/Broker/CardWithdrawal',
            'POST',
            [
                'customerId' => $this->customerId,
                'cardId' => $this->getCardId(),
                'withdrawalAmount' => $this->getAmount(),
                'currency' => $this->getCurrencyCode(),
                'transactionId' => $this->getReferenceTransactionId(),
                'cardExpiryDate' => $this->getCardExpiryDate(),
            ]
        );

        return $this->isResponseOk($data);
    }

    /**
     * @param mixed $transactionId
     */
    public function inquireTransaction(mixed $transactionId)
    {
        $data = $this->call('api/inquire/inquiretransaction?transactionId=' . $transactionId);

        return $this->isResponseOk($data);
    }

    /**
     * @param $otp
     * @return void
     */
    public function setOtp($otp = null): void
    {
        $this->otp = $otp;
    }

    /**
     * @return string|null
     */
    public function getOtp(): ?string
    {
        return $this->otp ?? null;
    }

    /**
     * @param $appId
     * @return $this
     */
    public function setAppId($appId): static
    {
        $this->appId = $appId;

        return $this;
    }

    /**
     * @return string
     */
    public function getAppId(): string
    {
        return $this->appId;
    }

    /**
     * @param $publicKey
     * @return $this
     */
    public function setPublicKey($publicKey): static
    {
        $this->publicKey = $publicKey;

        return $this;
    }

    /**
     * @return string
     */
    public function getPublicKey(): string
    {
        return $this->publicKey;
    }

    /**
     * @param string $cardId
     * @return GateToPay
     */
    public function setCardId(string $cardId): GateToPay
    {
        $this->cardId = $cardId;

        return $this;
    }

    /**
     * @return string
     */
    public function getCardId(): string
    {
        return $this->cardId;
    }

    /**
     * @param string $customerId
     * @return GateToPay
     */
    public function setCustomerId(string $customerId): void
    {
        $this->customerId = $customerId;
    }

    /**
     * @return mixed
     */
    public function getCustomerId($user = null): mixed
    {
        if (!$user) {
            $user = auth()->user();
        }

        return $user->application?->appPaymentGateway()?->whereHas('paymentGateway', function ($g) {
            $g->where('slug', 'gate-to-pay');
        })->pluck('account_number')->first() ?? ('N' .$user->application_id);
    }

    /**
     * @param string $baseUrl
     */
    public function setBaseUrl(string $baseUrl): void
    {
        $this->baseUrl = $baseUrl;
    }

    /**
     * @return string
     */
    public function getBaseUrl(): string
    {
        return $this->baseUrl;
    }

    /**
     * @param string $baseUrl
     */
    public function setCardExpiryDate(string $cardExpiryDate): void
    {
        $this->cardExpiryDate = $cardExpiryDate;
    }

    /**
     * @return string
     */
    public function getCardExpiryDate(): string
    {
        return $this->cardExpiryDate;
    }

    /**
     * @param string $currencyCode
     */
    public function setCurrencyCode(string $currencyCode): void
    {
        $this->currencyCode = $currencyCode;
    }

    /**
     * @return string
     */
    public function getCurrencyCode(): string
    {
        return $this->currencyCode;
    }

    /**
     * @param string $amount
     */
    public function setAmount(string $amount): void
    {
        $this->amount = $amount;
    }

    /**
     * @return string
     */
    public function getAmount(): string
    {
        return $this->amount;
    }

    /**
     * @param string $referenceTransactionId
     */
    public function setReferenceTransactionId(string $referenceTransactionId): void
    {
        $this->referenceTransactionId = $referenceTransactionId;
    }

    /**
     * @return string
     */
    public function getReferenceTransactionId(): string
    {
        return $this->referenceTransactionId;
    }

    /**
     * @param array $errorsBag
     */
    public function setErrorsBag(array $errorsBag): void
    {
        $this->errorsBag = $errorsBag;
    }

    /**
     * @return array
     */
    public function getErrorsBag(): array
    {
        return $this->errorsBag;
    }

    /**
     * @param string $endpoint
     * @param string $method
     * @param array $params
     * @param bool $withHeaders
     * @return mixed
     */
    private function call(string $endpoint, string $method = 'GET', array $params = [], bool $withHeaders = true): mixed
    {
        $http = Http::timeout(30)
        ->baseUrl($this->getBaseUrl())
        ->when(is_local_env(), function ($v) {
            return $v->withoutVerifying();
        })
        ->asJson();

        if ($withHeaders) {
            $http = $http->withHeaders($this->setupHeaders());
        }

        if ($method === 'POST') {
            $http = $http->post($endpoint, $params);
        }

        if ($method === 'GET') {
            $http = $http->get($endpoint);
        }

        return $http->json();
    }

    /**
     * @return array
     */
    private function setupHeaders(): array
    {
        return [
            'Key' => $this->generateKey(),
            'AgentKey' => $this->getAppId(),
        ];
    }

    /**
     * @param mixed $data
     * @return false|mixed
     */
    private function isResponseOk(mixed $data): mixed
    {
        if (!empty($data) && array_key_exists('isSuccess', $data) && $data['isSuccess']) {
            return $data;
        }

        if ($data && is_array($data) && array_key_exists('errors', $data) && !empty($data['errors'])) {
            $this->setErrorsBag($data['errors'][0]);
        }

        return false;
    }

    /**
     * @param Request $request
     * @param mixed $user
     * @param $transaction
     * @param $payment_gateway
     * @return array
     */
    public static function handleGateToPayPayment(Request $request, mixed $user, $transaction, $payment_gateway)
    {
        $slug = $payment_gateway->slug;
        $status = 'failed';

        $body = $message = $transactionId = null;

        $lock = Cache::lock("gate-to-pay-withdrawal-{$transaction->id}", 15);

        if (!$lock->get()) {
            ErrorLog::query()->create([
                'user_id' => $user->id,
                'application_id' => $user->application_id,
                'table_name' => 'gateToPay',
                'error' => 'Transaction already in progress',
                'ip_address' => ip_address(),
                'request' => json_encode($request->request->all()),
                'debug' => $message,
            ]);

            return [
                'status' => $status,
                'transactionId' => $transactionId,
                'message' => __('content.transaction_already_in_progress'),
            ];
        }

        try {
            $paymentConfig = PaymentGatewayConfig::getPaymentGatewayConfig(slug: $slug, affiliateName: $user->application->affiliateWebsite->name);
            $data = $transaction->extra_details;
            $referenceId = $data['hash_reference'];

            $gateToPay = new GateToPay();
            $gateToPay->setCardId($data['card_id']);
            $gateToPay->setAmount($transaction->rec_amount);
            $gateToPay->setCurrencyCode($transaction->recCurrency?->code);
            $gateToPay->setCardExpiryDate($data['card_expiry_date']);
            $gateToPay->setReferenceTransactionId($referenceId);
            $gateToPay->setCustomerId($gateToPay->getCustomerId($transaction->user));
            $gateToPay->setPublicKey($paymentConfig['PUBLIC_KEY']);
            $gateToPay->setAppId($paymentConfig['APP_ID']);
            $gateToPay->setBaseUrl($paymentConfig['BASE_URL']);
            $isWithdrawn = $gateToPay->withdrawAPI();

            if (!empty($gateToPay->getErrorsBag())) {
                $message = $gateToPay->getErrorsBag()['description'] ?? null;
                ErrorLog::query()->create([
                    'user_id' => $user->id,
                    'application_id' => $user->application_id,
                    'table_name' => 'gateToPay',
                    'error' => 'Gate To Bay Withdrawal Failed',
                    'ip_address' => ip_address(),
                    'request' => json_encode($request->request->all()),
                    'debug' => $message,
                ]);
            } elseif (is_array($isWithdrawn) && isset($isWithdrawn['transactionId'])) {
                $isCreatedAndAccepted = $gateToPay->inquireTransaction($isWithdrawn['transactionId']);
                if ($isCreatedAndAccepted
                    && is_array($isCreatedAndAccepted)
                    && array_key_exists('transactionSuccess', $isCreatedAndAccepted)
                    && array_key_exists('transactionId', $isCreatedAndAccepted)
                    && $isCreatedAndAccepted['transactionSuccess'] == true
                ) {
                    $status = 'success';
                    $transactionId = $isCreatedAndAccepted['transactionId'];
                }
            }
        } catch (Exception $e) {
            ErrorLog::query()->create([
                'user_id' => $user->id,
                'application_id' => $user->application_id,
                'table_name' => 'gateToPay',
                'error' => $e->getMessage(),
                'ip_address' => ip_address(),
                'request' => json_encode($request->request->all()),
                'debug' => $body,
            ]);
        }

        $lock->release();

        return [
            'status' => $status,
            'transactionId' => $transactionId,
            'message' => $message,
        ];
    }

    /**
     * @param $user
     * @return mixed
     */
    public function createUserProfile($data, $country_code): array
    {
        $user = auth()->user();
        $data = new Fluent($data);

        $gender = Gender::query()->where('id', $data->gender)->value('name');
        $phone = convert_to_e164_with_prefix($data->post_code . $data->phone_number);
        $name_on_card = $data->first_name_on_card . ' ' . $data->last_name_on_card;

        if ($country_code != 'JO') {
            $address = $data->country . ', ' . $data->city . ', ' . $data->area . ', ' . $data->street . ', ' . $data->building;
        } else {
            $address = $data->country . ', ' . $data->city . ', ' . $data->area;
        }

        $body = [
            'cardType' => 'Standard',
            'customerId' => $this->getCustomerId($user) . (is_local_env() ? Str::random(5) : ''),
            'gender' => $gender == 'Male' ? 'm' : 'f',
            'firstName' => Str::upper($data->first_name),
            'middleName' => Str::upper($data->middle_name),
            'lastName' => Str::upper($data->last_name),
            'nameOnCard' => Str::upper($name_on_card),
            'birthDate' => $data->birthdate,
            'nationalNumberOrPassport' => $data->id_number,
            'nationality' => $data->nationality,
            'address' => $address,
            'phoneNumber' => $phone,
            'email' => $data->email,
        ];

        $response = Http::when(is_local_env(), fn ($http) => $http->withoutVerifying())
            ->withHeaders([
                'API-KEY' => $this->getAppId()
            ])
            ->asJson()
            ->baseUrl($this->getBaseUrl())
            ->post('api/Profile/CreateProfile', $body);

        $responseBody = $response->json();

        if (!array_key_exists('isSuccess', $responseBody) || !$responseBody['isSuccess']) {
            return [
                'success' => false,
                'message' => $responseBody['message'] ?? null,
            ];
        }

        return [
            'success' => true,
            'message' => $responseBody['message'] ?? null,
            'data' => $body
        ];
    }
}
