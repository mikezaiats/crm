<?php

declare(strict_types=1);

namespace Tests\Seeders;

use App\Models\AffiliateWebsite;
use Illuminate\Database\Seeder;

class AffiliateWebsiteSeeder extends Seeder
{
    public function run(): void
    {
        $affiliateWebsites = [
            [
                'name' => 'betaportal.ingotbrokers.com.au',
                'crm_name' => 'betaportal.ingotbrokers.com.au',
                'site_name' => 'betaportal.ingotbrokers.com.au',
                'aliases' => ['betaportal.ingotbrokers.com.au'],
                'iso' => 'au',
                'regulation_entity_id' => null,
            ],
            [
                'name' => 'betaportal.ingotbrokers.com.jo',
                'crm_name' => 'betaportal.ingotbrokers.com.jo',
                'site_name' => 'betaportal.ingotbrokers.com.jo',
                'aliases' => ['portal.ingotbrokers.com.jo'],
                'iso' => 'jo',
                'regulation_entity_id' => null,
            ],
            [
                'name' => 'betaportal-dev.ingotbrokers.com',
                'crm_name' => 'betaportal-dev.ingotbrokers.com',
                'site_name' => 'betaportal-dev.ingotbrokers.com',
                'aliases' => ['ingotbrokers.local'],
                'iso' => 'global',
                'regulation_entity_id' => null,
            ],
            [
                'name' => 'betaportal.ingotbrokersafrica.com',
                'crm_name' => 'betaportal.ingotbrokersafrica.com',
                'site_name' => 'betaportal.ingotbrokersafrica.com',
                'aliases' => [],
                'iso' => 'africa',
                'regulation_entity_id' => null,
            ],
            [
                'name' => 'betaportal.ingotbrokers.com.cyprus',
                'crm_name' => 'betaportal.ingotbrokers.com.cyprus',
                'site_name' => 'betaportal.ingotbrokers.com.cyprus',
                'aliases' => [],
                'iso' => 'cyprus',
                'regulation_entity_id' => null,
            ],
        ];

        foreach ($affiliateWebsites as $data) {
            AffiliateWebsite::query()->updateOrCreate(
                ['iso' => $data['iso']],
                $data
            );
        }
    }
}
