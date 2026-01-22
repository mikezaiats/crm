<?php

namespace App\Models;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class InstrumentCategory extends Model
{
    use SoftDeletes;
    use TimezoneAware;
    use ActivityLog;

    protected $guarded = ['id'];

    protected $perPage = 50;

    public function instruments(): HasMany
    {
        return $this->hasMany(Instrument::class, 'instrument_category_id');
    }

    public function tiers(): HasMany
    {
        return $this->hasMany(InstrumentCategoryTier::class)->orderBy('volume_to');
    }
}
