<?php

namespace App\Models\Scopes;

trait UniversityScopes
{
    public function scopeName($query, $name)
    {
        return $query->where('name', 'like', '%' . $name . '%');
    }
}
