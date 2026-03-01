<?php

namespace App\Models;

use App\Casts\CustomEncryptedCast;
use App\Traits\ActivityLog;
use App\Traits\TimezoneAware;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TradingServerConfig extends BaseModel
{
    use TimezoneAware;
    use ActivityLog;

    protected $guarded = ['id'];

    protected $perPage = 50;

    protected $casts = [
        'value' => CustomEncryptedCast::class,
    ];

    public function tradingServer(): BelongsTo
    {
        return $this->belongsTo(TradingServer::class, 'trading_server_id');
    }

    public function affiliateWebsite(): BelongsTo
    {
        return $this->belongsTo(AffiliateWebsite::class);
    }
}
