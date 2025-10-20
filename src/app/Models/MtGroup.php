<?php

namespace App\Models;

use App\Models\Scopes\MtGroupScopes;

use App\Enums\MtGroupEnum;
use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class MtGroup extends Model
{
    use SoftDeletes;
    use MtGroupScopes;
    use TimezoneAware;
    use ActivityLog;

    public static $groups_types = [
        'shared_group',
        'new_group',
    ];

    public const DEFAULT_LEVERAGE = 100;

    public static $leverages = [
        '1',
        '30',
        '100',
        '200',
        '300',
        '400',
        '500',
        '1000',
        '2000',
        '3000',
        '4000',
        '5000',
    ];

    public static $balances = [
        '100',
        '250',
        '500',
        '1000',
        '2500',
        '5000',
        '10000',
        '15000',
        '20000',
        '25000',
        '30000',
        '35000',
        '40000',
        '50000',
        '100000',
        '500000',
        '1000000',
    ];

    public static $enabled_for = [
        1 => 'mobile_app_users',
        2 => 'crm_users',
        3 => 'both',
    ];

    public static $classifications = [
        'wholesales',
        'retail',
        'testing',
    ];

    // defined standard meta trader account regex match
    public static $standard_regex = [
        'standard',
        'std',
        'pro',
        'express',
        'booster',
        'vip',
    ];

    // defined ECN meta trader account regex match
    public static $ecn_regex = [
        'ecn',
    ];

    public static $lockup = [
        'standard' => [
            [
                'min' => 0,
                'max' => 2999,
                'up_to' => 500,
            ], [
                'min' => 3000,
                'max' => 4999,
                'up_to' => 400,
            ], [
                'min' => 5000,
                'max' => 9999,
                'up_to' => 300,
            ], [
                'min' => 10000,
                'max' => 19999,
                'up_to' => 200,
            ], [
                'min' => 20000,
                'max' => false,
                'up_to' => 100,
            ],
        ],
        'ecn' => [
            [
                'min' => 0,
                'max' => 19999,
                'up_to' => 200,
            ], [
                'min' => 20000,
                'max' => false,
                'up_to' => 100,
            ],
        ],
    ];

    public const ACCOUNT_TYPES = [
        'demo',
        'mam',
        'pamm',
        'lamm',
        'demo-whitelabel',
        'real-whitelabel',
        'real',
        'wallet',
        'agent',
        'cash'
    ];

    public const MAM_ACCOUNT_TYPES = [
        'pamm',
        'lamm',
        'mam',
    ];

    public const LIVE_ACCOUNT_TYPES = [
        'real',
        'cash',
        'agent',
        'mam',
    ];

    public const AGENT_ACCOUNT_TYPES = [
        'cash',
        'agent',
    ];

    public const WALLET_ACCOUNT_TYPES = [
        'wallet',
    ];

    public const TRANSACTIONAL_ACCOUNT_TYPES = [
        'real',
        'cash',
        'wallet',
        'agent'
    ];

    public const NON_LEVERAGE_ACCOUNT_TYPES = [
        'cash',
        'agent',
        'demo',
        'wallet',
    ];

    public const MAIN_ACCOUNT_TYPES = [
        'real',
        'demo',
        'wallet',
        'agent',
    ];

    public const EXECUTION_TYPES = [
        'instant',
        'request',
    ];

    protected $guarded = ['id'];

    protected $casts = [
        'leverages' => 'array',
        'balances' => 'array',
        'status' => MtGroupEnum::class,
    ];

    protected $perPage = 50;

    public static function boot()
    {
        parent::boot();

        static::deleting(function ($mt_group) {
            $mt_group->mtAccounts()->delete();
            $mt_group->comments()->delete();
            $mt_group->mtGroupCommission()->delete();
            $mt_group->appAvailableGroups()->delete();
            $mt_group->trackAffiliateLinks()->delete();
            $mt_group->newMtGroupForward()->delete();
            $mt_group->oldMtGroupForward()->delete();
            $mt_group->groupTagCategory()->delete();
            $mt_group->mtGroupShareds()->delete();
            $mt_group->affiliateLinkKeywords()->delete();
        });
    }

    public static function getAvailableGroups($user = null)
    {
        if (!$user) {
            $user = auth()->user();
        }

        $mt_groups = MtGroup::query()->with('mtAccount')->where('account_type', '<>', 'demo');

        if ($user->role->name == 'agent') {
            $mt_groups->whereHas('mtAccount', function ($q) use ($user) {
                $q->where('application_id', $user->application_id);
            });
        }

        return $mt_groups;
    }

    public static function getMyMtGroups($tradingPlatform)
    {
        $myGroups = [];

        if ($tradingPlatform) {
            $user = auth()->user();
            $tradingGroups = MtGroup::query()->whereNotIn('account_type', ['demo', 'agent'])->where('trading_platform_id', $tradingPlatform);
            if (in_array($user->role->name, ['agent', 'whitelabel'])) {
                $tradingGroups->whereHas('mtAccount', function ($q) use ($user) {
                    $q->where('application_id', $user->application_id);
                });
            } else {
                $application_ids = Application::activeAppIds();
                $tradingGroups->where(function ($g) use ($application_ids) {
                    $g->whereHas('offerAccountType', function ($s) {
                        $s->where(function ($u) {
                            $u->whereJsonLength('authorized_regions', '>', 0);
                        })
                        ->whereNull('mt_account_id');
                    })
                    ->orWhereHas('mtAccount', function ($q) use ($application_ids) {
                        $q->whereIntegerInRaw('application_id', $application_ids);
                    });
                });
            }

            $tradingGroups = $tradingGroups->get();

            foreach ($tradingGroups as $group) {
                $myGroups[$group->name] = [
                    'login' => $group->mtAccount->login ?? 'INGOT',
                    'currency' => $group->currency->code,
                    'display_name' => $group->display_name,
                ];
            }
        }

        return $myGroups;
    }

    public static function generateAffiliateLinks(Application $application)
    {
        $tokens = [];

        if ($application) {
            # single links based on application id
            if ($application->referralLinksConfig?->type) {
                $source = $application->affiliateWebsite->name ?? request()->getHost();
                $source = config('app.https_status') ? 'https' . '://' . $source : 'http' . '://' . $source;
                $tokens['link'] = [
                    'hash' => base64_encode(json_encode(['app_id' => $application->id])),
                    'source' => $source,
                ];
            } else {
                $agent_account_ids = MtAccount::query()
                    ->whereHas('mtGroup', function ($q) {
                        $q->where('account_type', 'agent');
                    })
                    ->where('application_id', $application->id)
                    ->pluck('id')
                    ->toArray();

                # multiple links based on (group id OR shared group id)
                # In case agent registered into new group (owned group)
                $agent_groups = MtGroup::query()->whereIn('mt_account_id', $agent_account_ids)->where('account_type', 'real')->get();
                foreach ($agent_groups as $group) {
                    $group_entity = AffiliateWebsite::find($group->affiliate_website_id);
                    $entity_name = $group_entity ? $group_entity->name : $application->affiliateWebsite->name ?? request()->getHost();
                    $source = config('app.https_status') ? 'https' . '://' . $entity_name : 'http' . '://' . $entity_name;
                    $tokens[$group->display_name . " ($group->name)"] = [
                        'hash' => base64_encode(json_encode([
                            'group_ids' => [$group->id]
                        ])),
                        'source' => $source,
                    ];
                }

                # In case agent registered into shared group
                $shared_groups = MtGroupShared::query()
                ->where(function ($g) use ($agent_account_ids, $application) {
                    $g->whereIn('mt_account_id', $agent_account_ids);
                    $g->orWhere('application_id', $application->id);
                })->with('mtGroup')->get();

                foreach ($shared_groups as $shared_group) {
                    $mt_group = $shared_group->mtGroup;
                    $group_entity = AffiliateWebsite::find($mt_group->affiliate_website_id);
                    $entity_name = $group_entity ? $group_entity->name : $application->affiliateWebsite->name ?? request()->getHost();
                    $source = config('app.https_status') ? 'https' . '://' . $entity_name : 'http' . '://' . $entity_name;
                    $tokens[$mt_group->display_name . " ($mt_group->name)"] = [
                        'hash' => base64_encode(json_encode([
                            'mt_group_shared_id' => $shared_group->id
                        ])),
                        'source' => $source,
                    ];
                }
            }
        }

        return $tokens;
    }

    public static function getAffiliateGroups(Application $application)
    {
        $groups = [];

        if ($application) {
            # single links based on application id
            if ($application->referralLinksConfig?->type) {
                return;
            } else {
                # multiple links based on (group id OR shared group id)
                $agent_accounts = MtAccount::query()->whereHas('mtGroup', function ($q) {
                    $q->where('account_type', 'agent');
                })->where('application_id', $application->id);
                $agent_account_ids = $agent_accounts->pluck('id')->toArray();
                $agent_groups = MtGroup::query()->whereIn('mt_account_id', $agent_account_ids)->get();

                # In case agent registered into new group (owned group)
                foreach ($agent_groups as $group) {
                    $groups[$group->id] = $group->display_name . " ($group->name)";
                }

                # In case agent registered into shared group
                $agents = MtAccount::query()->where('application_id', $application->id);
                $agent_account_ids = $agents->pluck('id')->toArray();

                $shared_groups = MtGroupShared::query()->whereIn('mt_account_id', $agent_account_ids)->with([
                    'mtGroup',
                ])->get();

                foreach ($shared_groups as $shared_group) {
                    $mt_group = $shared_group->mtGroup;
                    $groups[$mt_group->id] = $mt_group->display_name . " ($mt_group->name)";
                }
            }
        }

        return $groups;
    }

    public static function generateAffiliateLinksIbOffers(Application $application)
    {
        $tokens = [];
        if ($application) {
            # in case single link , the link will be generated based on app offer
            if ($application->referralLinksConfig?->type == 1) {
                $app_offers = AppOffer::query()->where('status', AppOffer::STATUS_APPROVED)
                    ->whereHas('application', function ($app) use ($application) {
                        $app->where('application_id', $application->id)->active();
                    })->get();
                foreach ($app_offers as $app_offer) {
                    $tokens[] = [
                        'name' => $app_offer->display_name,
                        'hash' => base64_encode(json_encode(['app_offer_id' => $app_offer->id])),
                    ];
                }
            } else {
                # in case multiple link , the link will be generated based on offer scenario group
                $app_offer_scenario_groups = AppOfferScenarioGroup::query()
                    ->whereHas('appOffer', function ($app_offer) use ($application) {
                        $app_offer->where('status', AppOffer::STATUS_APPROVED)->whereHas('application', function ($app) use ($application) {
                            $app->where('application_id', $application->id)->active();
                        });
                    })->with(['OfferSCenarioGroup'])->get();

                foreach ($app_offer_scenario_groups as $app_offer_scenario_group) {
                    $tokens[] = [
                        'name' => $app_offer_scenario_group->OfferSCenarioGroup->name,
                        'hash' => base64_encode(json_encode(['app_offer_scenario_group_id' => $app_offer_scenario_group->id])),
                    ];
                }
            }
        }

        return $tokens;
    }

    public static function getGroupsAllocationBased()
    {
        $groups = self::whereIn('account_type', MtGroup::LIVE_ACCOUNT_TYPES)->with('mtGroupAllocation')->get();

        $group_allocations = [];
        foreach ($groups as $group) {
            $group_allocations[$group->mtGroupAllocation->name ?? 'other'][] = $group;
        }

        return $group_allocations;
    }

    public function affiliateWebsite()
    {
        return $this->belongsTo(AffiliateWebsite::class);
    }

    public function getCommentAccountableManager()
    {
        return false;
    }

    public function comments()
    {
        return $this->morphMany(Comment::class, 'model');
    }

    public function mtGroupShareds()
    {
        return $this->hasMany(MtGroupShared::class);
    }

    public function affiliateLinkKeywords()
    {
        return $this->hasMany(AffiliateLinkKeyword::class, 'group_id');
    }

    public function offerScenarios()
    {
        return $this->hasMany(OfferScenario::class);
    }

    public function getScenariosAttribute()
    {
        return $this->offerScenarios()
            ->get()
            ->pluck('name')
            ->implode(',');
    }

    public function newMtGroupForward()
    {
        return $this->hasOne(MtGroupForward::class, 'new_mt_group_id');
    }

    public function oldMtGroupForward()
    {
        return $this->hasOne(MtGroupForward::class, 'old_mt_group_id');
    }

    public function mtGroupCommission()
    {
        return $this->hasOne(MtGroupCommission::class);
    }

    public function trackAffiliateLinks()
    {
        return $this->hasOne(TrackAffiliateLink::class);
    }

    public function appAvailableGroups()
    {
        return $this->hasMany(AppAvailableGroup::class);
    }

    public function mtAccounts()
    {
        return $this->hasMany(MtAccount::class);
    }

    public function mtAccount()
    {
        return $this->belongsTo(MtAccount::class);
    }

    public function currency()
    {
        return $this->belongsTo(Currency::class);
    }

    public function tradingPlatform()
    {
        return $this->belongsTo(TradingPlatform::class);
    }

    public function tradingServer(): BelongsTo
    {
        return $this->belongsTo(TradingServer::class);
    }

    public function offerAccountType()
    {
        return $this->belongsTo(OfferAccountType::class, 'mt_group_spec_id');
    }

    public function groupTagCategory()
    {
        return $this->hasMany(GroupTagCategory::class, 'group_id');
    }

    public function mtGroupAllocation()
    {
        return $this->belongsTo(MtGroupAllocation::class);
    }

    public function getLeverages($current_equity)
    {
        $standard_regex = implode('|', $this::$standard_regex);
        $ecn_regex = implode('|', MtGroup::$ecn_regex);
        $group_type = null;

        // check the type of group if standers
        if (preg_match('(' . $standard_regex . ')', strtolower($this->name))) {
            $group_type = 'standard';
        } elseif (preg_match('(' . $ecn_regex . ')', strtolower($this->name))) {
            $group_type = 'ecn';
        }

        //get max value of leverages
        if (array_key_exists($group_type, $this::$lockup)) {
            $e = Arr::first($this::$lockup[$group_type], function ($value) use ($current_equity) {
                return $value['min'] <= $current_equity && ($value['max'] == false || $current_equity <= $value['max']);
            });
            if ($e) {
                return $e['up_to'];
            }
        }

        return true;
    }

    public function getAgentTransactions()
    {
        $request = request();

        if ($this->trading_platform_name == 'mt5') {
            $db_name = 'mt5';
            $deals_table = 'mt5_deals';
            $action_column = 'Action';
            $date_column = 'Time';
            $profit_column = 'Profit';
            $comment_column = 'Comment';
            $login_column = 'Login';
        } else {
            $db_name = 'mt4_real';
            $deals_table = 'MT4_TRADES';
            $action_column = 'CMD';
            $date_column = 'OPEN_TIME';
            $profit_column = 'PROFIT';
            $comment_column = 'COMMENT';
            $login_column = 'LOGIN';
        }

        $data = self::query()
            ->where('mt_groups.id', $this->mt_group_id)
            ->select([
                'mt_groups.id as mt_groups_id',
                'agent.application_id as agent_application_id',
                'agent.login as agent_login',
                DB::raw("SUM(CASE WHEN $comment_column LIKE 'Deposit%' THEN deals.$profit_column ELSE 0 END) AS deposit"),
                DB::raw("SUM(CASE WHEN $comment_column LIKE 'Withdraw%' THEN deals.$profit_column ELSE 0 END) AS withdrawal"),
                DB::raw("SUM(CASE WHEN $comment_column LIKE 'Agent%' THEN deals.$profit_column ELSE 0 END) AS commission"),
                DB::raw("SUM(CASE WHEN $action_column = 3 THEN deals.$profit_column ELSE 0 END) As credit"),
            ])
            ->join('mt_accounts AS agent', function ($join) {
                $join->on('agent.id', '=', 'mt_groups.mt_account_id');
            })
            ->leftJoin($db_name . '.' . $deals_table . ' as deals', function ($join) use ($request, $date_column, $deals_table, $action_column, $login_column) {
                $join->on('agent.login', '=', 'deals.' . $login_column)
                    ->whereIn($action_column, [2, 3, 4, 18, 11, 5, 7, 10, 6]);

                if ($request->has('from_date') && is_valid_date($request->get('from_date'))) {
                    $from_date_selected = $request->get('from_date');
                    $join->whereDate($date_column, '>=', $from_date_selected);
                }

                if ($request->has('to_date') && is_valid_date($request->get('to_date'))) {
                    $to_date_selected = $request->get('to_date');
                    $join->whereDate($date_column, '<=', $to_date_selected);
                }
            });

        $data = $data->groupBy('mt_groups_id')->first();

        return [
            'agent_application_id' => $data->agent_application_id,
            'agent_login' => $data->agent_login,
            'deposit' => $data->deposit,
            'withdrawal' => $data->withdrawal,
            'commission' => $data->commission,
            'credit' => $data->credit,
        ];
    }

    public static function getGroupsListByRole($user = null)
    {
        if (!$user) {
            $user = auth()->user();
        }

        $role = $user->role->name;
        $application_id = $user->application_id;

        if (in_array($role, Role::$client_roles)) {
            $mt_groups = MtGroup::query()->whereHas('mtAccount', function ($m) use ($application_id) {
                $m->where('application_id', $application_id);
            })->whereNotNull('mt_account_id')->pluck('name', 'id')->toArray();
        } elseif (in_array($role, Role::$account_manager_roles)) {
            $mt_groups = MtGroup::query()->whereHas('mtAccount', function ($m) use ($application_id) {
                $m->whereHas('application', function ($a) use ($application_id) {
                    $a->whereHas('appRelation', function ($p) use ($application_id) {
                        $p->where('parent_app_id', $application_id)
                            ->orWhere('follower_app_id', $application_id)
                            ->orWhere('closer_app_id', $application_id);
                    });
                });
            })->orWhereNull('mt_account_id')->pluck('name', 'id')->toArray();
        } else {
            $mt_groups = MtGroup::query()->pluck('name', 'id')->toArray();
        }

        return $mt_groups;
    }

    /**
     * Get trading groups based on the request
     *
     * @param array $request (account_type, currency_id, trading_platform)
     * @param bool $ignore_currency
     * @return array
     */
    public static function getAvailableTradingGroups($request, $ignore_currency = false)
    {
        $user = auth()->user();

        $where_arr = $app_av_groups = $groups = [];
        $parent_relation = null;

        $account_type = $request['account_type'] ?? null;
        $currency_id = $request['currency_id'] ?? null;
        $trading_platform_id = $request['trading_platform'] ?? null;

        $affiliate_website_id = $user->application->affiliate_website_id;
        $app_relation = $user->application->appRelation;
        if ($app_relation) {
            $parent_relation = $app_relation->parentApplication;
        }

        $available_groups = MtGroup::query()->active();

        $where_arr = [
            'trading_platform_id' => $trading_platform_id,
        ];

        if (!empty($account_type)) {
            $where_arr['account_type'] = $account_type;
        }

        if ($user->role->name == 'whitelabel') {
            $available_groups->whereHas('mtAccount', function ($q) use ($user) {
                $q->where('application_id', $user->application_id);
            })->where($where_arr);
        } else {
            // if user want to open a real account
            if ($account_type != 'demo') {
                $app_av_groups = AppAvailableGroup::query()
                ->where('application_id', $user->application_id)->pluck('mt_group_id')->toArray() ?? [];

                $app_av_offer = AppAvailableOffer::query()
                ->where('application_id', $user->application_id)->first()?->mtGroups() ?? [];

                if (!is_array($app_av_offer)) {
                    $app_av_offer = $app_av_offer->toArray();
                }

                $groups = array_merge($app_av_offer, $app_av_groups);

                /**
                 * IF: has no app available groups and
                 * - has no referral or has referral but not agent
                 * - has referral and app available groups is empty
                 */

                // if the client has an app available groups OR app available offer
                if ($groups) {
                    $available_groups->where($where_arr)->whereIn('id', $groups);
                    // has parent and the parent has referral link config
                } elseif ($parent_relation && $parent_relation?->referralLinksConfig?->type) {
                    $shared_groups = MtGroupShared::query()
                        ->where(function ($sg) use ($parent_relation) {
                            $sg->where('application_id', $parent_relation->id);
                        })
                        ->whereHas('mtGroup', function ($group) use ($where_arr) {
                            $group->where($where_arr);
                        })
                        ->pluck('mt_group_id')
                        ->toArray();

                    # In case there is existing shared group
                    if ($shared_groups) {
                        $available_groups->whereIn('id', $shared_groups);
                    } else {
                        $available_groups->where($where_arr)->whereHas('mtAccount', function ($m) use ($parent_relation) {
                            $m->where('application_id', $parent_relation->id)->activeAccount();
                        });
                    }
                } else {
                    if (!$user->can('auth-wallet')) {
                        // DEFAULT IS USD FOR THE CLIENTS WHO DON'T HAVE A WALLET
                        $where_arr['currency_id'] = Currency::query()->where('code', 'USD')->value('id');
                    } else {
                        $app_wallet = $user->application->appWallet()->first();
                        if ($app_wallet) {
                            $where_arr['currency_id'] = $app_wallet->currency_id;
                        } else {
                            // fall back currency
                            $where_arr['currency_id'] = $currency_id;
                        }
                    }
                }
            }

            $parent_demo_groups = [];

            if ($account_type == 'demo' && $app_relation?->parent_app_id) {
                $parent_demo_groups = MtGroup::query()->where('account_type', 'demo')
                    ->whereHas('mtAccount', function ($m) use ($app_relation) {
                        $m->where('application_id', $app_relation->parent_app_id);
                    })->pluck('id')->toArray();
            }

            if ($account_type == 'demo' && $parent_relation && count($parent_demo_groups) > 0) {
                $available_groups->where($where_arr)->whereHas('mtAccount', function ($m) use ($parent_relation) {
                    $m->where('application_id', $parent_relation->id);
                });
            } elseif ($account_type == 'demo' || ($account_type == 'real' && empty($groups) && !$parent_relation?->referralLinksConfig?->type)) {
                $available_groups->where(function ($q) use ($user, $affiliate_website_id, $parent_relation, $account_type, $ignore_currency) {
                    $q->whereHas('offerAccountType', function ($s) use ($user, $affiliate_website_id) {
                        $s->where(function ($u) use ($user) {
                            $u->whereJsonContains('authorized_regions', (string) $user->country_id)
                                ->orWhereJsonContains('authorized_regions', ['all']);
                        });
                        $s->where('affiliate_website_id', $affiliate_website_id);
                    });

                    if ($account_type == 'demo') {
                        $app_wallet = $user->application->mainAppWallet;

                        if (!$app_wallet || $ignore_currency) {
                            $currency_id = Currency::query()->where('code', 'USD')->value('id');
                        } else {
                            $currency_id = $app_wallet->currency_id;
                        }

                        $q->where('currency_id', $currency_id);
                    }

                    if ($parent_relation) {
                        $q->orWhereHas('mtGroupShareds', function ($a) use ($parent_relation) {
                            $a->where('application_id', $parent_relation->id);
                        });
                    }
                });

                $available_groups->where($where_arr);
            }
        }

        return  $available_groups->get()->toArray() ?? [];
    }
}
