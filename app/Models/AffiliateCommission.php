<?php

namespace App\Models;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;

class AffiliateCommission extends BaseModel
{
    use TimezoneAware;
    use ActivityLog;

    protected $perPage = 50;

    protected $guarded = ['id'];
}
