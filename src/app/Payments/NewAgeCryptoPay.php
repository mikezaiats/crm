<?php

namespace App\Payments;

use App\Models\ErrorLog;
use App\Models\Transaction;
use Exception;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Fluent;

class NewAgeCryptoPay
{
    public static array $availableCryptocurrencies = [
        'btc' => 'BTC',
        'eth' => 'ETH',
        'ltc' => 'LTC',
        'xrp' => 'XRP',
        'bch' => 'BCH',
        'ada' => 'ADA',
        'doge' => 'DOGE',
        'bnb' => 'BNB',
        'erc20/usdt' => 'USDT',
        'usdt_tron' => 'USDT_TRON',
    ];

    private array $networkMapping = [
        'erc20/usdt' => 'USDT (ERC20)',
        'usdt_tron' => 'USDT (TRC20)',
    ];

    /* For Deposit */
    protected $deposit_base_url;

    protected $deposit_merchant_id;

    protected $deposit_public_key;

    protected $deposit_secret_key;

    /* For Withdrawal */
    protected $withdrawal_base_url;

    protected $withdrawal_merchant_id;

    protected $withdrawal_public_key;

    protected $withdrawal_secret_key;

    public function __construct(protected array $paymentConfig)
    {
        $this->deposit_base_url = $paymentConfig['DEPOSIT_BASE_URL'] ?? '';
        $this->deposit_merchant_id = $paymentConfig['DEPOSIT_MERCHANT_ID'] ?? '';
        $this->deposit_public_key = $paymentConfig['DEPOSIT_API_PUBLIC_KEY'] ?? '';
        $this->deposit_secret_key = $paymentConfig['DEPOSIT_API_SECRET_KEY'] ?? '';
        $this->withdrawal_base_url = $paymentConfig['WITHDRAWAL_BASE_URL'] ?? '';
        $this->withdrawal_merchant_id = $paymentConfig['WITHDRAWAL_MERCHANT_ID'] ?? '';
        $this->withdrawal_public_key = $paymentConfig['WITHDRAWAL_API_PUBLIC_KEY'] ?? '';
        $this->withdrawal_secret_key = $paymentConfig['WITHDRAWAL_API_SECRET_KEY'] ?? '';
    }

    public function getAvailableCryptocurrencies(): array
    {
        try {
            $icons = Cache::remember(
                key: 'new-age-crypto-pay-assets',
                ttl: now()->addMonth(),
                callback: function () {
                    $response = Http::baseUrl($this->deposit_base_url)
                        ->when(is_local_env(), function ($v) {
                            return $v->withoutVerifying();
                        })
                        ->acceptJson()
                        ->throw()
                        ->post('/assets');

                    return $response->collect('data')
                        ->pluck('icon_url', 'asset_id')
                        ->toArray();
                }
            );

            return collect(self::$availableCryptocurrencies)->map(fn ($value, $key) => [
                'value' => $key,
                'name' => $this->networkMapping[$key] ?? $value,
                'icon' => $icons[$value] ?? null,
            ])->toArray();
        } catch (Exception $e) {
            return collect(self::$availableCryptocurrencies)->map(fn ($value, $key) => [
                'value' => $key,
                'name' => $value,
                'icon' => null,
            ])->toArray();
        }
    }

    private function generateAuthHeader(array $data, string $type = 'deposit'): string
    {
        $data = new Fluent($data);

        $expectedOrder = array_keys($data->toArray());

        $queryParts = [];
        foreach ($expectedOrder as $key) {
            if (isset($data[$key])) {
                $value = ($key === 'url') ? $data[$key] : urlencode($data[$key]);
                $queryParts[] = "$key=$value";
            }
        }

        $finalQueryString = implode('&', $queryParts);

        $secretKey = $type === 'deposit' ? $this->deposit_secret_key : $this->withdrawal_secret_key;
        $publicKey = $type === 'deposit' ? $this->deposit_public_key : $this->withdrawal_public_key;

        $hmacDigest = hash_hmac('sha512', $finalQueryString, $secretKey);

        return base64_encode($publicKey . ':' . $hmacDigest);
    }

    public function deposit(array $data): Fluent
    {
        try {
            $data = new Fluent($data);
            $orderId = $data['order_id'];
            $fundToken = $data['fund_token'];
            $cryptocurrency = $data['cryptocurrency'];
            $currency = $data['currency'];
            $requestedAmount = $data['amount'];
            $timestamp = time();
            $nonce = rand(0, 1000000);

            $body = [
                'ref_id' => $fundToken,
                'timestamp' => $timestamp,
                'nonce' => $nonce,
                'currency' => $currency,
                'url' => route('new-age-crypto-deposit-webhook'),
            ];

            $authentication = $this->generateAuthHeader($body);

            $response = Http::baseUrl($this->deposit_base_url)
                ->when(is_local_env(), function ($v) {
                    return $v->withoutVerifying();
                })
                ->withHeaders([
                    'authentication' => $authentication,
                    'merchant_id' => $this->deposit_merchant_id,
                    'apikey' => $this->deposit_public_key,
                ])
                ->throw()
                ->post("usr/wallet/{$cryptocurrency}/create", $body);

            $responseArray = $response->json();

            $status = data_get($responseArray, 'status') === 'success' ? 'success' : 'failed';

            $price = data_get($responseArray, 'data.price');

            if ($price) {
                $orderAmount = (float) $requestedAmount / (float) $price;
            } else {
                $orderAmount = 0;
            }

            return new Fluent([
                'status' => $status,
                'message' => data_get($responseArray, 'message'),
                'fund_token' => $fundToken,
                'order_id' => $orderId,
                'nonce' => $nonce,
                'timestamp' => $timestamp,
                'order_amount' => number_format($orderAmount, 8, '.', ''),
                'order_currency' => data_get($responseArray, 'data.currency'),
                'order_cryptocurrency' => data_get($responseArray, 'data.coin'),
                'order_expires' => Carbon::createFromFormat('Y-m-d H:i:s.u', data_get($responseArray, 'data.expires'), 'GMT')->setTimezone(config('app.timezone')),
                'order_address' => data_get($responseArray, 'data.address'),
                'order_tag' => data_get($responseArray, 'data.tag'),
            ]);
        } catch (Exception $e) {
            ErrorLog::query()->create([
                'user_id' => auth()->user()?->id,
                'application_id' => auth()->user()?->application_id,
                'table_name' => 'payment_gateways',
                'error' => $e->getMessage(),
                'ip_address' => ip_address(),
                'request' => json_encode($data),
            ]);

            return new Fluent([
                'status' => 'failed',
                'message' => $e->getMessage(),
            ]);
        }
    }

