<?php

namespace App\Models\Scopes;

trait InternalNotificationScopes
{
    public function scopeActive($query)
    {
        return $query->where('status', true);
    }

    public function scopeName($query, $name)
    {
        return $query->where('name', 'like', "%$name%");
    }
}
