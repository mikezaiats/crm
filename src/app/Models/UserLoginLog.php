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

    public static $ip_address_lookup = [
        '109.237.195.145' => 'Amman Office (VTEL)',
        '82.212.109.26' => 'Amman Office (DamaMax)',
        '5.195.71.168' => 'Dubai Office',
        '86.98.19.69' => 'Dubai Office',
        '5.195.112.205' => 'Dubai Old Office',
        '81.4.134.7' => 'Cyprus Office (Cyta)',
        '185.162.16.74' => 'Cyprus Office (Cablenet)',
        '41.139.143.33' => 'South Africa Office (Telkom)',
        '41.139.143.32' => 'South Africa Office (Telkom)',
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
