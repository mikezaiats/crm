<?php

namespace App\Models\Scopes;

trait PromotionSliderScopes
{
    public function scopeTitle($query, $title)
    {
        return $query->where('title', 'like', '%' . $title . '%');
    }

    public function scopeCountries($query, $ids)
    {
        return $query->where(function ($q) use ($ids) {
            $q->whereJsonContains('countries', $ids)
                ->orWhereJsonContains('countries', 'all');
        });
    }

    public function scopeAppTypes($query, $ids)
    {
        return $query->where(function ($q) use ($ids) {
            foreach ($ids as $id) {
                $q->orWhereJsonContains('app_types', $id);
            }
        });
    }
}
