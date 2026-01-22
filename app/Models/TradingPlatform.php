<?php

namespace App\Models;

use App\Models\Scopes\TradingPlatformScopes;

use App\Traits\Cacheable;
use App\Traits\IngotTrait;
use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TradingPlatform extends Model
{
    use IngotTrait;
    use TradingPlatformScopes;
    use SoftDeletes;
    use TimezoneAware;
    use ActivityLog;
    use Cacheable;

    public static $MT4_PLATFORM = 1;

    public static $MT5_PLATFORM = 2;

    public const PLATFORM_MT4 = 1;

    public const PLATFORM_MT5 = 2;

    protected $guarded = ['id'];

    protected $perPage = 50;

    public static function boot()
    {
        parent::boot();

        static::deleting(function ($platform) {
            $platform->tradingPlatformConfigs()->delete();
            $platform->mtGroups()->delete();
        });
    }

    public static function getPlatformAffSiteIds()
    {
        $tradingPlatformsSites = TradingPlatform::query()->pluck('websites', 'name')->toArray();
        foreach ($tradingPlatformsSites as $name => $sites) {
            $tradingPlatformsSites[$name] = json_decode($sites ?? [], true);
        }

        return $tradingPlatformsSites;
    }

    public static function getUserAvailablePlatforms($user = null, $account_type = null)
    {
        $where_arr = [];
        $parent_relation = null;

        if (!$user) {
            $user = auth()->user();
        }

        $user->loadMissing([
            'application.appRelation.parentApplication.appType',
            'application.appAvailableGroups',
            'application.appAvailableOffer',
            'application.mainAppWallet',
        ]);

        $parent_referral_type = null;
        $app_relation = $user->application->appRelation;
        if ($app_relation) {
            $parent_relation = $app_relation->parentApplication;
            if ($parent_relation) {
                $parent_referral_type = $parent_relation->appType->name;
            }
        }

        // display test groups only is user is testing user and referred by employees
        $isTestingUser = $user->isTest() && !in_array($parent_referral_type, AppType::$partnerAppTypes);
        if ($account_type) {
            $isTestingUser = $isTestingUser && $account_type != 'demo';
        }

        $trading_platforms = null;
        $appAvailableGroupsCount = $user->application->appAvailableGroups->count();
        $appAvailableOffer = $user->application->appAvailableOffer;

        // if under agent
        if (($parent_referral_type && $parent_referral_type == 'agent') || $appAvailableGroupsCount > 0 || $appAvailableOffer) {
            // the priority for the AppAvailableGroup
            $groups = AppAvailableGroup::query()
                ->whereHas('mtGroup', function ($q) {
                    $q->active();
                })
                ->where('application_id', $user->application_id)
                ->join('mt_groups', 'mt_groups.id', '=', 'app_available_groups.mt_group_id')
                ->get();

            // if the AppAvailableGroup is empty,
            if (count($groups) == 0 && $parent_relation) {
                // agent may has referral link without configs which is default case (multiple)
                $groups = MtGroup::query()
                    ->active()
                    ->testingClassification($isTestingUser)
                    ->where(function ($query) use ($parent_relation) {
                        $query->whereHas('mtAccount', function ($m) use ($parent_relation) {
                            $m->where('application_id', $parent_relation->id)->activeAccount();
                        })->orWhereHas('mtGroupShareds', function ($a) use ($parent_relation) {
                            $a->where('application_id', $parent_relation->id);
                        });
                    })->get();
            }

            $appAvailableOffer?->loadMissing([
                'appOffer',
                'appOfferScenarioGroup.appOffer',
                'appOfferScenarioGroup.offerScenarioGroup.offerScenarios.mtGroup.tradingPlatform',
            ]);

            if (count($groups) > 0) {
                $trading_platforms = TradingPlatform::getData(new TradingPlatform(), [
                    'where_in_arr' => ['id' => $groups->pluck('trading_platform_id')->toArray()],
                    'host' => $user->application->affiliateWebsite->name ?? null,
                ]);
            }

            if ($appAvailableOffer) {
                if ($appAvailableOffer->appOffer) {
                    $trading_platforms = $appAvailableOffer->appOffer->platforms();
                }

                if ($appAvailableOffer->appOfferScenarioGroup?->appOffer) {
                    $trading_platforms = $appAvailableOffer->appOfferScenarioGroup?->offerScenarioGroup->offerScenarios()?->first()?->mtGroup?->tradingPlatform();
                }
            }
        }

        // if international
        if (!$trading_platforms) {
            $affiliate_website_id = $user->application->affiliate_website_id;
            $groups = MtGroup::query()
                ->active()
                ->testingClassification($isTestingUser)
                ->with('offerAccountType')
                ->where('mt_account_id', null)
                ->whereHas('offerAccountType', function ($s) use ($user, $affiliate_website_id) {
                    $s->where(function ($u) use ($user) {
                        $u->whereJsonContains('authorized_regions', (string) $user->country_id)->orWhereJsonContains('authorized_regions', ['all']);
                    });

                    if (in_array($user->role->name, Role::$client_roles)) {
                        $s->where('affiliate_website_id', $affiliate_website_id);
                    }
                });

            if ($account_type) {
                $where_arr['account_type'] = $account_type;
            }

            # in case of the account type is demo : set currency to USD give the client the ability to open demo account while his app wallet currency is not USD
            if ($user->can('access-app-wallet')) {
                $where_arr['currency_id'] = $user->application->mainAppWallet->currency_id;
            }

            // fallback to USD if the user can't access app wallet
            $trading_platform_ids = $groups->where($where_arr)->pluck('trading_platform_id')->unique()->toArray();
            if (empty($trading_platform_ids) || !$user->can('access-app-wallet')) {
                $where_arr['currency_id'] = Currency::query()->where('code', 'USD')->value('id');
                $trading_platform_ids = $groups->orWhere($where_arr)->pluck('trading_platform_id')->toArray();
            }

            $trading_platforms = TradingPlatform::getData(new TradingPlatform(), [
                'where_in_arr' => ['id' => (array) $trading_platform_ids],
                'host' => $user->application->affiliateWebsite->name ?? null,
            ]);
        }

        $trading_platforms = $trading_platforms
            ->when(has_mobile_eligibility(), function ($q) {
                return $q->whereNotIn('name', ['mt4']);
            })
            ->pluck('name', 'id')
            ->toArray();

        return  $trading_platforms ;
    }

    public static function geWhitelabelAvailablePlatforms($user = null, $type = null)
    {
        if (!$user) {
            $user = auth()->user();
        }

        if (!$type) {
            $type = 'real-whitelabel';
        }

        return TradingPlatform::query()
        ->whereHas('mtGroups', function ($g) use ($user, $type) {
            $g->active();
            $g->whereHas('mtAccount', function ($m) use ($user) {
                $m->where('application_id', $user->application_id);
            })->where('account_type', $type);
        })
            ->pluck('name', 'id')
            ->toArray();
    }

    public function tradingPlatformConfigs()
    {
        return $this->hasMany(TradingPlatformConfig::class);
    }

    public function mtGroups()
    {
        return $this->hasMany(MtGroup::class);
    }
}
