<?php

namespace App\Rules;

use App\Models\Country;
use App\Helpers\SiteLicenseHelper;
use App\Models\AffiliateWebsite;
use App\Models\CountryEntityRiskLevel;
use Illuminate\Contracts\Validation\Rule;

class AcceptedRegulationCountryExternal implements Rule
{
    private $blacklistedCountry = false;

    private $affiliateWebsite;

    private $token;

    /**
     * Create a new rule instance.
     *
     * @param  string|null  $appType
     */
    public function __construct($entityCode = null, $token = null)
    {
        $this->affiliateWebsite = $entityCode
            ? AffiliateWebsite::query()->where('iso', $entityCode)->first()
            : site_current();

        $this->token = $token;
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
        $country = Country::query()
            ->when(is_numeric($countryId), function ($query) use ($countryId) {
                return $query->where('id', $countryId);
            }, function ($query) use ($countryId) {
                return $query->where('country_code', $countryId);
            })
            ->first();

        $countryId = $country ? $country->id : $countryId;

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

        $licenseCheck = SiteLicenseHelper::checkCountry($countryId, $this->affiliateWebsite->name, $this->token);

        if ($licenseCheck['status'] === false && isset($licenseCheck['redirect_url'])) {
            return false;
        }

        if ($this->isCountryBlacklisted($countryId)) {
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
    protected function isCountryBlacklisted($countryId): bool
    {
        $riskLevel = CountryEntityRiskLevel::query()->where('country_id', $countryId)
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
        if ($this->blacklistedCountry) {
            return trans('content.black_listed_risk_message');
        }

        return trans('validation.invalid_country_register');
    }
}
