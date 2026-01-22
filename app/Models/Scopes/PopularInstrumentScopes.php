<?php

namespace App\Models\Scopes;

trait PopularInstrumentScopes
{
    public function scopeActive($query)
    {
        return $query->where('active', true);
    }

    public function scopeInactive($query)
    {
        return $query->where('active', false);
    }

    public function scopeInstrumentId($query, $instrumentId)
    {
        return $query->where('instrument_id', $instrumentId);
    }

    public function scopeInstrumentIds($query, $instrumentIds)
    {
        return $query->whereIn('instrument_id', $instrumentIds);
    }

    public function scopeInstrumentIdNot($query, $instrumentId)
    {
        return $query->where('instrument_id', '!=', $instrumentId);
    }

    public function scopeInstrumentIdNotIn($query, $instrumentIds)
    {
        return $query->whereNotIn('instrument_id', $instrumentIds);
    }

    public function scopeInstrumentName($query, $instrumentName)
    {
        return $query->whereHas('instrument', function ($query) use ($instrumentName) {
            $query->where('name', 'like', "%$instrumentName%");
        });
    }
}
