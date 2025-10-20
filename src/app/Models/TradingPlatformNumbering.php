<?php

namespace App\Models;

use App\Traits\IngotTrait;
use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TradingPlatformNumbering extends Model
{
    use IngotTrait;
    use SoftDeletes;
    use TimezoneAware;
    use ActivityLog;

    protected $guarded = ['id'];

    protected $perPage = 50;

    public function regulationEntity()
    {
        return $this->belongsTo(RegulationEntity::class);
    }
}
