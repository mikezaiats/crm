<?php

namespace App\Models;

use App\Models\Scopes\CronjobConfigurationScopes;

use App\Traits\ActivityLog;
use App\Traits\TimezoneAware;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CronjobConfiguration extends Model
{
    use SoftDeletes;
    use CronjobConfigurationScopes;
    use TimezoneAware;
    use ActivityLog;

    protected $guarded = ['id'];

    protected $casts = [
        'is_active' => 'boolean',
        'created_at' => 'datetime:Y-m-d H:i:s',
        'updated_at' => 'datetime:Y-m-d H:i:s',
    ];

    protected $perPage = 50;
}
