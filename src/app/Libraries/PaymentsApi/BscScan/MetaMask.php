<?php

namespace App\Libraries\PaymentsApi\BscScan;

use App\Libraries\PaymentsApi\Etherscan\Helper\UtilityHelper;
use App\Models\ErrorLog;
use http\Exception\InvalidArgumentException;
use Illuminate\Support\Collection;

/**
 * Request Sample
 */
class MetaMask
{
    /**
     * @var string
     */
    private string $endpoint;

    private string $address;

    private string $token;

    private string $transactionHash;

    /**
     * @param $messageCode
     * @return mixed|string
     */
    public static function getMessages($messageCode): mixed
    {
        $messages = [
            'Session' => 'Session time out',
            'Limit' => 'The deposited amount is less than minimum limit',
            'InvalidTxHash' => 'Transaction ID (TxHash) is invalid',
            'ExpiredTxHash' => 'The transaction ID (TxHash) has expired'
        ];

        if ($messageCode && array_key_exists($messageCode, $messages)) {
            return $messages[$messageCode];
        }

        return $messageCode;
    }

    /**
     * @param  string  $type
     * @return Account|Transaction
     */
    public function api(string $type): Account|Transaction
    {
        return match ($type) {
            'account' => new Account($this),
            'transaction' => new Transaction($this),
            default => throw new InvalidArgumentException('Call to Undefined Type'),
        };
    }

    /**
     * @param  array  $paymentConfig
     * @param  string  $transactionHash
     * @return mixed
     */
    public function deposit(array $paymentConfig, string $transactionHash): mixed
    {
        $response = $this->setAddress($paymentConfig['WALLET_ADDRESS'])
            ->setEndpoint(is_local_env() ? $paymentConfig['TEST_ENDPOINT'] : $paymentConfig['MAIN_ENDPOINT'])
            ->setToken($paymentConfig['API_TOKEN'])
            ->setTransactionHash($transactionHash)
            ->api('account')->getListOfInternalTransactionsByAddress();

        return $this->isResponseOk($response)
            ? $this->checkTransaction(collect($response['result']))
            : $response;
    }

    /**
     * @param  string  $message
     * @param  array  $data
     * @return void
     */
    public function trackError(string $message, array $data): void
    {
        // store error to database.
        ErrorLog::query()->create([
            'user_id' => auth()?->id() ?? null,
            'application_id' => auth()?->application_id ?? null,
            'error' => $message,
            'ip_address' => ip_address(),
            'request' => json_encode($data),
        ]);
    }

    /**
     * handle response api for all api`s call .
     *
     * @param $result
     * @return mixed
     */
    public function handleResponseResult($result): mixed
    {
        if (!isset($result['status'])) {
            return false;
        }
        if ($result['status'] != '1') {
            return false;
        }

        return $result;
    }

    /**
     * @return string[]
     */
    public function getHeaders(): array
    {
        return [
            'Content-Type' => 'application/json',
            'Accept' => 'application/json',
        ];
    }

    /**
     * @return string
     */
    public function getEndpoint(): string
    {
        return $this->endpoint;
    }

    /**
     * @return string
     */
    public function getAddress(): string
    {
        return $this->address;
    }

    /**
     * @return string
     */
    public function getToken(): string
    {
        return $this->token;
    }

    /**
     * @return string
     */
    public function getTransactionHash(): string
    {
        return $this->transactionHash;
    }

    /**
     * @param  Collection  $data
     * @return false|string
     */
    private function checkTransaction(Collection $data): bool|string
    {
        // first we will check if transaction exist in the given address transactions.
        $transactionHashDetails = $data->where('hash', '=', $this->getTransactionHash())->first();

        // stop the process if there is no transactions found
        if (empty($transactionHashDetails)) {
            return false;
        }

        // get/check the approved time
        $time = date('Y-m-d H:i:s', $transactionHashDetails['timeStamp']);

        // get/convert the approved amount in ETH
        $amount = UtilityHelper::convertUSDTAmount($transactionHashDetails['value']);

        // return json.
        return json_encode([
            'status' => 'success',
            'data' => [
                'time' => $time,
                'usdt_amount' => $amount,
            ],
        ]);
    }

    /**
     * @param  mixed  $response
     * @return bool
     */
    private function isResponseOk(mixed $response): bool
    {
        return $response !== false && isset($response['status']) && $response['status'] == 1;
    }

    /**
     * @param  string  $endpoint
     * @return $this
     */
    private function setEndpoint(string $endpoint): self
    {
        $this->endpoint = $endpoint;

        return $this;
    }

    /**
     * @param  string  $address
     * @return $this
     */
    private function setAddress(string $address): self
    {
        $this->address = $address;

        return $this;
    }

    /**
     * @param  string  $token
     * @return $this
     */
    private function setToken(string $token): self
    {
        $this->token = $token;

        return $this;
    }

    /**
     * @param  string  $transactionHash
     * @return self
     */
    private function setTransactionHash(string $transactionHash): self
    {
        $this->transactionHash = $transactionHash;

        return $this;
    }
}
