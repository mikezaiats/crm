<?php

namespace App\Models;

use App\Models\Scopes\AppRelationLogScopes;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AppRelationLog extends Model
{
    use SoftDeletes;
    use AppRelationLogScopes;
    use HasFactory;
    use TimezoneAware;
    use ActivityLog;

    protected $guarded = ['id'];

    protected $perPage = 50;

    public function appRelation()
    {
        return $this->belongsTo(AppRelation::class);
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

    public function executedBy()
    {
        return $this->belongsTo(User::class, 'executed_by');
    }
}
