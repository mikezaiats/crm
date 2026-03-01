<?php

namespace App\Models;

use App\Models\Scopes\TicketScopes;

use App\Interfaces\CommentInterface;
use App\Traits\CustomPermissionTrait;
use App\Traits\IngotTrait;
use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class Ticket extends Model implements CommentInterface
{
    use SoftDeletes;
    use TicketScopes;
    use IngotTrait;
    use CustomPermissionTrait;
    use TimezoneAware;
    use ActivityLog;

    protected $guarded = ['id'];

    public const RATE_TRACK_START_DATE = '2023-10-01';

    public const MAX_TICKETS_NUMBER = 5;

    public const KPI_TICKET_HOUR = 96;

    public const KPI_TICKET_FIRST_RESPONSE_TIME = 1;

    private $total_hours_to_excete = null;

    public const CLOSED_STATUS = '1';

    public const INACTIVE_STATUS = '6';

    public const WAITING_STATUS = '2';

    public const UNDER_REVIEW_STATUS = '4';

    public static $statuses = [
        '0' => 'pending',
        '1' => 'closed',
        '2' => 'waiting_client_feedback',
        '3' => 'on_hold',
        '4' => 'under_review',
        '5' => 're_opended',
        '6' => 'in_active',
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

    protected $perPage = 50;

    protected $casts = ['deleted_at' => 'datetime'];

    protected static function booted(): void
    {
        static::deleting(function ($log) {
            $log->ticketConversations()->delete();
            $log->ticketLogs()->delete();
            $log->comments()->delete();
            $log->userTicketTags()->delete();
        });
    }

    public static function getTotalFollowUp($app_ids, $year, $month): array
    {
        return Ticket::select('follower_app_id', DB::raw('COUNT(DISTINCT(tickets.id)) as tickets_count'), DB::raw('COUNT(DISTINCT(comments.model_id)) as tickets_having_comments'))
            ->leftJoin('users', 'users.id', '=', 'tickets.user_id')
            ->leftJoin('applications', 'applications.id', '=', 'users.application_id')
            ->leftJoin('app_relations', 'app_relations.child_app_id', '=', 'applications.id')
            ->leftJoin('comments', function ($t) use ($app_ids) {
                $t->on('comments.model_id', '=', 'tickets.id')
                    ->leftJoin('users as usr', 'usr.id', '=', 'comments.admin_user_id')
                    ->leftJoin('applications as app', 'app.id', '=', 'usr.application_id')
                    ->where('comments.model_type', 'App\\Models\\Ticket')
                    ->whereIn('app.id', $app_ids);
            })
            ->whereIn('app_relations.follower_app_id', $app_ids)
            ->whereIn(DB::raw('MONTH(tickets.created_at)'), (array) $month)
            ->whereYear('tickets.created_at', $year)
            ->groupBy('app_relations.follower_app_id')
            ->get()
            ->keyBy('follower_app_id')
            ->toArray();
    }

    /**
     * Model relations
     */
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

    public function ticketConversations()
    {
        return $this->hasMany(TicketConversation::class);
    }

    public function firstTicketConversation()
    {
        return $this->hasOne(TicketConversation::class)->oldestOfMany();
    }

    public function latestTicketConversation()
    {
        return $this->hasOne(TicketConversation::class)->latestOfMany();
    }

    public function ticketLogs()
    {
        return $this->hasMany(TicketLog::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function closedBy()
    {
        return $this->hasOne(TicketLog::class)->where(function ($query) {
            $query->where('status', '1');
        })->orderBy('created_at', 'ASC');
    }

    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    public function subject()
    {
        return $this->belongsTo(ContactRequestSubject::class, 'subject_id');
    }

    public function ticketRate()
    {
        return $this->hasOne(TicketRate::class);
    }

    public function requestTicketRate()
    {
        return $this->whereDoesntHave('ticketRate')
            && $this->created_at >= self::RATE_TRACK_START_DATE
            && $this->status == self::CLOSED_STATUS;
    }

    public function openedCount()
    {
        return $this->ticketLogs->where('status', 5)->count();
    }

    public function userTicketTags()
    {
        return $this->hasMany(UserTicketTag::class);
    }

    public function firstAgentTicketConversation()
    {
        return $this->hasOne(TicketConversation::class)
            ->whereHas('user.role', function ($r) {
                $r->whereNotIn('name', Role::$client_roles);
            });
    }

    public function getExecutionTime()
    {
        $status = $this->status;

        switch ($status) {
            case self::CLOSED_STATUS:
            case self::INACTIVE_STATUS:
                $closed_at = $this->ticketLogs->where('status', '1')->first()?->created_at;

                $re_opened_at = $this->ticketLogs->where('status', '5')->sortByDesc('created_at')->first();

                if ($this->created_at->dayOfWeek == \Carbon\Carbon::SATURDAY// if order opened at saturday add day
                    ||
                    ($this->created_at->dayOfWeek == Carbon::FRIDAY && $this->created_at->hour >= 23 && $this->created_at->minute >= 30) // at friday after 11:30
                    ||
                    ($this->created_at->dayOfWeek == Carbon::SUNDAY && $this->created_at->hour <= 8 && $this->created_at->minute >= 30) // at sunday before 08:30
                ) {
                    if ($this->created_at->dayOfWeek == Carbon::SUNDAY) {
                        $ticket_created_at = $this->created_at->hour(8)->minute(30); // set date to be sunday at 8:30
                    } else {
                        $ticket_created_at = $this->created_at->next(Carbon::SUNDAY)->hour(8)->minute(30); // set date to be sunday at 8:30
                    }
                } else {
                    $ticket_created_at = $this->created_at;
                }

                if ($re_opened_at) {
                    $ticket_created_at = $re_opened_at->created_at;
                    $closed_at = $this->ticketLogs()
                        ->where('status', '1')
                        ->where('id', '>', $re_opened_at->id)->orderBy('id')->value('created_at');
                }

                $this->total_hours_to_excete = round($ticket_created_at->diffInHours($closed_at), 2);

                return sprintf(
                    '%s Hrs / %s Hrs',
                    $this->total_hours_to_excete,
                    self::KPI_TICKET_HOUR
                );

            case self::WAITING_STATUS:
            case self::UNDER_REVIEW_STATUS:
                $last_reply_at = $this->ticketConversations->whereNotNull('description')->last()?->created_at;

                if ($this->created_at->dayOfWeek == \Carbon\Carbon::SATURDAY// if order opened at saturday add day
                    ||
                    ($this->created_at->dayOfWeek == Carbon::FRIDAY && $this->created_at->hour >= 23 && $this->created_at->minute >= 30) // at friday after 11:30
                    ||
                    ($this->created_at->dayOfWeek == Carbon::SUNDAY && $this->created_at->hour <= 8 && $this->created_at->minute >= 30) // at sunday before 08:30
                ) {
                    if ($this->created_at->dayOfWeek == Carbon::SUNDAY) {
                        $ticket_created_at = $this->created_at->hour(8)->minute(30); // set date to be sunday at 8:30
                    } else {
                        $ticket_created_at = $this->created_at->next(Carbon::SUNDAY)->hour(8)->minute(30); // set date to be sunday at 8:30
                    }
                } else {
                    $ticket_created_at = $this->created_at;
                }

                $this->total_hours_to_excete = round($ticket_created_at->diffInHours($last_reply_at), 2);

                return sprintf(
                    '%s Hrs / %s Hrs',
                    $this->total_hours_to_excete,
                    self::KPI_TICKET_HOUR
                );

            default:
                return '-';
        }
    }

    public function satisfyingKpiCS()
    {
        if (isset($this->total_hours_to_excete)) {
            return $this->total_hours_to_excete <= self::KPI_TICKET_HOUR;
        }

        return false;
    }

    public function getFirstResponseTime(): string
    {
        $createdAt = $this->created_at?->copy();
        $firstResponseAt = $this->firstAgentTicketConversation?->created_at?->copy();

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
            self::KPI_TICKET_FIRST_RESPONSE_TIME
        );
    }

    public function satisfyingKpiFRT()
    {
        if ($this->total_minutes_to_exceed) {
            return $this->total_minutes_to_exceed <= self::KPI_TICKET_FIRST_RESPONSE_TIME * 60;
        }

        return false;
    }
}
