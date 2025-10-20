<?php

namespace App\Models;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TrackEmail extends Model
{
    use SoftDeletes;
    use TimezoneAware;
    use ActivityLog;

    protected $guarded = ['id'];

    protected $perPage = 50;

    public static function boot()
    {
        parent::boot();

        static::deleting(function ($track) {
            $track->trackEmailLinks()->delete();
        });
    }

    public function trackEmailLinks()
    {
        return $this->hasMany(TrackEmailLink::class);
    }

    public function marketReport()
    {
        return $this->belongsTo(MarketReport::class);
    }
}
