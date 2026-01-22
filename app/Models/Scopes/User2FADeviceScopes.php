<?php

namespace App\Models\Scopes;

trait User2FADeviceScopes
{
    public function scopeType($query, $type)
    {
        return $query->where('type', 'like', '%' . $type . '%');
    }

    public function scopeConfirmed($query, $confirmed)
    {
        return $query->where('confirmed', $confirmed);
    }

    public function scopeIsPrimary($query, $is_primary)
    {
        return $query->where('is_primary', $is_primary);
    }

    public function scopeEmail($query, $email)
    {
        return $query->where('email', 'like', '%' . $email . '%');
    }

    public function scopePhoneNumber($query, $phone_number)
    {
        return $query->where('phone_number', 'like', '%' . $phone_number . '%');
    }
}
