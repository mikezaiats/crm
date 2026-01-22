<?php

namespace App\Models;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;

class AppOffer extends Model
{
    use HasFactory;
    use SoftDeletes;
    use TimezoneAware;
    use ActivityLog;

    protected $apps_list = [];

    protected $casts = [
        'trading_platform_ids' => 'array'
    ];

    protected $perPage = 50;

    public static array $OFFER_STATUS = [
        self::STATUS_INCOMPLETE => 'In-complete',
        self::STATUS_PENDING => 'Pending',
        self::STATUS_APPROVED => 'Approved',
        self::STATUS_NOT_APPROVED => 'Not Approved',
        self::STATUS_DEACTIVATED => 'Deactivated',
    ];

    public static array $COMMISSION_MODELS = [
        self::MODEL_FIXED_PERCENT => self::MODEL_FIXED_PERCENT,
        self::MODEL_SHARED_COMMISSION => self::MODEL_SHARED_COMMISSION
    ];

    public const STATUS_NOT_APPROVED = -1;

    public const STATUS_INCOMPLETE = 0;

    public const STATUS_APPROVED = 1;

    public const STATUS_PENDING = 2;

    public const STATUS_DEACTIVATED = 3;

    public const COMMISSION_MAX_LEVELS = 2 ;

    public const COMMISSION_PERCENT = 10 ;

    public const MODEL_FIXED_PERCENT = 'fixed_percent' ;

    public const MODEL_SHARED_COMMISSION = 'shared_commission';

    protected $guarded = ['id'];

    public const CATEGORIZATION_TYPE_MANUAL = 'manual';

    public const CATEGORIZATION_TYPE_AUTOMATIC = 'automatic';

    public const NONE_CATEGORIZED = 'none';

    public static array $CATEGORIZATION_TYPES = [
        self::NONE_CATEGORIZED => self::NONE_CATEGORIZED,
        self::CATEGORIZATION_TYPE_AUTOMATIC => self::CATEGORIZATION_TYPE_AUTOMATIC,
        self::CATEGORIZATION_TYPE_MANUAL => self::CATEGORIZATION_TYPE_MANUAL,
    ];

    public function getScenarioGroupsAttribute()
    {
        return $this->appOfferScenarioGroups
            ->pluck('OfferScenarioGroup.name')
            ->implode(',');
    }

