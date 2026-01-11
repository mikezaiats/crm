<?php

namespace App\Models\Scopes;

trait IndexDividendScopes
{
    public function scopeInstrumentId($query, $id)
    {
        return $query->where('instrument_id', $id);
    }

    public function scopeDistributionDateFrom($query, $data)
    {
        return $query->whereDate('distribution_date', '>=', $data);
    }

    public function scopeDistributionDateTo($query, $data)
    {
        return $query->whereDate('distribution_date', '<=', $data);
    }
}
