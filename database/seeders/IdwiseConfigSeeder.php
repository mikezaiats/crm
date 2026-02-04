<?php

namespace Database\Seeders;

use App\Models\AffiliateWebsite;
use App\Models\AffiliateWebsiteConfig;
use Illuminate\Database\Seeder;

class IdwiseConfigSeeder extends Seeder
{
    /**
     * Global configs that apply to all entities.
     */
    private const GLOBAL_CONFIGS = [
        'idwise_base_url' => 'https://api.idwise.com/journey',
        'idwise_studio_url' => 'https://idwise.studio/journeys',
        'idwise_enabled' => 'true',
        'idwise_store_documents' => 'true',
        'idwise_corporate_enabled' => 'false',
    ];

    private const SHARED_CONFIGS = [
        'global' => [
            'idwise_username' => 'e1c68eb1-c3d9-4f53-ba3d-2328c62b2db4',
            'idwise_journey_id' => 'e1c68eb1-c3d9-4f53-ba3d-2328c62b2db4',
            'idwise_corporate_journey_id' => '371069db-4200-4ead-a88b-c5e2e064f9d5',
            'idwise_employee_upload_journey' => 'e1c68eb1-c3d9-4f53-ba3d-2328c62b2db4-no-selfie',
            'idwise_id_only_journey_id' => '44d6b20b-14a4-4b23-898a-02f9a8c2a30c',
            'idwise_id_utility_journey_id' => '6df459fa-cf79-4599-b110-e3696677cf5a',
        ],
        'jo' => [
            'idwise_username' => '2e092780-316e-454b-8e1f-f256275d83d4',
            'idwise_journey_id' => '2e092780-316e-454b-8e1f-f256275d83d4',
            'idwise_corporate_journey_id' => '177a2f66-2d56-4ad3-81e4-8a703a821255',
            'idwise_employee_upload_journey' => '2e092780-316e-454b-8e1f-f256275d83d4-no-selfie',
        ],
        'africa' => [
            'idwise_username' => '7c8ef90c-aa64-4a52-a803-a376656ca37e',
            'idwise_journey_id' => '7c8ef90c-aa64-4a52-a803-a376656ca37e',
            'idwise_corporate_journey_id' => 'b1d943ed-3f17-4899-92c9-5f6ae3039abc',
            'idwise_employee_upload_journey' => '7c8ef90c-aa64-4a52-a803-a376656ca37e-no-selfie',
        ],
        'au' => [
            'idwise_username' => null,
            'idwise_journey_id' => null,
            'idwise_corporate_journey_id' => null,
            'idwise_employee_upload_journey' => null,
        ],
        'cyprus' => [
            'idwise_username' => null,
            'idwise_journey_id' => null,
            'idwise_corporate_journey_id' => null,
            'idwise_employee_upload_journey' => null,
        ],
    ];

    /**
     * Entity-specific IDWise configurations.
     * Key is the affiliate website iso.
     */
    private const SANDBOX_ENTITY_CONFIGS = [
        'global' => [
            'idwise_password' => 'oNyuk2tvafm4Uq8CTsdD7xA0zJOXF2PbEg69Z5jR',
            'idwise_client_key' => 'QmFzaWMgWlRGak5qaGxZakV0WXpOa09TMDBaalV6TFdKaE0yUXRNak15T0dNMk1tSXlaR0kwT25CeFVXRjJXVXhYWkdsT01VRlBkRk5GYjJkSmVHSkVhbEJMYmpabE9VWTRXSE14ZVRWeWVHWT0=',
        ],
        'jo' => [
            'idwise_password' => 'j7vGVKQbHXz0faSrB8I41AJaMi4MxFqNLZRCypYE',
            'idwise_client_key' => 'QmFzaWMgTW1Vd09USTNPREF0TXpFMlpTMDBOVFJpTFRobE1XWXRaakkxTmpJM05XUTRNMlEwT2xKVGIyNVFSazl6VmpaSU16STFWWGhEWjJOb1MxYzRaWFJ4VGpkNVFVbGFWRzFYVEhSWWJIWT0=',
        ],
        'africa' => [
            'idwise_password' => 'pgSPZhVtHOxjq2QnT0L3mcEGCu6qUkRBrNI58Y7a',
            'idwise_client_key' => 'QmFzaWMgTjJNNFpXWTVNR010WVdFMk5DMDBZVFV5TFdFNE1ETXRZVE0zTmpZMU5tTmhNemRsT2tjNFYxQnpURzR5TTIxaFFVSnNXalJKTUhSSVMzVjNlRVpVVldablVHSTNZMDkyT1dWRGVtaz0=',
        ],
        'au' => [
            'idwise_password' => null,
            'idwise_client_key' => null,
        ],
        'cyprus' => [
            'idwise_password' => null,
            'idwise_client_key' => null,
        ],
    ];

