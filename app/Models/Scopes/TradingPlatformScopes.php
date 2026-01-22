<?php

namespace App\Models\Scopes;

trait TradingPlatformScopes
{
    public function scopeName($query, $name)
    {
        return $query->where('name', 'like', '%' . $name . '%');
    }

    public function scopeid($query, $id)
    {
        return $query->where('id', $id);
    }
}
