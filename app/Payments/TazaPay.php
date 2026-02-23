<?php

namespace App\Payments;

use Exception;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;

/**
 * User Errors Status :
 *
 * 1300    User email already exists but other fields are not synced to process the transaction
 * 1301    Failed to create user. please try again
 * 1302    Please provide the email address
 * 1303    Please provide first_name as account type is individual
 * 1304    Please provide last_name as account type is individual
 * 1305    Country is mandatory for account creation
 * 1306    Account type is mandatory for account creation
 * 1307    business_name is mandatory as account type is business
 * 1308    Please provide the password
 * 1309    Failed to set user password
 * 1310    Failed to update email verified as true
 * 1311    Failed to sign into the system
 * [2022-03-22 17:08:23] production.INFO: Symfony\Component\HttpFoundation\ParameterBag Object
 * (
 *     [parameters:protected] => Array
 *         (
 *             [txn_no] => 2022-59346
 *             [state] => Awaiting_Payment
 *             [sub_state] => Payment_Reported
 *             [invoice_currency] => USD
 *             [invoice_amount] => 100
 *             [partner_reference_id] => 0267795037df67f42899ac237adbf9f036c5e283
 *             [payment] => Array
 *                 (
 *                     [collection_method] => Wire Transfer
 *                     [remarks] =>
 *                     [payable_amount] => 101.8
 *                     [paid_amount] => 0
 *                     [collection_currency] => USD
 *                     [fx_rate] => 1
 *                     [transaction_id] => bff2ed66-b597-4969-8aaf-f0d2c42ee6b8
 *                 )
 *
 *         )
 *
 * )
 */
class TazaPay
{
    public const INDIVIDUAL = 'Individual';

    private string $apiKey;

    private string $apiSecret;

    private string $depositFee;

    private string $baseUri;

    private string $currency;

    private string $reference;

    private string $salt = 'ingotTazaPay';

    private object $seller;

    private object $transaction;

    private object $paymentResult;

    private object $buyer;

    /**
     * the main method to do deposit with Taza Pay .
     */
    public function deposit()
    {
        try {
            // first we will check if the user/buyer is already exist in tazapay
            $user = $this->callGetUserApi($this->getBuyer()->email);
        } catch (Exception $e) {
            // when response state is 404 which is not found
            // that's mean the user is not found, and we will
            // try to create a new user in tazapay
            // then do the same process
            if ($e->getCode() === 404) {
                try {
                    $this->callCreateUserApi();
                    $user = $this->callGetUserApi($this->getBuyer()->email);
                } catch (Exception $e) {
                    report_error(['table_name' => 'tazapay_create_user'], $e);

                    return false;
                }
            }
        }

        try {
            if (isset($user['status']) && $user['status'] === 'success') {
                $this->appendDataToBuyer($user['data']);
            }
            $this->callCreateEscrowApi();

            return $this->callCreatePaymentApi();
        } catch (Exception $e) {
            report_error(['table_name' => 'tazapay_create_escrow'], $e);

            return false;
        }
    }

    /**
     * @throws RequestException
     */
    public function callCreatePaymentApi(): mixed
    {
        [$timestamp, $signature] = $this->signature('/v1/session/payment');

        $response = Http::withHeaders($this->setHeaders($signature, $timestamp))
        ->when(is_local_env(), function ($v) {
            return $v->withoutVerifying();
        })
            ->post($this->getBaseURI().'v1/session/payment', [
                'txn_no' => $this->transaction->txn_no,
                'complete_url' => route('view-success-deposit'),
                'error_url' => route('view-failed-deposit'),
                'callback_url' => route('tazapay-transaction'),
            ]);

        $result = $response->json();

        return $response->failed()
            ? $response->throw()
            : $this->setPaymentResult(json_decode(json_encode($result['data'])));
    }

    /**
     * @throws RequestException
     */
    public function callCreateUserApi()
    {
        [$timestamp, $signature] = $this->signature('/v1/user');
        $response = Http::withHeaders($this->setHeaders($signature, $timestamp))
        ->when(is_local_env(), function ($v) {
            return $v->withoutVerifying();
        })
            ->post($this->getBaseUri().'v1/user', [
                'email' => $this->getBuyer()->email,
                'country' => $this->buyer->country->country_code,
                'ind_bus_type' => 'Individual',
                'first_name' => $this->buyer->first_name,
                'last_name' => $this->buyer->last_name,
            ]);

        return $response->failed() ? $response->throw() : $response->json();
    }

    /**
     * @throws RequestException
     */
    public function callCreateEscrowApi(): mixed
    {
        [$timestamp, $signature] = $this->signature('/v1/escrow');

        $this->setReference(sha1($this->seller->account_id.$this->buyer->account_id.time()));

        $response = Http::withHeaders($this->setHeaders($signature, $timestamp))
        ->when(is_local_env(), function ($v) {
            return $v->withoutVerifying();
        })
            ->post($this->getBaseUri().'v1/escrow', [
                'initiated_by' => (string) $this->getSeller()->account_id,
                'buyer_id' => (string) $this->getBuyer()->account_id, // buyer account id  -- taza pay get user api
                'seller_id' => (string) $this->getSeller()->account_id, // seller account id  -- taza pay get user api
                'txn_description' => 'Fund Deposit',
                'invoice_currency' => $this->getCurrency(),
                'invoice_amount' => (float) request()->input('amount'),
                'reference_id' => $this->getReference(),
                'fee_paid_by' => 'buyer',
                'fee_percentage' => 100,
                'fee_amount' => $this->getDepositFee(),
            ]);

        $result = $response->json();

        return $response->failed()
            ? $response->throw()
            : $this->setTransaction(json_decode(json_encode($result['data'])));
    }

