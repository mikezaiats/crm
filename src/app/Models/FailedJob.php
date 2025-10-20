<?php

namespace App\Models;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FailedJob extends Model
{
    use SoftDeletes;
    use TimezoneAware;
    use ActivityLog;

    public $timestamps = false;

    protected $guarded = ['id'];

    protected $perPage = 50;

    public function getPayload()
    {
        $payload = json_decode($this->payload);

        return unserialize($payload['data']['command']);
    }

    public function getPayloadDisplayName()
    {
        $payload = json_decode($this->payload);
        if ($payload && $payload->displayName) {
            return $payload->displayName ?? [];
        }
    }
}
