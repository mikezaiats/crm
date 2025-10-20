<?php

namespace App\Models;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AppOfferScenarioGroup extends Model
{
    use HasFactory;
    use TimezoneAware;
    use ActivityLog;

    protected $guarded = ['id'];

    protected $perPage = 50;

    public function appOffer(): BelongsTo
    {
        return $this->belongsTo(AppOffer::class);
    }

    public function offerScenarioGroup(): BelongsTo
    {
        return $this->belongsTo(OfferScenarioGroup::class, 'offer_scenario_group_id');
    }
}
