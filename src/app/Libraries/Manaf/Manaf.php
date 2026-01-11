<?php

namespace App\Libraries\Manaf;

use App\Models\ErrorLog;
use App\Traits\ManafIntegration;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Fluent;

/**
 * Description of Manaf
 *
 * @author a.aleasha
 */
class Manaf
{
    use ManafIntegration;

    private $baseUrl;

    private $soapUrl;

    private $username;

    private $pKey;

    private $pubKey;

    private $clientSecret;

    private $secretKey;

    private $accessToken = '';

    private $enabled;

    public function __construct()
    {
        $services = config('services');

        if (array_key_exists('manaf', $services)) {
            $credentials = $services['manaf'];
            $this->baseUrl = $credentials['api_url'];
            $this->soapUrl = $credentials['soap_url'];
            $this->username = $credentials['username'];
            $this->pKey = $credentials['pKey'];
            $this->pubKey = $credentials['pubKey'];
            $this->clientSecret = $credentials['ClientSecret'];
            $this->enabled = $credentials['enabled'];

            if (!$this->enabled) {
                return;
            }

            $this->generateSecretKey();

            $this->generateAccessToken();
        }
    }

    public function execute($path, $method, array $params = [], mixed $urlItem = null, array $extraHeaders = []): array
    {
        $url = implode('/', array_filter([$this->baseUrl, $path, $urlItem]));

        $response = Http::withToken($this->accessToken)
            ->when(is_local_env(), function ($http) {
                return $http->withoutVerifying();
            })
            ->withHeaders($extraHeaders)
            ->{$method}($url, $params);

        if (!$response->json('success')) {
            ErrorLog::query()->create([
                'table_name' => 'Execute ' . $method ?? null,
                'url' => $url ?? null,
                'error' => $response->json('message') ?? null,
                'debug' => json_encode($response->json('data')) ?? null,
                'ip_address' => ip_address(),
                'request' => json_encode((array) $params),
            ]);

            return [
                'success' => false,
                'code' => $response->json('code'),
                'message' => $response->json('message'),
                'data' => $response->json('data'),
            ];
        }

        return $response->json();
    }

    private function generateSecretKey(): array
    {
        $url = "$this->soapUrl/SecretKeyGenerator.asmx/SecretKeyGenerator";

        $response = Http::when(is_local_env(), function ($http) {
            return $http->withoutVerifying();
        })
            ->asform()
            ->post($url, [
                'pkey' => $this->pKey,
                'pubkey' => $this->pubKey,
                'clientsecret' => $this->clientSecret,
            ]);

        if ($response->successful()) {
            $this->secretKey = head((array) json_decode(json_encode(simplexml_load_string($response->body()))));

            return [
                'success' => true,
                'code' => $response->status(),
                'message' => 'Successfully Generate Secret Key .',
            ];
        }

        return [
            'success' => false,
            'code' => $response->status(),
            'message' => $response->reason(),
        ];
    }

    private function generateAccessToken(): array
    {
        $url = "$this->baseUrl/Token";

        $response = Http::asForm()
            ->when(is_local_env(), function ($http) {
                return $http->withoutVerifying();
            })
            ->withBasicAuth($this->username, $this->secretKey)
            ->post($url, [
                'grant_type' => 'client_credentials',
            ]);

        if ($response->successful()) {
            $this->accessToken = $response->json(['access_token']);

            return [
                'success' => true,
                'code' => $response->status(),
                'message' => 'Successfully Generate Access Token .',
            ];
        }

        return [
            'success' => false,
            'code' => $response->status(),
            'message' => $response->reason(),
        ];
    }

    public function getMainWalletAccountNumberForCustomer($customerID)
    {
        $accountTypes = resolve(CustomerAccountsTypes::class)->getDetailsByCustomerID($customerID);

        $accountTypes = collect(data_get($accountTypes, 'data', []));

        $walletAccountNumber = $accountTypes
            ->firstWhere('accountTypeNumber', 199);

        if (!$walletAccountNumber) {
            return;
        }

        return (new Fluent($walletAccountNumber))?->accountNumber;
    }

    protected function formatAmountValue(string|float|int|null $amount, string $currency = 'USD'): float
    {
        if (is_null($amount) || $amount === '') {
            return 0.0;
        }

        $amount = floatval($amount);

        return floatval(number_format($amount, 1, '.', ''));
    }
}
