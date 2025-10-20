<?php

namespace App\Models;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Job extends Model
{
    use SoftDeletes;
    use TimezoneAware;
    use ActivityLog;

    public const UPDATED_AT = null;

    protected $guarded = ['id'];

    protected $perPage = 50;

    public function getPayloadDisplayName()
    {
        $payload = json_decode($this->payload);
        if ($payload && $payload->displayName) {
            return $payload->displayName ?? [];
        }
    }
}
