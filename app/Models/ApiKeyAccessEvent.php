<?php

namespace App\Models;

use App\Models\Scopes\ApiKeyAccessEventScopes;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ApiKeyAccessEvent extends Model
{
    use SoftDeletes;
    use ApiKeyAccessEventScopes;
    use TimezoneAware;
    use ActivityLog;

    protected $guarded = ['id'];

    protected $casts = [
        'request' => 'array',
    ];

    protected $perPage = 50;

    public function apiKey()
    {
        return $this->belongsTo(ApiKey::class);
    }
}
