<?php

namespace App\Models\Scopes;

trait AccountTypeScopes
{
    public function scopeWebsiteId($query, $id)
    {
        return $query->where('affiliate_website_id', $id);
    }

    public function scopeName($query, $name)
    {
        return $query->where('name', 'LIKE', '%' . $name . '%');
    }
}
