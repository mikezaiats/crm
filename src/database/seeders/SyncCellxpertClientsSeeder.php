<?php

namespace Database\Seeders;

use App\Models\Application;
use App\Models\Cellxpert\Account;
use App\Models\Cellxpert\Affiliate;
use App\Models\Cellxpert\Registration;
use App\Models\Cellxpert\Transaction;
use Illuminate\Database\Seeder;

class SyncCellxpertClientsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // get all applications connected with cellxpert
        $cx_aff_apps = Application::query()
            ->whereHas('cellxpertApplication')
            ->with([
                'cellxpertApplication',
                'childAppsRelations.childApplication.realMtAccount.mtGroup.tradingServer:id,name',
                'childAppsRelations.childApplication.realMtAccount.mtGroup.tradingPlatform:id,name',
                'childAppsRelations.childApplication.mainUser.country:id,country_code',
                'childAppsRelations.childApplication.approvedDepositsAndWithdrawals.transactionType:id,key',
                'childAppsRelations.childApplication.approvedDepositsAndWithdrawals.recCurrency:id,code',
            ])
            ->get();

        $this->command->info('Total applications connected with cellxpert: ' . $cx_aff_apps->count());

        //  get and sync affiliates
        foreach ($cx_aff_apps as $ingot_app) {
            $affiliate_id = $ingot_app->cellxpertApplication->affiliate_id;
            $ingot_app_id = $ingot_app->id;

            // check if exists in affiliate
            $aff_cx = Affiliate::query()->where('affiliate_id', $affiliate_id)->first();
            if ($aff_cx) {
                $this->command->warn('Affiliate exists for application ID: ' . $ingot_app_id . ' - CX ID: ' . $affiliate_id);

                continue;
            }

            $this->command->info('Creating new affiliate for application ID: ' . $ingot_app_id . ' - CX ID: ' . $affiliate_id);

            Affiliate::query()->create([
                'affiliate_id' => $affiliate_id,
                'user_id' => $ingot_app_id,
            ]);
        }

        //  get and sync referred clients mt accounts
        foreach ($cx_aff_apps as $ingot_app) {
            $affiliate_id = $ingot_app->cellxpertApplication->affiliate_id;
            $ingot_app_id = $ingot_app->id;

            // get registered clients
            $registered_clients = $ingot_app->childAppsRelations;

            // count of registered clients
            $referred_clients_count = $registered_clients->count();
            $this->command->info('Application ID: ' . $ingot_app_id . ' - CX ID: ' . $affiliate_id . ' - Referred clients count: ' . $referred_clients_count);

            if (!$referred_clients_count) {
                $this->command->warn('No referred clients for application ID: ' . $ingot_app_id . ' - CX ID: ' . $affiliate_id);

                continue;
            }

            // 1. get and sync registrations
            foreach ($registered_clients as $relation) {
                // get user application
                $register = $relation->childApplication;

                $cx_registration = Registration::query()->where('user_id', $register->id)->first();
                if ($cx_registration) {
                    $this->command->warn('Registration exists in Cellxpert for application ID: ' . $register->id);

                    continue;
                }

                $this->command->info('Creating registration in Cellxpert for application ID: ' . $register->id);

                Registration::query()->create([
                    'user_id' => $register->id,
                    'cxd' => $affiliate_id . '_0',
                    'affiliate_id' => $affiliate_id,
                    'registration_date' => $register->created_at,
                    'last_modification_date' => $register->updated_at,
                    'country_iso' => $register->mainUser->country->country_code ?? null,
                ]);
            }

            // 2. get and sync mt accounts
            foreach ($registered_clients as $relation) {
                // get user application
                $register = $relation->childApplication;

                $ingot_mt_account = $register->realMtAccount;
                if (!$ingot_mt_account) {
                    $this->command->warn('No MT account for referred client ID: ' . $register->id);

                    continue;
                }

                // fetch mt accounts
                foreach ($ingot_mt_account as $account) {
                    $trading_server_name = $account->mtGroup->tradingServer->name;
                    $trading_platform_name = $account->mtGroup->tradingPlatform->name;

                    $cx_mt = Account::query()
                        ->where('user_id', $account->application_id)
                        ->where('login', $account->login)
                        ->where('server_name', $trading_server_name)
                        ->where('platform', $trading_platform_name)
                        ->where('type', 'real')
                        ->first();

                    if ($cx_mt) {
                        $this->command->warn('MT account exists in Cellxpert for login: ' . $account->login . ' - Application ID: ' . $account->application_id);

                        continue;
                    }

                    $this->command->info('Creating MT account in Cellxpert for login: ' . $account->login . ' - Application ID: ' . $account->application_id);

                    Account::query()->create([
                        'user_id' => $account->application_id,
                        'login' => $account->login,
                        'server_name' => $trading_server_name,
                        'platform' => $trading_platform_name,
                        'type' => 'real',
                    ]);
                }
            }

            // 3. get and sync deposits and withdrawals
            foreach ($registered_clients as $relation) {
                // get user application
                $register = $relation->childApplication;

                $ingot_transactions = $register->approvedDepositsAndWithdrawals;
                if (!$ingot_transactions) {
                    $this->command->warn('No approved transactions for referred client ID: ' . $register->id);

                    continue;
                }

                foreach ($ingot_transactions as $transaction) {
                    $transaction_type = $transaction?->transactionType?->key;
                    $transaction_currency = $transaction?->recCurrency?->code;

                    $cx_tx = Transaction::query()
                        ->where('user_id', $transaction->application_id)
                        ->where('transaction_id', $transaction->id)
                        ->where('type', $transaction_type)
                        ->first();

                    if ($cx_tx) {
                        $this->command->warn('Transaction exists in Cellxpert for transaction ID: ' . $transaction->id . ' - Application ID: ' . $transaction->application_id);

                        continue;
                    }

                    $this->command->info('Creating transaction in Cellxpert for transaction ID: ' . $transaction->id . ' - Application ID: ' . $transaction->application_id);

                    Transaction::query()->create([
                        'user_id' => $transaction->application_id,
                        'transaction_id' => $transaction->id,
                        'type' => $transaction_type,
                        'amount' => $transaction->rec_amount,
                        'date' => $transaction->executed_at ?? $transaction->created_at,
                        'base_currency' => $transaction_currency,
                        'product_id' => null,
                    ]);
                }
            }
        }
    }
}
