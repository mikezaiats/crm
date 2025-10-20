<?php

namespace App\Models\Scopes;

trait CorporateEventScopes
{
    public function scopeTitle($query, $title)
    {
        return $query->where('title', $title);
    }
}
