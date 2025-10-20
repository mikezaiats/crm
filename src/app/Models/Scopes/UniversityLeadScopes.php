<?php

namespace App\Models\Scopes;

trait UniversityLeadScopes
{
    public function scopeEmail($query, $email)
    {
        return $query->where('email', 'LIKE', "%$email%");
    }

    public function scopePhone($query, $phone)
    {
        return $query->where('phone', 'LIKE', "%$phone%");
    }

    public function scopeName($query, $name)
    {
        return $query->where(function ($q) use ($name) {
            $q->where('first_name', 'LIKE', "%$name%")
                ->orWhere('last_name', 'LIKE', "%$name%");
        });
    }

    public function scopePromoCode($query, $promo_code)
    {
        return $query->where('promo_code', $promo_code);
    }

    public function scopeUniversityName($query, $name)
    {
        return $query->whereHas('university', function ($q) use ($name) {
            $q->where('name', 'LIKE', "%$name%");
        });
    }
}
