<?php

namespace App\Models\Scopes;

trait JobPositionScopes
{
    public function scopeName($query, $name)
    {
        return $query->where('name', 'like', '%'.$name.'%');
    }
}
