<?php

namespace App\Models;

use App\Models\Scopes\AffiliateWebsiteScopes;

use App\Traits\ActivityLog;
use App\Traits\Cacheable;
use App\Traits\TimezoneAware;
use Illuminate\Support\Facades\Cache;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class AffiliateWebsite extends Model
{
    use SoftDeletes;
    use AffiliateWebsiteScopes;
    use TimezoneAware;
    use ActivityLog;
    use Cacheable;

    public const FALLBACK_SITE_NAME = 'portal.ingotbrokers.com';

    public const JORDAN = 'portal.ingotbrokers.com.jo';

    protected $guarded = ['id'];

    public $casts = [
        'aliases' => 'array',
    ];

    public static $no_route_iso = [
        'uae'
    ];

    protected $perPage = 50;

    public static function boot()
    {
        parent::boot();

        static::deleting(function ($affiliate_website) {
            $affiliate_website->application()->update(['affiliate_website_id' => null]);
            $affiliate_website->redirectAffiliateWebsiteExceptions()->update(['redirect_affiliate_website_id' => null]);
            $affiliate_website->affiliateWebsiteExceptions()->delete();
            $affiliate_website->affiliateWebsiteConfig()->delete();
            $affiliate_website->affiliateWebsiteTranslatableConfig()->delete();
            $affiliate_website->tradingPlatformConfigs()->delete();
        });
    }

    public static function getCurrentAffiliate($affiliate_name = null)
    {
        if (!$affiliate_name) {
            $affiliate_name = request()->getHost();
        }

        $cacheKey = strtolower('aff_site_' . str_replace('.', '_', $affiliate_name));

        return Cache::remember($cacheKey, now()->addMonth(), function () use ($affiliate_name) {
            return self::query()->where(function ($s) use ($affiliate_name) {
                $s->where('name', $affiliate_name)
                    ->orWhereJsonContains('aliases', $affiliate_name);
            })->first();
        });
    }

    public static function getAffiliateWebsiteId($affiliate_name = null)
    {
        if (!$affiliate_name) {
            $affiliate_name = request()->getHost();
        }

        $cacheKey = strtolower('aff_site_id_' . str_replace('.', '_', $affiliate_name));

        return Cache::remember($cacheKey, now()->addMonth(), function () use ($affiliate_name) {
            return self::query()->where(function ($s) use ($affiliate_name) {
                $s->where('name', $affiliate_name)
                    ->orWhereJsonContains('aliases', $affiliate_name);
            })->value('id');
        });
    }

    public static function getActiveAffiliateWebsites()
    {
        return self::query()
            ->whereNotNull('regulation_entity_id')
            ->pluck('name', 'id')
            ->toArray();
    }

    public static function getDefaultAffiliateWebsiteName()
    {
        $env = config('app.env');

        switch ($env) {
            case 'local':
                return 'portal.ingotbrokers.com.local';
            case 'staging':
                return 'bladeportal.ingotbrokers.com';
            default:
                return 'portal.ingotbrokers.com';
        }
    }

    public static function getJordanSite(): string
    {
        return self::JORDAN . (is_local_env() ? '.local' : '');
    }

    public function offerAccountTypes()
    {
        return $this->hasMany(OfferAccountType::class);
    }

    public function regulationEntity()
    {
        return $this->belongsTo(RegulationEntity::class);
    }

    public function affiliateWebsiteExceptions()
    {
        return $this->hasMany(AffiliateWebsiteException::class);
    }

    public function redirectAffiliateWebsiteExceptions()
    {
        return $this->hasMany(AffiliateWebsiteException::class);
    }

    public function application()
    {
        return $this->hasMany(Application::class);
    }

    public function affiliateWebsiteConfig()
    {
        return $this->hasMany(AffiliateWebsiteConfig::class);
    }

    public function affiliateWebsiteTranslatableConfig()
    {
        return $this->hasMany(AffiliateWebsiteTranslatableConfig::class);
    }

    public function tradingPlatformConfigs()
    {
        return $this->hasMany(TradingPlatformConfig::class);
    }

    public function getBadgeClass()
    {
        return match ($this->iso) {
            'au' => 'warning',
            'jo' => 'danger',
            'global' => 'dark',
            'africa' => 'success',
            'cyprus' => 'info',
            default => 'secondary'
        };
    }

    public function configKeys(): BelongsToMany
    {
        return $this->belongsToMany(
            AffiliateWebsiteConfigKey::class,
            'affiliate_website_has_config_keys',
            'affiliate_website_id',
            'key_id',
        )->withPivot(['value']);
    }
}
