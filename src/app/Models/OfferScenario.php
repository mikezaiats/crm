<?php

namespace App\Models;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class OfferScenario extends Model
{
    use HasFactory;
    use SoftDeletes;
    use TimezoneAware;
    use ActivityLog;

    public static array $CALCULATION_MODELS = [
        self::BASED_SYMBOL => 'Per Symbol',
        self::BASED_SECURITY => 'Per Security',
    ];

    public const BASED_SECURITY = 1 ;

    public const BASED_SYMBOL = 2 ;

    protected $guarded = ['id'];

    protected $perPage = 50;

    public function currency(): BelongsTo
    {
        return $this->belongsTo(Currency::class);
    }

    public function details(): HasMany
    {
        return $this->hasMany(OfferScenarioDetail::class);
    }

    public function mtGroup()
    {
        return $this->belongsTo(MtGroup::class);
    }

    public function offerScenarioGroup()
    {
        return $this->belongsTo(OfferScenarioGroup::class);
    }

    public function getDetailsId($global_detail)
    {
        return $this->details()->where('security_id', $global_detail->security_id)->first()?->id;
    }
}
