<?php

namespace App\Models\Scopes;

trait ProvinceScopes
{
    public function scopeCountry($query, $id)
    {
        return $query->where('country_id', $id);
    }

    public function scopeName($query, $name)
    {
        return $query->where('name', 'LIKE', "%$name%");
    }
}
