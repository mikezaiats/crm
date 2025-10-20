<?php

namespace App\Models;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DailyAppWallet extends Model
{
    use SoftDeletes;
    use TimezoneAware;
    use ActivityLog;

    public const UPDATED_AT = null;

    protected $guarded = ['id'];

    protected $perPage = 50;

    public function currency()
    {
        return $this->belongsTo(Currency::class);
    }

    public function appWallet()
    {
        return $this->belongsTo(AppWallet::class);
    }
}
