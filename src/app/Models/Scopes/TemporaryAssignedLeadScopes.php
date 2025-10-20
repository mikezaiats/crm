<?php

namespace App\Models\Scopes;

trait TemporaryAssignedLeadScopes
{
    public function scopeActiveVacation($query)
    {
        $date = date('Y-m-d');

        return $query->whereNull('canceled_at')->where(function ($q) use ($date) {
            $q->where('to_date', '<=', $date)->where('from_date', '>=', $date);
        })->orWhere('from_date', '<=', now())->where('to_date', '>=', now());
    }
}
