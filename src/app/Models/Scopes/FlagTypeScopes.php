<?php

namespace App\Models\Scopes;

use App\Models\Role;

trait FlagTypeScopes
{
    public function scopeHasAccess($query)
    {
        $user = auth()->user();

        if ($user?->isAdmin()) {
            return $query;
        }

        $roleName = $user?->role?->name;
        $salesRoles = Role::$account_manager_roles;
        $csRoles = Role::$customer_services;
        $paymentRoles = Role::$payment_analysis_roles;
        $complianceRoles = Role::$compliance;

        $allowedRoles = match (true) {
            // if auth user is one of the following roles, allow access flags for the following roles
            in_array($roleName, array_merge($csRoles, $complianceRoles, $salesRoles)) => array_merge($csRoles, $complianceRoles, $salesRoles),
            in_array($roleName, array_merge($paymentRoles, $complianceRoles)) => array_merge($paymentRoles, $complianceRoles),
            in_array($roleName, $complianceRoles) => $complianceRoles,
            default => $salesRoles,
        };

        return $query->whereHas('commenter.role', function ($q) use ($allowedRoles) {
            $q->whereIn('name', $allowedRoles);
        });
    }

    public function scopeTitle($query, $title)
    {
        return $query->where('title', 'like', '%' . $title . '%');
    }

    public function scopeComment($query, $comment)
    {
        return $query->where('comment', 'like', '%' . $comment . '%');
    }

    public function scopeContent($query, $content)
    {
        return $query->where('title', 'like', '%' . $content . '%')
            ->orWhere('comment', 'like', '%' . $content . '%');
    }

    public function scopeColor($query, $color)
    {
        return $query->where('color', (int) $color);
    }
}
