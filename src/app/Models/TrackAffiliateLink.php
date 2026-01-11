<?php

namespace App\Models;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TrackAffiliateLink extends Model
{
    use SoftDeletes;
    use TimezoneAware;
    use ActivityLog;

    protected $guarded = ['id'];

    protected $perPage = 50;

    public function mtGroup()
    {
        return $this->belongsTo(MtGroup::class);
    }

    public function application()
    {
        return $this->belongsTo(Application::class);
    }
}
