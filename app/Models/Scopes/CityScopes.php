<?php

namespace App\Models\Scopes;

trait CityScopes
{
    public function scopeName($query, $name): mixed
    {
        return $query->where('name', 'LIKE', "%$name%");
    }
}
