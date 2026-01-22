<?php

namespace App\Models;

use App\Models\Scopes\IndexDividendScopes;

use App\Traits\IngotTrait;
use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class IndexDividend extends Model
{
    use SoftDeletes;
    use IndexDividendScopes;
    use IngotTrait;
    use TimezoneAware;
    use ActivityLog;

    protected $guarded = ['id'];

    protected $perPage = 50;

    public function instrument()
    {
        return $this->belongsTo(Instrument::class);
    }
}
