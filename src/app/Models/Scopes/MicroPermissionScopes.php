<?php

namespace App\Models\Scopes;

trait MicroPermissionScopes
{
    public function scopeFullPermissionsForUser($query, $roleId, $userId)
    {
        $query->whereExists(
            fn ($q) => $q->select(DB::raw(1))
                ->from('role_permission')
                ->whereRaw("role_permission.permission_id = micro_permissions.id AND role_permission.role_id = $roleId")
        )->orWhereExists(
            fn ($q) => $q->select(DB::raw(1))
                ->from('user_permission')
                ->whereRaw("user_permission.permission_id = micro_permissions.id AND user_permission.user_id = $userId")
        )->whereNotExists(
            fn ($q) => $q->select(DB::raw(1))
                ->from('user_denied_permission')
                ->whereRaw("user_denied_permission.permission_id = micro_permissions.id AND user_denied_permission.user_id = $userId")
        );

        return $query;
    }
}
