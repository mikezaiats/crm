<?php

namespace App\Models;

use App\Interfaces\CommentInterface;
use App\Models\Scopes\OrderScopes;
use App\Traits\ActivityLog;
use App\Traits\CustomPermissionTrait;
use App\Traits\IngotTrait;
use App\Traits\TimezoneAware;
use Carbon\Carbon;
use Carbon\CarbonInterval;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model implements CommentInterface
{
    use SoftDeletes;
    use OrderScopes;
    use IngotTrait;
    use CustomPermissionTrait;
    use TimezoneAware;
    use ActivityLog;

    private $total_minutes_to_excete = 0;

    protected $guarded = ['id'];

    protected $perPage = 50;

    public static $statuses = [
        '0' => 'pending',
        '1' => 'approved',
        '-1' => 'rejected',
        '-2' => 'canceled',
    ];

    public const KPI_ORDER_MINUTES = 40;

    public const KPI_ORDER_HOURS = 14;

    public const STATUS_PENDING = '0';

    public const STATUS_APPROVED = '1';

    public const STATUS_REJECTED = '-1';

    public static $hidden_orders = ['compliance_review'];

    public static $card_type = ['standard', 'world'];

    public static $cs_orders_kpis = [
        'application_verification' => 'application_verification',
        'update_profile_documents' => 'update_profile_documents',
        'update_profile_information' => 'update_profile_information',
        'complete_ib_offer' => 'complete_ib_offer',
        'join_partnership_program' => 'join_partnership_program',
        'become_wholesale' => 'become_wholesale',
    ];

    public static $following_roles = [
        'admin',
        'ceo',
        'cco',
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
    
    public static $allowed_related_roles = [
        'hedging',
        'sr-bo-admin',
        'jr-bo-admin',
    ];

    protected $casts = ['extra_data' => 'array'];

    protected static function booted(): void
    {
        static::deleting(function ($order) {
            $order->orderLog()->delete();
            $order->comments()->delete();
            $order->viewers()->delete();
            $order->temporaryData()->delete();
        });
    }

    public function executedBy()
    {
        return $this->belongsTo(User::class, 'executed_by');
    }

    public function executedAt()
    {
        return $this->hasOne(OrderLog::class)->where('status', '!=', self::STATUS_PENDING)->latest('created_at');
    }

    public function comments()
    {
        return $this->morphMany(Comment::class, 'model');
    }

    public function getCommentAccountableManager()
    {
        $accountableManager = null;

        $this->loadMissing([
            'application.appRelation.followerApplication.mainUser',
            'application.appRelation.closerApplication.mainUser'
        ]);

        $appRelation = $this->application->appRelation;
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

    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function application()
    {
        return $this->belongsTo(Application::class);
    }

    public function mtAccount()
    {
        return $this->belongsTo(MtAccount::class);
    }

    public function orderLog()
    {
        return $this->hasMany(OrderLog::class);
    }

    public function firstOrderLog()
    {
        return $this->hasOne(OrderLog::class)->oldestOfMany();
    }

    public function temporaryData()
    {
        return $this->hasOne(TemporaryData::class, 'order_id', 'id')->withTrashed();
    }

    public function tempAssign()
    {
        return $this->belongsTo(TemporaryAssignedLead::class, 'from_id');
    }

    public function orderType()
    {
        return $this->belongsTo(OrderType::class);
    }

    public function emailTag()
    {
        return $this->belongsTo(EmailTag::class);
    }

    public function viewers()
    {
        return $this->morphMany(PageView::class, 'viewable');
    }

    public function lastViewer()
    {
        return $this->morphOne(PageView::class, 'viewable')->latestOfMany();
    }

    public function getExecutionTime()
    {
        $order_type = $this->orderType->key;
        $created_date = $this->created_at;
        switch ($order_type) {
            case 'application_verification':
            case 'update_profile_documents':
            case 'update_profile_information':
            case 'complete_ib_offer':
            case 'become_wholesale':
            case 'join_partnership_program':
                $log = $this->orderLog->where('status', 1)->first();
                if ($log && ($log->created_at->dayOfWeek == Carbon::SATURDAY || $log->created_at->dayOfWeek == Carbon::FRIDAY && $log->created_at->hour >= 23 && $log->created_at->minute > 30 || $log->created_at->dayOfWeek == Carbon::SUNDAY && $log->created_at->hour <= 8 && $log->created_at->minute < 30)) {
                    if ($log->created_at->dayOfWeek == Carbon::SUNDAY) {
                        $log->created_at = $log->created_at->hour(8)->minute(30);
                        // set date to be sunday at 8:30
                    } else {
                        $log->created_at = $log->created_at->next(Carbon::SUNDAY)->hour(8)->minute(30);
                        // set date to be sunday at 8:30
                    }
                }
                if ($created_date->dayOfWeek == Carbon::SATURDAY || $created_date->dayOfWeek == Carbon::FRIDAY && $created_date->hour >= 23 && $created_date->minute > 30 || $created_date->dayOfWeek == Carbon::SUNDAY && $created_date->hour <= 8 && $created_date->minute < 30) {
                    if ($this->created_at->dayOfWeek == Carbon::SUNDAY) {
                        $created_date = $this->created_at->hour(8)->minute(30);
                        // set date to be sunday at 8:30
                    } else {
                        $created_date = $this->created_at->next(Carbon::SUNDAY)->hour(8)->minute(30);
                        // set date to be sunday at 8:30
                    }
                }
                if (in_array($order_type, [
                    'complete_ib_offer',
                    'join_partnership_program',
                    'become_wholesale',
                ])) {
                    $this->total_hours_to_excete = Carbon::parse($log?->created_at ?? $created_date)->diffInHours($created_date);

                    return Carbon::parse($log?->created_at ?? $created_date)->diffInHours($created_date) . '/' . self::KPI_ORDER_HOURS . ' hrs';
                } else {
                    $this->total_minutes_to_excete = Carbon::parse($log?->created_at ?? $created_date)->diffInMinutes($created_date);

                    return Carbon::parse($log?->created_at ?? $created_date)->diff($created_date)->format('%h Hrs. %i Mins.') . '/' . self::KPI_ORDER_MINUTES . ' mins';
                }
                // no break
            case 'update_financial_information':
                return '-';
            default:
                return Carbon::parse($created_date)->diff($this->updated_at)->format('%h Hrs. %i Mins.');
        }
    }

    public function satisfyingKpiCS()
    {
        if (!in_array(self::$statuses[$this->status], ['pending']) && isset(self::$cs_orders_kpis[$this->orderType->key])) {
            if (in_array($this->orderType->key, [
                'complete_ib_offer',
                'join_partnership_program',
                'become_wholesale',
            ])) {
                return $this->total_hours_to_excete <= self::KPI_ORDER_HOURS;
            }

            return $this->total_hours_to_excete <= self::KPI_ORDER_MINUTES;
        }
    }

    public function getPaymentGateway()
    {
        return PaymentGateway::query()->where('id', $this->extra_data['data']['payment_gateway_id'])->first();
    }

    public static function offers($user_ids, $period, $time_filter)
    {
        $period = Carbon::parse($period);

        $orders = Order::query()
        ->with('orderType', 'orderLog')
        ->whereIn('executed_by', array_keys($user_ids))
        ->whereHas('orderLog')
        ->whereRaw('WEEKDAY(created_at) NOT IN (5,6)')
        ->whereHas('orderType', function ($t) {
            $t->where('key', 'complete_ib_offer');
        })
        ->orderBy('orders.id');

        if ($time_filter == 'daily') {
            $orders = $orders->whereDate('created_at', $period);
        } elseif ($time_filter == 'weekly') {
            $orders = $orders->whereDate('created_at', '<=', $period->format('Y-m-d'))->whereDate('created_at', '>=', $period->subWeek()->format('Y-m-d'));
        } elseif ($time_filter == 'monthly') {
            $orders = $orders->whereDate('created_at', '<=', $period->format('Y-m-d'))->whereDate('created_at', '>=', $period->subMonth()->format('Y-m-d'));
        }
        $orders = $orders->get()->groupBy('executed_by');

        // init array of the result
        $all_users_times = collect();
        // loop through risk users to assign each one orders
        foreach ($user_ids as $id => $user) {
            $user_orders = isset($orders[$id]) ? $orders[$id] : [];
            if (count($user_orders) < 0) {
                continue;
            } else {
                $order_times = [];
                foreach ($user_orders as $user_order) {
                    $order_logs = $user_order->OrderLog()->whereHas('role', function ($r) {
                        $r->whereIn('name', Role::$partnership);
                    })->get();
                    if (count($order_logs) < 2) {
                        continue;
                    }
                    foreach ($order_logs as $order_log) {
                        $next = $order_logs->where('status', '!=', self::STATUS_PENDING)->where('created_at', '>', $order_log->created_at)->first();
                        if ($next) {
                            $diff = Carbon::parse($next->created_at)->diffInSeconds($user_order->created_at);
                            // to dont push same value
                            if (!in_array($diff, $order_times, true)) {
                                $order_times[] = $diff;
                            }
                        }
                    }
                }
                $user_times = [];
                $user_times['user_id'] = $id;
                $user_times['min_complete_ib_offer'] = $order_times ? CarbonInterval::seconds(min($order_times))->cascade()->forHumans(null, true) : '_';
                $user_times['max_complete_ib_offer'] = $order_times ? CarbonInterval::seconds(max($order_times))->cascade()->forHumans(null, true) : '_';
                $user_times['avg_complete_ib_offer'] = $order_times ? CarbonInterval::seconds(array_sum($order_times) / count($order_times))->cascade()->forHumans(null, true) : '_';
                $user_times['complete_ib_offer_tickets'] = count($user_orders);
                $all_users_times[$user_times['user_id']] = $user_times;
            }
        }

        return $all_users_times;
    }
}
