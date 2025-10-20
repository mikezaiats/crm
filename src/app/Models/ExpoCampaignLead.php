<?php

namespace App\Models;

use App\Models\Scopes\ExpoCampaignLeadScopes;

use App\Traits\ActivityLog;
use App\Traits\TimezoneAware;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;

class ExpoCampaignLead extends Model
{
    use SoftDeletes;
    use ExpoCampaignLeadScopes;
    use TimezoneAware;
    use ActivityLog;
    use Notifiable;

    protected $guarded = ['id'];

    protected $perPage = 50;

    public function expoCampaignSlot()
    {
        return $this->belongsTo(ExpoCampaignSlot::class, 'expo_campaign_slot_id');
    }
}
