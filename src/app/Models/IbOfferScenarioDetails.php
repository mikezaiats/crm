<?php

namespace App\Models;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class IbOfferScenarioDetails extends Model
{
    use HasFactory;
    use TimezoneAware;
    use ActivityLog;

    protected $guarded = ['id'];

    public function OfferScenarioDetail(): BelongsTo
    {
        return $this->belongsTo(OfferScenarioDetail::class);
    }

    public function appOffer(): BelongsTo
    {
        return $this->belongsTo(AppOffer::class);
    }

    public function agentCategory(): BelongsTo
    {
        return $this->belongsTo(AgentCategory::class);
    }
}
