<?php

namespace App\Models;

use App\Models\Scopes\AppRelationCountryAssignScopes;

use App\Traits\ActivityLog;
use App\Traits\TimezoneAware;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;

class AppRelationCountryAssign extends Model
{
    use ActivityLog;
    use AppRelationCountryAssignScopes;
    use SoftDeletes;
    use TimezoneAware;

    public const NUMBER_ASSIGNED_APPS = [
        'sr-retention-telesales' => 0,
        'jr-retention-telesales' => 1,
    ];

    public static $relation_types = [
        'exactly' => 'Exactly (All Match)',
        'contains' => 'Contains (Country Match)',
    ];

    protected $guarded = ['id'];

    protected $perPage = 50;

    protected $casts = [
        'country_ids' => 'array',
        'citizenship_ids' => 'array',
        'language_ids' => 'array',
        'acquisition_app_ids' => 'array',
        'retention_app_ids' => 'array',
        'app_type_ids' => 'array',
        'entities' => 'array',
        'referral_ids' => 'array',
    ];

    public function parentApp()
    {
        return $this->belongsTo(Application::class, 'parent_app_id');
    }

    public static function getNumberAssignedApps($role): int
    {
        return static::NUMBER_ASSIGNED_APPS[$role] ?? 0;
    }

    // get a sales user, when users does not have a referral and assign to an acquisition user based on country
    public static function autoAssignUserByCountry(
        $countryId,
        $entityId = null,
        $appTypeId = null,
        $citizenshipId = null,
        $referral = null,
        $lang = null,
        $leadSource = null,
    ) {
        $referralGroups = [];

        if ($countryId) {
            $countryId = (string) $countryId;

            // get the relation based on the country, assign role, entity, app type, citizenship and referral
            $relation = self::query()
                ->whereJsonContains('country_ids', (string) $countryId)
                ->when($entityId, fn ($query) => $query->whereJsonContains('entities', (string) $entityId))
                ->when($appTypeId, fn ($query) => $query->whereJsonContains('app_type_ids', (string) $appTypeId))
                ->when($citizenshipId, fn ($query) => $query->whereJsonContains('citizenship_ids', (string) $citizenshipId))
                ->when($lang, fn ($query) => $query->whereJsonContains('language_ids', (string) $lang))
                ->when($leadSource, function ($query) use ($leadSource) {
                    $query->whereJsonContains('referral_ids', (string) $leadSource);
                }, function ($query) {
                    $query->where(function ($e) {
                        $organic_ids = Referral::query()->where('ref_code', 'organic')->value('id');
                        $e->whereNull('referral_ids')->orWhereJsonLength('referral_ids', 0)
                            ->when($organic_ids, fn ($q) => $q->orWhereJsonContains('referral_ids', (string) $organic_ids));
                    });
                })
                ->when($referral, function ($query) use ($referral) {
                    $query->where('parent_app_id', $referral);
                }, function ($query) {
                    $query->where(function ($referral) {
                        $referral->where(function ($e) {
                            $e->whereNull('parent_app_id')->where('relation_type', 'exactly');
                        });
                        $referral->orWhere('relation_type', 'contains');
                    });
                })
                ->orderBy('id', 'desc')
                ->first();

            if (!$relation) {
                return $referralGroups;
            }

            // Get acquisition and retention IDs using shared logic
            $acquisitionAppId = self::getRoundRobinManagerApp($relation->acquisition_app_ids, 'acquisition');

            $retentionAppId = self::getRoundRobinManagerApp($relation->retention_app_ids, 'retention');

            return [
                'referral_app_id' => $relation->parent_app_id ?? null,
                'acquisition' => [
                    'parent_app_id' => $acquisitionAppId,
                ],
                'retention' => [
                    'parent_app_id' => $retentionAppId,
                ],
            ];
        }

        return $referralGroups;
    }

