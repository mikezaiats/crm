<?php

namespace App\Models;

use App\Models\Scopes\TradingServerScopes;

use App\Traits\Cacheable;
use App\Traits\ActivityLog;
use App\Traits\TimezoneAware;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class TradingServer extends Model
{
    use SoftDeletes;
    use TradingServerScopes;
    use Cacheable;
    use TimezoneAware;
    use ActivityLog;

    protected $guarded = ['id'];

    protected $casts = [
        'activated_at' => 'datetime',
    ];

    public static array $types = [
        'real',
        'demo'
    ];

    protected $perPage = 50;

    protected static function boot()
    {
        parent::boot();

        parent::deleted(function (self $server) {
            $server->configs()->delete();
        });
    }

    public function tradingPlatform(): BelongsTo
    {
        return $this->belongsTo(TradingPlatform::class);
    }

    public function configs(): HasMany
    {
        return $this->hasMany(TradingServerConfig::class);
    }

    public function mtAccounts(): HasManyThrough
    {
        return $this->hasManyThrough(MtAccount::class, MtGroup::class, 'trading_server_id', 'mt_group_id');
    }

    public function isActive(): bool
    {
        return !is_null($this->activated_at);
    }
}
