<?php

namespace App\Models;

use App\Models\Scopes\CampaignScopes;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Campaign extends Model
{
    use SoftDeletes;
    use CampaignScopes;
    use TimezoneAware;
    use ActivityLog;

    protected $guarded = ['id'];

    protected $perPage = 50;

    protected $casts = [
        'websites' => 'array',
    ];

    public function referral()
    {
        return $this->belongsToMany(Referral::class, 'campaign_referral')->withPivot('referral_hash')->withTimestamps();
    }

    public function campaignTemplate()
    {
        return $this->belongsTo(CampaignTemplate::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function views()
    {
        return $this->hasMany(CampaignView::class);
    }
}
