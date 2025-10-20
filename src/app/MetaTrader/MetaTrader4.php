<?php

namespace App\MetaTrader;

use App\Helpers\CacheHelper;
use App\Helpers\PlatformConfigurationsHelper;
use App\Models\MtGroup;
use App\Models\TradingServer;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Fluent;

class MetaTrader4
{
    protected $httpClient;

    protected $config;

    private function generateAccessToken()
    {
        $access_token = resolve(CacheHelper::class)->remember(
            key: 'mt_access_token',
            callback: function () {
                $response = Http::acceptJson()
                    ->baseUrl($this->config['base_url'])
                    ->timeout($this->config['timeout'])
                    ->when(is_local_env(), fn (PendingRequest $request) => $request->withoutVerifying())
                    ->asForm()
                    ->post('/login', [
                        'username' => $this->config['username'],
                        'password' => $this->config['password'],
                    ]);

                return trim($response->json('access_token'));
            },
            ttl: 86400
        );

        return $access_token;
    }

    private function makeRequest(string $method, string $uri, array $data = []): array
    {
        $token = $this->generateAccessToken();

        $response = $this->httpClient
            ->withToken($token)
            ->$method($uri, $data);

        if ($response->failed()) {
            return [
                'status' => 'failed',
                'message' => $response->json('message') ?? null,
                'errors' => $response->json('errors') ?? []
            ];
        }

        return [
            'status' => $response->json('succeeded') ? 'success' : 'failed',
            'message' => $response->json('message') ?? null,
            'data' => $this->mapResponseData($response->json('data')) ?? null,
            'ticket' => $response->json('ticket') ?? null,
        ];
    }

    private function initConfigurations(int $tradingServerId, $affiliateWebsite = null): void
    {
        $tradingServerConfig = PlatformConfigurationsHelper::getConfigBServerId($tradingServerId, $affiliateWebsite);

        $staticConfigs = config('services.mt4_rest');

        $this->config = [
            'base_url' => $staticConfigs['base_url'] ?? null,
            'timeout' => $staticConfigs['timeout'] ?? 10,
            'username' => $tradingServerConfig['API_USERNAME'] ?? null,
            'password' => $tradingServerConfig['API_PASSWORD'] ?? null,
            'server_id' => $tradingServerConfig['API_SERVER_ID'] ?? null,
        ];

        $this->httpClient = Http::acceptJson()
            ->baseUrl($this->config['base_url'])
            ->timeout($staticConfigs['timeout'] ?? 10)
            ->when(is_local_env(), fn (PendingRequest $request) => $request->withoutVerifying());
    }

