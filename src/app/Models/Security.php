<?php

namespace App\Models;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Security extends Model
{
    use HasFactory;
    use SoftDeletes;
    use TimezoneAware;
    use ActivityLog;

    public static array $SECURITY_EXCHANGEABLE_VALUES = [
        self::SECURITY_EXCHANGEABLE_NO => 'No',
        self::SECURITY_EXCHANGEABLE_YES => 'Yes',
    ];

    public const SECURITY_EXCHANGEABLE_NO = 0;

    public const SECURITY_EXCHANGEABLE_YES = 1;

    protected $guarded = ['id'];

    protected $perPage = 50;

    public static function boot()
    {
        parent::boot();

        static::deleting(function ($security_symbol_group) {
            $security_symbol_group->SecuritySymbolGroup()->delete();
        });
    }

    public function symbolGroups(): BelongsToMany
    {
        return $this->belongsToMany(SymbolGroup::class, 'security_symbol_groups')
            ->withTimestamps()
            ->using(SecuritySymbolGroup::class);
    }

    public function SecuritySymbolGroup(): HasMany
    {
        return $this->hasMany(SecuritySymbolGroup::class, 'security_id');
    }

    public function OfferScenarioDetail(): HasMany
    {
        return $this->hasMany(OfferScenarioDetail::class);
    }
}
