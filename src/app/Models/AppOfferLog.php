<?php

namespace App\Models;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class AppOfferLog extends Model
{
    use HasFactory ;
    use SoftDeletes;
    use TimezoneAware;
    use ActivityLog;

    public $table = 'app_offers_log';

    protected $casts = [
        'trading_platform_ids' => 'array'
    ];

    protected $guarded = ['id'];

    public function getAppOfferScenariosAttribute()
    {
        return $this->IbOfferScenario()->with('offerScenarioConfig.offerScenario')->get()->pluck('offerScenarioConfig.offerScenario.name')->implode(',');
    }

    public function AppOffer(): BelongsTo
    {
        return $this->belongsTo(AppOffer::class);
    }

    public function platforms()
    {
        if ($this->trading_platform_ids) {
            return implode(', ', TradingPlatform::query()->whereIn('id', $this->trading_platform_ids)->pluck('name')->toArray());
        }
    }

    public function IbOfferScenario(): HasMany
    {
        return $this->hasMany(IbOfferScenario::class, 'app_offer_id');
    }

    public function Application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    public function Currency(): BelongsTo
    {
        return $this->belongsTo(Currency::class);
    }
}
