<?php

namespace Database\Seeders;

use App\Models\Application;
use Illuminate\Database\Seeder;
use App\Models\IngotAe\Registration;

class FixAeClientsDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Registration::truncate();

        $this->command->info('Cleared ingot_ae.registrations table.');

        $ae_apps = Application::eligibleForIngotAe()
            ->with([
                'mainUser.country:id,name',
                'appRelation.closerApplication.mainUser'
            ])
            ->get();

        $this->command->info('Fetched '.$ae_apps->count().' eligible applications for Ingot AE.');

        foreach ($ae_apps as $app) {
            $account_manager = $app->appRelation?->closerApplication?->mainUser?->full_name ?? null;
            $mainUser = $app->mainUser;

            Registration::query()->updateOrCreate(
                ['application_id' => $app->id],
                [
                    'name' => $mainUser->full_name ?? null,
                    'email' => $mainUser->email ?? null,
                    'phone' => $mainUser->phone ?? null,
                    'country' => $mainUser->country?->name ?? null,
                    'account_manager' => $account_manager,
                    'created_at' => $app->created_at ?? now(),
                ]
            );

            $this->command->info('Processed Application ID: '.$app->id);
        }
    }
}
