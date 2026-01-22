<?php

namespace App\Models\Scopes;

trait SessionScopes
{
    public function scopeOrdered($query)
    {
        return $query->orderBy('last_activity');
    }

    public function scopeUsersWithinSeconds($query, $seconds)
    {
        return $query->where('last_activity', '>=', time() - $seconds);
    }
}
