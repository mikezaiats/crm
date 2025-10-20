<?php

namespace App\Payments;

use App\Models\ErrorLog;
use Exception;
use Illuminate\Support\Facades\Http;

class NetworkPay
{
    public static $allowedCurrencies = ['JOD', 'USD'];

    protected $base_url;

    protected $merchant_id;

    protected $api_password;

    protected $api_username;

    public function __construct(protected array $paymentConfig)
    {
        $this->base_url = $paymentConfig['BASE_URL'];
        $this->merchant_id = $paymentConfig['MERCHANT_ID'];
        $this->api_password = $paymentConfig['API_PASSWORD'];
        $this->api_username = $paymentConfig['API_USERNAME'];
    }

    public function deposit(array $data)
    {
        try {
            $fund_token = $data['fund_token'];
            $order_id = $data['order_id'];
            $application = $data['application'];

            $url = "{$this->base_url}/api/rest/version/80/merchant/{$this->merchant_id}/session";

            $response = Http::withBasicAuth(
                $this->api_username,
                $this->api_password
            )->when(is_local_env(), function ($http) {
                return $http->withOptions([
                    'verify' => false,
                ]);
            })->post($url, [
                'apiOperation' => 'INITIATE_CHECKOUT',
                'interaction' => [
                    'operation' => 'PURCHASE',
                    'returnUrl' => route('network-pay-status-check', ['fund_token' => $fund_token]),
                    'merchant' => [
                        'name' => __('content.ingot_brokers'),
                        'url' => "https://{$application->affiliateWebsite?->site_name}",
                        'logo' => !is_local_env() ? asset('storage/uploads/' . trans_config('site_dark_logo')) : null,
                    ],
                    'style' => [
                        'accentColor' => '#dc3545',
                    ],
                    'cancelUrl' => route('view-failed-deposit'),
                ],
                'billing' => [
                    'address' => [
                        'city' => $application->mainUser?->city,
                        'country' => $application->mainUser?->country?->iso_country_code,
                        'stateProvince' => $application->mainUser?->userExtra?->province?->iso,
                        'street' => $application->mainUser?->address,
                    ],
                ],
                'order' => [
                    'id' => $order_id,
                    'amount' => $data['amount'],
                    'currency' => $data['currency'],
                    'reference' => $fund_token,
                    'description' => 'Deposit to Ingot Brokers',
                ],
            ])->throw();

            $responseArray = $response->json();

            $status = data_get($responseArray, 'result') === 'SUCCESS' ? 'success' : 'failed';

            session(['network_success_indicator' => data_get($responseArray, 'successIndicator')]);

            return [
                'status' => $status,
                'merchant_id' => $this->merchant_id,
                'order_id' => $order_id,
                'order_amount' => $data['amount'],
                'currency' => $data['currency'],
                'session_id' => data_get($responseArray, 'session.id'),
                'session_version' => data_get($responseArray, 'session.version'),
                'success_indicator' => data_get($responseArray, 'successIndicator'),
                'base_url' => $this->base_url,
            ];
        } catch (Exception $e) {
            unset($data['application']);
            ErrorLog::query()->create([
                'user_id' => auth()->user()?->id,
                'application_id' => auth()->user()?->application_id,
                'table_name' => 'payment_gateways',
                'error' => $e->getMessage(),
                'ip_address' => ip_address(),
                'request' => json_encode($data),
            ]);

            return [
                'status' => 'failed',
                'message' => $e->getMessage(),
            ];
        }
    }
}
// http://portal.ingotbrokers.com.local/en/deposit-fund/captured/c6d1da5918c014ed5e5868a1e4884c31?resultIndicator=4a1fdf5765cc4163&sessionVersion=5d94c1cb09&checkoutVersion=1.0.0
