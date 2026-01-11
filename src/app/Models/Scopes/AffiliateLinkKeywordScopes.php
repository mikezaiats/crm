<?php

namespace App\Models\Scopes;

trait AffiliateLinkKeywordScopes
{
    public function scopeKeyword($query, $keyword)
    {
        return $query->where('keyword', $keyword);
    }

    public function scopeApplicationId($query, $applicationId)
    {
        return $query->where('application_id', (int) preg_replace('/[^0-9.]+/', '', $applicationId));
    }

    public function scopeUsername($query, $username)
    {
        return $query->whereHas('application.mainUser', function ($q) use ($username) {
            $q->name($username);
        });
    }

    public function scopeMtGroup($query, $mtGroup)
    {
        return $query->whereHas('mtGroup', function ($q) use ($mtGroup) {
            $q->name($mtGroup);
        });
    }
}
