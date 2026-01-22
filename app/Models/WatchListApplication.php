<?php

namespace App\Models;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class WatchListApplication extends Model
{
    use SoftDeletes;
    use TimezoneAware;
    use ActivityLog;

    protected $guarded = ['id'];

    protected $perPage = 50;

    public function watchList()
    {
        return $this->belongsTo(WatchList::class);
    }

    public function application()
    {
        return $this->belongsTo(Application::class);
    }
}
