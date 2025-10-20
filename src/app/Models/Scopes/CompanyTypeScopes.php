<?php

namespace App\Models\Scopes;

trait CompanyTypeScopes
{
    public function scopeGetPublicPrivate($query)
    {
        return $query->whereIn('key', ['private_company_limited_by_shares', 'public_limited_company'])->pluck('id')->toArray();
    }

    public function scopeKey($query, $key)
    {
        return $query->where('key', $key);
    }

    public function scopeType($query, $type)
    {
        return $query->where('type', 'like', '%' . $type . '%');
    }
}
