<?php

namespace App\Models;

use App\Models\Scopes\WatchListMtAccountScopes;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class WatchListMtAccount extends Model
{
    use SoftDeletes;
    use WatchListMtAccountScopes;
    use TimezoneAware;
    use ActivityLog;

    protected $guarded = ['id'];

    protected $perPage = 50;

    public function watchList()
    {
        return $this->belongsTo(WatchList::class);
    }

    public function mtAccount()
    {
        return $this->belongsTo(MtAccount::class);
    }
}
