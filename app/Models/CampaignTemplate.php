<?php

namespace App\Models;

use App\Models\Scopes\CampaignTemplateScopes;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\SoftDeletes;

class CampaignTemplate extends BaseModel
{
    use SoftDeletes;
    use CampaignTemplateScopes;
    use TimezoneAware;
    use ActivityLog;

    protected $guarded = ['id'];

    public $types = [
        1 => 'register',
        2 => 'contact_us',
    ];

    protected $perPage = 50;
}