    public function OfferTerms(): BelongsTo
    {
        return $this->belongsTo(OfferTerm::class, 'offer_terms_id');
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function terms()
    {
        $offer_scenario_group_ids = $this->appOfferScenarioGroups()->pluck('offer_scenario_group_id')->toArray();
        $scenario_groups = OfferScenarioGroup::query()->whereIn('id', $offer_scenario_group_ids);
        $default_terms = $scenario_groups->whereHas('defaultTerms')->first();
        $custom_terms = $scenario_groups->whereNotNull('custom_terms')->pluck('custom_terms')->toArray();
        $terms = null ;
        if ($default_terms) {
            $terms = $default_terms->defaultTerms->text;
        }
        foreach ($custom_terms as $custom_term) {
            $terms .= $custom_term;
        }

        return $terms;
    }

    public function agentCategory(): BelongsTo
    {
        return $this->belongsTo(AgentCategory::class);
    }

    public function platformsNames()
    {
        if ($this->trading_platform_ids) {
            return implode(', ', (array) $this->platforms()->pluck('name')->toArray());
        }
    }

    public function platforms()
    {
        if ($this->trading_platform_ids) {
            return TradingPlatform::query()->whereIn('id', $this->trading_platform_ids)->get();
        }
    }

    public function registeredUsers()
    {
        if ($this->application->referralLinksConfig?->type == 1) {
            return $this->hasMany(AppAvailableOffer::class)->count();
        }

        return $this->hasManyThrough(AppAvailableOffer::class, AppOfferScenarioGroup::class)->count();
    }

    public function singleRegisteredUsers(): HasMany
    {
        return $this->hasMany(AppAvailableOffer::class);
    }

    public function multipleRegisteredUsers(): HasManyThrough
    {
        return $this->hasManyThrough(AppAvailableOffer::class, AppOfferScenarioGroup::class);
    }

    public function IbOfferScenario(): HasMany
    {
        return $this->hasMany(IbOfferScenario::class);
    }

    public function ScenarioGroups(): HasMany
    {
        return $this->hasMany(IbOfferScenario::class);
    }

    public function Application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    public function Currency(): BelongsTo
    {
        return $this->belongsTo(Currency::class);
    }

    public function IbOfferScenarioDetails(): HasMany
    {
        return $this->hasMany(IbOfferScenarioDetails::class, 'app_offer_id');
    }

    public function appOfferScenarioGroups(): HasMany
    {
        return $this->hasMany(AppOfferScenarioGroup::class);
    }

    public function AppOfferLog(): HasMany
    {
        return $this->hasMany(AppOfferLog::class);
    }

    /**
     * @param $app_id
     * @return mixed
     */
    public static function getApplicationRole($app_id)
    {
        return DB::table('users')
            ->select('display_name')
            ->join('roles', 'users.role_id', '=', 'roles.id')
            ->where('application_id', $app_id)
            ->whereNull('users.deleted_at')
            ->whereNull('roles.deleted_at')
            ->pluck('display_name')
            ->first();
    }

    public static function getApplicationUserName($app_id)
    {
        return DB::table('users')
            ->selectRaw('CONCAT(first_name , " " ,last_name) as username')
            ->where('application_id', $app_id)
            ->whereNull('users.deleted_at')
            ->pluck('username')
            ->first();
    }

    public function isStatus(string $status)
    {
        $currentStatus = match ($this->status) {
            self::STATUS_APPROVED => 'approved',
            self::STATUS_INCOMPLETE => 'incomplete',
            self::STATUS_NOT_APPROVED => 'not_approved',
            self::STATUS_PENDING => 'pending',
            self::STATUS_DEACTIVATED => 'deactivated',
            default => false,
        };

        return $currentStatus == $status;
    }

    /**
     * @param $app_id
     * @param false $first_child
     * @return array
     */
    public function parentApps($app_id, bool $first_child = false): array
    {
        if ($first_child) {
            $this->apps_list [$app_id] = null;
        }

        $app_relation = AppRelation::query()
            ->where('child_app_id', $app_id)
            ->whereHas('parentApplication', function ($p) {
                $p->active()
                    ->whereHas('mainUser', function ($u) {
                        $u->whereHas('role', function ($r) {
                            $r->whereIn('name', Role::$agent_roles);
                        });
                    });
            })
            ->first();

        if ($app_relation) {
            $this->apps_list [$app_relation->parent_app_id] = $app_id;
            $this->parentApps($app_relation->parent_app_id);
        }

        return $this->apps_list;
    }

    public function export()
    {
        $pdf =
        $type = \request()->client_type;

        $ib_offer_scenario_details_prepared = null;

        $app_offer = AppOffer::query()->where('id', $this->id)->with([
            'IbOfferScenario.OfferScenario.details',
            'appOfferScenarioGroups.offerScenarioGroup.offerScenarios',
        ])->firstOrFail();

        if ($app_offer->commission_model == AppOffer::MODEL_SHARED_COMMISSION) {
            $ib_list = $app_offer->parentApps($app_offer->application_id, true);
        } else {
            $ib_list[$app_offer->application_id] = null;
        }

        if ($type && $type == 'client') {
            foreach ($ib_list as $app_id => $parent_id) {
                if ($app_id != $app_offer->application_id && $parent_id) {
                    unset($ib_list[$app_id]);
                }
            }
        }

        $global_details = $app_offer->IbOfferScenarioDetails()
            ->whereHas('OfferScenarioDetail', function ($offer_scenario_details) {
                $offer_scenario_details->whereHas('offerScenario', function ($scenario) {
                    $scenario->whereHas('mtGroup', function ($group) {
                        $group->whereHas('affiliateWebsite', function ($website) {
                            $website->where('iso', 'global');
                        });
                    });
                });
            })->get();

        foreach ($global_details as $detail) {
            $scenario_id = $detail->offer_scenario_id;
            $details_id = $detail->offer_scenario_detail_id;
            $app_id = $detail->parent_app_id ?? $app_offer->application_id;
            $category_id = $detail->agent_category_id;
            $details_ib_commission = $detail->ib_commission;
            if ($category_id) {
                $ib_offer_scenario_details_prepared["offer_scenario.$scenario_id.$details_id.$app_id.$category_id.max_ib_commission"] = $details_ib_commission;
            } else {
                $ib_offer_scenario_details_prepared["offer_scenario.$scenario_id.$details_id.$app_id.max_ib_commission"] = $details_ib_commission;
            }
        }

        if ($app_offer->categorization_type == AppOffer::CATEGORIZATION_TYPE_AUTOMATIC) {
            $categories = AgentCategory::query()->get();
            $categories_count = count($categories);
        } else {
            $categories = false;
            $categories_count = 1;
        }

        $user_name = $app_offer->application->mainUser->getUserHolderName();
        $view = 'exports.pdf.app_offer';
        $fileName = 'IB Offer' . ' ' . $user_name;

        $pdf->setView($view)->setFileName($fileName)->setData([
            'app_offer' => $app_offer,
            'ib_offer_scenario_details_prepared' => $ib_offer_scenario_details_prepared,
            'ib_list' => $ib_list,
            'categories' => $categories,
            'categories_count' => $categories_count,
        ]);

        return $pdf->render();
    }
}
