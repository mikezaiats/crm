<?php

namespace App\Models\Scopes;

trait AccountFormCategoryScopes
{
    public function scopeName($query, $name)
    {
        return $query->where('name', 'like', '%'.$name.'%');
    }
}
