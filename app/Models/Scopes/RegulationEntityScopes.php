<?php

namespace App\Models\Scopes;

trait RegulationEntityScopes
{
    public function scopeName($query, $name)
    {
        return $query->where('name', 'like', '%' . $name . '%');
    }
}
