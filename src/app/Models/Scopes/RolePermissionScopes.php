<?php

namespace App\Models\Scopes;

trait RolePermissionScopes
{
    public function scopeRoleId($query, $roleId)
    {
        return $query->where('role_id', $roleId);
    }
}
