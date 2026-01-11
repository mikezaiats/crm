<?php

namespace App\Models\Scopes;

trait ApplicationStatusTagScopes
{
    public function scopeType($query, $type)
    {
        return $query->where('type', $type);
    }
}
