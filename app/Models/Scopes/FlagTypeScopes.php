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

        $isAccountManager = in_array($roleName, $salesRoles);

        // if the auth user is an account manager, only show flags created by sales roles
        if ($isAccountManager) {
            return $query->whereHas('commenter.role', function ($q) use ($salesRoles) {
                $q->whereIn('name', $salesRoles);
            });
        }

        $allowedRoles = match (true) {
            // if auth user is one of the following roles, allow access flags for the following roles
            // CS, or sales can see CS + compliance + sales
            in_array($roleName, array_merge($csRoles, $salesRoles)) => array_merge($csRoles, $complianceRoles, $salesRoles),
            // payment or sales can see payment + compliance
            in_array($roleName, array_merge($paymentRoles, $salesRoles)) => array_merge($paymentRoles, $complianceRoles),
            // compliance can see all
            in_array($roleName, $complianceRoles) => array_merge($complianceRoles, $csRoles, $paymentRoles, $salesRoles),
            default => $salesRoles,
        };

        return $query->where(function ($q) use ($allowedRoles) {
            $q->whereHas('commenter.role', function ($q) use ($allowedRoles) {
                $q->whereIn('name', $allowedRoles);
            })
            ->orWhereNull('admin_user_id');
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
        return $query->where(function ($q) use ($content) {
            $q->where('title', 'like', '%' . $content . '%')
                ->orWhere('comment', 'like', '%' . $content . '%');
        });
    }

    public function scopeColor($query, $color)
    {
        return $query->where('color', (int) $color);
    }
}
