<?php

namespace App\Models\Scopes;

trait MtGroupAllocationScopes
{
    public function scopeName($query, $name)
    {
        return $query->where('name', 'like', '%'.$name.'%');
    }
}
