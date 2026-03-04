<?php

namespace App\Models;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;

class MtGroupForward extends BaseModel
{
    use TimezoneAware;
    use ActivityLog;

    protected $guarded = ['id'];

    protected $perPage = 50;

    public function oldMtGroup()
    {
        return $this->belongsTo(MtGroup::class, 'old_mt_group_id');
    }

    public function newMtGroup()
    {
        return $this->belongsTo(MtGroup::class, 'new_mt_group_id');
    }
}
