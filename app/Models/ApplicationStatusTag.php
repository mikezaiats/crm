<?php

namespace App\Models;

use App\Models\Scopes\ApplicationStatusTagScopes;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ApplicationStatusTag extends Model
{
    use HasFactory;
    use ApplicationStatusTagScopes;
    use SoftDeletes;
    use TimezoneAware;
    use ActivityLog;

    public static $statuses = [
        'disabled',
        'archived',
        'suspended',
    ];

    protected $guarded = ['id'];

    protected $perPage = 50;
}
