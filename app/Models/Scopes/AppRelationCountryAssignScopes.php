<?php

namespace App\Models\Scopes;

trait AppRelationCountryAssignScopes
{
    public function scopeRole($query, $role)
    {
        return $query->where('assign_role', $role);
    }

    public function scopeEntityId($query, $entityId)
    {
        return $query->whereJsonContains('entities', (string) $entityId);
    }

    public function scopeCountryId($query, $countryId)
    {
        return $query->whereJsonContains('country_ids', (string) $countryId);
    }

    public function scopeCitizenId($query, $citizenId)
    {
        return $query->whereJsonContains('citizenship_ids', (string) $citizenId);
    }

    public function scopeLeadSourceId($query, $referralId)
    {
        return $query->whereJsonContains('referral_ids', (string) $referralId);
    }

    public function scopeReferralExists($query, $referral)
    {
        if ($referral === 'yes') {
            return $query->whereNotNull('parent_app_id');
        } elseif ($referral === 'no') {
            return $query->whereNull('parent_app_id');
        }

        return $query;
    }
}
