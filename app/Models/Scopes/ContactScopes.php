<?php

namespace App\Models\Scopes;

trait ContactScopes
{
    public function scopeName($query, $name)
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

    public function scopePhone($query, $phone)
    {
        return $query->where('phone', 'like', '%' . $phone . '%');
    }

    public function scopeCountry($query, $country)
    {
        return $query->where('country', 'like', '%' . $country . '%');
    }

    public function scopeStatus($query, $status)
    {
        return $query->where('status', '=', $status);
    }
}
