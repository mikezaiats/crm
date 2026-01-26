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

    /**
     * Entity-specific IDWise configurations.
     * Key is the affiliate website iso.
     */
    private const ENTITY_CONFIGS = [
        'global' => [
            'idwise_username' => 'e1c68eb1-c3d9-4f53-ba3d-2328c62b2db4',
            'idwise_password' => 'YTN7MoODqCd0pU9JiQ1UfzZwKFmhrH3E8g245ISX',
            'idwise_client_key' => 'QmFzaWMgWlRGak5qaGxZakV0WXpOa09TMDBaalV6TFdKaE0yUXRNak15T0dNMk1tSXlaR0kwT2pWVE1sUmthVWQwT1ROV1UyTjJhMFppY0hnd1EyVXpWVTVzTmtoRk5ITnhWMjgzZFhwdVprOD0=',
            'idwise_journey_id' => 'e1c68eb1-c3d9-4f53-ba3d-2328c62b2db4',
            'idwise_corporate_journey_id' => '371069db-4200-4ead-a88b-c5e2e064f9d5',
            'idwise_employee_upload_journey' => 'e1c68eb1-c3d9-4f53-ba3d-2328c62b2db4-no-selfie',
            'idwise_id_only_journey_id' => '44d6b20b-14a4-4b23-898a-02f9a8c2a30c',
            'idwise_id_utility_journey_id' => '6df459fa-cf79-4599-b110-e3696677cf5a',
        ],
        'jo' => [
            'idwise_username' => '2e092780-316e-454b-8e1f-f256275d83d4',
            'idwise_password' => 'I8veP1gUKxMT4s2ZDbW97XtG0qiaIooOCShcA1r5',
            'idwise_client_key' => 'QmFzaWMgTW1Vd09USTNPREF0TXpFMlpTMDBOVFJpTFRobE1XWXRaakkxTmpJM05XUTRNMlEwT2xsQ01uUnhPVUZVVFZSeldETnJiRFJxZUdOdWNGcHRkVlozWkVOU01tWkViM3BPZVdVNGRrcz0=',
            'idwise_journey_id' => '2e092780-316e-454b-8e1f-f256275d83d4',
            'idwise_corporate_journey_id' => null,
            'idwise_employee_upload_journey' => '2e092780-316e-454b-8e1f-f256275d83d4-no-selfie',
        ],
        'africa' => [
            'idwise_username' => '7c8ef90c-aa64-4a52-a803-a376656ca37e',
            'idwise_password' => '7qrhV9AVDIWumaRTeZ4HYwx1KtjCLE3nBh3lGgbo',
            'idwise_client_key' => 'QmFzaWMgTjJNNFpXWTVNR010WVdFMk5DMDBZVFV5TFdFNE1ETXRZVE0zTmpZMU5tTmhNemRsT2pKYWFFVnlTM2xQVWpWUlRrWmlXWFJ6UWxkV1NUUkhOMGhrTVd0bVRIQnVRa3AyUkRaWVFYVT0=',
            'idwise_journey_id' => '7c8ef90c-aa64-4a52-a803-a376656ca37e',
            'idwise_corporate_journey_id' => null,
            'idwise_employee_upload_journey' => '7c8ef90c-aa64-4a52-a803-a376656ca37e-no-selfie',
        ],
        'au' => [
            'idwise_username' => '2059c1d0-5635-42ba-94a1-06799284ea6a',
            'idwise_password' => 'Se4db3MGYi1ITrwLQZW2aJ94C6egsVclBvPDXuqp',
            'idwise_client_key' => 'QmFzaWMgTWpBMU9XTXhaREF0TlRZek5TMDBNbUpoTFRrMFlURXRNRFkzT1RreU9EUmxZVFpoT214cWVuUlpVVXBUVjIxQ05uQlZRVGg1ZUVOcFZsUXpjazV1ZFZKcmNUVjNOREptZGpWaWFEYz0=',
            'idwise_journey_id' => '2059c1d0-5635-42ba-94a1-06799284ea6a',
            'idwise_corporate_journey_id' => null,
            'idwise_employee_upload_journey' => '2059c1d0-5635-42ba-94a1-06799284ea6a-no-selfie',
        ],
        'cyprus' => [
            'idwise_username' => null,
            'idwise_password' => null,
            'idwise_client_key' => null,
            'idwise_journey_id' => null,
            'idwise_corporate_journey_id' => null,
            'idwise_employee_upload_journey' => null,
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

        foreach (self::ENTITY_CONFIGS as $iso => $entityConfigs) {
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
}
