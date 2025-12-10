<?php

namespace App\Models;

use App\Models\Scopes\AccountFormScopes;

use App\Traits\IngotTrait;
use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Fluent;

class AccountForm extends TranslationModel
{
    use SoftDeletes;
    use AccountFormScopes;
    use IngotTrait;
    use TimezoneAware;
    use ActivityLog;

    public static $visibility = [
        0 => 'invisible',
        1 => 'visible',
    ];

    protected $guarded = ['id'];

    protected $translatable = [
        'name',
        'file',
    ];

    protected $perPage = 50;

    public static $userEsignCutOff = '2024-01-01';

    public function AccountFormCategory()
    {
        return $this->belongsTo(AccountFormCategory::class);
    }

    public function versions(): HasMany
    {
        return $this->hasMany(AccountFormVersion::class, 'account_form_id');
    }

    public function getAffectedUsers($releaseDate = null, $lang = 'en', array $filters = [])
    {
        $websites = json_decode($this?->websites, true);
        $countries = json_decode($this?->countries, true);
        $filters = new Fluent($filters);

        $affected_users = User::query()
            ->when(!blank($filters['app_types']), function ($query) use ($filters) {
                return $query->whereHas('application', function ($applicationQuery) use ($filters) {
                    $applicationQuery->active()->whereIn('app_type_id', $filters['app_types']);
                });
            }, function ($query) {
                return $query->whereHas('application', function ($applicationQuery) {
                    $applicationQuery->active();
                    $applicationQuery->whereHas('appType', function ($appTypeQuery) {
                        $appTypeQuery->whereIn('name', AppType::$registrable);
                    });
                });
            })
            ->when(!blank($websites), function ($query) use ($websites, $lang) {
                return $query->whereHas('application', function ($applicationQuery) use ($websites, $lang) {
                    $applicationQuery->whereHas('mainUser', function ($mainUserQuery) use ($lang) {
                        $mainUserQuery->whereRelation('language', 'abbreviation', strtolower($lang));
                    })->whereIn('affiliate_website_id', $websites);
                });
            })
            ->when(!blank($countries) && !in_array('all', $countries), function ($query) use ($countries) {
                return $query->whereIn('country_id', $countries);
            })
            ->when($releaseDate, function ($query) use ($releaseDate) {
                return $query->where('created_at', '<=', $releaseDate);
            })
            ->when($filters['from_date'], function ($query) use ($filters) {
                return $query->whereDate('created_at', '>=', $filters['from_date']);
            })
            ->when($filters['to_date'], function ($query) use ($filters) {
                return $query->whereDate('created_at', '<=', $filters['to_date']);
            })
            ->whereHas('role', function ($query) {
                $query->whereIn('name', Role::$client_roles);
            })
            ->with(['language', 'application.affiliateWebsite'])
            ->get();

        return $affected_users;
    }

    public static function getLegalForms($keys = [])
    {
        $currentAffiliateId = site_current()?->id;

        if (!$keys) {
            $keys = [
                // expo
                'expo-ib-offer',
                'expo-ib-offer-agent',
                // old
                'ib-agreement',
                'client-referral-agreement-ae',
                'terms-and-conditions',
                'privacy-policy',
                'client-service-agreement',
                'best-execution-policy',
            ];
        }

        return self::query()
            ->translated()
            ->whereIn('key', (array) $keys)
            ->where(function (Builder $query) use ($currentAffiliateId) {
                $query->whereJsonContains('websites', ['all'])
                    ->orWhereJsonContains('websites', (string) $currentAffiliateId);
            })
            ->get()
            ->pluck('file', 'key')
            ->toArray();
    }
}
