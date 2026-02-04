<?php

namespace Database\Seeders;

use App\Models\AffiliateWebsite;
use App\Models\AffiliateWebsiteConfig;
use Illuminate\Database\Seeder;

class SumsubConfigSeeder extends Seeder
{
    /**
     * Global configs that apply to all entities.
     */
    private const GLOBAL_CONFIGS = [
        'sumsub_uri_service' => 'https://api.sumsub.com',
    ];

    /**
     * Entity-specific Sumsub configurations for sandbox environments.
     * Key is the affiliate website iso.
     */
    private const SANDBOX_ENTITY_CONFIGS = [
        'au' => [
            'sumsub_enabled' => 'true',
            'sumsub_app_token' => 'prd:tKb3c4YvYYz7JTWxIs4ajJxA.P2lnx8iMPJPIa06ccqD7hae07dkihaKB',
            'sumsub_secret_key' => 'DgkmYyaNX5oFd6KdLEE1LW3yZBK9Ib0Z',
        ],
    ];

    /**
     * Entity-specific Sumsub configurations for production environments.
     * Key is the affiliate website iso.
     */
    private const PRODUCTION_ENTITY_CONFIGS = [
        'au' => [
            'sumsub_enabled' => 'true',
            'sumsub_app_token' => 'prd:rtjCTrUMyuRhs54pvAGLNjZM.1w272prQjXlldSPMV1qezI7FzQ87954F',
            'sumsub_secret_key' => 'CXvRzDcsKjmWGGYtgwTeYYNqEXG014oC',
        ],
    ];

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Remove the old 'sumsub' key (replaced by 'sumsub_enabled')
        $deleted = AffiliateWebsiteConfig::query()->where('key', 'sumsub')->delete();
        $this->command->info("Removed {$deleted} old 'sumsub' config entries.");

        $configs = $this->isSandboxEnvironment() ? self::SANDBOX_ENTITY_CONFIGS : self::PRODUCTION_ENTITY_CONFIGS;

        foreach ($configs as $iso => $entityConfigs) {
            $affiliateWebsite = AffiliateWebsite::query()->where('iso', $iso)->first();

            if (!$affiliateWebsite) {
                $this->command->warn("Affiliate website with iso '{$iso}' not found. Skipping.");

                continue;
            }

            $this->command->info("Processing: {$affiliateWebsite->name} (iso: {$iso})");

            // Insert global configs
            foreach (self::GLOBAL_CONFIGS as $key => $value) {
                // Check if shared config has an override for this key
                if (array_key_exists($key, $entityConfigs) && $entityConfigs[$key] !== null) {
                    $this->upsertConfig($affiliateWebsite->id, $key, $entityConfigs[$key]);
                } else {
                    $this->upsertConfig($affiliateWebsite->id, $key, $value);
                }
            }

            // Insert entity-specific configs
            foreach ($entityConfigs as $key => $value) {
                // Skip if already handled by global configs override
                if (array_key_exists($key, self::GLOBAL_CONFIGS)) {
                    continue;
                }

                if ($value !== null) {
                    $this->upsertConfig($affiliateWebsite->id, $key, $value);
                }
            }

            $this->command->info("Completed {$iso}.");
        }

        $this->command->info('Sumsub config seeding completed.');
    }

    private function upsertConfig(int $affiliateWebsiteId, string $key, string $value): void
    {
        AffiliateWebsiteConfig::withoutEvents(function () use ($affiliateWebsiteId, $key, $value) {
            AffiliateWebsiteConfig::query()->updateOrCreate(
                [
                    'affiliate_website_id' => $affiliateWebsiteId,
                    'key' => $key,
                ],
                [
                    'value' => $value,
                    'type' => 'text',
                ]
            );
        });

        $this->command->line("  - {$key}");
    }

    private function isSandboxEnvironment(): bool
    {
        return in_array(
            app()->environment(),
            ['local', 'staging', 'development', 'pre-prod', 'stg-prod'],
        );
    }
}
