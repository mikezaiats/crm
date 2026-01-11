<?php

namespace App\Models\Scopes;

trait AccountFormScopes
{
    public function scopeName($query, $name)
    {
        return $query->where('name', 'like', '%' . $name . '%');
    }

    public function scopeKey($query, $key)
    {
        return $query->where('key', 'like', '%' . $key . '%');
    }

    public function scopeCategory($query, $category)
    {
        return $query->where('name', 'like', '%' . $category . '%');
    }

    public function scopeWebsite($query, $websiteId)
    {
        return $query->whereJsonContains('websites', (string) $websiteId);
    }
}
