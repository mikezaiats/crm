<?php

namespace App\Models;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Model;

class PermissionCategory extends Model
{
    use TimezoneAware;
    use ActivityLog;

    protected $guarded;
}
