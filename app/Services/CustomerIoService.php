<?php

namespace App\Services;

use App\Models\Application;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\Facades\Http;

class CustomerIoService
{
    protected $siteId;

    protected $apiKey;

    protected $baseUrl;

    /**
     * Attribute Map for extracting data from the model.
     *
     * Each key is the field name you want to output.
     * Each value defines how to get the data from the model:
     *
     * 1. Direct attribute or relation:
     *    - Format: 'relation.attribute'
     *    - Example: 'first_name' => 'mainUser.first_name'
     *
     * 2. Custom method (no arguments):
     *    - Format: 'method:methodName'
     *    - Example: 'kyc_status' => 'method:getStatus'
     *
     * 3. Custom method (with arguments):
     *    - Format: 'method:methodName:arg1,arg2'
     *    - Example: 'deposit_amount' => 'method:totalTransactions:deposit,deposit_correction'
     */
    protected array $attributeMap = [
        'id' => 'id',
        'email' => 'mainUser.email',
        'client_first_name' => 'mainUser.first_name',
        'client_last_name' => 'mainUser.last_name',
        'client_phone_number' => 'mainUser.phone',
        'client_country' => 'mainUser.country.name',
        'client_nationality' => 'mainUser.country.nationality',
        'client_date_of_birth' => 'mainUser.birthdate',
        'client_preferred_language' => 'mainUser.language.abbreviation',
        'client_kyc_status' => 'method:getStatus',
        'client_gender' => 'mainUser.gender.name',

        'account_type' => 'method:hasRealAccount',
        'account_opening_date' => 'created_at',
        'account_wallet_balance' => 'appWallet.balance',

        'eng_last_login_date' => 'latestLogin.created_at',
        'eng_login_frequency' => 'method:getLoginFrequency',

        'deposit_frequency' => 'method:transactionNumber:deposit',
        'first_time_deposit' => 'firstDeposit.created_at',
        'deposit_status' => 'method:getTransactionStatusText:deposit',
        'deposit_amount' => 'latestDeposit.usd_amount',
        'last_deposit_date' => 'latestDeposit.created_at',

        'withdrawal_last_date' => 'latestWithdrawal.created_at',
        'withdrawal_frequency' => 'method:transactionNumber:withdrawal',
        'withdrawal_last_amount' => 'latestWithdrawal.usd_amount',
        'withdrawal_last_status' => 'method:getTransactionStatusText:withdrawal',

        'created_at' => 'created_at',
        'utm_campaign' => 'method:getUtmCampaign',
        'source' => 'method:getApplicationSource',
        'entity' => 'affiliateWebsite.regulationEntity.name',
    ];

    protected function extractAttributesFromModel(Model $model): array
    {
        $output = [];
        foreach ($this->attributeMap as $key => $path) {
            if (str_starts_with($path, 'method:')) {
                $path = substr($path, 7);
                $parts = explode(':', $path);

                $method = array_shift($parts);
                $params = count($parts) ? explode(',', implode(':', $parts)) : [];

                $value = method_exists($model, $method)
                    ? call_user_func_array([$model, $method], $params)
                    : null;
            } else {
                $parts = explode('.', $path);
                $target = $model;
                $targetModel = $model;

                foreach ($parts as $part) {
                    if (is_null($target)) {
                        break;
                    }

                    if (method_exists($target, $part)) {
                        $target = $target->$part();
                        if ($target instanceof Relation) {
                            $target = $target->first();
                            $targetModel = $target;
                        }
                    } else {
                        if ($target instanceof Relation) {
                            $target = $target->first();
                            $targetModel = $target;
                        }
                        $target = is_object($target) ? ($target->{$part} ?? null) : null;
                    }

                    if ($part == 'usd_amount' && blank($target)) {
                        $target = $targetModel->getUsdAmount() ?? null;
                    }
                }

                $value = $target;
            }

            if ($value instanceof Carbon) {
                $value = $key === 'created_at' ? $value->timestamp : $value->toDateTimeString();
            }
            $output[$key] = $value;
        }

        return $output;
    }

    public function identifyWithAttributes(int $applicationId, array $only = []): void
    {
        $application = Application::query()->find($applicationId);
        if ($application) {
            // Extract attributes from your application model
            $attributes = $this->extractAttributesFromModel($application);

            // Filter attributes if 'only' array is provided
            if (!empty($only)) {
                $attributes = array_intersect_key($attributes, array_flip($only));
            }

            // Handel each entity to be configured with the related workspace
            $this->baseUrl = config('services.customer-io.base_url');
            $this->siteId = site_config('customerio_site_id', $application->affiliateWebsite->name);
            $this->apiKey = site_config('customerio_api_key', $application->affiliateWebsite->name);

            if ($this->baseUrl && $this->siteId && $this->apiKey) {
                Http::withBasicAuth($this->siteId, $this->apiKey)
                    ->post("$this->baseUrl/entity", [
                        'type' => 'person',
                        'action' => 'identify',
                        'identifiers' => [
                            'email' => $application->mainUser->email,
                        ],
                        'attributes' => $attributes,
                    ]);
            }
        }
    }
}
