<?php

namespace Database\Seeders;

use App\Models\Application;
use App\Models\Referral;
use Illuminate\Database\Seeder;

class HandleOrganicAppsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('Handling organic and campaign applications...');

        $apps = Application::query()->whereDoesntHave('referral')->referralSource(1);

        $organicReferralId = Referral::query()->where('ref_code', 'organic')->value('id');

        $campaignReferralId = Referral::query()->where('ref_code', 'campaign')->value('id');

        if ($organicReferralId) {
            $organicApps = clone $apps->doesntHaveUtmData()->get();

            if (!$organicApps->isEmpty()) {
                $chunks = array_chunk($organicApps->toArray(), 5000);
                foreach ($chunks as $chunk) {
                    Application::query()->whereIn('id', array_column($chunk, 'id'))->update(['referral_id' => $organicReferralId]);

                    $this->command->info('Updated '.count($chunk).' applications to organic referral.');
                }
            } else {
                $this->command->warn('No organic applications found.');
            }
        } else {
            $this->command->warn('No organic referral found.');
        }

        if ($campaignReferralId) {
            $campaignApps = clone $apps->hasUtmData()->get();

            if (!$campaignApps->isEmpty()) {
                $chunks = array_chunk($campaignApps->toArray(), 5000);

                foreach ($chunks as $chunk) {
                    Application::query()->whereIn('id', array_column($chunk, 'id'))->update(['referral_id' => $campaignReferralId]);

                    $this->command->info('Updated '.count($chunk).' applications to campaign referral.');
                }
            } else {
                $this->command->warn('No campaign applications found.');
            }
        } else {
            $this->command->warn('No campaign referral found.');
        }
    }
}
