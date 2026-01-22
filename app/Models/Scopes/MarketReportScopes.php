<?php

namespace App\Models\Scopes;

trait MarketReportScopes
{
    public function scopeTitle($query, $title)
    {
        return $query->where('title', 'like', '%'.$title.'%');
    }

    public function scopeTypeId($query, $type_id)
    {
        return $query->where('market_report_type_id', $type_id);
    }
}
