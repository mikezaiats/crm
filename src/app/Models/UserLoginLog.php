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
        '109.237.195.145' => 'Amman Office (VTEL)',
        '82.212.109.26' => 'Amman Office (DamaMax)',
        '5.195.71.168' => 'Dubai Office',
        '86.98.19.69' => 'Dubai Office',
        '5.195.112.205' => 'Dubai Old Office',
        '81.4.134.7' => 'Cyprus Office (Cyta)',
        '185.162.16.74' => 'Cyprus Office (Cablenet)',
        '41.139.143.33' => 'South Africa Office (Telkom)',
        '41.139.143.32' => 'South Africa Office (Telkom)',
        '134.238.83.25' => 'Germany Central 1 (GP)',
        '134.238.83.125' => 'Germany Central 2 (GP)',
        '130.41.38.117' => 'Greece 1 (GP)',
        '130.41.38.64' => 'Greece 2 (GP)',
        '140.209.217.8' => 'Netherlands Central 1 (GP)',
        '140.209.217.109' => 'Netherlands Central 2 (GP)',
        '169.224.173.52' => 'Colombia 1 (GP)',
        '134.231.132.149' => 'Colombia 2 (GP)',
        '134.231.149.231' => 'Jordan 1 (GP)',
        '165.85.27.13' => 'Jordan 2 (GP)',
        '134.231.150.61' => 'Kenya 1 (GP)',
        '134.231.150.62' => 'Kenya 2 (GP)',
        '144.125.39.133' => 'Italy 1 (GP)',
        '144.125.39.134' => 'Italy 2 (GP)',
        '165.1.171.179' => 'Ireland 1 (GP)',
        '165.1.171.180' => 'Ireland 2 (GP)',
        '144.125.27.136' => 'United Kingdom 1 (GP)',
        '144.125.27.137' => 'United Kingdom 2 (GP)',
        '169.224.150.164' => 'United Arab Emirates 1 (GP)',
        '169.224.150.165' => 'United Arab Emirates 2 (GP)',
        '196.189.145.2' => 'Nigeria 1 (GP)',
        '196.189.145.3' => 'Nigeria 2 (GP)',
        '144.125.11.80' => 'Bulgaria 1 (GP)',
        '144.125.11.81' => 'Bulgaria 2 (GP)',
        '128.77.20.37' => 'Ukraine 1 (GP)',
        '128.77.20.38' => 'Ukraine 2 (GP)',
        '144.125.123.175' => 'Australia 1 (GP)',
        '144.125.123.176' => 'Australia 2 (GP)',
        '144.125.15.233' => 'Turkey 1 (GP)',
        '144.125.15.234' => 'Turkey 2 (GP)',
        '134.231.174.130' => 'Mexico Central 1 (GP)',
        '134.231.174.131' => 'Mexico Central 2 (GP)',
        '130.41.137.42' => 'Portugal 1 (GP)',
        '130.41.137.146' => 'Portugal 2 (GP)',
        '::1' => 'Localhost IPv6',
        '127.0.0.1' => 'Localhost IPv4',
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
