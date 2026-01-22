<?php

namespace App\Models\Scopes;

trait ProfessionalismScopes
{
    public function scopeName($query, $name)
    {
        return $query->where('name', 'like', '%'.$name.'%');
    }

    public function scopeKey($query, $key)
    {
        return $query->where('key', 'like', '%'.$key.'%');
    }
}
