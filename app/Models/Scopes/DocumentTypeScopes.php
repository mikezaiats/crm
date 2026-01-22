<?php

namespace App\Models\Scopes;

trait DocumentTypeScopes
{
    public function scopeKey($query, $key)
    {
        return $query->where('key', $key);
    }

    public function scopeName($query, $name)
    {
        return $query->where('name', 'Like', '%'.$name.'%');
    }
}
