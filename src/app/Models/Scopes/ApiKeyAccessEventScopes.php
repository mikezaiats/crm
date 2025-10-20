<?php

namespace App\Models\Scopes;

trait ApiKeyAccessEventScopes
{
    public function scopeIpAddress($query, $ip_address)
    {
        return $query->where('ip_address', 'like', '%'.$ip_address.'%');
    }

    public function scopeUrl($query, $url)
    {
        return $query->where('url', 'like', '%'.$url.'%');
    }

    public function scopeRequest($query, $request)
    {
        return $query->where('request', 'like', '%'.$request.'%');
    }
}
