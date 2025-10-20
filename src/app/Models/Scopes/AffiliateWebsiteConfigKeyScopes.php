<?php

namespace App\Models\Scopes;

trait AffiliateWebsiteConfigKeyScopes
{
    public function scopeIsPublic($query)
    {
        return $query->where('is_public', true);
    }
}
