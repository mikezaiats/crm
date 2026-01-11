<?php

namespace App\Models;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class OfferScenarioGroupApplication extends Model
{
    use HasFactory;
    use SoftDeletes;
    use TimezoneAware;
    use ActivityLog;

    protected $guarded = ['id'];

    protected $perPage = 50;

    public function offerScenarioGroup(): BelongsTo
    {
        return $this->belongsTo(OfferScenarioGroup::class);
    }

    public function application()
    {
        return $this->belongsToMany(Application::class, 'offer_scenario_group_application', 'id', 'application_id');
    }
}
