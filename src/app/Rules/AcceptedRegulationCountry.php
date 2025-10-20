<?php

namespace App\Rules;

use App\Models\AppType;
use App\Models\Country;
use App\Helpers\SiteLicenseHelper;
use App\Models\CountryEntityRiskLevel;
use Illuminate\Contracts\Validation\Rule;

class AcceptedRegulationCountry implements Rule
{
    private $redirectUrl;

    private $blacklistedCountry = false;

    private $affiliateWebsite;

    private $appType;

    private $countryId;

    private $token;

    private $action;

    private $exceptedRules = [];

    /**
     * Create a new rule instance.
     *
     * @param  mixed  $application
     * @param  string|null  $appType
     */
    public function __construct($application = null, $appType = null, $token = null)
    {
        $this->affiliateWebsite = $application->affiliateWebsite ?? site_current();

        $this->appType = ($appType ?? $application?->appType?->name) ?? AppType::DEFAULT_APP_TYPE;

        $this->token = $token;

        $this->exceptedRules = [
            'admin',
            'mg-customer-service',
            'sr-customer-service',
            'jr-customer-service',
            'bo-operations',
        ];
    }

    /**
     * Determine if the validation rule passes.
     *
     * @param  string  $attribute
     * @param  mixed  $countryId
     * @return bool
     */
    public function passes($attribute, $countryId): bool
    {
        if (auth()->check() && in_array(auth()->user()?->role?->name, $this->exceptedRules)) {
            return true;
        }

        $country = Country::query()
            ->when(is_numeric($countryId), function ($query) use ($countryId) {
                return $query->where('id', $countryId);
            }, function ($query) use ($countryId) {
                return $query->where('country_code', $countryId);
            })
            ->first();

        $this->countryId = $country ? $country->id : $countryId;

        // allow any citizenship to register on AU entity
        if ($this->affiliateWebsite->iso == 'au' && in_array($attribute, ['citizenship', 'citizenship_id'])) {
            return true;
        }

        // allow global entity to register with AU citizenship
        if ($this->affiliateWebsite->iso == 'global' &&
            in_array($attribute, ['citizenship', 'citizenship_id']) &&
            $country?->country_code == 'AU'
        ) {
            return true;
        }

        if (!$this->isCountryAccepted()) {
            return false;
        }

        if ($this->isCountryBlacklisted()) {
            return false;
        }

        return true;
    }

    /**
     * Check if country is accepted based on the license.
     *
     * @param  array  $countryRegisterCheck
     * @return bool
     */
    protected function isCountryAccepted(): bool
    {
        $countryRegisterCheck = SiteLicenseHelper::checkCountry($this->countryId, $this->affiliateWebsite->name, $this->token);

        if ($countryRegisterCheck && $countryRegisterCheck['status'] === false) {
            if (array_key_exists('action', $countryRegisterCheck)) {
                $this->action = $countryRegisterCheck['action'];
            }

            if (array_key_exists('redirect_url', $countryRegisterCheck)) {
                $this->redirectUrl = $countryRegisterCheck['redirect_url'];
            }

            return false;
        }

        return true;
    }

    /**
     * Check if the country is blacklisted.
     *
     * @param  mixed  $countryId
     * @return bool
     */
    protected function isCountryBlacklisted(): bool
    {
        $riskLevel = CountryEntityRiskLevel::query()->where('country_id', $this->countryId)
            ->where('affiliate_website_id', $this->affiliateWebsite->id)
            ->value('risk_level');

        $this->blacklistedCountry = $riskLevel === '5';

        // Assuming '5' is the risk level for blacklisted countries.
        return $this->blacklistedCountry;
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message(): string
    {
        if ($this->action === 'redirect' && !empty($this->redirectUrl)) {
            $appType = $this->appType ;
            $affiliateWebsiteId = $this->affiliateWebsite->id;

            $availableAppTypes = AppType::query()->registrable()
                ->whereJsonContains('websites', (string) $affiliateWebsiteId)
                ->pluck('name')
                ->toArray();

            if (!in_array($appType, $availableAppTypes)) {
                $appType = AppType::DEFAULT_APP_TYPE;
            }

            $routeUrl = $this->redirectUrl . route('open-account', [
                'app_type' => $appType,
            ], false);

            $token = $this->token;

            $routeUrl .= $token ? "/{$token}" : '';

            return trans('content.entity_redirect_entity_validation_note', ['URL' => $routeUrl]);
        }

        if ($this->action === 'waiting_list') {
            return trans('validation.invalid_region');
        }

        if ($this->blacklistedCountry) {
            return trans('content.black_listed_risk_message');
        }

        return trans('validation.invalid_country_register');
    }
}
