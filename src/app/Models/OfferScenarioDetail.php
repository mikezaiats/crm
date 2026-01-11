<?php

namespace App\Models;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class OfferScenarioDetail extends Model
{
    use HasFactory;
    use SoftDeletes;
    use TimezoneAware;
    use ActivityLog;

    public static array $values_types = [
        self::values_type_fixed => 'Fixed',
        self::values_type_percentage => 'Percentage'
    ];

    public const values_type_fixed = 'fixed';

    public const values_type_percentage = 'percentage';

    protected $guarded = ['id'];

    protected $perPage = 50;

    public function Security(): BelongsTo
    {
        return $this->belongsTo(Security::class);
    }

    public function Symbol(): BelongsTo
    {
        return $this->belongsTo(Symbol::class);
    }

    public function OfferScenario(): BelongsTo
    {
        return $this->belongsTo(OfferScenario::class);
    }

    public static function getMaxValue($details_id, $field)
    {
        $details = self::where('id', $details_id)->first();

        return $details?->max_commission ?? 0 ;
    }

    public function IbOfferScenarioDetails(): HasMany
    {
        return $this->hasMany(IbOfferScenarioDetails::class, 'offer_config_detail_id');
    }

    public function getValueBasedType($column)
    {
        return match ($this->values_type) {
            'percentage' => $this->{$column}.' %',
            default => $this->{$column},
        };
    }
}
