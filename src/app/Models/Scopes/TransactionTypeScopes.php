<?php

namespace App\Models\Scopes;

trait TransactionTypeScopes
{
    public function scopeName($query, $name)
    {
        return $query->where('name', $name);
    }

    public function scopeKey($query, $key)
    {
        return $query->where('key', $key);
    }

    public function scopeKeys($query, array $keys)
    {
        return $query->whereIn('key', $keys);
    }
}
