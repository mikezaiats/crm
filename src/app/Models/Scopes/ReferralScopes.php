<?php

namespace App\Models\Scopes;

trait ReferralScopes
{
    public function scopeName($query, $name)
    {
        return $query->where('name', 'like', '%'.$name.'%');
    }
}
