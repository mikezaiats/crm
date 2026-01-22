<?php

namespace App\Models\Scopes;

trait ProductCategoryScopes
{
    public function scopeName($query, $name)
    {
        return $query->where('name', 'like', '%' . $name . '%');
    }
}
