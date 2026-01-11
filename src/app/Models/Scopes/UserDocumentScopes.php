<?php

namespace App\Models\Scopes;

trait UserDocumentScopes
{
    public function scopeType($query, $type)
    {
        return $query->where('type', 'like', '%' . $type . '%');
    }
}