    /**
     * Shared logic for round-robin assignment
     */
    private static function getRoundRobinManagerApp($appIds, $assignType)
    {
        if ($assignType == 'acquisition') {
            $field = 'closer_app_id';
        } else {
            $field = 'follower_app_id';
        }

        if (!is_array($appIds)) {
            $appIds = json_decode($appIds, true) ?? [];
        }

        if (empty($appIds)) {
            return;
        }

        // Only active applications
        $activeIds = Application::query()
            ->active()
            ->whereIn('id', $appIds)
            ->pluck('id')
            ->toArray();

        if (empty($activeIds)) {
            return;
        }

        if (count($activeIds) === 1) {
            return $activeIds[0];
        }

        // Round robin logic
        $appRelations = DB::table('app_relations')
            ->select('applications.id as application_id')
            ->join('applications', 'applications.id', '=', "app_relations.$field")
            ->whereNull(['applications.deleted_at', 'app_relations.deleted_at'])
            ->leftJoin('disabled_applications', function ($join) {
                $join->on('disabled_applications.application_id', '=', 'applications.id')
                    ->whereNull('disabled_applications.deleted_at');
            })
            ->leftJoin('suspended_applications', function ($join) {
                $join->on('suspended_applications.application_id', '=', 'applications.id')
                    ->whereNull('suspended_applications.deleted_at');
            })
            ->whereNull('disabled_applications.application_id')
            ->whereNull('suspended_applications.application_id')
            ->whereIn('applications.id', $activeIds)
            ->orderBy('applications.id')
            ->groupBy("app_relations.$field")
            ->pluck('application_id')
            ->toArray();

        $appRelations = array_values(array_unique($appRelations));

        if (empty($appRelations)) {
            return $activeIds[0];
        }

        $last = DB::table('app_relations')
            ->whereIn($field, $appRelations)
            ->latest('id')
            ->first();

        $lastId = $last?->closer_app_id;
        $index = array_search($lastId, $appRelations);

        return $index !== false && $index < count($appRelations) - 1
            ? $appRelations[$index + 1]
            : $appRelations[0];
    }

    public static function isRetentionHasFullAssignApps(int $numberOfApps, array $formattedRetentionApps, $lastRelations): bool
    {
        $lastFollower = $formattedRetentionApps[$lastRelations[0]->follower_app_id]['model'];

        while ($numberOfApps--) {
            $currentFollower = $formattedRetentionApps[$lastRelations[$numberOfApps]->follower_app_id]['model'];

            if ($currentFollower->id !== $lastFollower->id) {
                return false;
            }
        }

        return true;
    }

    public static function getAutoAssignIdForRetention()
    {
        $retentionApps = Application::query()->active()
            ->whereHas('user.role', function ($r) {
                $r->whereIn('name', Role::$retention_assigned_roles);
            })
            ->with('user.role')
            ->get();

        $retentionAppsMapped = [];
        $retentionIds = [];
        $counter = 0;
        foreach ($retentionApps as $relationApp) {
            $retentionAppsMapped[$relationApp->id] = [
                'model' => $relationApp,
                'index' => $counter,
            ];
            $retentionIds[$counter] = $relationApp->id;
            $counter++;
        }

        if (empty($retentionIds)) {
            return;
        }

        if (count($retentionIds) > 1) {
            $lastRelations = DB::table('app_relations')
                ->whereIn('follower_app_id', $retentionIds)
                ->whereNull('app_relations.deleted_at')
                ->latest('follower_updated_at')
                ->limit(max(self::NUMBER_ASSIGNED_APPS['sr-retention-telesales'], self::NUMBER_ASSIGNED_APPS['jr-retention-telesales']))
                ->get();
            $lastFollower = $retentionAppsMapped[$lastRelations[0]->follower_app_id]['model'];
            $role = $lastFollower->user[0]->role->name;

            if (!static::isRetentionHasFullAssignApps(
                static::getNumberAssignedApps($role),
                $retentionAppsMapped,
                $lastRelations
            )) {
                return $lastFollower->id;
            }

            $index = $retentionAppsMapped[$lastFollower->id]['index'] ?? false;
            if ($index !== false && $index < count($retentionIds) - 1) {
                return $retentionIds[$index + 1];
            }
        }

        return $retentionIds[0];
    }

    public static function getRelationParents($relation_app_ids, $type)
    {
        return DB::table('app_relations')
            ->select($type, DB::raw('COUNT(child_app_id) AS relations_count'))
            ->join('applications', function ($i) {
                $i->on('applications.id', '=', 'app_relations.child_app_id')
                    ->whereNull('applications.deleted_at');
            })
            ->leftJoin('disabled_applications', 'disabled_applications.application_id', '=', 'applications.id')
            ->leftJoin('suspended_applications', 'suspended_applications.application_id', '=', 'applications.id')
            ->whereNull('disabled_applications.application_id')
            ->whereNull('suspended_applications.application_id')
            ->where(function ($r) use ($relation_app_ids, $type) {
                $r->whereIn($type, $relation_app_ids);
            })
            ->groupBy($type)
            ->pluck('relations_count', $type)
            ->toArray();
    }
}
