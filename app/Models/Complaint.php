<?php

namespace App\Models;

use App\Models\Scopes\ComplaintScopes;

use App\Interfaces\CommentInterface;
use App\Traits\ActivityLog;
use App\Traits\CustomPermissionTrait;
use App\Traits\IngotTrait;
use App\Traits\TimezoneAware;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

class Complaint extends Model implements CommentInterface
{
    use SoftDeletes;
    use ComplaintScopes;
    use IngotTrait;
    use CustomPermissionTrait;
    use TimezoneAware;
    use ActivityLog;

    protected $guarded = ['id'];

    protected $perPage = 50;

    public const MAX_COMPLAINTS_NUMBER = 5;

    public const CLOSED_STATUS = '1';

    public const INACTIVE_STATUS = '6';

    public const WAITING_STATUS = '2';

    public const UNDER_REVIEW_STATUS = '4';

    public const KPI_COMPLAINT_FIRSTRESPONSETIME = 1;

    public static $statuses = [
        '0' => 'pending',
        '4' => 'under_review',
        '2' => 'waiting_client_feedback',
        '3' => 'on_hold',
        '6' => 'in_active',
        '5' => 're_opended',
        '1' => 'closed',
    ];

    public static $following_roles = [
        'admin',
        'ceo',
        'cco',
        'cto',
        'jr-customer-service',
        'sr-customer-service',
        'mg-customer-service',
        'moderator',
        'sales-manager',
        'sales',
        'telesales',
        'persian-acquisition',
        'persian-retention',
        'acquisition-telesales',
        'jr-retention-telesales',
        'sr-retention-telesales',
        'mg-retention',
        'telesales-manager',
        'mg-acquisition',
        'global-expansion',
        'market-strategy',
        'mg-dealing',
        'mg-internal-audit',
        'internal-audit',
        'mg-risk-management',
    ];

    public static $execution_roles = [
        'admin',
        'jr-customer-service',
        'sr-customer-service',
        'mg-customer-service',
    ];

    public static $cross_entities_roles = [
        'admin',
        'jr-customer-service',
        'sr-customer-service',
        'mg-customer-service',
    ];

    protected $casts = ['deleted_at' => 'datetime'];

    protected static function booted(): void
    {
        static::deleting(function ($log) {
            $log->complaintConversations()->delete();
            $log->complaintLogs()->delete();
            $log->comments()->delete();
            $log->userComplaintTags()->delete();
        });
    }

    public function comments()
    {
        return $this->morphMany(Comment::class, 'model');
    }

    public function viewers()
    {
        return $this->morphMany(PageView::class, 'viewable');
    }

    public function lastViewer()
    {
        return $this->morphOne(PageView::class, 'viewable')->latestOfMany();
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    public function closedBy()
    {
        return $this->hasOne(ComplaintLog::class)->where(function ($query) {
            $query->where('status', '1');
        })->orderBy('created_at', 'ASC');
    }

    public function subject()
    {
        return $this->belongsTo(ContactRequestSubject::class, 'subject_id');
    }

    public function complaintRate()
    {
        return $this->hasOne(ComplaintRate::class);
    }

    public function complaintConversations()
    {
        return $this->hasMany(ComplaintConversations::class);
    }

    public function userComplaintTags()
    {
        return $this->hasMany(UserComplaintTag::class);
    }

    public function complaintLogs()
    {
        return $this->hasMany(ComplaintLog::class);
    }

    public function firstComplaintConversation()
    {
        return $this->hasOne(ComplaintConversations::class)->oldestOfMany();
    }

    public function latestComplaintConversation()
    {
        return $this->hasOne(ComplaintConversations::class)->latestOfMany();
    }

    public function requestComplaintRate()
    {
        return $this->whereDoesntHave('complaintRate') && $this->status == self::CLOSED_STATUS;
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

    public function getCommentUser()
    {
        return $this->user;
    }

    public function firstAgentComplaintConversation()
    {
        return $this->hasOne(ComplaintConversations::class)->whereHas('user', function ($u) {
            $u->whereHas('role', function ($r) {
                $r->whereNotIn('name', Role::$client_roles);
            });
        });
    }

    public function getFirstResponseTime(): string
    {
        $createdAt = $this->created_at?->copy();
        $firstResponseAt = $this->firstAgentComplaintConversation?->created_at?->copy();

        if (!$createdAt || !$firstResponseAt) {
            return '-';
        }

        // Business start time: Sunday 08:30
        $businessStartHour = 8;
        $businessStartMinute = 30;

        // If ticket is created during the weekend/off-hours window, shift start time to Sunday 08:30
        $isSaturday = $createdAt->dayOfWeek === Carbon::SATURDAY;

        // Friday after 23:30 (incl.)
        $isLateFriday = $createdAt->dayOfWeek === Carbon::FRIDAY
            && ($createdAt->hour > 23 || ($createdAt->hour === 23 && $createdAt->minute >= 30));

        // Sunday before 08:30
        $isEarlySunday = $createdAt->dayOfWeek === Carbon::SUNDAY
            && ($createdAt->hour < $businessStartHour
                || ($createdAt->hour === $businessStartHour && $createdAt->minute < $businessStartMinute));

        $effectiveStartAt = $createdAt;

        if ($isSaturday || $isLateFriday || $isEarlySunday) {
            $effectiveStartAt = $createdAt->dayOfWeek === Carbon::SUNDAY
                ? $createdAt->setTime($businessStartHour, $businessStartMinute)
                : $createdAt->next(Carbon::SUNDAY)->setTime($businessStartHour, $businessStartMinute);
        }

        $total_minutes_to_exceed = round($effectiveStartAt->diffInMinutes($firstResponseAt), 2);
        $this->total_minutes_to_exceed = $total_minutes_to_exceed;

        return sprintf(
            '%s Mins / %s Hrs',
            $total_minutes_to_exceed,
            self::KPI_COMPLAINT_FIRSTRESPONSETIME
        );
    }

    public function satisfyingKpiFRT()
    {
        if ($this->total_minutes_to_exceed) {
            return $this->total_minutes_to_exceed <= self::KPI_COMPLAINT_FIRSTRESPONSETIME * 60;
        }

        return false;
    }
}
