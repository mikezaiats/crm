<?php

namespace App\Models;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Model;

class AffiliateCommission extends Model
{
    use TimezoneAware;
    use ActivityLog;

    protected $perPage = 50;

    protected $guarded = ['id'];
}