    /**
     * Creates a real trading account with specified parameters and group settings.
     * URL: /servers/{serverid}/accounts/real
     * @param array $data The collection of data necessary for account creation.
     * @param MtGroup $group The trading group settings to be applied to the account.
     * @return string A JSON-encoded representation of the server's response.
     */
    public function createRealAccount(array $data, MtGroup $group): string
    {
        $group->loadMissing('affiliateWebsite');

        // Initialize configuration settings based on group attributes.
        $this->initConfigurations(
            tradingServerId: $group->trading_server_id,
            affiliateWebsite: $group->affiliateWebsite?->name
        );

        // Retrieve the server ID from the configuration.
        $serverId = $this->config['server_id'];

        // Enhance data manipulation capabilities.
        $data = new Fluent($data);

        // Execute the account creation request with data validation and trimming.
        $response = $this->makeRequest(
            method: 'post',
            uri: "/servers/{$serverId}/accounts/real",
            data: [
                'name' => mb_substr($data['name'], 0, 128, 'UTF-8'), // Name with max length constraint.
                'email' => mb_substr($data['email'], 0, 48, 'UTF-8'), // Email with max length constraint.
                'group' => $data['group'], // Group name.
                'country' => $data['country'], // Country code.
                'password' => $data['metatrader_password'], // MetaTrader password.
                'passwordInvestor' => $data['investor_password'], // Investor password.
                'login' => $data['login'], // Login ID.
                'phone' => mb_substr($data['phone'], 0, 32, 'UTF-8'), // Phone with max length constraint.
                'city' => !blank($data['city']) ? $data['city'] : null, // City name, if not blank.
                'address' => !blank($data['address']) ? mb_substr($data['address'], 0, 96, 'UTF-8') : null, // Address with max length constraint.
                'state' => !blank($data['state']) ? $data['state'] : null, // State name, if not blank.
                'zip' => !blank($data['zip']) ? mb_substr($data['zip'], 0, 16, 'UTF-8') : null, // ZIP code with max length constraint.
                'agentNumber' => !blank($data['agent']) ? $data['agent'] : null, // Agent number, if not blank.
                'leverage' => !blank($data['leverage']) ? $data['leverage'] : null, // Leverage setting, if not blank.
                'comment' => !blank($data['comment']) ? mb_substr($data['comment'], 0, 64, 'UTF-8') : null, // Comment with max length constraint.
                'enableReadOnly' => false, // Account read-only mode status.
                'enableChangePassword' => true, // Permission to change password.
                'enable' => true, // Account enablement status.
                'leadSource' => !blank($data['lead_source']) ? $data['lead_source'] : null, // Lead source, if specified.
                'enableSendReports' => !blank($data['send_reports']) ? true : false, // Enable sending reports, if specified.
                'id' => !blank($data['application_id']) ? (string) $data['application_id'] : null, // application id, if specified.
            ]
        );

        // Return the JSON-encoded server response.
        return json_encode($response);
    }

    /**
     * Initializes a demo account with the specified data and group settings.
     * URL: /servers/{serverid}/accounts/demo
     *
     * @param array $data The data required to create the demo account.
     * @param MtGroup $group The group settings to apply to the new account.
     * @return string A JSON-encoded response indicating the outcome of the operation.
     */
    public function createDemoAccount(array $data, MtGroup $group): string
    {
        $group->loadMissing('affiliateWebsite');

        // Initialize configuration settings based on the group's trading server ID and affiliate website.
        $this->initConfigurations(
            tradingServerId: $group->trading_server_id,
            affiliateWebsite: $group->affiliateWebsite?->name
        );

        // Extract the server ID from the configuration.
        $serverId = $this->config['server_id'];

        // Enhance data accessibility and manipulation.
        $data = new Fluent($data);

        // Construct and execute the request to create a demo account on the server.
        $response = $this->makeRequest(
            method: 'post',
            uri: "/servers/{$serverId}/accounts/demo",
            data: [
                'name' => mb_substr($data['name'], 0, 128, 'UTF-8'), // Ensuring compliance with name length constraints.
                'email' => mb_substr($data['email'], 0, 48, 'UTF-8'), // Ensuring compliance with email length constraints.
                'group' => $data['group'], // Group name, with length constraints.
                'country' => $data['country'], // Country code, with length constraints.
                'password' => $data['metatrader_password'], // MetaTrader account password.
                'passwordInvestor' => $data['investor_password'], // Investor password.
                'login' => !blank($data['login']) ? $data['login'] : null, // Optional login ID.
                'phone' => mb_substr($data['phone'], 0, 32, 'UTF-8'), // Phone number, with length constraints.
                'city' => !blank($data['city']) ? $data['city'] : null, // City name, optional.
                'address' => !blank($data['address']) && $data['address'] !== '-' ? mb_substr($data['address'], 0, 96, 'UTF-8') : null, // Address, with length constraints.
                'state' => !blank($data['state']) ? $data['state'] : null, // State name, optional.
                'zip' => !blank($data['zip']) ? mb_substr($data['zip'], 0, 16, 'UTF-8') : null, // ZIP code, optional.
                'agentNumber' => !blank($data['agent']) ? $data['agent'] : null, // Agent number, optional.
                'leverage' => !blank($data['leverage']) ? $data['leverage'] : null, // Leverage setting, optional.
                'comment' => !blank($data['comment']) ? mb_substr($data['comment'], 0, 64, 'UTF-8') : null, // Comment, with length constraints.
                'enableReadOnly' => false, // Account read-only mode.
                'enableChangePassword' => true, // Permission to change password.
                'enable' => true, // Account enablement status.
                'leadSource' => !blank($data['lead_source']) ? $data['lead_source'] : null, // Lead source, if specified.
                'enableSendReports' => !blank($data['send_reports']) ? true : false, // Enable sending reports, if specified.
                'id' => !blank($data['application_id']) ? (string) $data['application_id'] : null, // application id, if specified.
            ]
        );

        // Process the response and optionally deposit an initial amount.
        if ($response && $response['status'] === 'success' && isset($response['data']['Login'])) {
            $login = $response['data']['Login'];
            $balance = !blank($data['deposit_amount']) ? $data['deposit_amount'] : 10000; // Default balance if unspecified.

            // Deposit the initial amount into the account.
            $this->depositAccount([
                'group' => $group,
                'login' => $login,
                'amount' => $balance,
                'comment' => 'Initial deposit'
            ]);
        }

        // Return the JSON-encoded response.
        return json_encode($response);
    }

