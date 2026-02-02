<?php

namespace App\Models\Scopes;

trait PortfolioScopes
{
    public function scopeName($query, $name)
    {
        return $query->where('name', 'like', '%' . $name . '%');
    }
}
