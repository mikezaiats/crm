<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\AffiliateWebsite;
use App\Models\Country;
use App\Models\CountryEntityRiskLevel;
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;

class GlobalHighRiskCountriesSeeder extends Seeder
{
    /**
     * Global Entity
     */
    private const GLOBAL_AFFILIATE_ISO = 'global';

    /**
     * ISO-3 country risk classification
     */
    private const RISK_MAP = [
        // high_risk
        CountryEntityRiskLevel::RISK_RATING['3'] => [
            'PRK',
            'IRN',
            'MMR',
            'VEN',
            'YEM',
        ],

        // meduim_risk
        CountryEntityRiskLevel::RISK_RATING['2'] => [
            'DZA',
            'AGO',
            'BOL',
            'BGR',
            'CMR',
            'CIV',
            'COD',
            'HTI',
            'KEN',
            'LAO',
            'LBN',
            'MCO',
            'NAM',
            'NPL',
            'SDN',
            'VIM',
            'VGB',
            'BLR',
            'IRQ',
            'UKR',
        ],
    ];

    /**
     * @return void
     */
    public function run(): void
    {
        $affiliate = AffiliateWebsite::query()
            ->whereIso(self::GLOBAL_AFFILIATE_ISO)
            ->first();

        if (! $affiliate) {
            $this->command->error('Global affiliate website (iso=global) not found.');

            return;
        }

        $riskLevels = array_flip(CountryEntityRiskLevel::RISK_RATING);

        $countries = Country::query()->select(['id', 'iso_country_code'])->get();

        foreach ($countries as $country) {
            $riskKey = $this->resolveRiskKey($country->iso_country_code);

            $riskLevel = $riskLevels[$riskKey] ?? $riskLevels['low_risk'];

            CountryEntityRiskLevel::updateOrCreate(
                [
                    'country_id' => $country->id,
                    'affiliate_website_id' => $affiliate->id,
                ],
                [
                    'risk_level' => (int) $riskLevel,
                ]
            );

            $this->command->info(
                "Set risk level '{$riskKey}' for country ISO '{$country->iso_country_code}'."
            );
        }

        $this->logMissingIsoCodes($countries);

        $this->command->info('GlobalHighRiskCountriesSeeder has been executed successfully.');
    }

    /**
     * @param string $iso
     *
     * @return string
     */
    private function resolveRiskKey(string $iso): string
    {
        foreach (self::RISK_MAP as $riskKey => $isoList) {
            if (in_array($iso, $isoList, true)) {
                return (string) $riskKey;
            }
        }

        return CountryEntityRiskLevel::RISK_RATING['1']; // low_risk
    }

    /**
     * Logs ISO codes present in the risk map but missing in DB
     */
    private function logMissingIsoCodes(Collection $countries): void
    {
        $existingIso = $countries
            ->pluck('iso_country_code')
            ->filter()
            ->unique()
            ->all();

        $mappedIso = array_merge(...array_values(self::RISK_MAP));

        $missing = array_diff($mappedIso, $existingIso);

        if (!empty($missing)) {
            $this->command->info(
                'Risk-mapped ISO codes missing in countries table: ' .
                implode(', ', $missing)
            );
        }
    }
}
