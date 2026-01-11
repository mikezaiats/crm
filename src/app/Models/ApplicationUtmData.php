<?php

namespace App\Models;

use App\Models\Scopes\ApplicationUtmDataScopes;

use App\Traits\ActivityLog;
use App\Traits\TimezoneAware;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ApplicationUtmData extends Model
{
    use SoftDeletes;
    use ApplicationUtmDataScopes;
    use TimezoneAware;
    use ActivityLog;

    protected $guarded = ['id'];

    protected $perPage = 50;

    protected $casts = [
        'utm_data' => 'array',
    ];

    public static $utm_attributes = [
        'utm_id',
        'utm_source',
        'utm_medium',
        'utm_term',
        'utm_campaign',
        'utm_content',
    ];

    public function application()
    {
        return $this->belongsTo(Application::class);
    }

    public function getTermAttribute()
    {
        return $this->utm_data['utm_term'] ?? null;
    }

    public function getSourceAttribute()
    {
        return $this->utm_data['utm_source'] ?? null;
    }

    public function getMediumAttribute()
    {
        return $this->utm_data['utm_medium'] ?? null;
    }

    public function getCampaignAttribute()
    {
        return $this->utm_data['utm_campaign'] ?? null;
    }

    public function getContentAttribute()
    {
        return $this->utm_data['utm_content'] ?? null;
    }
}
