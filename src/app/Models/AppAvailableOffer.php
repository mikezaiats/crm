<?php

namespace App\Models;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class AppAvailableOffer extends Model
{
    use HasFactory;
    use SoftDeletes;
    use TimezoneAware;
    use ActivityLog;

    protected $guarded = ['id'];

    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    public function appOffer(): BelongsTo
    {
        return $this->belongsTo(AppOffer::class);
    }

    public function appOfferScenarioGroup(): BelongsTo
    {
        return $this->belongsTo(AppOfferScenarioGroup::class);
    }

    public function mtGroups()
    {
        # multiple links
        $user_entity = auth()->user()?->application?->affiliateWebsite?->regulation_entity_id;
        if ($this->appOfferScenarioGroup) {
            $scenarios = $this->appOfferScenarioGroup->offerScenarioGroup->offerScenarios()
                ->whereHas('mtGroup', function ($mt_group) use ($user_entity) {
                    $mt_group->whereHas('affiliateWebsite', function ($website) use ($user_entity) {
                        $website->whereHas('regulationEntity', function ($entity) use ($user_entity) {
                            $entity->where('id', $user_entity);
                        });
                    });
                });
            $mt_group_ids = $scenarios->pluck('mt_group_id')->toArray();
        } else {
            $offer_scenario_groups = $this->appOffer->appOfferScenarioGroups()->pluck('offer_scenario_group_id');
            $mt_group_ids = OfferScenario::query()->whereIn('offer_scenario_group_id', $offer_scenario_groups)
                ->whereHas('mtGroup', function ($mt_group) use ($user_entity) {
                    $mt_group->whereHas('affiliateWebsite', function ($website) use ($user_entity) {
                        $website->whereHas('regulationEntity', function ($entity) use ($user_entity) {
                            $entity->where('id', $user_entity);
                        });
                    });
                })->pluck('mt_group_id')->toArray();
        }

        return $mt_group_ids;
    }

    public function availableScenarios()
    {
        $user_entity = $this->application->affiliateWebsite?->regulation_entity_id;

        if ($this->appOfferScenarioGroup) {
            $scenarios = $this->appOfferScenarioGroup->offerScenarioGroup->offerScenarios()
                ->whereHas('mtGroup', function ($mt_group) use ($user_entity) {
                    $mt_group->whereHas('affiliateWebsite', function ($website) use ($user_entity) {
                        $website->whereHas('regulationEntity', function ($entity) use ($user_entity) {
                            $entity->where('id', $user_entity);
                        });
                    });
                })->get();
        } else {
            $offer_scenario_groups = $this->appOffer->appOfferScenarioGroups()->pluck('offer_scenario_group_id');
            $scenarios = OfferScenario::query()->whereIn('offer_scenario_group_id', $offer_scenario_groups)
                ->whereHas('mtGroup', function ($mt_group) use ($user_entity) {
                    $mt_group->whereHas('affiliateWebsite', function ($website) use ($user_entity) {
                        $website->whereHas('regulationEntity', function ($entity) use ($user_entity) {
                            $entity->where('id', $user_entity);
                        });
                    });
                })->get();
        }

        return $scenarios;
    }
}
