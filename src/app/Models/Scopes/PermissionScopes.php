<?php

namespace App\Models\Scopes;

trait PermissionScopes
{
    public function scopeTable($query, $table)
    {
        return $query->where('table', 'like', '%'.$table.'%');
    }

    public function scopePermission($query, $permission)
    {
        return $query->where('permission', 'like', '%'.$permission.'%');
    }
}
