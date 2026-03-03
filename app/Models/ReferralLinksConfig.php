<?php

namespace App\Models;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ReferralLinksConfig extends BaseModel
{
    use HasFactory;
    use TimezoneAware;
    use ActivityLog;

    public static $link_types = [
        '0' => 'Multiple',
        '1' => 'Single',
    ];

    protected $guarded = ['id'];

    public function application()
    {
        return $this->belongsTo(Application::class);
    }
}
