<?php

namespace App\Models;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MtAccountMamAttached extends Model
{
    use SoftDeletes;
    use TimezoneAware;
    use ActivityLog;

    protected $guarded = ['id'];

    protected $perPage = 50;

    public function mtAccount()
    {
        return $this->belongsTo(MtAccount::class);
    }

    public function mamAccount()
    {
        return $this->belongsTo(MtAccount::class, 'mam_account_id');
    }
}
