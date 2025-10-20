<?php

namespace App\Models\Scopes;

trait MaterialCategoryScopes
{
    public function scopeName($query, $name)
    {
        return $query->where('name', 'like', '%' . $name . '%');
    }
}
