<?php

namespace App\Models\Scopes;

use Illuminate\Database\Eloquent\Builder;

trait TradingServerScopes
{
    public function scopeActive(Builder $query): Builder
    {
        return $query->whereNotNull('activated_at');
    }

    public function scopeType(Builder $query, string $type): Builder
    {
        return $query->where('type', $type);
    }
}
