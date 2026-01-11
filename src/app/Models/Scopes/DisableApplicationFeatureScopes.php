<?php

namespace App\Models\Scopes;

trait DisableApplicationFeatureScopes
{
    public function scopeActive($query)
    {
        return $query->where('active', 1);
    }
}
