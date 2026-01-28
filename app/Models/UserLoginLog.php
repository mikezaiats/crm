<?php

namespace App\Models;

use App\Models\Scopes\UserLoginLogScopes;

use App\Traits\ActivityLog;
use App\Traits\TimezoneAware;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use hisorange\BrowserDetect\Parser as Browser;
use App\Casts\ConfidentialMaskCast;

class UserLoginLog extends Model
{
    use SoftDeletes;
    use UserLoginLogScopes;
    use TimezoneAware;
    use ActivityLog;

    protected $guarded = ['id'];

    protected $perPage = 50;

    public static $local_ip_address_lookup = [
        // local IPs
        '::1' => 'Localhost IPv6',
        '127.0.0.1' => 'Localhost IPv4',
        '10.101.10.130' => 'Staging IP',
        '63.179.228.178' => 'ZTNA AWS (Gateway)',
        // Offices IPs
        '109.237.195.145' => 'Amman Office (VTEL)',
        '82.212.109.26' => 'Amman Office (DamaMax)',
        '5.195.71.168' => 'Dubai Office',
        '86.98.19.69' => 'Dubai Office',
        '5.195.112.205' => 'Dubai Office (Old)',
        '81.4.134.7' => 'Cyprus Office (Cyta)',
        '185.162.16.74' => 'Cyprus Office (Cablenet)',
        '41.139.143.33' => 'South Africa Office (Telkom)',
        '41.139.143.32' => 'South Africa Office (Telkom)',
        // GlobalProtect IPs
        // Germany Central
        '134.238.83.25' => 'Germany Central 1 (GlobalProtect)',
        '134.238.83.125' => 'Germany Central 2 (GlobalProtect)',
        // Greece
        '130.41.38.117' => 'Greece 1 (GlobalProtect)',
        '130.41.38.64' => 'Greece 2 (GlobalProtect)',
        // Netherlands Central
        '140.209.217.8' => 'Netherlands Central 1 (GlobalProtect)',
        '140.209.217.109' => 'Netherlands Central 2 (GlobalProtect)',
        // Colombia
        '169.224.173.52' => 'Colombia 1 (GlobalProtect)',
        '134.231.132.149' => 'Colombia 2 (GlobalProtect)',
        // Jordan
        '165.85.27.13' => 'Jordan 1 (GlobalProtect)',
        '134.231.149.231' => 'Jordan 2 (GlobalProtect)',
        // Kenya
        '134.231.150.61' => 'Kenya 1 (GlobalProtect)',
        '134.231.150.62' => 'Kenya 2 (GlobalProtect)',
        // Italy
        '144.125.39.133' => 'Italy 1 (GlobalProtect)',
        '165.85.222.116' => 'Italy 2 (GlobalProtect)',
        // Ireland
        '165.1.171.179' => 'Ireland 1 (GlobalProtect)',
        '165.1.171.180' => 'Ireland 2 (GlobalProtect)',
        // UK
        '144.125.27.136' => 'UK 1 (GlobalProtect)',
        '144.125.27.137' => 'UK 2 (GlobalProtect)',
        // United Arab Emirates
        '169.224.150.164' => 'United Arab Emirates 1 (GlobalProtect)',
        '169.224.150.165' => 'United Arab Emirates 2 (GlobalProtect)',
        // Bulgaria
        '144.125.11.80' => 'Bulgaria 1 (GlobalProtect)',
        '144.125.11.81' => 'Bulgaria 2 (GlobalProtect)',
        // Ukraine
        '128.77.20.37' => 'Ukraine 1 (GlobalProtect)',
        '128.77.20.38' => 'Ukraine 2 (GlobalProtect)',
        // Australia Southeast
        '144.125.123.175' => 'Australia Southeast 1 (GlobalProtect)',
        '144.125.123.176' => 'Australia Southeast 2 (GlobalProtect)',
        // Turkey
        '144.125.15.233' => 'Turkey 1 (GlobalProtect)',
        '144.125.15.234' => 'Turkey 2 (GlobalProtect)',
        // Mexico Central
        '134.231.174.130' => 'Mexico Central 1 (GlobalProtect)',
        '134.231.174.131' => 'Mexico Central 2 (GlobalProtect)',
        // France North
        '130.41.137.42' => 'France North 1 (GlobalProtect)',
        '130.41.137.146' => 'France North 2 (GlobalProtect)',
    ];

    protected $casts = [
        'ip_address' => ConfidentialMaskCast::class,
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function loginsWithSameIp()
    {
        return $this->hasMany(UserLoginLog::class, 'ip_address', 'ip_address')
            ->select('ip_address')
            ->distinct('user_id')
            ->where('user_id', '!=', $this->user_id)
            ->groupBy('ip_address');
    }

    public function application()
    {
        return $this->belongsTo(Application::class);
    }

    public static function addLog($event)
    {
        $location = geo_location();

        UserLoginLog::query()->create([
            'user_id' => $event->user->id,
            'application_id' => $event->user->application_id ?? null,
            'browser' => Browser::browserFamily(), // Browser's vendor like Chrome, Firefox, Opera.
            'version' => Browser::browserVersion(), // Browser's human friendly version string.
            'platform' => Browser::platformFamily(), // Operating system's vendor like Linux, Windows, Mac.
            'device_type' => Browser::deviceType(), // Enumerated response for [Mobile, Tablet, Desktop, and Bot]
            'device_family' => Browser::deviceFamily(), // Device's vendor like Samsung, Apple, Huawei.
            'isp' => $location?->asn?->name ?? null, // Internet Service Provider name.
            'ip_address' => ip_address(),
        ]);
    }
}
