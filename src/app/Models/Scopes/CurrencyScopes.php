<?php

namespace App\Models\Scopes;

trait CurrencyScopes
{
    public function scopeId($query, $id)
    {
        return $query->where('id', $id);
    }

    public function scopeName($query, $name)
    {
        return $query->where('currency', 'like', '%'.$name.'%');
    }

    public function scopeCode($query, $code)
    {
        return $query->where('code', 'like', '%'.$code.'%');
    }

    public function scopeCodeIn($query, $code)
    {
        return $query->whereIn('code', $code);
    }

    public function scopeType($query, $type)
    {
        return $query->where('type', 'like', '%'.$type.'%');
    }
}
