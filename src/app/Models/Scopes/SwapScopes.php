<?php

namespace App\Models\Scopes;

trait SwapScopes
{
    public function scopeInstrument($query, $instrument)
    {
        return $query->where('symbol', 'like', '%'.$instrument.'%');
    }
}
