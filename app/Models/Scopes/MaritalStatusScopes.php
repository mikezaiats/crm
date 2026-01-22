<?php

namespace App\Models\Scopes;

trait MaritalStatusScopes
{
    public function scopeStatus($query, $status)
    {
        return $query->where('status', 'like', '%'.$status.'%');
    }
}
