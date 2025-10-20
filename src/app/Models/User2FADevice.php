<?php

namespace App\Models;

use App\Models\Scopes\User2FADeviceScopes;

use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use App\Traits\TimezoneAware;
use Illuminate\Database\Eloquent\SoftDeletes;

class User2FADevice extends Model
{
    use ActivityLog;
    use User2FADeviceScopes;
    use TimezoneAware;
    use SoftDeletes;

    protected $guarded = ['id'];

    protected $perPage = 50;

    protected $table = 'user_2fa_devices';

    protected $casts = [
        'created_at' => 'datetime:Y-m-d',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
