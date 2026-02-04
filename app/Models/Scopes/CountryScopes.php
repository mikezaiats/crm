<?php

namespace App\Models\Scopes;

trait CountryScopes
{
    public function scopeName($query, $name)
    {
        return $query->where('name', 'like', '%' . $name . '%');
    }

    public function scopeCountryCode($query, $country_code)
    {
        return $query->where('country_code', 'like', '%' . $country_code . '%');
    }

    public function scopeRegion($query, $region)
    {
        return $query->where('region', 'like', '%' . $region . '%');
    }

    public function scopeOtpType($query, $otp_type)
    {
        return $query->whereJsonContains('otp_verification_channels', $otp_type);
    }
}
