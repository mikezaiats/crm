<?php

namespace App\Models;

use App\Traits\ActivityLog;
use App\Traits\TimezoneAware;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class ExpoCampaignSlot extends Model
{
    use SoftDeletes;
    use TimezoneAware;
    use ActivityLog;

    protected $guarded = ['id'];

    protected $casts = [
        'date' => 'date',
        'start_time' => 'datetime:H:i',
        'end_time' => 'datetime:H:i',
    ];

    public function expoCampaign()
    {
        return $this->belongsTo(ExpoCampaign::class);
    }

    public function leads(): HasMany
    {
        return $this->hasMany(ExpoCampaignLead::class, 'expo_campaign_slot_id');
    }
}