    public function getDepositTransactionStatus($fundToken): Fluent
    {
        try {
            $body = [
                'ref_id' => $fundToken,
                'timestamp' => time(),
                'nonce' => rand(0, 1000000)
            ];

            $authentication = $this->generateAuthHeader($body);

            $response = Http::baseUrl($this->deposit_base_url)
              ->when(is_local_env(), function ($v) {
                  return $v->withoutVerifying();
              })
                ->withHeaders([
                    'authentication' => $authentication,
                    'merchant_id' => $this->deposit_merchant_id,
                    'apikey' => $this->deposit_public_key,
                ])
                ->throw()
                ->post('usr/wallet/transactionsbyref', $body);

            $responseArray = $response->json();

            return new Fluent([
                'status' => data_get($responseArray, 'status'),
                'payment_status' => data_get($responseArray, 'data.status'),
                'payment_amount' => data_get($responseArray, 'data.payment_amount'),
                'total_payment' => data_get($responseArray, 'data.total_payment'),
                'price' => data_get($responseArray, 'data.price'),
                'coin' => data_get($responseArray, 'data.coin'),
                'source_address' => data_get($responseArray, 'data.source_address'),
                'address' => data_get($responseArray, 'data.address'),
                'txid' => data_get($responseArray, 'data.txid'),
                'currency' => data_get($responseArray, 'data.currency'),
                'date_time' => Carbon::createFromFormat('Y-m-d\TH:i:s.u\Z', data_get($responseArray, 'data.date_time'), 'GMT')->setTimezone(config('app.timezone')),
            ]);
        } catch (Exception $e) {
            ErrorLog::query()->create([
                'user_id' => auth()->user()?->id,
                'application_id' => auth()->user()?->application_id,
                'table_name' => 'payment_gateways',
                'error' => $e->getMessage(),
                'ip_address' => ip_address(),
                'request' => json_encode([
                    'ref_id' => $fundToken,
                ]),
            ]);

            return new Fluent([
                'status' => 'failed',
                'message' => $e->getMessage(),
            ]);
        }
    }

    public function withdraw(Transaction $transaction): Fluent
    {
        try {
            $timestamp = time();
            $nonce = rand(0, 1000000);
            $appPaymentGateway = $transaction->appPaymentGateway;

            if (!$appPaymentGateway) {
                return new Fluent([
                    'status' => 'failed',
                    'message' => 'No financial information found',
                ]);
            }

            $clientWalletAddress = $appPaymentGateway->account_number;
            $coin = $appPaymentGateway->extra_data['coin'];

            $body = [
                'ref_id' => $transaction->id,
                'address' => $clientWalletAddress,
                'url' => route('new-age-crypto-withdraw-webhook'),
                'amount' => $transaction->rec_amount,
                'timestamp' => $timestamp,
                'nonce' => $nonce,
            ];

            $authentication = $this->generateAuthHeader($body, 'withdrawal');

            $response = Http::baseUrl($this->withdrawal_base_url)
              ->when(is_local_env(), function ($v) {
                  return $v->withoutVerifying();
              })
                ->asForm()
                ->withHeaders([
                    'authentication' => $authentication,
                    'merchant_id' => $this->withdrawal_merchant_id,
                    'apikey' => $this->withdrawal_public_key,
                ])
                ->timeout(10)
                ->throw()
                ->post("usr/withdraw_funds/$coin", $body);

            $responseArray = $response->json();

            $status = data_get($responseArray, 'status') === 'success' ? 'success' : 'failed';
            $message = data_get($responseArray, 'message');

            if ($status != 'success') {
                throw new Exception($message);
            }

            return new Fluent([
                'status' => $status,
                'message' => $message,
                'fee' => data_get($responseArray, 'data.fee'),
                'ref_id' => data_get($responseArray, 'data.ref_id'),
                'transaction_status' => data_get($responseArray, 'data.status'),
            ]);
        } catch (Exception $e) {
            ErrorLog::query()->create([
                'user_id' => auth()->user()?->id,
                'application_id' => auth()->user()?->application_id,
                'table_name' => 'Payment Methods > New Age Crypto',
                'error' => $e->getMessage(),
                'ip_address' => ip_address(),
                'request' => json_encode([
                    'ref_id' => $transaction->id,
                    'transaction_id' => $transaction->id,
                    'coin' => $coin,
                    'amount' => $transaction->rec_amount,
                    'wallet_address' => $clientWalletAddress,
                ]),
            ]);

            return new Fluent([
                'status' => 'failed',
                'message' => 'Failed to send the withdrawal request to NACE API',
            ]);
        }
    }
}
