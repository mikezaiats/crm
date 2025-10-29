<?php

namespace Database\Seeders;

use App\Models\AffiliateWebsiteConfig;
use Illuminate\Database\Seeder;

class RemoveExtraSiteConfigSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        AffiliateWebsiteConfig::query()
            ->whereIn('key', [
                'brand_dark_icon',
                'client_eligibility',
                'site_career_email',
                'enable_dynamic_calculator',
            ])
            ->delete();

        $this->command->info('Removed extra site configurations from affiliate_website_configs table.');
    }
}
