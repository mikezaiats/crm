<?php

namespace App\Services;

use App\Models\AppAvailableGroup;
use App\Models\AppAvailableOffer;
use App\Models\AppType;
use App\Models\Currency;
use App\Models\MtGroup;
use App\Models\MtGroupShared;
use App\Models\User;
use Illuminate\Http\Request;

class TradingGroupEligibilityService
{
    /**
     * Get eligible trading groups for a user
     */
    public static function getEligibleGroups(
        Request $request,
        $user,
        bool $ignoreCurrency = false
    ): array {
        $whereArr = $groups = $appAvailableGroups = [];
        $parentRelation = $parentAppType = null;

        $accountType = $request->get('account_type');
        $currencyId = $request->get('currency_id');
        $tradingPlatformId = $request->get('trading_platform');
        $affiliateWebsiteId = $user->application?->affiliate_website_id;
        $appRelation = $user->application->appRelation;

        if ($appRelation) {
            $parentRelation = $appRelation->parentApplication;
            $parentAppType = $parentRelation?->appType?->name;
        }

        $availableGroups = MtGroup::query()->active();

        /** Device mode filtering */
        if (has_mobile_token()) {
            $availableGroups->whereIn('enabled_for', [1, 3]);
        } else {
            $availableGroups->whereIn('enabled_for', [2, 3]);
        }

        if (!empty($tradingPlatformId)) {
            if (is_array($tradingPlatformId)) {
                $availableGroups->whereIn('trading_platform_id', $tradingPlatformId);
            } else {
                $whereArr['trading_platform_id'] = $tradingPlatformId;
            }
        }

        if (!empty($accountType)) {
            $whereArr['account_type'] = $accountType;
        }

        /** Whitelabel logic */
        if ($user->role->name === 'whitelabel') {
            $availableGroups
                ->whereHas(
                    'mtAccount',
                    fn ($q) => $q->where('application_id', $user->application_id)
                )
                ->where($whereArr);
        } else {
            /** REAL ACCOUNT FLOW */
            if ($accountType !== 'demo') {
                $appAvailableGroups = AppAvailableGroup::query()
                    ->where('application_id', $user->application_id)
                    ->pluck('mt_group_id')
                    ->toArray();

                $appAvailableOffer = AppAvailableOffer::query()
                    ->where('application_id', $user->application_id)
                    ->first()?->mtGroups() ?? [];

                if (!is_array($appAvailableOffer)) {
                    $appAvailableOffer = $appAvailableOffer->toArray();
                }

                $groups = array_merge($appAvailableOffer, $appAvailableGroups);

                if ($groups) {
                    $availableGroups
                        ->where($whereArr)
                        ->whereIn('id', $groups);
                } elseif ($parentRelation && $parentRelation?->referralLinksConfig?->type) {
                    $sharedGroups = MtGroupShared::query()
                        ->where('application_id', $parentRelation->id)
                        ->whereHas('mtGroup', fn ($g) => $g->where($whereArr))
                        ->pluck('mt_group_id')
                        ->toArray();

                    if ($sharedGroups) {
                        $availableGroups->whereIn('id', $sharedGroups);
                    } else {
                        $availableGroups
                            ->where($whereArr)
                            ->whereHas(
                                'mtAccount',
                                fn ($m) => $m->where('application_id', $parentRelation->id)
                                    ->activeAccount()
                            );
                    }
                } else {
                    if (!$user->can('auth-wallet')) {
                        // always default to USD
                        $whereArr['currency_id'] = Currency::where('code', 'USD')->value('id');
                    } else {
                        $appWallet = $user->application->appWallet()->first();

                        // prefer wallet currency, then request currency
                        $resolvedCurrencyId = $appWallet?->currency_id ?? $currencyId;

                        // if both are null, fallback to USD so we never set null
                        if ($resolvedCurrencyId === null) {
                            $resolvedCurrencyId = Currency::where('code', 'USD')->value('id');
                        }

                        $whereArr['currency_id'] = $resolvedCurrencyId;
                    }
                }
            }

            /** DEMO GROUPS UNDER PARENT */
            $parentDemoGroups = [];

            if ($accountType === 'demo' && $appRelation?->parent_app_id) {
                $parentDemoGroups = MtGroup::query()
                    ->where('account_type', 'demo')
                    ->whereHas('mtAccount', fn ($m) => $m->where('application_id', $appRelation->parent_app_id))
                    ->pluck('id')
                    ->toArray();
            }

            if ($accountType === 'demo' && $parentRelation && count($parentDemoGroups) > 0) {
                $availableGroups
                    ->where($whereArr)
                    ->whereHas('mtAccount', fn ($m) => $m->where('application_id', $parentRelation->id));
            } elseif (
                $accountType === 'demo'
                || ($accountType === 'real' && empty($groups) && !$parentRelation?->referralLinksConfig?->type)
            ) {
                $availableGroups->where(function ($q) use (
                    $user,
                    $affiliateWebsiteId,
                    $parentRelation,
                    $accountType,
                    $ignoreCurrency,
                ) {
                    $q->whereHas(
                        'offerAccountType',
                        fn ($s) => $s->where(
                            fn ($u) => $u->whereJsonContains('authorized_regions', (string) $user->country_id)
                                ->orWhereJsonContains('authorized_regions', ['all'])
                        )
                    );

                    $q->where('affiliate_website_id', $affiliateWebsiteId);

                    if ($accountType === 'demo') {
                        $appWallet = $user->application->mainAppWallet;

                        $currencyId = (!$appWallet || $ignoreCurrency)
                            ? Currency::where('code', 'USD')->value('id')
                            : $appWallet->currency_id;

                        $q->where('currency_id', $currencyId);
                    }

                    if ($parentRelation) {
                        $q->orWhereHas('mtGroupShareds', fn ($a) => $a->where('application_id', $parentRelation->id));
                    }
                });

                $availableGroups->where($whereArr);
            }
        }

        /** Testing classification */
        $isTestingUser =
            $user->isTest()
            && !in_array($parentAppType, AppType::$partnerAppTypes)
            && $accountType !== 'demo';

        $availableGroups->testingClassification($isTestingUser);

        return $availableGroups->get()->toArray();
    }

    /**
     * Check if the application has access to any first free trader groups
     */
    public static function hasFirstFreeTraderGroup(Request $request, User $user): bool
    {
        $groups = self::getEligibleGroups(
            request: $request,
            user: $user
        );

        return collect($groups)->contains(
            fn ($group) => ($group['first_free_trader'] ?? false) == true
        );
    }
}
