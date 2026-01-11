<?php

namespace App\Helpers;

use App\Models\AffiliateWebsite;
use App\Models\AffiliateWebsiteException;
use App\Models\Country;

class SiteLicenseHelper
{
    /**
     * @return array $result
     */
    public static function checkCountry($countryId = null, $affiliateName = null, $token = null)
    {
        $result = $affiliateWebsiteException = [];

        if (empty($affiliateName)) {
            $affiliateName = request()->getHost();
        }

        $affiliateWebsite = AffiliateWebsite::query()->where(function ($s) use ($affiliateName) {
            $s->where('name', $affiliateName)->orWhereJsonContains('aliases', $affiliateName);
        })->first();

        $clientType = 'organic';
        if (auth()->check()) {
            $parentApplication = auth()->user()?->application?->appRelation?->parentApplication;
            if ($parentApplication) {
                $clientType = 'referral';
            }
        } elseif (!empty($token)) {
            $referralData = IngotHelper::detectReferralSource($token);
            if ($referralData && array_key_exists('referral_type', $referralData) && in_array($referralData['referral_type'], ['agent', 'referral'])) {
                $clientType = 'referral';
            }
        }

        if ($affiliateWebsite && $countryId) {
            $countryId = (string) filter_var($countryId, FILTER_SANITIZE_NUMBER_INT);
            $affiliateWebsiteException = $affiliateWebsite
                ->affiliateWebsiteExceptions()
                ->whereJsonContains('country_ids', (string) $countryId)
                ->where(function ($query) use ($clientType) {
                    $query->where('source', 'all')->orWhere('source', $clientType);
                })
                ->latest()
                ->first();

            $country_code = Country::query()->where('id', $countryId)->pluck('country_code')->first();
            $result['country_code'] = $country_code;

            if ($affiliateWebsiteException) {
                $redirectUrl = $affiliateWebsiteException?->redirectAffiliateWebsite?->name ?? null;
                if ($redirectUrl) {
                    // has redirect url, block the country and provide redirect url
                    $result['status'] = false;
                    $result['redirect_url'] = source_host($redirectUrl);
                    $result['redirect_iso'] = $affiliateWebsiteException?->redirectAffiliateWebsite?->iso;
                    $result['action'] = 'redirect';
                } else {
                    // doesn't have redirect url, block the country and waiting list
                    $result['status'] = false;
                    $result['action'] = 'waiting_list';
                }
            } else {
                // if not found any exception, allow the country
                $result['status'] = true;
            }
        }

        return $result;
    }

    public static function getAffiliateWebsite($countryId)
    {
        $result = [];

        $countryId = (string) $countryId;
        $affiliateWebsiteException = AffiliateWebsiteException::whereJsonContains('country_ids', (string) $countryId)->first();
        if ($affiliateWebsiteException) {
            $result['affiliate_website_id'] = $affiliateWebsiteException->redirect_affiliate_website_id;
            $result['affiliate_website_name'] = $affiliateWebsiteException->redirectAffiliateWebsite->name;
        }

        return $result;
    }

    public static function restrictedCountriesBasedOnAffiliateWebsite()
    {
        $affiliateName = request()->getHost();

        $affiliateWebsite = AffiliateWebsite::query()->where(function ($s) use ($affiliateName) {
            $s->where('name', $affiliateName)->orWhereJsonContains('aliases', $affiliateName);
        })->first();

        if ($affiliateWebsite) {
            $affiliateWebsiteException = $affiliateWebsite
                ->affiliateWebsiteExceptions()
                ->whereNull('redirect_affiliate_website_id')
                ->first();

            if ($affiliateWebsiteException) {
                return $affiliateWebsiteException->country_ids;
            }
        }
    }
}
