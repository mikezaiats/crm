<?php

namespace App\Providers;

use Throwable;
use App\Models\User;
use App\Models\Order;
use App\Models\Currency;
use App\Models\AppWallet;
use App\Models\MtAccount;
use App\Models\Application;
use App\Enums\ApplicationEnum;
use App\MetaTrader\MetaTrader4;
use App\MetaTrader\MetaTrader5;
use App\Helpers\ExchangeRateHelper;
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

        if ($user->can('access-user-account')) {
            if ($user->can('access-app-wallet')) {
                $app_wallet = AppWallet::query()
                    ->where('application_id', $user->application_id)
                    ->withAggregate('currency', 'code')
                    ->first();

                if ($app_wallet) {
                    $user_wallet_details = [
                        'balance' => $app_wallet->balance,
                        'currency' => $app_wallet->currency_code,
                    ];
                }

                // check if the user can change the wallet currency
                if ($app_wallet->currency->is_walletable && $app_wallet->currency->change_wallet_currency == 1) {
                    $currencies = Currency::getWalletableCurrenciesBasedWebsite()->pluck('code', 'id')->toArray();
                }
            } elseif (Application::query()->with('appMtWallet')->where('id', $user->application)->whereHas('appMtWallet')) {
                $mt_wallet = MtAccount::query()
                    ->activeAccount()
                    ->where('application_id', $user->application_id)
                    ->whereHas('mtGroup', function ($g) {
                        $g->where('account_type', 'wallet');
                    })
                    ->with(['mtGroup.currency:id,code'])
                    ->first();

                if ($mt_wallet) {
                    $mt_account_information = $mt_wallet_balance = null;

                    try {
                        $mt5 = new MetaTrader5();
                        $mt_account_information = $mt5->getAccountInformation($mt_wallet->login, $mt_wallet?->mtGroup);
                        $result = json_decode((string) $mt_account_information, true);
                        if ($result && array_key_exists('status', $result) && $result['status'] == 'success') {
                            $mt_wallet_balance = $result['data']['Balance'];
                        }

                        if ($mt_account_information) {
                            $user_wallet_details = [
                                'balance' => $mt_wallet_balance ?? 0,
                                'currency' => $mt_wallet->mtGroup?->currency?->code,
                            ];
                        }
                    } catch (Throwable $e) {
                    }
                }
            }

            if ($user_wallet_details) {
                $mt_balance = 0;
                $has_mt_accounts = false;

                try {
                    $mt_accounts = MtAccount::query()
                        ->activeAccount()
                        ->where('application_id', $user->application_id)
                        ->whereHas('mtGroup', function ($query) {
                            $query->where('account_type', '!=', 'demo')
                                ->where('account_type', '!=', 'wallet');
                        })
                        ->with([
                            'mtGroup.currency:id,code',
                            'mtGroup.tradingPlatform:id,name',
                        ])
                        ->get();

                    if ($mt_accounts->count() <= MtAccount::MAX_NUM_ACCOUNTS) {
                        foreach ($mt_accounts as $account) {
                            $trading_platform = $account->mtGroup->tradingPlatform->name;
                            $account_currency = $account->mtGroup->currency->code;
                            $has_mt_accounts = true;

                            if ($trading_platform == 'mt4') {
                                $mt4 = new MetaTrader4();
                                $info = $mt4->getAccountDetails($account->login, $account->mtGroup);
                            } elseif ($trading_platform == 'mt5') {
                                $mt5 = new MetaTrader5();
                                $info = $mt5->getAccountInformation($account->login, $account->mtGroup);
                            }

                            $result = json_decode((string) $info, true);
                            if ($result && array_key_exists('status', $result) && $result['status'] == 'success') {
                                $account_balance = $result['data'][$trading_platform == 'mt5' ? 'Balance' : 'balance'] ?? 0;
                                if ($account_balance && $account_currency) {
                                    $exchange_details = ExchangeRateHelper::getExchangeRate([
                                        'transfer_amount' => $account_balance,
                                        'from_currency' => $account_currency,
                                        'to_currency' => $user_wallet_details['currency'],
                                    ]);

                                    if ($exchange_details['status'] == 'success') {
                                        $mt_balance += $exchange_details['data']['net_amount'];
                                    }
                                }
                            }
                        }
                    }

                    $total_balance = $mt_balance + ($user_wallet_details['balance'] ?? 0);
                } catch (Throwable  $e) {
                }
            }
        }

        return [
            'user_wallet_details' => $user_wallet_details ?? null,
            'mt_accounts_balance' => $mt_balance ?? null,
            'total_balance' => $total_balance ?? null,
            'has_mt_accounts' => $has_mt_accounts ?? null,
            'currencies' => $currencies ?? null,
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
            if ($user->application->approved == '-1') {
                $reject_comment = Order::query()->where('application_id', $user->application_id)
                ->where('order_type_id', 'application_verification')->latest('id')->pluck('comment')->first();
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