    /**
     * Deposit to account .
     *
     * URL: /servers/{serverid}/accounts/{login}/balance/deposit
     *
     * @param array $data
     * @return string
     */
    public function depositAccount(array $data): string
    {
        $data = new Fluent($data);

        if (!blank($data['group'])) {
            $data['group']->loadMissing('affiliateWebsite');

            $tradingServerId = $data['group']->trading_server_id;
            $affiliateWebsite = $data['group']?->affiliateWebsite?->name;
        } elseif (!blank($data['server_id'])) {
            $tradingServerId = $data['server_id'];
        }

        $this->initConfigurations(
            tradingServerId: $tradingServerId,
            affiliateWebsite: $affiliateWebsite
        );

        $serverId = $this->config['server_id'];

        if ($this->isAccountDisabled($data['login'])) {
            return json_encode([
                'status' => 'failed',
                'message' => 'Account is disabled'
            ]);
        }

        $response = $this->makeRequest(
            method: 'post',
            uri: "/servers/{$serverId}/accounts/{$data['login']}/balance/deposit",
            data: [
                'amount' => $data['amount'],
                'comment' => $data['comment'],
            ]
        );

        return json_encode($response);
    }

    /**
     * Withdraw from account .
     *
     * URL: /servers/{serverid}/accounts/{login}/balance/withdraw
     *
     * @param array $data
     * @return string
     */
    public function withdrawAccount(array $data): string
    {
        $data = new Fluent($data);

        if (!blank($data['group'])) {
            $data['group']->loadMissing('affiliateWebsite');

            $tradingServerId = $data['group']->trading_server_id;
            $affiliateWebsite = $data['group']?->affiliateWebsite?->name;
        } elseif (!blank($data['server_id'])) {
            $tradingServerId = $data['server_id'];
        }

        $this->initConfigurations(
            tradingServerId: $tradingServerId,
            affiliateWebsite: $affiliateWebsite
        );

        $serverId = $this->config['server_id'];

        if ($this->isAccountDisabled($data['login'])) {
            return json_encode([
                'status' => 'failed',
                'message' => 'Account is disabled'
            ]);
        }

        $response = $this->makeRequest(
            method: 'post',
            uri: "/servers/{$serverId}/accounts/{$data['login']}/balance/withdraw",
            data: [
                'amount' => $data['amount'],
                'comment' => $data['comment'],
            ]
        );

        return json_encode($response);
    }

