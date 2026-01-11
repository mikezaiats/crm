<?php

namespace App\Models;

use App\Models\Scopes\AppRelationCountryAssignScopes;

use App\Traits\ActivityLog;
use App\Traits\TimezoneAware;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AppRelationCountryAssign extends Model
{
    use SoftDeletes;
    use AppRelationCountryAssignScopes;
    use TimezoneAware;
    use ActivityLog;

    public static $assign_roles = [
        self::ASSIGN_ROLE_ACQUISITION,
        self::ASSIGN_ROLE_RETENTION,
    ];

    public const NUMBER_ASSIGNED_APPS = [
        'sr-retention-telesales' => 0,
        'jr-retention-telesales' => 1,
    ];

    public static $relation_types = [
        'exactly' => 'Exactly (All Match)',
        'contains' => 'Contains (Country Match)',
    ];

    public const ASSIGN_ROLE_RETENTION = 'retention';

    public const ASSIGN_ROLE_ACQUISITION = 'acquisition';

    protected $guarded = ['id'];

    protected $perPage = 50;

    protected $casts = [
        'country_ids' => 'array',
        'citizenship_ids' => 'array',
        'mt_group_ids' => 'array',
        'language_ids' => 'array',
        'application_ids' => 'array',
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

    private static function getAssignAttributeName($role)
    {
        return $role == self::ASSIGN_ROLE_ACQUISITION ? 'closer_app_id' : 'follower_app_id';
    }

    // get a sales user, when users does not have a referral and assign to an acquisition user based on country
    public static function autoAssignUserByCountry(
        $countryId,
        $assignRole,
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
            $closerAppId = null;

            // get the relation based on the country, assign role, entity, app type, citizenship and referral
            $relation = self::query()
                ->whereJsonContains('country_ids', (string) $countryId)
                ->where('assign_role', $assignRole)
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

            if ($relation) {
                // get active only
                $applicationIds = Application::query()
                     ->active()
                     ->whereIn('id', $relation->application_ids ?? [])
                     ->pluck('id')
                     ->toArray();

                if (!empty($applicationIds)) {
                    // round robin
                    if (count($applicationIds) > 1) {
                        $attributeName = self::getAssignAttributeName($assignRole);

                        $appRelations = DB::table('app_relations')
                             ->select('applications.id as application_id')
                             ->join('applications', 'applications.id', '=', 'app_relations.' . $attributeName)
                             ->whereNull(['applications.deleted_at', 'app_relations.deleted_at'])
                             ->leftJoin('disabled_applications', function ($join) {
                                 $join->on('disabled_applications.application_id', '=', 'applications.id')->whereNull('disabled_applications.deleted_at');
                             })
                             ->leftJoin('suspended_applications', function ($join) {
                                 $join->on('suspended_applications.application_id', '=', 'applications.id')->whereNull('suspended_applications.deleted_at');
                             })
                             ->whereNull('disabled_applications.application_id')
                             ->whereNull('suspended_applications.application_id')
                             ->whereIn('applications.id', $applicationIds)
                             ->orderBy('applications.id')
                             ->groupBy('app_relations.' . $attributeName)
                             ->pluck('application_id')
                             ->toArray();

                        $appRelations = array_values(array_unique($appRelations));

                        if (count($appRelations) > 0) {
                            $lastAcquisition = DB::table('app_relations')
                                 ->whereIn('closer_app_id', $appRelations)
                                 ->latest('id')
                                 ->first();

                            $lastAcquisitionId = $lastAcquisition->closer_app_id;

                            $index = array_search($lastAcquisitionId, $appRelations);
                            $closerAppId = $index !== false && $index < count($appRelations) - 1 ? $appRelations[$index + 1] : $appRelations[0];
                        } else {
                            $closerAppId = $relation->application_ids[0] ?? null;
                        }
                    } else {
                        $closerAppId = $relation->application_ids[0] ?? null;
                    }
                }

                $referralGroups = [
                    'referral_app_id' => $relation->parent_app_id ?? null,
                    'parent_app_id' => $closerAppId,
                    'group_ids' => $relation->mt_group_ids,
                ];
            }
        }

        return $referralGroups;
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
        $retentionApps = Application::query()->with('user', 'user.role')
            ->whereHas('user', function ($u) {
                $u->whereHas('role', function ($r) {
                    $r->whereIn('name', Role::$retention_assigned_roles);
                });
            })
            ->active()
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

            if (
                !static::isRetentionHasFullAssignApps(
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
        $appRelationsFollowers = DB::table('app_relations')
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

        return $appRelationsFollowers;
    }
}
