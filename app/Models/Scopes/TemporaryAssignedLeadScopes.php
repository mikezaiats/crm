<?php

namespace App\Models\Scopes;

trait TemporaryAssignedLeadScopes
{
    public function scopeActiveVacation($query)
    {
        return $query->whereNull('canceled_at')->where(function ($q) {
            $today = now()->toDateString();

            $q->where(function ($inner) use ($today) {
                $inner->where('to_date', '<=', $today)->where('from_date', '>=', $today);
            })->orWhere(function ($inner) {
                $inner->where('from_date', '<=', now())->where('to_date', '>=', now());
            });
        });
    }
}
