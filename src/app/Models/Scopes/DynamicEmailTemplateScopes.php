<?php

namespace App\Models\Scopes;

trait DynamicEmailTemplateScopes
{
    public function scopeTitle($query, $title)
    {
        return $query->where('title', 'like', '%'.$title.'%');
    }

    public function scopeActive($query)
    {
        return $query->where('status', 1);
    }
}
