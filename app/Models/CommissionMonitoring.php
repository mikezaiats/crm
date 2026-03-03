<?php

namespace App\Models;

use App\Traits\ActivityLog;
use App\Traits\TimezoneAware;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CommissionMonitoring extends BaseModel
{
    use ActivityLog;
    use TimezoneAware;

    protected $guarded = ['id'];

    protected $table = 'commission_monitoring';

    protected $perPage = 50;

    public function mtAccount(): BelongsTo
    {
        return $this->belongsTo(MtAccount::class);
    }
}
