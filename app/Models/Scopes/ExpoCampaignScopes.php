<?php

namespace App\Models\Scopes;

use Illuminate\Database\Eloquent\Builder;

trait ExpoCampaignScopes
{
    public function scopeName($query, $name)
    {
        return $query->where('name', 'like', '%' . $name . '%');
    }

    public function scopeActive(Builder $query): Builder
    {
        $date = now()->format('Y-m-d');

        return $query->whereDate('start_date', '<=', $date)
            ->whereDate('end_date', '>=', $date);
    }
}
