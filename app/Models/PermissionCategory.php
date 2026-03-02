<?php

namespace App\Models;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;

class PermissionCategory extends BaseModel
{
    use TimezoneAware;
    use ActivityLog;

    protected $guarded;
}
