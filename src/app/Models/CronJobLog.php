<?php

namespace App\Models;

use App\Models\Scopes\CronJobLogScopes;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Model;

class CronJobLog extends Model
{
    use TimezoneAware;
    use CronJobLogScopes;
    use ActivityLog;

    public static array $statuses = [
        'completed' => 'Completed',
        'failed' => 'Failed',
    ];

    protected $guarded = ['id'];

    protected $connection = 'auditing';

    protected $perPage = 50;

    protected $casts = ['execution_time' => 'datetime'];
}