    /**
     * Credit to account .
     *
     * URL: /servers/{serverid}/accounts/{login}/balance/credit
     *
     * @param array $data
     * @return string
     */
    public function creditAccount(array $data): string
    {
        $data = new Fluent($data);

        if (!blank($data['group'])) {
            $data['group']->loadMissing('affiliateWebsite');

            $tradingServerId = $data['group']->trading_server_id;
            $affiliateWebsite = $data['group']?->affiliateWebsite?->name;
        } elseif (!blank($data['server_id'])) {
            $tradingServerId = $data['server_id'];
        }

        $this->initConfigurations(
            tradingServerId: $tradingServerId,
            affiliateWebsite: $affiliateWebsite
        );

        $serverId = $this->config['server_id'];

        if ($this->isAccountDisabled($data['login'])) {
            return json_encode([
                'status' => 'failed',
                'message' => 'Account is disabled'
            ]);
        }

        $response = $this->makeRequest(
            method: 'post',
            uri: "/servers/{$serverId}/accounts/{$data['login']}/balance/credit",
            data: [
                'amount' => $data['amount'],
                'comment' => $data['comment'],
                'expiration' => now()->addYear()
            ]
        );

        return json_encode($response);
    }

    /**
     * Update account password .
     *
     * URL: /servers/{serverid}/accounts/{login}/resetpassword
     *
     * @param array $data
     * @param MtGroup $group
     * @return string
     */
    public function updateAccountPassword(array $data, MtGroup $group): string
    {
        $group->loadMissing('affiliateWebsite');

        $this->initConfigurations(
            tradingServerId: $group->trading_server_id,
            affiliateWebsite: $group->affiliateWebsite?->name
        );

        $serverId = $this->config['server_id'];

        if ($this->isAccountDisabled($data['login'])) {
            return json_encode([
                'status' => 'failed',
                'message' => 'Account is disabled'
            ]);
        }

        $data = new Fluent($data);

        $response = $this->makeRequest(
            method: 'put',
            uri: "/servers/{$serverId}/accounts/{$data['login']}/resetpassword",
            data: [
                'password' => $data['password'],
                'passwordType' => (int) $data['type'],
            ]
        );

        return json_encode($response);
    }

    /**
     * Update account group .
     *
     * URL: /servers/{serverid}/accounts/{login}
     *
     * @param array $data
     * @param MtGroup $group
     * @return string
     */
    public function updateAccountGroup(array $data, MtGroup $group): string
    {
        $group->loadMissing('affiliateWebsite');

        $this->initConfigurations(
            tradingServerId: $group->trading_server_id,
            affiliateWebsite: $group->affiliateWebsite?->name
        );

        $serverId = $this->config['server_id'];

        $data = new Fluent($data);

        $response = $this->makeRequest(
            method: 'put',
            uri: "/servers/{$serverId}/accounts/{$data['login']}",
            data: [
                'group' => $data['group'],
            ]
        );

        return json_encode($response);
    }

    /**
     * Update account leverage .
     *
     * URL: /servers/{serverid}/accounts/{login}
     *
     * @param array $data
     * @param MtGroup $group
     * @return string
     */
    public function updateAccountLeverage(array $data, MtGroup $group): string
    {
        $group->loadMissing('affiliateWebsite');

        $this->initConfigurations(
            tradingServerId: $group->trading_server_id,
            affiliateWebsite: $group->affiliateWebsite?->name
        );

        $serverId = $this->config['server_id'];

        if ($this->isAccountDisabled($data['login'])) {
            return json_encode([
                'status' => 'failed',
                'message' => 'Account is disabled'
            ]);
        }

        $data = new Fluent($data);

        $response = $this->makeRequest(
            method: 'put',
            uri: "/servers/{$serverId}/accounts/{$data['login']}",
            data: [
                'leverage' => $data['leverage'],
            ]
        );

        return json_encode($response);
    }

