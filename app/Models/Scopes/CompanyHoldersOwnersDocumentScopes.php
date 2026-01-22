<?php

namespace App\Models\Scopes;

trait CompanyHoldersOwnersDocumentScopes
{
    public function scopeType($query, $type)
    {
        return $query->where('type', 'like', '%'.$type.'%');
    }
}
