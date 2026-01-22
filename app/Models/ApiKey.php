<?php

namespace App\Models;

use App\Models\Scopes\ApiKeyScopes;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class ApiKey extends Model
{
    use SoftDeletes;
    use ApiKeyScopes;
    use TimezoneAware;
    use ActivityLog;

    public static $statuses = [
        '0' => 'inactive',
        '1' => 'active',
    ];

    protected static $nameRegex = '/^[a-z0-9-]{1,255}$/';

    protected $guarded = ['id'];

    protected $perPage = 50;

    public static function generate()
    {
        do {
            $key = Str::random(64);
        } while (self::keyExists($key));

        return $key;
    }

    public static function keyExists($key)
    {
        return self::query()->where('key', $key)->first();
    }

    public static function getByKey($key)
    {
        return self::query()->where([
            'key' => $key,
            'status' => 1,
        ])->first();
    }

    public function accessEvents()
    {
        return $this->hasMany(ApiKeyAccessEvent::class);
    }

    public function latestEvent()
    {
        return $this->hasOne(ApiKeyAccessEvent::class)->latestOfMany();
    }
}
