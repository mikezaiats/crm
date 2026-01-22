<?php

namespace App\Models\Scopes;

trait TradingPlatformConfigScopes
{
    public function scopePlatform($query, $platform)
    {
        return $query->where('trading_platform_id', '=', $platform);
    }

    public function scopeWebsite($query, $website)
    {
        return $query->where('affiliate_website_id', '=', $website);
    }

    public function scopeKey($query, $key)
    {
        return $query->where('key', 'like', '%'.$key.'%');
    }

    public function scopePlatformValue($query, $value)
    {
        return $query->where('value', 'like', '%'.$value.'%');
    }
}
