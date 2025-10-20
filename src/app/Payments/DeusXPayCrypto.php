<?php

namespace App\Payments;

use App\Models\ErrorLog;
use App\Models\Transaction;
use Exception;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Fluent;

class DeusXPayCrypto
{
    public static array $availableCryptocurrencies = [
        'btc' => 'BTC',
        'eth' => 'ETH',
        'usdc_erc' => 'USDC (ERC20)',
        'usdc_bep' => 'USDC (BEP20)',
        'usdt_erc' => 'USDT (ERC20)',
        'usdt_bep' => 'USDT (BEP20)',
        'usdt_trc' => 'USDT (TRC20)',
    ];

    public static array $networkBasedCryptocurrency = [
        'btc' => 'BTC',
        'eth' => 'ETH',
        'usdc_erc' => 'ETH',
        'usdc_bep' => 'BSC',
        'usdt_erc' => 'ETH',
        'usdt_bep' => 'BSC',
        'usdt_trc' => 'TRX',
    ];

    public static string $completedStatus = 'complete';

    public static array $successStatuses = [
        'new' => 'A new payment has been created and a deposit address has been generated for the client to send their Crypto.',
        'pending' => 'Transactions are found and are awaiting confirmations.',
        'pending-authorisation' => 'Waiting for the withdrawal to be allowed or blocked.',
        'incomplete' => 'A Crypto deposit was made by the client, but the received amount is below the accepted threshold.',
        'converting' => 'The Crypto amount received is within the accepted threshold and the conversion of the Crypto has been initiated.',
        'complete' => 'Payment conversion has finished and payment is now complete.',
        'overpay' => 'A Crypto deposit was made by the client, but the received amount is above the accepted threshold.',
        'address_reuse' => 'A Crypto deposit has been made to a wallet address that was used on a previously completed payment. It will require manual handling.',
        'conversion_failed' => 'Conversion from crypto to fiat has failed. Requires manual handling.',
        'confirmed' => 'confirmed',
    ];

    public static array $failedStatuses = [
        'cancelled' => 'The payment has been cancelled.',
        'failed' => 'The processing of the withdrawal failed.',
        'blocked' => 'The withdrawal was blocked by a policy rule or user.'
    ];

    /* For Deposit */
    protected $base_url;

    protected $profile_id;

    protected $api_key;

    protected $secret_key;

    public function __construct(protected array $paymentConfig)
    {
        $this->base_url = $paymentConfig['BASE_URL'] ?? '';
        $this->profile_id = $paymentConfig['PROFILE_ID'] ?? '';
        $this->api_key = $paymentConfig['API_KEY'] ?? '';
        $this->secret_key = $paymentConfig['API_SECRET'] ?? '';
    }

    public function getAvailableCryptocurrencies(): array
    {
        return collect(self::$availableCryptocurrencies)->map(fn ($value, $key) => [
            'value' => $key,
            'name' => $value,
            'icon' => null,
        ])->toArray();
    }

    private function generateAuthHeader(string $requestPath, string $payload = ''): array
    {
        $nonce = (string) round(microtime(true) * 1000);

        $signatureData = [
            'path' => $requestPath,
            'nonce' => $nonce,
            'payload' => $payload,
        ];

        $signatureDataString = json_encode($signatureData, JSON_UNESCAPED_SLASHES);
        $b64 = base64_encode($signatureDataString);

        // Docs show plain hex HMAC
        $signature = hash_hmac('sha256', $b64, $this->secret_key);

        return [
            'X-DEUSXPAY-KEY' => $this->api_key,
            'X-DEUSXPAY-NONCE' => $nonce,
            'X-DEUSXPAY-SIGNATURE' => $signature,
            'Content-Type' => 'application/json'
        ];
    }

    private function getMatchedCurrencyBaseCoin(string $coin): string
    {
        return str(static::$availableCryptocurrencies[$coin] ?? $coin)
            ->before('(')
            ->trim()
            ->upper()
            ->toString();
    }

    public function createPayment(array $data): Fluent
    {
        try {
            $data = new Fluent($data);

            $requestPath = '/v1/payments/';

            $currency = $this->getMatchedCurrencyBaseCoin($data['cryptocurrency']);
            $network = static::$networkBasedCryptocurrency[$data['cryptocurrency']] ?? $data['cryptocurrency'];

            $payload = [
                'requested_currency' => $data['currency'],
                'requested_amount' => (string) $data['amount'],
                'payment_currency' => $currency,
                'profile_uuid' => $this->profile_id,
                'passthrough' => json_encode([
                    'order_id' => $data['order_id'],
                    'fund_token' => $data['fund_token'],
                ], JSON_FORCE_OBJECT),
            ];

            // Encode payload as string (must be identical for signing & sending)
            $stringPayload = json_encode($payload, JSON_UNESCAPED_SLASHES);

            // Headers with signature
            $headers = $this->generateAuthHeader($requestPath, $stringPayload);

            $response = Http::baseUrl($this->base_url)
                ->withoutVerifying()
                ->withHeaders($headers)
                ->withBody($stringPayload)
                ->post("pay$requestPath");

            $responseArray = $response->json();

            $status = data_get($responseArray, 'result.status');

            return new Fluent([
                'status' => in_array($status, array_keys(static::$successStatuses)) ? 'success' : 'failed',
                'message' => static::$successStatuses[$status] ?? static::$failedStatuses[$status] ?? 'Unknown status',
                'fund_token' => $data['fund_token'],
                'order_id' => $data['order_id'],
                'order_amount' => number_format(data_get($responseArray, 'result.payment_amount'), 8, '.', ''),
                'order_currency' => data_get($responseArray, 'result.requested_currency'),
                'order_cryptocurrency' => data_get($responseArray, 'result.payment_currency'),
                'order_expires' => now()->addMinutes(15)->format('Y-m-d H:i:s.u'),
                'order_address' => data_get($responseArray, "result.addresses.$network"),
                'transaction_id' => data_get($responseArray, 'result.id'),
            ]);
        } catch (Exception $e) {
            ErrorLog::query()->create([
                'user_id' => auth()->user()?->id,
                'application_id' => auth()->user()?->application_id,
                'table_name' => 'payment_gateways',
                'error' => $e->getMessage(),
                'ip_address' => request()->ip(),
                'request' => json_encode($data),
            ]);

            return new Fluent([
                'status' => 'failed',
                'message' => $e->getMessage(),
            ]);
        }
    }

