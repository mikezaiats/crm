<?php

namespace App\Models\Scopes;

trait OfferAccountTypeScopes
{
    public function scopeName($query, $name)
    {
        return $query->where('account_name', $name);
    }

    public function scopeType($query, $type)
    {
        return $query->where('account_type', 'like', '%' . $type . '%');
    }

    public function scopeMinDeposit($query, $deposit)
    {
        return $query->where('min_deposit', $deposit);
    }

    public function scopeWebsiteId($query, $id)
    {
        return $query->where('affiliate_website_id', $id);
    }

    public function scopeCountryId($query, $id)
    {
        return $query->whereJsonContains('authorized_regions', (string) $id);
    }

    public function scopeOfferable($query)
    {
        return $query->where('offerable', 1);
    }

    public function scopeInternalAccountName($query, $account_name)
    {
        return $query->where('internal_account_name', 'like', '%' . $account_name . '%');
    }

    public function scopeInternalAccountId($query, $id)
    {
        return $query->where('id', $id);
    }
}
