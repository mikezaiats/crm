<?php

namespace App\Models\Scopes;

trait TimezoneScopes
{
    public function scopeName($query, $name)
    {
        return $query->where('name', 'like', '%' . $name . '%');
    }
}
