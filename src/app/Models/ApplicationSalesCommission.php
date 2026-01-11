<?php

namespace App\Models;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ApplicationSalesCommission extends Model
{
    use HasFactory;
    use TimezoneAware;
    use ActivityLog;

    protected $guarded = ['id'];

    protected $apps_list = [];

    protected $perPage = 50;

    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }
}
