<?php

namespace App\Models\Scopes;

trait DepartmentScopes
{
    public function scopeName($query, $name)
    {
        return $query->where('name', 'like', '%'.$name.'%');
    }
}
