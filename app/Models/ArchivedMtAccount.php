<?php

namespace App\Models;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ArchivedMtAccount extends BaseModel
{
    use HasFactory;
    use TimezoneAware;
    use ActivityLog;

    protected $guarded = ['id'];

    protected $perPage = 50;

    public function tradingServer()
    {
        return $this->belongsTo(TradingServer::class);
    }
}
