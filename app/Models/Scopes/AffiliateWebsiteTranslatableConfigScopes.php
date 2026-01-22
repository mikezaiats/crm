<?php

namespace App\Models\Scopes;

trait AffiliateWebsiteTranslatableConfigScopes
{
    public function scopeAffiliateWebsiteId($query, $id)
    {
        return $query->where('affiliate_website_id', $id);
    }

    public function scopeConfigType($query, $type)
    {
        return $query->where('type', $type);
    }

    public function scopeConfigKey($query, $key)
    {
        return $query->where('key', 'like', '%'.$key.'%');
    }

    public function scopeConfigValue($query, $value)
    {
        return $query->where('value', 'like', '%'.$value.'%');
    }
}
