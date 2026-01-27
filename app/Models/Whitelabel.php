<?php

namespace App\Models;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Whitelabel extends Model
{
    use HasFactory;
    use SoftDeletes;
    use TimezoneAware;
    use ActivityLog;
    use Sluggable;

    protected $guarded = ['id'];

    protected $perPage = 50;

    public function transactions(): HasMany
    {
        return $this->hasMany(WhitelabelTransaction::class);
    }

    public function pendingTransactions(): HasMany
    {
        return $this->transactions()->where('status', WhitelabelTransaction::PENDING_STATUS);
    }

    public function users(): HasMany
    {
        return $this->hasMany(WhitelabelUser::class);
    }

    public function whitelabelTradingPlatforms(): HasMany
    {
        return $this->hasMany(WhitelabelTradingPlatform::class);
    }

    public function tradingPlatforms()
    {
        return TradingPlatform::find($this->allowed_trading_platforms);
    }

    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'name',
            ],
        ];
    }
}
