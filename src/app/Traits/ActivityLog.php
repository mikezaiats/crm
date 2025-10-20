<?php

namespace App\Traits;

use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\Contracts\Activity;

trait ActivityLog
{
    use LogsActivity;

    private array $ignore = [
        'App\Models\AppParentRelation',
        'App\Models\DailyAppWallet',
        'App\Models\PageView',
        'App\Models\TrackAffiliateLink',
        'App\Models\ErrorLog',
        'App\Models\CommentLog',
        'App\Models\OrderLog',
        'App\Models\TransactionLog',
        'App\Models\AppOfferLog',
        'App\Models\PaymentMethodWebhookLog',
        'App\Models\WebhookLog',
        'App\Models\CronJobLog',
        'App\Models\ActionToClientLog',
        'App\Models\AppRelationLog',
        'App\Models\CampaignLead',
        'App\Models\TicketLog',
        'App\Models\ComplaintLog',
        'App\Models\FlagTypeLog',
        'App\Models\ManafActivityLog',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        if (!in_array(__CLASS__, $this->ignore)) {
            return LogOptions::defaults()
                ->logAll()
                ->logOnlyDirty()
                ->dontSubmitEmptyLogs()
                ->logExcept([
                    'updated_at',
                    'delated_at',
                ])
                ->useLogName(__CLASS__);
        } else {
            return LogOptions::defaults()->dontSubmitEmptyLogs();
        }
    }

    public function activities()
    {
        return $this->morphMany(\App\Models\ActivityLog::class, 'subject');
    }

    public function tapActivity(Activity $activity): void
    {
        $activity->ip_address = ip_address();
    }
}
