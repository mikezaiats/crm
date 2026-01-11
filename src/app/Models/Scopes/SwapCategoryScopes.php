<?php

namespace App\Models\Scopes;

trait SwapCategoryScopes
{
    public function scopeName($query, $name)
    {
        return $query->where('name', 'like', '%'.$name.'%');
    }
}
