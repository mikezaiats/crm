<?php

namespace App\Models;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class GroupTagCategory extends Model
{
    use HasFactory;
    use SoftDeletes;
    use TimezoneAware;
    use ActivityLog;

    protected $guarded = ['id'];

    public function mtGroup()
    {
        return $this->belongsTo(MtGroup::class, 'group_id');
    }

    public function groupTag()
    {
        return $this->belongsTo(GroupTag::class);
    }
}
