<?php

namespace App\Models;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class MtTag extends BaseModel
{
    use HasFactory;
    use SoftDeletes;
    use TimezoneAware;
    use ActivityLog;

    public static $types = [
        'deposit',
        'withdraw',
        'refund',
    ];

    protected $guarded = ['id'];

    protected $perPage = 50;
}
