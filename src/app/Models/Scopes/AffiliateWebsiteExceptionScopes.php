<?php

namespace App\Models\Scopes;

trait AffiliateWebsiteExceptionScopes
{
    public function scopeAffiliateWebsiteId($query, $id)
    {
        return $query->where('affiliate_website_id', $id);
    }
}
