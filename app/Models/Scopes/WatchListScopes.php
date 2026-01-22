<?php

namespace App\Models\Scopes;

trait WatchListScopes
{
    public function scopeName($query, $name)
    {
        return $query->where('name', 'like', '%'.$name.'%');
    }
}