    public function getDepositTransactionStatus($transactionId): Fluent
    {
        try {
            $requestPath = "/v1/payments/{$transactionId}/";

            $headers = $this->generateAuthHeader($requestPath);

            $response = Http::baseUrl($this->base_url)
                ->withoutVerifying()
                ->withHeaders($headers)
                ->get("pay$requestPath");

            $responseArray = $response->json();

            $status = data_get($responseArray, 'result.status');

            return new Fluent([
                'status' => in_array($status, array_keys(static::$successStatuses)) ? 'success' : 'failed',
                'message' => static::$successStatuses[$status] ?? static::$failedStatuses[$status] ?? 'Unknown status',
                'payment_status' => $status,
                'payment_amount' => data_get($responseArray, 'result.payment_amount'),
                'paid_amount_in_currency' => data_get($responseArray, 'result.paid_amount.fiat.amount'),
                'paid_amount_in_crypto' => data_get($responseArray, 'result.paid_amount.crypto.amount'),
                'coin' => data_get($responseArray, 'result.payment_currency'),
                'source_address' => data_get($responseArray, 'result.transactions.0.source_address'),
                'address' => data_get($responseArray, 'result.address'),
                'txid' => data_get($responseArray, 'result.transactions.0.txid'),
                'currency' => data_get($responseArray, 'result.requested_currency'),
            ]);
        } catch (Exception $e) {
            ErrorLog::query()->create([
                'user_id' => auth()->user()?->id,
                'application_id' => auth()->user()?->application_id,
                'table_name' => 'payment_gateways',
                'error' => $e->getMessage(),
                'ip_address' => ip_address(),
                'request' => json_encode([
                    'ref_id' => $transactionId,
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
            $appPaymentGateway = $transaction->appPaymentGateway;

            if (!$appPaymentGateway) {
                return new Fluent([
                    'status' => 'failed',
                    'message' => 'No financial information found',
                ]);
            }

            $clientWalletAddress = $appPaymentGateway->account_number;

            $coin = $appPaymentGateway->extra_data['coin'] ?? null;

            $requestPath = '/v1/withdrawals/';

            $currency = $this->getMatchedCurrencyBaseCoin($coin);

            $payload = [
                'fiat_currency' => $transaction->recCurrency->code,
                'fiat_amount' => (string) $transaction->rec_amount,
                'currency' => $currency,
                'network' => static::$networkBasedCryptocurrency[$coin] ?? $coin,
                'address' => $clientWalletAddress,
                'profile_id' => $this->profile_id,
                'notes' => "Withdrawal for transaction #{$transaction->id}",
                'passthrough' => json_encode([
                    'transaction_id' => $transaction->id,
                ], JSON_FORCE_OBJECT)
            ];

            // Encode payload as string (must be identical for signing & sending)
            $stringPayload = json_encode($payload, JSON_UNESCAPED_SLASHES);

            // Headers with signature
            $headers = $this->generateAuthHeader($requestPath, $stringPayload);

            $response = Http::baseUrl($this->base_url)
                ->withoutVerifying()
                ->withHeaders($headers)
                ->withBody($stringPayload)
                ->timeout(30)
                ->post("pay$requestPath");

            $responseArray = $response->json();

            $withdrawalData = data_get($responseArray, 'result.0'); // First item in result array
            $status = data_get($withdrawalData, 'result.status');

            return new Fluent([
                'status' => in_array($status, array_keys(static::$successStatuses)) ? 'success' : 'failed',
                'message' => static::$successStatuses[$status] ?? static::$failedStatuses[$status] ?? 'Withdrawal created successfully',
                'withdrawal_id' => data_get($withdrawalData, 'result.id'),
                'reference' => data_get($withdrawalData, 'result.reference'),
                'currency' => data_get($withdrawalData, 'result.currency'),
                'network' => data_get($withdrawalData, 'result.network'),
                'transaction_status' => $status,
                'created_at' => data_get($withdrawalData, 'result.created_at'),
            ]);
        } catch (Exception $e) {
            ErrorLog::query()->create([
                'user_id' => auth()->user()?->id,
                'application_id' => auth()->user()?->application_id,
                'table_name' => 'Payment Gateways > DeusXPay Crypto',
                'error' => $e->getMessage(),
                'ip_address' => ip_address(),
                'request' => json_encode([
                    'ref_id' => $transaction->id,
                    'transaction_id' => $transaction->id,
                    'coin' => $coin ?? 'unknown',
                    'amount' => $transaction->rec_amount,
                    'wallet_address' => $clientWalletAddress ?? 'unknown',
                ]),
            ]);

            return new Fluent([
                'status' => 'failed',
                'message' => 'Failed to send the withdrawal request to DeusXPay API',
            ]);
        }
    }
}
