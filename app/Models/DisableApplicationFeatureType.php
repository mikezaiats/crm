<?php

namespace App\Models;

use App\Traits\ActivityLog;
use App\Traits\TimezoneAware;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class DisableApplicationFeatureType extends BaseModel
{
    use HasFactory;
    use TimezoneAware;
    use ActivityLog;

    protected $guarded = ['id'];

    protected $perPage = 50;
}
