<?php

namespace App\Models\Scopes;

trait DynamicEmailLogScopes
{
    public function scopeSubject($query, $subject)
    {
        return $query->where('subject', 'like', '%' . $subject . '%');
    }

    public function scopeStatus($query, $status)
    {
        return $query->whereHas('activityLogs', function ($query) use ($status) {
            $query->where('status', $status);
        });
    }
}
