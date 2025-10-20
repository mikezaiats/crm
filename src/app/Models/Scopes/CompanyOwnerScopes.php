<?php

namespace App\Models\Scopes;

trait CompanyOwnerScopes
{
    public function scopeShareholderName($query, $name)
    {
        return $query->where('shareholder_full_name', 'like', '%'.$name.'%');
    }
}
