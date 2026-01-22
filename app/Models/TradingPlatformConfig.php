<?php

namespace App\Models;

use App\Models\Scopes\TradingPlatformConfigScopes;

use App\Casts\CustomEncryptedCast;
use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TradingPlatformConfig extends Model
{
    use SoftDeletes;
    use TradingPlatformConfigScopes;
    use TimezoneAware;
    use ActivityLog;

    protected $guarded = ['id'];

    protected $perPage = 50;

    protected $casts = [
        'value' => CustomEncryptedCast::class,
    ];

    public function tradingPlatform()
    {
        return $this->belongsTo(TradingPlatform::class);
    }

    public function affiliateWebsite()
    {
        return $this->belongsTo(AffiliateWebsite::class);
    }
}
