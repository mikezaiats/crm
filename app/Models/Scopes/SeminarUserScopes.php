<?php

namespace App\Models\Scopes;

trait SeminarUserScopes
{
    public function scopeUserName($query, $name)
    {
        return $query->where(function ($q) use ($name) {
            $q->where('first_name', 'like', '%' . $name . '%')
                ->orWhere('last_name', 'like', '%' . $name . '%');
        });
    }

    public function scopeEmail($query, $email)
    {
        return $query->where('email', 'like', '%' . $email . '%');
    }

    public function scopeMobile($query, $mobile)
    {
        return $query->where('mobile', 'like', '%' . $mobile . '%');
    }

    public function scopeCountry($query, $country_ids)
    {
        return $query->whereIn('country_id', $country_ids);
    }

    public function scopeRegisterFromDate($query, $date)
    {
        return $query->whereDate('created_at', '>=', $date);
    }

    public function scopeRegisterToDate($query, $date)
    {
        return $query->whereDate('created_at', '<=', $date);
    }

    public function scopeSource($query, $source)
    {
        return $query->where('source', 'like', '%' . $source . '%');
    }

    public function scopeAttend($query, $attend)
    {
        return $query->where('attend', $attend);
    }
}
