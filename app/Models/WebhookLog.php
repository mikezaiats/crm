<?php

namespace App\Models;

use App\Models\Scopes\WebhookLogScopes;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Model;

class WebhookLog extends Model
{
    use TimezoneAware;
    use WebhookLogScopes;
    use ActivityLog;

    protected $perPage = 50;

    protected $guarded = ['id'];
}
