<?php

namespace Database\Seeders;

use App\Models\Application;
use App\Models\AppType;
use App\Models\AppWallet;
use App\Models\Currency;
use App\Models\MtAccount;
use App\Models\MtGroup;
use Illuminate\Database\Seeder;

class FixMissingWalletsEntitiesSeeder extends Seeder
{
    private $def_currency_id ;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->def_currency_id = Currency::query()->where('code', 'USD')->value('id');

        $eligible_app_types = AppType::$walletableAppTypes;

        // AU ###################
        $au_apps = Application::query()
            ->doesntHaveWallet()
            ->whereHas('appType', function ($query) use ($eligible_app_types) {
                $query->whereIn('name', $eligible_app_types);
            })
            ->whereHas('affiliateWebsite', function ($query) {
                $query->where('iso', 'au');
            })
            ->get();

        $this->command->info('Fixing AU apps: ' . $au_apps->count());

        foreach ($au_apps as $app) {
            // Fix the app's missing wallet entities
            $new_wallet = $this->createAppEwallet($app);

            if ($new_wallet) {
                $this->command->info('Created new wallet for AU app: ' . $app->id);
            } else {
                $this->command->error('Failed to create wallet for AU app: ' . $app->id);
            }
        }

        $this->command->info('--------- All AU apps processed ---------');

        // Global ###################
        $global_apps = Application::query()
            ->doesntHaveWallet()
            ->whereHas('appType', function ($query) use ($eligible_app_types) {
                $query->whereIn('name', $eligible_app_types);
            })
            ->whereHas('affiliateWebsite', function ($query) {
                $query->where('iso', 'global');
            })
            ->get();

        $this->command->info('Fixing Global apps: ' . $global_apps->count());

        foreach ($global_apps as $app) {
            // Fix the app's missing wallet entities
            $new_wallet = $this->createAppEwallet($app);

            if ($new_wallet) {
                $this->command->info('Created new wallet for Global app: ' . $app->id);
            } else {
                $this->command->error('Failed to create wallet for Global app: ' . $app->id);
            }
        }

        $this->command->info('--------- All Global apps processed ---------');

        // KE ###################

        $ke_apps = Application::query()
            ->doesntHaveWallet()
            ->whereHas('appType', function ($query) use ($eligible_app_types) {
                $query->whereIn('name', $eligible_app_types);
            })
            ->whereHas('affiliateWebsite', function ($query) {
                $query->where('iso', 'africa');
            })
            ->get();

        $this->command->info('Fixing KE apps: ' . $ke_apps->count());

        foreach ($ke_apps as $app) {
            // Fix the app's missing wallet entities
            $new_wallet = $this->createAppEwallet($app);

            if ($new_wallet) {
                $this->command->info('Created new wallet for KE app: ' . $app->id);
            } else {
                $this->command->error('Failed to create wallet for KE app: ' . $app->id);
            }
        }

        $this->command->info('--------- All KE apps processed ---------');

        // JO ###################

        // $jo_apps = Application::query()
        //     ->hasReal()
        //    ->whereDoesntHave('mtAccount.mtGroup', function ($g) {
        //        $g->where('account_type', 'wallet');
        //    })
        //     ->whereHas('appType', function ($query) use ($eligible_app_types) {
        //         $query->whereIn('name', $eligible_app_types);
        //     })
        //     ->whereHas('affiliateWebsite', function ($query) {
        //         $query->where('iso', 'jo');
        //     })
        //     ->get();

        // $this->command->info('Fixing JO apps: ' . $jo_apps->count());

        // foreach ($jo_apps as $app) {
        //     // Fix the app's missing wallet entities
        //     $new_wallet = $this->createAppMtWallet($app);

        //     if ($new_wallet) {
        //         $this->command->info('Created new wallet for JO app: ' . $app->id);
        //     } else {
        //         $this->command->error('Failed to create wallet for JO app: ' . $app->id);
        //     }
        // }

        $this->command->info('--------- All JO apps processed ---------');
    }

    public function createAppEwallet(Application $app)
    {
        return AppWallet::query()->create([
            'application_id' => $app->id,
            'currency_id' => $this->def_currency_id,
            'balance' => '00.00',
        ]);
    }

    public function createAppMtWallet(Application $app)
    {
        // get first mt account active
        $mt_account = $app->mtAccount()
        ->activeAccount()
        ->whereHas('mtGroup', function ($g) {
            $g->where('account_type', 'real');
        })
        ->with([
            'mtGroup',
            'application.mainUser'
        ])
        ->first();

        if (!$mt_account) {
            $this->command->error('No active MT account found for app: ' . $app->id);

            return;
        }

        $walletGroup = MtGroup::query()
            ->where('account_type', 'wallet')
            ->where('trading_platform_id', $mt_account->mtGroup->trading_platform_id)
            ->where('trading_server_id', $mt_account->mtGroup->trading_server_id)
            ->where('status', 1)
            ->first();

        if (!$walletGroup) {
            $this->command->error('No wallet group found for app: ' . $app->id);

            return;
        }

        $userObj = $mt_account->application->mainUser;
        $login = $mt_account->login;

        if ($walletGroup) {
            $wallet_account = MtAccount::createUserMtAccount($userObj, $walletGroup, mt_login: $login);
            $wallet_account = json_decode((string) $wallet_account, true);
            if ($wallet_account['status'] == 'success') {
                $walletLogin = $wallet_account['data']['login'];

                // add a new account
                MtAccount::insertNewMtAccount('wallet', [
                    'login' => $walletLogin,
                    'application_id' => $userObj->application_id,
                    'mt_group_id' => $walletGroup->id,
                    'send_reports' => 0,
                ]);
            } else {
                $this->command->error('Failed to create wallet for app: ' . $app->id . ' - ' . $wallet_account['message']);
            }
        }

        return;
    }
}
