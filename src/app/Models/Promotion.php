<?php

namespace App\Models;

use Throwable;
use App\Traits\ActivityLog;
use App\Traits\TimezoneAware;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Promotion extends TranslationModel
{
    use SoftDeletes;
    use TimezoneAware;
    use ActivityLog;

    protected $guarded = ['id'];

    protected $perPage = 50;

    protected $translatable = [
        'name' ,
        'description' ,
        'brief_description',
        'terms_and_conditions'
    ];

    protected $casts = [
        'websites' => 'array',
        'citizenship' => 'array',
        'excluded_citizenship' => 'array',
        'countries' => 'array',
        'mt_groups' => 'array',
        'agent_app_ids' => 'array',
        'enabled_by_default' => 'boolean',
        'filters' => 'array',
    ];

    public static function boot()
    {
        parent::boot();

        static::deleting(function ($model) {
            $model->userPromotions()->delete();
        });
    }

    public function userPromotions()
    {
        return $this->hasMany(UserPromotion::class);
    }

    public function regulationEntity()
    {
        return  $this->belongsTo(RegulationEntity::class, 'entity_id');
    }

    public function applications(): BelongsToMany
    {
        return $this->belongsToMany(
            Application::class,
            'application_promotion',
            'promotion_id',
            'application_id'
        )->withTimestamps();
    }

    public function mtGroups()
    {
        return MtGroup::query()->whereIn('id', ($this->mt_groups ?? []))->get();
    }

    public function tradingPlatforms()
    {
        return TradingPlatform::query()->whereIn('id', $this->mtGroups()->pluck('trading_platform_id'))->get();
    }

    public function isRetailOnly()
    {
        return $this->filters && array_key_exists('retail_only', $this->filters);
    }

    public function isMtAccountLimit()
    {
        return $this->filters && array_key_exists('mt_account_limit', $this->filters);
    }

    public function isAfterDeposit()
    {
        return $this->filters && array_key_exists('after_deposit', $this->filters);
    }

    public function isNotTraded()
    {
        return $this->filters && array_key_exists('not_traded', $this->filters);
    }

    public static function getAvailablePromotionsPerApp($promotion_id = null, $withDisabled = false, $user = null)
    {
        try {
            if (!$user) {
                $user = auth()->user();
            }

            $user = $user->loadMissing([
                'application.affiliateWebsite:id,regulation_entity_id',
                'application.enabledPromotions',
                'application.appRelation.parentApplication.appType:id,name',
                'application.appType:id,name',
            ]);

            $query = Promotion::query();

            $is_retail = true;
            $application = $user->application;
            $total_deposits = $application->total_deposit;
            $regulation_entity_id = $application->affiliateWebsite?->regulation_entity_id;
            $userPromotions = $application->enabledPromotions?->pluck('id')?->toArray();
            $is_traded = !blank($application->lastTradedAt());

            $parent_app_id = $application?->appRelation?->parent_app_id;
            if ($parent_app_id) {
                // Check if the parent application is a retail application

                $is_retail = !in_array($application->appRelation?->parentApplication?->appType->name, AppType::$partnerAppTypes);
            }

            if (in_array($application->appType->name, AppType::$partnerAppTypes)) {
                $is_retail = false;
            }

            // Apply filters based on user's details
            $query
                ->translated()
                ->when($promotion_id, function ($d) use ($promotion_id) {
                    $d->where('id', $promotion_id);
                })
                ->where('entity_id', (string) $regulation_entity_id)
                ->where(function ($q) use ($user) {
                    $q->whereJsonContains('countries', (string) $user->country_id);
                    if ($user->citizenship_id) {
                        $q->orWhereJsonContains('citizenship', (string) $user->citizenship_id);
                    }
                })
                ->where(function ($q) use ($total_deposits, $is_traded) {
                    $q->whereJsonLength('filters', 0);
                    $q->orWhere(function ($q) use ($total_deposits, $is_traded) {
                        $q->whereRaw('CASE WHEN JSON_CONTAINS(filters, \'{"after_deposit": "1"}\') THEN ? ELSE 1 END', [1]);
                        $q->whereRaw('CASE
                    WHEN JSON_UNQUOTE(JSON_EXTRACT(filters, \'$.amount\')) IS NOT NULL
                    THEN CAST(JSON_UNQUOTE(JSON_EXTRACT(filters, \'$.amount\')) AS UNSIGNED) <= ?
                    ELSE 1
                    END', [$total_deposits]);
                        $q->whereRaw('CASE WHEN JSON_CONTAINS(filters, \'{"not_traded": "1"}\') THEN ? ELSE 1 END', [!$is_traded]);
                    });
                })
                ->where(function ($q) use ($is_retail) {
                    $q->whereRaw('CASE WHEN JSON_CONTAINS(filters, \'{"retail_only": "1"}\') THEN ? ELSE 1 END', [$is_retail]);
                })
                ->where(function ($query) use ($user, $parent_app_id) {
                    $query->where(function ($q) use ($parent_app_id) {
                        $q->whereNull('agent_app_ids')->orWhereJsonContains('agent_app_ids', (string) $parent_app_id);
                    })
                    ->where(function ($q) use ($user) {
                        $q->whereNull('excluded_citizenship')->orWhereRaw('? not in (json_extract(excluded_citizenship, \'$\'))', [(string) $user->citizenship_id]);
                    });
                })
                ->when(!$promotion_id, function ($d) use ($userPromotions, $withDisabled) {
                    $d->when($withDisabled, function ($d) use ($userPromotions) {
                        $d->where('enabled_by_default', 0)->whereNotIn('id', $userPromotions);
                    }, function ($d) use ($userPromotions) {
                        $d->where('enabled_by_default', 1)->orWhereIn('id', $userPromotions);
                    });
                });

            return $promotion_id ? $query->first() : $query->get();
        } catch (Throwable $e) {
            return $promotion_id ? null : collect();
        }
    }
}
