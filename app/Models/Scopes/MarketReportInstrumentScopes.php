<?php

namespace App\Models\Scopes;

trait MarketReportInstrumentScopes
{
    public function scopeReportId($query, $id)
    {
        return $query->where('market_report_id', $id);
    }
}
