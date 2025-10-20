<?php

namespace App\Models;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ArchivedApplication extends Model
{
    use HasFactory;
    use SoftDeletes;
    use TimezoneAware;
    use ActivityLog;

    public static $reasons = [
        '0' => 'Inactive',
        '1' => 'By request',
    ];

    public static $retainable = [
        '0' => 'Non Retainable',
        '1' => 'Retainable',
    ];

    protected $guarded = ['id'];

    protected $perPage = 50;

    public function application()
    {
        return $this->belongsTo(Application::class);
    }

    public function statusApplication()
    {
        return $this->belongsTo(ApplicationStatusTag::class, 'application_status_tag_id');
    }
}
