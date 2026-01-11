<?php

namespace App\Models\Scopes;

trait DynamicEmailContentScopes
{
    public function scopeSubject($query, $subject)
    {
        return $query->where('subject', 'like', '%'.$subject.'%');
    }
}
