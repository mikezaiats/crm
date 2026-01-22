<?php

namespace App\Providers;

use App\Models\User;
use App\Models\Order;
use App\Models\Currency;
use App\Models\AppWallet;
use App\Models\Application;
use App\Enums\ApplicationEnum;
use App\Models\InternalNotification;
use App\Models\TemporaryAssignedLead;
use Illuminate\Support\ServiceProvider;

class MembersServiceProvider extends ServiceProvider
{
    public function boot()
    {
        // PASS DATA GLOBAL
        view()->composer([
            'templates.crm.layout',
            'templates.crm.client-layout',
        ], function ($view) {
            $view->with($this->getGlobalData());
        });

        // PASS PRODUCT CATEGORIES TO THE HEADER
        view()->composer(['templates.crm.partials.client-header'], function ($view) {
            $view->with($this->getHeaderData());
        });

        // PASS DATA TO COMPLETE ACCOUNT
        view()->composer([
            'templates.crm.partials.complete-profile',
            'templates.crm.partials.left-side-menu',
            'templates.crm.members.client-dashboard',
            'templates.crm.members.agent-dashboard'
        ], function ($view) {
            $view->with($this->getProfileData());
        });

        view()->composer([
            'templates.crm.partials.alerts',
        ], function ($view) {
            $view->with($this->getNotificationsData());
            $view->with($this->getInternalNotificationsData());
        });

        view()->composer([
            'templates.crm.partials.modals',
        ], function ($view) {
            $view->with($this->getWalletCurrencies());
        });
    }

    private function getWalletCurrencies()
    {
        $wallet_currencies = [];

        $user = auth()->user();

        if ($user->can('access-user-account') && $user->can('auth-wallet')) {
            $app_wallet = $user?->application?->mainAppWallet;
            if (!$app_wallet) {
                $wallet_currencies = Currency::getWalletableCurrenciesBasedWebsite()->pluck('code', 'id')->toArray();

                // remove EGP if the country is not EG
                if ($user->country?->country_code != 'EG' && $user->userCitizenship?->country_code != 'EG') {
                    if ($key = array_key_index('EGP', $wallet_currencies)) {
                        unset($wallet_currencies[$key]);
                    }
                }
            }
        }

        return [
            'wallet_currencies' => $wallet_currencies,
        ];
    }

    private function getNotificationsData()
    {
        $active_vacation_id = null;

        $in_vacation = TemporaryAssignedLead::query()
            ->where('from_id', \auth()->user()?->application_id)
            ->With(['delegatedApp.mainUser'])
            ->activeVacation()
            ->first();

        if ($in_vacation) {
            $active_vacation_id = $in_vacation->id;
            $delegated_app_name = $in_vacation->delegatedApp?->mainUser?->getUserHolderName();
        }

        return [
            'active_vacation' => $active_vacation_id ? true : false,
            'active_vacation_id' => $active_vacation_id ?? null,
            'delegated_app_name' => $delegated_app_name ?? null,
        ];
    }

    private function getInternalNotificationsData()
    {
        $internal_notifications = [];

        if (!has_mobile_token() && auth()->user()?->can('access-user-account')) {
            $internal_notifications = InternalNotification::getActiveNotifications();
        }

        return [
            'internal_notifications' => $internal_notifications,
        ];
    }

    // GET DATA TO SHARE IN GLOBAL
    private function getGlobalData()
    {
        $theme_mode = null;
        $user_permissions = [];

        $user = auth()->user();
        if ($user) {
            $theme_mode = $user->getUserThemeMode();

            if (!in_array($user->role->name, ['client'])) {
                $arr_permissions = $user->role->permissions ?? [];
                if ($arr_permissions) {
                    $arr_permissions = json_decode($arr_permissions, true);
                    if (count($arr_permissions) > 0) {
                        foreach ($arr_permissions as $p) {
                            if (strpos($p, 'view-') !== false) {
                                $user_permissions[] = $p;
                            }
                        }
                    }
                }
            }
        }

        return [
            'theme_mode' => $theme_mode,
            'user_permissions' => $user_permissions,
        ];
    }

    // GET HEADER DATA
    private function getHeaderData()
    {
        $user = auth()->user();
        $user_wallet_details = $currencies = null;
        $can_access_user_account = auth()?->user()?->can('access-user-account');
        $can_access_user_deposit = auth()?->user()?->can('access-deposit-account');

        if ($user->can('access-user-account') && $user->can('access-app-wallet')) {
            $app_wallet = AppWallet::query()
                ->where('application_id', $user->application_id)
                ->with([
                    'currency' => function ($query) {
                        $query->select('id', 'code', 'is_walletable', 'change_wallet_currency');
                    },
                ])
                ->first();

            if ($app_wallet) {
                $user_wallet_details = [
                    'balance' => $app_wallet->balance,
                    'currency' => $app_wallet->currency->code,
                ];

                // check if the user can change the wallet currency
                if ($app_wallet->currency->is_walletable && $app_wallet->currency->change_wallet_currency == 1) {
                    $currencies = Currency::getWalletableCurrenciesBasedWebsite()->pluck('code', 'id')->toArray();
                }
            }
        }

        return [
            'user_wallet_details' => $user_wallet_details ?? null,
            'currencies' => $currencies ?? null,
            'can_access_user_account' => $can_access_user_account,
            'can_access_user_deposit' => $can_access_user_deposit,
        ];
    }

    // GET COMPLETE PROFILE DATA
    private function getProfileData()
    {
        $app_strength = $account_forms = $list_users = [];
        $reject_comment = null;

        $user = auth()->user();

        if ($user && $user->can('access-user-account') && $user->application->approved != Application::APPROVED) {
            $app_strength = Application::getApplicationStrength($user);

            $account_forms = ApplicationEnum::getProfileStrengthAttributes();

            if ($app_strength && array_key_exists('strength_value', $app_strength) && $app_strength['strength_value'] < 100) {
                // get users list
                $list_users = User::query()->where('application_id', $user->application_id)->pluck('first_name', 'id')->toArray();
            }

            // get comment for user if rejected
            if ($user->application->approved == $user->application::REJECTED) {
                $reject_comment = Order::query()
                    ->where('application_id', $user->application_id)
                    ->whereRelation('orderType', 'key', 'application_verification')
                    ->latest('id')
                    ->value('comment');
            }
        }

        return [
            'app_strength' => $app_strength,
            'account_forms' => $account_forms,
            'reject_comment' => $reject_comment,
            'list_users' => $list_users,
        ];
    }
}
