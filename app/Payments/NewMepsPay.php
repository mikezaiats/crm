<?php

namespace App\Payments;

use App\Models\ErrorLog;
use App\Models\User;
use Exception;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Fluent;

class NewMepsPay
{
    public static $approvedStatues = ['A'];

    public static $rejectedStatues = ['H', 'P', 'V', 'E', 'D', 'X'];

    public static $allowedCurrencies = ['JOD', 'USD'];

    protected $server_key;

    protected $base_url;

    protected $api_version;

    public function __construct(protected array $paymentConfig)
    {
        $this->server_key = $paymentConfig['API_PASSWORD'];
        $this->base_url = $paymentConfig['BASE_URL'];
        $this->api_version = $paymentConfig['API_VERSION'] ?? 'v1';
    }

    public static function generateSignature(array $data, string $serverKey)
    {
        ksort($data);
        $query = http_build_query($data);

        return hash_hmac('sha256', $query, $serverKey);
    }

    public function deposit(User $user, array $data)
    {
        $requestBody = [];

        try {
            if ($this->api_version == 'v2') {
                $customerDetails = [
                    'name' => $user->full_name,
                    'email' => $user->email,
                    'phone' => $user->phone,
                    'street1' => $user->address,
                    'city' => $user->city,
                    'state' => $user->city,
                    'country' => $user->country?->country_code,
                    'zip' => $user->zip_code,
                ];
                $requestBody = [
                    'profile_id' => '100303',
                    'tran_type' => 'sale',
                    'tran_class' => 'ecom',
                    'cart_id' => $data['transaction_id'],
                    'cart_currency' => $data['currency'],
                    'cart_amount' => $data['amount'],
                    'cart_description' => 'INGOT Brokers Online Funding',
                    'paypage_lang' => locale() ?? 'en',
                    'customer_details' => $customerDetails,
                    'shipping_details' => $customerDetails,
                    'wallet_account_funding' => [
                        'purpose' => 'other',
                        'sender_type' => 'person',
                        'business_application' => 'account_to_account',
                        'sender' => [
                            'account' => [
                                'account_number' => "{$user->application_id}",
                                'account_type' => 'other',
                            ],
                            'reference_number' => "INGOT-{$user->application_id}",
                            'source_of_funds' => 'credit_card',
                            'address' => $user->address,
                            'state' => $customerDetails['state'],
                            'zip' => $customerDetails['zip'],
                            'city' => $customerDetails['city'],
                            'country' => $customerDetails['country'],
                            'first_name' => $user->first_name,
                            'middle_name' => $user->userExtra?->second_name_en ?? null,
                            'last_name' => $user->last_name,
                            'phone' => $customerDetails['phone'],
                            'personal_id_type' => 'TaxID',
                            'tax_type' => 'B',
                            'identification_number' => null,
                            'dob' => [
                                'year' => (int) date_create($user->birthdate)?->format('Y'),
                                'month' => (int) date_create($user->birthdate)?->format('m'),
                                'day' => (int) date_create($user->birthdate)?->format('d'),
                            ]
                        ],
                        'recipient' => [
                            'account' => [
                                'identifier' => 'INGOT-BROKERS',
                                'type' => 'other',
                                'funding_method' => 'debit'
                            ],
                            'first_name' => 'INGOT',
                            'middle_name' => 'FINANCIAL',
                            'last_name' => 'BROKERS',
                            'email' => 'info@ingotbrokers.com',
                            'phone' => '0096265885260',
                            'address' => 'Amman, Jordan',
                            'address2' => null,
                            'country' => 'JO',
                            'state' => 'Amman',
                            'city' => 'Amman',
                            'street' => 'Building 5, Saeed Abu Jaber Street, Um Uthainah',
                            'building_num' => '5',
                            'dob' => [
                                'year' => 1980,
                                'month' => 1,
                                'day' => 2
                            ],
                        ]
                    ],
                    'callback' => route('mepspay-transaction'),
                    'return' => route('meps-status-check', ['mobileToken' => request('mobileToken')]),
                ];
            } else {
                $requestBody = [
                    'profile_id' => '100303',
                    'tran_type' => 'sale',
                    'tran_class' => 'ecom',
                    'cart_description' => 'INGOT Brokers Online Funding',
                    'cart_id' => $data['transaction_id'],
                    'cart_currency' => $data['currency'],
                    'cart_amount' => $data['amount'],
                    'callback' => route('mepspay-transaction'),
                    'return' => route('meps-status-check', ['mobileToken' => request('mobileToken')]),
                ];
            }

            $response = Http::asJson()
                ->throw()
                ->withHeaders([
                    'Authorization' => $this->server_key,
                ])
                ->when(is_local_env(), function ($v) {
                    return $v->withoutVerifying();
                })
                ->post($this->base_url, $requestBody);

            return new Fluent($response->json());
        } catch (Exception $e) {
            ErrorLog::query()->create([
                'user_id' => $user?->id,
                'application_id' => $user?->application_id,
                'table_name' => 'MepsPay',
                'error' => $e->getMessage(),
                'ip_address' => ip_address(),
                'request' => json_encode($requestBody),
            ]);
        }

        return false;
    }
}
