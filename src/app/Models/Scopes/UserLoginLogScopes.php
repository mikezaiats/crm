<?php

namespace App\Models\Scopes;

trait UserLoginLogScopes
{
    public function scopeBrowser($query, $browser)
    {
        return $query->where('browser', 'like', '%' . $browser . '%');
    }

    public function scopePlatform($query, $platform)
    {
        return $query->where('platform', 'like', '%' . $platform . '%');
    }

    public function scopeDeviceType($query, $device)
    {
        return $query->where('device_type', 'like', '%' . $device . '%');
    }

    public function scopeIpAddress($query, $ip_address)
    {
        return $query->whereIn('ip_address', $ip_address);
    }

    public function scopeFromDate($query, $from_date)
    {
        return $query->whereDate('created_at', '>=', $from_date);
    }

    public function scopeToDate($query, $to_date)
    {
        return $query->whereDate('created_at', '<=', $to_date);
    }

    public function scopeAppIds($query, $ids)
    {
        return $query->whereIntegerInRaw('application_id', (array) $ids);
    }
}
