<?php

namespace App\Models;

use App\Models\Scopes\SessionScopes;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Model;

class Session extends Model
{
    use TimezoneAware;
    use SessionScopes;
    use ActivityLog;

    public const VISITOR_TYPES = [
        'users',
        'visitor',
    ];

    public $timestamps = false;

    protected $guarded = ['id'];

    protected $casts = [
        'last_activity' => 'datetime',
        'id' => 'string',
    ];

    protected $perPage = 50;

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
