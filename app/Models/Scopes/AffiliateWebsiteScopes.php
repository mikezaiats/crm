<?php

namespace App\Models\Scopes;

trait AffiliateWebsiteScopes
{
    public function scopeName($query, $name)
    {
        return $query->where('name', 'like', '%' . $name . '%');
    }
}
