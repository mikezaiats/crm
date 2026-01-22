<?php

namespace Database\Seeders;

use App\Models\Country;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CyprusAvailableCountriesSeeder extends Seeder
{
    /**
     * Run the database seeds (single function version).
     */
    public function run(): void
    {
        $allowed_countries = [
            'CY','CZ','DK','EE','DE','GR','NL','NO','PL','PT','SI','SE',
        ];
        $site_id = '5';
        $chunk = 500;

        DB::transaction(function () use ($allowed_countries, $site_id, $chunk) {
            $toRemoveCount = Country::query()
                ->where(function ($q) use ($site_id) {
                    $q->whereJsonContains('websites', $site_id)->orWhereJsonContains('websites', (int) $site_id);
                })
                ->whereNotIn('country_code', $allowed_countries)
                ->count();

            $this->command->info("Countries to remove website {$site_id} from: {$toRemoveCount}");

            $removedCount = 0;

            Country::query()
                ->where(function ($q) use ($site_id) {
                    $q->whereJsonContains('websites', $site_id)->orWhereJsonContains('websites', (int) $site_id);
                })
                ->whereNotIn('country_code', $allowed_countries)
                ->orderBy('id')
                ->chunkById($chunk, function ($countries) use (&$removedCount, $site_id) {
                    foreach ($countries as $country) {
                        $original = (array) ($country->websites ?? []);
                        $normalized = array_map('strval', $original);

                        $updated = array_values(array_diff($normalized, [$site_id]));
                        if ($updated !== $normalized) {
                            $country->websites = $updated;
                            $country->save();
                            $removedCount++;

                            $this->command->line(' - Removed from '.$country->country_code);
                        }
                    }
                });

            $updatedCount = 0;

            Country::query()
                ->whereJsonLength('websites', '>', 0)
                ->orderBy('id')
                ->chunkById($chunk, function ($countries) use (&$updatedCount, $site_id) {
                    foreach ($countries as $country) {
                        $current = (array) ($country->nationalities_websites ?? []);
                        $normalized = array_map('strval', $current);

                        if (!in_array($site_id, $normalized, true)) {
                            $normalized[] = $site_id;
                            $country->nationalities_websites = array_values(array_unique($normalized));
                            $country->save();
                            $updatedCount++;

                            $this->command->line(' - Updated nationalities_websites for '.$country->country_code);
                        }
                    }
                });

            $this->command->info(sprintf(
                'Done. Removed website %s from %d countries; updated nationalities_websites on %d countries.',
                $site_id,
                $removedCount,
                $updatedCount
            ));
        });
    }
}
