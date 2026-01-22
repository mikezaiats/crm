<?php

namespace App\Models\Scopes;

trait ApplicationUtmDataScopes
{
    public function scopeTerm($query, $term)
    {
        return $query->whereRaw('LOWER(utm_data->"$.utm_term") LIKE ?', ['%' . strtolower($term) . '%']);
    }

    public function scopeSource($query, $source)
    {
        return $query->whereRaw('LOWER(utm_data->"$.utm_source") LIKE ?', ['%' . strtolower($source) . '%']);
    }

    public function scopeMedium($query, $medium)
    {
        return $query->whereRaw('LOWER(utm_data->"$.utm_medium") LIKE ?', ['%' . strtolower($medium) . '%']);
    }

    public function scopeCampaign($query, $campaign)
    {
        return $query->whereRaw('LOWER(utm_data->"$.utm_campaign") LIKE ?', ['%' . strtolower($campaign) . '%']);
    }

    public function scopeContent($query, $content)
    {
        return $query->whereRaw('LOWER(utm_data->"$.utm_content") LIKE ?', ['%' . strtolower($content) . '%']);
    }
}
