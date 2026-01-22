<?php

namespace App\Models\Scopes;

trait CampaignTemplateScopes
{
    public function scopeName($query, $name)
    {
        return $query->where('name', 'like', '%'.$name.'%');
    }

    public function scopeType($query, $type)
    {
        return $query->where('type', $type);
    }
}
