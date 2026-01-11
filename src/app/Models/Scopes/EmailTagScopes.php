<?php

namespace App\Models\Scopes;

trait EmailTagScopes
{
    public function scopeId($query, $id)
    {
        return $query->where('id', $id);
    }

    public function scopeType($query, $type)
    {
        return $query->where('type', 'like', '%' . $type . '%');
    }

    public function scopeContent($query, $content)
    {
        return $query->where('text', 'like', '%' . $content . '%');
    }

    public function scopeKey($query, $key)
    {
        return $query->where('key', 'like', '%' . $key . '%');
    }

    public function scopeAffiliateWebsite($query, $affiliateWebsite)
    {
        return $query->whereJsonContains('websites_ids', $affiliateWebsite);
    }
}
