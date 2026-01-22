<?php

namespace App\Models;

use App\Models\Scopes\InternalNotificationScopes;

use Carbon\Carbon;
use App\Traits\ActivityLog;
use App\Traits\TimezoneAware;
use Illuminate\Database\Eloquent\SoftDeletes;

class InternalNotification extends TranslationModel
{
    use SoftDeletes;
    use InternalNotificationScopes;
    use TimezoneAware;
    use ActivityLog;

    protected $guarded = ['id'];

    protected $perPage = 50;

    protected $translatable = [
        'name' ,
        'description' ,
    ];

    protected $casts = [
        'websites' => 'array',
        'countries' => 'array',
    ];

    public static $statuses = [
        1 => 'Active',
        0 => 'Inactive',
    ];

    public function regulationEntity()
    {
        return  $this->belongsTo(RegulationEntity::class, 'entity_id');
    }

    public static function getActiveNotifications()
    {
        $today = Carbon::now()->format('Y-m-d');

        $user = auth()->user();

        $user->loadMissing('application.affiliateWebsite:id,regulation_entity_id');

        $countryId = $user?->country_id;

        $entityId = $user->application->affiliateWebsite?->regulation_entity_id;

        return self::query()
            ->translated()
            ->active()
            ->where('from_date', '<=', $today)
            ->where('to_date', '>=', $today)
            ->where(function ($query) use ($entityId) {
                $query->whereJsonContains('websites', ['all'])
                      ->orWhereJsonContains('websites', (string) $entityId);
            })
            ->where(function ($query) use ($countryId) {
                $query->whereJsonContains('countries', ['all'])
                      ->orWhereJsonContains('countries', (string) $countryId);
            })
            ->get()
            ->pluck('description')
            ->toArray();
    }
}
