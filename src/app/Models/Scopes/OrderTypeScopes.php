<?php

namespace App\Models\Scopes;

trait OrderTypeScopes
{
    public function scopeName($query, $name)
    {
        return $query->where('name', 'like', '%'.$name.'%');
    }

    public function scopeKey($query, $name)
    {
        return $query->where('key', 'like', '%'.$name.'%');
    }
}
