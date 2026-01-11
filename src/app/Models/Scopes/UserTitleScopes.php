<?php

namespace App\Models\Scopes;

trait UserTitleScopes
{
    public function scopeName($query, $name)
    {
        return $query->where('name', 'like', '%'.$name.'%');
    }
}
