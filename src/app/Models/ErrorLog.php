<?php

namespace App\Models;

use App\Models\Scopes\ErrorLogScopes;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ErrorLog extends Model
{
    use SoftDeletes;
    use ErrorLogScopes;
    use TimezoneAware;
    use ActivityLog;

    public static $statuses = [
        '0' => 'Pending',
        '1' => 'Resolved',
    ];

    protected $guarded = ['id'];

    protected $perPage = 50;

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function application()
    {
        return $this->belongsTo(Application::class);
    }
}
