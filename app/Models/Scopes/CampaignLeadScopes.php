<?php

namespace App\Models\Scopes;

trait CampaignLeadScopes
{
    public function scopeName($query, $name)
    {
        return $query->where('name', 'like', '%' . $name . '%');
    }

    public function scopeEmail($query, $email)
    {
        return $query->where('email', 'like', '%' . $email . '%');
    }

    public function scopePhone($query, $phone)
    {
        return $query->where('phone', 'like', '%' . $phone . '%');
    }

    public function scopeCity($query, $city)
    {
        return $query->where('city', 'like', '%' . $city . '%');
    }

    public function scopeCampaignName($query, $campaign)
    {
        return $query->where('campaign_name', 'like', '%' . $campaign . '%');
    }

    public function scopeFromDate($query, $date)
    {
        return $query->where('created_at', '>=', $date);
    }

    public function scopeToDate($query, $date)
    {
        return $query->where('created_at', '<=', $date);
    }

    public function scopeTerm($query, $term)
    {
        return $query->where('utm_data->utm_term', $term);
    }

    public function scopeSource($query, $source)
    {
        return $query->where('utm_data->utm_source', $source);
    }

    public function scopeMedium($query, $medium)
    {
        return $query->where('utm_data->utm_medium', $medium);
    }

    public function scopeCampaign($query, $campaign)
    {
        return $query->where('utm_data->utm_campaign', $campaign);
    }

    public function scopeContent($query, $content)
    {
        return $query->where('utm_data->utm_content', $content);
    }

    public function scopeYear($query, $year)
    {
        if ($year === null || $year === '') {
            $year = now()->year;
        }

        return $query->whereYear('created_at', $year);
    }
}