    /**
     * Update account information .
     *
     * URL: /servers/{serverid}/accounts/{login}
     *
     * @param array $data
     * @param MtGroup $group
     * @return string
     */
    public function updateAccountInformation(array $data, MtGroup $group): string
    {
        $group->loadMissing('affiliateWebsite');

        $this->initConfigurations(
            tradingServerId: $group->trading_server_id,
            affiliateWebsite: $group->affiliateWebsite?->name
        );

        $serverId = $this->config['server_id'];
        $data = new Fluent($data);
        $login = $data['login'];

        // Check if login is provided and account is not disabled
        if (!$login || $this->isAccountDisabled($login)) {
            return json_encode([
                'status' => 'failed',
                'message' => 'Account is disabled',
            ]);
        }

        // Prepare account data fields, ensuring valid values are set
        $accountData = [
            'email' => $data['email'] ?? null,
            'country' => $data['country'] ?? null,
            'phone' => $data['phone'] ?? null,
            'name' => $data['name'] ?? null,
            'id' => (string) $data['application_id'] ?? null,
            'company' => $data['company'] ?? null,
            'address' => $data['address'] ?? null,
            'city' => $data['city'] ?? null,
            'state' => $data['state'] ?? null,
            'zipCode' => $data['zip_code'] ?? null,
            'agentNumber' => $data['agent'] ?? null,
            'leverage' => $data['leverage'] ?? null,
            'group' => $data['group'] ?? null,
            'comment' => $data['comment'] ?? null,
            'leadSource' => $data['lead_source'] ?? null,
            'enableSendReports' => $data['send_reports'] ?? false,
        ];

        $response = $this->makeRequest(
            method: 'put',
            uri: "/servers/{$serverId}/accounts/{$login}",
            data: $accountData
        );

        return json_encode($response);
    }

    /**
     * Get account details .
     *
     * URL: /servers/{serverid}/accounts/{login}
     *
     * @param string $login
     * @param MtGroup|TradingServer $group
     * @return string
     */
    public function getAccountDetails(string $login, MtGroup|TradingServer $group): string
    {
        if (is_a($group, TradingServer::class)) {
            $tradingServerId = $group->id;
            $affiliateWebsite = null;
        } else {
            $group->loadMissing('affiliateWebsite');
            $tradingServerId = $group->trading_server_id;
            $affiliateWebsite = $group->affiliateWebsite?->name;
        }

        $this->initConfigurations(
            tradingServerId: $tradingServerId,
            affiliateWebsite: $affiliateWebsite
        );

        $serverId = $this->config['server_id'];

        $response = $this->makeRequest(
            method: 'get',
            uri: "/servers/{$serverId}/accounts/{$login}"
        );

        $enabled = data_get($response, 'data.enable');

        if (!$enabled) {
            return json_encode([
                'status' => 'failed',
                'message' => 'Account is disabled'
            ]);
        }

        return json_encode($response);
    }

    /**
     * Get client information .
     *
     * @param string $login
     * @param MtGroup|TradingServer $group
     * @return string
     */
    public function getClientInformation(string $login, MtGroup|TradingServer $group): string
    {
        return $this->getAccountDetails($login, $group);
    }

    /**
     * Check if account disabled .
     *
     * URL: /servers/{serverid}/accounts/{login}
     *
     * @param string $login
     * @return bool
     */
    public function isAccountDisabled(string $login): bool
    {
        $serverId = $this->config['server_id'];

        $response = $this->makeRequest(
            method: 'get',
            uri: "/servers/{$serverId}/accounts/{$login}"
        );

        $enabled = data_get($response, 'data.enable');

        return !$enabled;
    }

    private function mapResponseData(?array $data = null): array
    {
        if (blank($data)) {
            return [];
        }

        return [
            'Login' => $data['login'] ?? null,
            'balance' => $data['balance'] ?? null,
            'leverage' => $data['leverage'] ?? null,
            'equity' => $data['equity'] ?? null,
            'freemargin' => $data['marginFree'] ?? null,
            'credit' => $data['credit'] ?? null,
            'enable' => $data['enable'] ?? null,
            'Name' => $data['name'] ?? null,
            'Group' => $data['group'] ?? null,
        ];
    }
}
