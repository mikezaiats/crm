<?php

namespace App\Models;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Staudenmeir\LaravelAdjacencyList\Eloquent\HasRecursiveRelationships;

class AppRelation extends Model
{
    use SoftDeletes;
    use TimezoneAware;
    use ActivityLog;
    use HasRecursiveRelationships;

    protected $guarded = ['id'];

    protected $perPage = 50;

    public function getParentKeyName()
    {
        return 'closer_app_id';
    }

    public function getLocalKeyName()
    {
        return 'child_app_id';
    }

    public function childApplication()
    {
        return $this->belongsTo(Application::class, 'child_app_id');
    }

    public function parentApplication()
    {
        return $this->belongsTo(Application::class, 'parent_app_id');
    }

    public function followerApplication()
    {
        return $this->belongsTo(Application::class, 'follower_app_id');
    }

    public function closerApplication()
    {
        return $this->belongsTo(Application::class, 'closer_app_id');
    }

    public function logs()
    {
        return $this->hasMany(AppRelationLog::class);
    }

    public function latestLog()
    {
        return $this->hasOne(AppRelationLog::class)->latestOfMany();
    }

    public function firstlLog()
    {
        return $this->hasOne(AppRelationLog::class)->oldestOfMany();
    }
}
