<?php

namespace App\Models\Scopes;

trait OpportunityOptionScopes
{
    public function scopeName($query, $name)
    {
        return $query->where('display_name', 'like', '%'.$name.'%');
    }
}