    /**
     * @param  string  $txn_no
     * @return mixed
     *
     * @throws RequestException
     */
    public function callGetEscrowApi(string $txn_no): mixed
    {
        [$timestamp, $signature] = $this->signature('/v1/escrow/'.$txn_no.'/summary', 'GET');

        $response = Http::withHeaders($this->setHeaders($signature, $timestamp))
        ->when(is_local_env(), function ($v) {
            return $v->withoutVerifying();
        })
            ->get(
                $this->getBaseUri().'v1/escrow/'.$txn_no.'/summary',
                [
                    'txn_no' => $txn_no,
                ]
            );

        $result = $response->json();

        return $response->failed()
            ? $response->throw()
            : $this->setTransaction(json_decode(json_encode($result['data'])));
    }

    /**
     * @throws RequestException
     */
    public function callGetUserApi($email)
    {
        [$timestamp, $signature] = $this->signature('/v1/user/'.$email, 'GET');
        $response = Http::withHeaders($this->setHeaders($signature, $timestamp))
        ->when(is_local_env(), function ($v) {
            return $v->withoutVerifying();
        })
            ->get($this->getBaseUri().'v1/user/'.$email);

        return $response->failed() ? $response->throw() : $response->json();
    }

    /**
     * @param $result
     */
    public function appendDataToBuyer($result): void
    {
        $data = json_decode(json_encode($result));
        $this->buyer->account_id = $data->id;
        $this->buyer->ind_bus_type = $data->ind_bus_type;
    }

    /**
     * @return mixed
     */
    public function setApiKey($apiKey): self
    {
        $this->apiKey = $apiKey;

        return $this;
    }

    /**
     * @return mixed
     */
    public function setApiSecret($apiSecret): self
    {
        $this->apiSecret = $apiSecret;

        return $this;
    }

    /**
     * @param  object  $seller
     * @return $this
     */
    public function setSeller(object $seller): self
    {
        $this->seller = $seller;

        return $this;
    }

    /**
     * @return object
     */
    public function getSeller(): object
    {
        return $this->seller;
    }

    /**
     * @return string
     */
    public function getApiKey(): string
    {
        return $this->apiKey;
    }

    /**
     * @return string
     */
    public function getApiSecret(): string
    {
        return $this->apiSecret;
    }

    /**
     * @return string
     */
    public function getSalt(): string
    {
        return $this->salt;
    }

    /**
     * @param  object  $buyer
     * @return $this
     */
    public function setBuyer(object $buyer): self
    {
        $this->buyer = $buyer;

        return $this;
    }

    /**
     * @return object
     */
    public function getBuyer(): object
    {
        return $this->buyer;
    }

    /**
     * @return string
     */
    public function getCurrency(): string
    {
        return $this->currency;
    }

    /**
     * @param  string  $currency
     * @return $this
     */
    public function setCurrency(string $currency): self
    {
        $this->currency = $currency;

        return $this;
    }

    /**
     * @return object
     */
    public function getTransaction(): object
    {
        return $this->transaction;
    }

    /**
     * set a result of escrow transaction api .
     *
     * @param  object  $transaction
     * @return $this
     */
    public function setTransaction(object $transaction): self
    {
        $this->transaction = $transaction;

        return $this;
    }

    /**
     * @return object
     */
    public function getPaymentResult(): object
    {
        return $this->paymentResult;
    }

    /**
     * @param  object  $paymentResult
     * @return $this
     */
    public function setPaymentResult(object $paymentResult): self
    {
        $this->paymentResult = $paymentResult;

        return $this;
    }

    /**
     * @return string
     */
    public function getReference(): string
    {
        return $this->reference;
    }

    /**
     * generate reference id
     *
     * @param  string  $reference
     */
    public function setReference(string $reference): void
    {
        $this->reference = $reference;
    }

    /**
     * @param  string  $depositFee
     * @return TazaPay
     */
    public function setDepositFee(string $depositFee): TazaPay
    {
        $this->depositFee = $depositFee;

        return $this;
    }

    /**
     * @return string
     */
    public function getDepositFee(): string
    {
        return $this->depositFee;
    }

    /**
     * @param  string  $baseUri
     * @return $this
     */
    public function setBaseUri(string $baseUri): TazaPay
    {
        $this->baseUri = $baseUri;

        return $this;
    }

    /**
     * @return string
     */
    public function getBaseUri(): string
    {
        return $this->baseUri;
    }

    /**
     * @param  string  $APIEndpoint
     * @param  string  $method
     * @return array
     */
    private function signature(string $APIEndpoint, string $method = 'POST'): array
    {
        $timestamp = time();
        $apiSecret = $this->apiSecret;
        // generate to_sign
        //  to_sign = toUpperCase(Method) + Api-Endpoint + Salt + Timestamp + API-Key + API-Secret
        $to_sign = $method.$APIEndpoint.$this->getSalt().$timestamp.$this->apiKey.$apiSecret;
        // generate signature $hmacSHA256 is generate hmacSHA256
        // $signature is convert hmacSHA256 into base64 encode
        // in document: signature = Base64(hmacSHA256(to_sign, API-Secret))
        $hmacSHA256 = hash_hmac('sha256', $to_sign, $apiSecret);
        $signature = base64_encode($hmacSHA256);

        return [$timestamp, $signature];
    }

    /**
     * @param  mixed  $signature
     * @param  mixed  $timestamp
     * @return array
     */
    private function setHeaders(mixed $signature, mixed $timestamp): array
    {
        return [
            'accesskey' => $this->getApiKey(),
            'salt' => $this->getSalt(),
            'signature' => $signature,
            'timestamp' => (string) $timestamp,
            'Content-Type' => 'application/json',
            'Accept' => 'application/json',
        ];
    }
}
