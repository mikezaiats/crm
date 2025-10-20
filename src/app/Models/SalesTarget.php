<?php

namespace App\Models;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SalesTarget extends Model
{
    use HasFactory;
    use TimezoneAware;
    use ActivityLog;

    public const DEFAULT_TOTAL_CALLS_TARGET = 100;

    public const DEFAULT_TOTAL_DEPOSITS_JR_TARGET = 50000;

    public const DEFAULT_TOTAL_DEPOSITS_SR_TARGET = 150000;

    protected $guarded = ['id'];

    protected $perPage = 50;

    public function application()
    {
        return $this->belongsTo(Application::class);
    }
}
