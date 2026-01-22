<?php

namespace App\Models\Scopes;

trait InstitutionalServiceScopes
{
    public function scopeType($query, $type)
    {
        return $query->where('type', 'like', '%'.$type.'%');
    }
}
