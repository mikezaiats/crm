<?php

namespace App\Models\Scopes;

trait PartnershipLeadScopes
{
    public function scopeStatus($query, $status)
    {
        return $query->where('status', $status);
    }
}
