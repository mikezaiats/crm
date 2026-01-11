<?php

namespace App\Models;

use App\Models\Scopes\RegulationEntityScopes;

use App\Traits\Cacheable;
use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\SoftDeletes;

class RegulationEntity extends TranslationModel
{
    use SoftDeletes;
    use RegulationEntityScopes;
    use TimezoneAware;
    use ActivityLog;
    use Cacheable;

    protected $guarded = ['id'];

    protected $perPage = 50;

    protected $casts = [
        'country_ids' => 'array',
        'allowed_entities' => 'array',
    ];

    protected $translatable = [
        'name',
        'description',
    ];

    public static function boot()
    {
        parent::boot();

        static::deleting(function ($entity) {
            $entity->tradingPlatformNumbering()->delete();
            $entity->affiliateWebsite()->update(['regulation_entity_id' => null]);
        });
    }

    public static function getRegulationEntities()
    {
        return self::query()->whereHas('affiliateWebsite')->pluck('name', 'id')->toArray();
    }

    public function tradingPlatformNumbering()
    {
        return $this->hasOne(TradingPlatformNumbering::class);
    }

    public function affiliateWebsite()
    {
        return $this->hasOne(AffiliateWebsite::class);
    }
}
