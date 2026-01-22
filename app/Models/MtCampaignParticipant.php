<?php

namespace App\Models;

use App\Traits\ActivityLog;
use App\Traits\TimezoneAware;
use Illuminate\Database\Eloquent\Model;

class MtCampaignParticipant extends Model
{
    use ActivityLog;
    use TimezoneAware;

    protected $perPage = 50;

    protected $guarded = ['id'];

    public function mtAccount()
    {
        return $this->belongsTo(MtAccount::class);
    }
}
