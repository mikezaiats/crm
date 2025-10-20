<?php

namespace App\Models;

use App\Models\Scopes\AffiliateWebsiteConfigScopes;

use App\Casts\CustomEncryptedCast;
use App\Traits\Cacheable;
use App\Traits\IngotTrait;
use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AffiliateWebsiteConfig extends Model
{
    use IngotTrait;
    use AffiliateWebsiteConfigScopes;
    use SoftDeletes;
    use TimezoneAware;
    use ActivityLog;
    use Cacheable;

    public const INPUT_TYPES = [
        'text',
        'number',
        'date',
        'color',
        'email',
        'file',
        'password',
        'tel',
        'time',
        'url',
        'textarea',
        'wysiwyg',
    ];

    protected $casts = [
        'value' => CustomEncryptedCast::class,
    ];

    protected $guarded = ['id'];

    protected $perPage = 50;

    public static function getCurrentAffiliateConfig($key = null, $affiliate_name = null)
    {
        if ($loadedConfigs = config('global_config')) {
            if (!$affiliate_name || ($affiliate_name && $affiliate_name == request()->getHost())) {
                if ($key) {
                    if (is_array($key)) {
                        $array_config = [];
                        foreach ($key as $k) {
                            if (array_key_exists($k, $loadedConfigs)) {
                                $array_config[$k] = $loadedConfigs[$k];
                            }
                        }

                        return $array_config;
                    } else {
                        if (array_key_exists($key, $loadedConfigs)) {
                            return  $loadedConfigs[$key];
                        }
                    }
                } else {
                    return $loadedConfigs;
                }
            }
        }

        if (!$affiliate_name) {
            $affiliate_name = request()->getHost();
        }

        $config = self::whereHas('affiliateWebsite', function ($q) use ($affiliate_name) {
            $q->where('name', $affiliate_name)
                ->orWhereJsonContains('aliases', $affiliate_name);
        });

        if ($key) {
            $config->whereIn('key', (array) $key);
        }

        $config = $config->pluck('value', 'key');

        if ($key && !is_array($key)) {
            $config = $config?->first();
        } else {
            $config = $config?->toArray();
        }

        return $config;
    }

    public static function getCurrentAffiliateWebsiteKey($key, $iso)
    {
        return self::whereHas('affiliateWebsite', function ($q) use ($iso) {
            $q->where('iso', $iso);
        })->where('key', $key)->pluck('value', 'key')->first();
    }

    public function affiliateWebsite()
    {
        return $this->belongsTo(AffiliateWebsite::class);
    }
}
