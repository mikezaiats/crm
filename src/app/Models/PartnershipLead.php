<?php

namespace App\Models;

use App\Models\Scopes\PartnershipLeadScopes;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PartnershipLead extends Model
{
    use SoftDeletes;
    use PartnershipLeadScopes;
    use TimezoneAware;
    use ActivityLog;

    public static $statuses = [
        '0' => 'pending',
        '-1' => 'by mistake',
        '1' => 'proceed',
    ];

    public const TYPES = [
        'agent',
        'affiliate',
        'referral',
    ];

    protected $guarded = ['id'];

    protected $perPage = 50;

    public function comments()
    {
        return $this->morphMany(Comment::class, 'model');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getCommentUser()
    {
        return $this->user;
    }

    public function getCommentAccountableManager()
    {
        $accountableManager = null;

        $this->loadMissing([
            'user.application.appRelation.followerApplication.mainUser',
            'user.application.appRelation.closerApplication.mainUser',
        ]);

        $appRelation = $this->user->application->appRelation;

        if ($appRelation) {
            if ($appRelation->followerApplication) {
                $accountableManager = $appRelation->followerApplication->mainUser;
            } elseif ($appRelation->closerApplication) {
                $accountableManager = $appRelation->closerApplication->mainUser;
            }
        }

        return $accountableManager;
    }
}
