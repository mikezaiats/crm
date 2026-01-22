<?php

namespace App\Models\Scopes;

trait BusinessSectorScopes
{
    public function scopeName($query, $name)
    {
        return $query->where('name', 'like', '%'.$name.'%');
    }

    public function scopeRiskRate($query, $rate)
    {
        return $query->where('risk_rate', 'like', '%'.$rate.'%');
    }
}
