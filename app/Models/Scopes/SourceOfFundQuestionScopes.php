<?php

namespace App\Models\Scopes;

trait SourceOfFundQuestionScopes
{
    public function scopeName($query, $name)
    {
        return $query->where('name', 'like', '%' . $name . '%');
    }

    public function scopeAffiliateWebsite($query, $affiliateWebsiteId)
    {
        return $query->where('affiliate_website_id', $affiliateWebsiteId);
    }
}
