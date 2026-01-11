<?php

namespace App\Models\Scopes;

trait RoleScopes
{
    public function scopeHasAuthorizedRegions($query)
    {
        return $query->whereJsonContains('settings', 'has_authorized_regions');
    }

    public function scopeName($query, $name)
    {
        return $query->where('name', 'like', '%' . $name . '%');
    }

    public function scopeDisplayName($query, $display_name)
    {
        return $query->where('display_name', 'like', '%' . $display_name . '%');
    }

    public function scopeNotificationEmail($query, $email)
    {
        return $query->where('department_email', 'like', '%' . $email . '%');
    }

    public function scopePermission($query, $permission)
    {
        return $query->whereJsonContains('permissions', (string) $permission);
    }

    public function scopeDataEncryption($query, $data_encryption)
    {
        if ($data_encryption) {
            return $query->whereJsonContains('settings', 'encrypt_confidential_data');
        }

        return $query->where(function ($q) {
            $q->whereJsonDoesntContain('settings', 'encrypt_confidential_data')->orWhereNull('settings');
        });
    }
}
