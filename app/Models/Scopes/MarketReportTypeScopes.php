<?php

namespace App\Models\Scopes;

trait MarketReportTypeScopes
{
    public function scopeType($query, $type)
    {
        return $query->where('type', 'like', '%' . $type . '%');
    }

    public function scopeDisplayName($query, $name)
    {
        return $query->where('display_name', 'like', '%' . $name . '%');
    }
}