    private const PRODUCTION_ENTITY_CONFIGS = [
        'global' => [
            'idwise_password' => 'SaKeN26U6MZGh1lRiborYHQoBP7TgmIdzW3Fn4kv',
            'idwise_client_key' => 'QmFzaWMgWlRGak5qaGxZakV0WXpOa09TMDBaalV6TFdKaE0yUXRNak15T0dNMk1tSXlaR0kwT2xCcVlWaGxXV3cyT1U1SmIzZFdlSGx6VDBFM2NIWnBhak5YU21RMU5YcEhWV05STUVWclJIUT0=',
        ],
        'jo' => [
            'idwise_password' => 'YHfUhQx8b2lOXSvBWCYzVrcuE2jaJtkyMNg19w6d',
            'idwise_client_key' => 'QmFzaWMgTW1Vd09USTNPREF0TXpFMlpTMDBOVFJpTFRobE1XWXRaakkxTmpJM05XUTRNMlEwT2xwTWIyMVdkemxsZERRM1UzVkRiRWhWT0RJMVltbEdaMnBTUVZSUE1XNUhhbEZFV0RaNmVFST0=',
        ],
        'africa' => [
            'idwise_password' => 'YmRIX8biD9HPhaV9jJ4B7lFxSAnCtbyUecrqZWop',
            'idwise_client_key' => 'QmFzaWMgTjJNNFpXWTVNR010WVdFMk5DMDBZVFV5TFdFNE1ETXRZVE0zTmpZMU5tTmhNemRsT2tVelQwdFlaV3BWWVc0MlozbDNhMUV3TVRsdmNsSkVOVmw2UW1NMFZtUkpZa1pqYlhSQmFHWT0=',
        ],
        'au' => [
            'idwise_password' => null,
            'idwise_client_key' => null,
        ],
        'cyprus' => [
            'idwise_password' => null,
            'idwise_client_key' => null,
        ],
    ];

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Remove the old 'id_wise' key (replaced by 'idwise_enabled')
        $deleted = AffiliateWebsiteConfig::query()->where('key', 'id_wise')->delete();
        $this->command->info("Removed {$deleted} old 'id_wise' config entries.");

        $configs = $this->isSandboxEnviroment() ? self::SANDBOX_ENTITY_CONFIGS : self::PRODUCTION_ENTITY_CONFIGS;

        // merge shared configs into each entity config
        $allConfigs = [];
        foreach ($configs as $iso => $entityConfigs) {
            if (array_key_exists($iso, self::SHARED_CONFIGS)) {
                $allConfigs[$iso] = array_merge(
                    self::SHARED_CONFIGS[$iso],
                    $entityConfigs
                );
            }
        }

        foreach ($allConfigs as $iso => $entityConfigs) {
            $affiliateWebsite = AffiliateWebsite::query()->where('iso', $iso)->first();

            if (!$affiliateWebsite) {
                $this->command->warn("Affiliate website with iso '{$iso}' not found. Skipping.");

                continue;
            }

            $this->command->info("Processing: {$affiliateWebsite->name} (iso: {$iso})");

            // Insert global configs
            foreach (self::GLOBAL_CONFIGS as $key => $value) {
                $this->upsertConfig($affiliateWebsite->id, $key, $value);
            }

            // Insert entity-specific configs
            foreach ($entityConfigs as $key => $value) {
                if ($value !== null) {
                    $this->upsertConfig($affiliateWebsite->id, $key, $value);
                }
            }

            $this->command->info("Completed {$iso}.");
        }

        $this->command->info('IDWise config seeding completed.');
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

    private function isSandboxEnviroment(): bool
    {
        return in_array(
            app()->environment(),
            ['local', 'staging', 'development', 'pre-prod', 'stg-prod'],
        );
    }
}
