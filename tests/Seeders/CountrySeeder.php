<?php

declare(strict_types=1);

namespace Tests\Seeders;

use App\Models\Country;
use Illuminate\Database\Seeder;

class CountrySeeder extends Seeder
{
    public function run(): void
    {
        $countries = [
            [
                'name' => 'Australia',
                'nationality' => 'Australian',
                'country_code' => 'AU',
                'country_number' => '036',
                'nationality_code' => '36',
                'iso_country_code' => 'AUS',
                'phone_code' => '61',
                'mt_region' => 'australia',
                'region' => 'Asia & Pacific',
            ],
            [
                'name' => 'Egypt',
                'nationality' => 'Egyptian',
                'country_code' => 'EG',
                'country_number' => '818',
                'nationality_code' => '818',
                'iso_country_code' => 'EGY',
                'phone_code' => '20',
                'mt_region' => 'egypt',
                'region' => 'Arab States',
            ],
            [
                'name' => 'France',
                'nationality' => 'French',
                'country_code' => 'FR',
                'country_number' => '250',
                'nationality_code' => '250',
                'iso_country_code' => 'FRA',
                'phone_code' => '33',
                'mt_region' => 'europe',
                'region' => 'Europe',
            ],
            [
                'name' => 'Germany',
                'nationality' => 'German',
                'country_code' => 'DE',
                'country_number' => '276',
                'nationality_code' => '276',
                'iso_country_code' => 'DEU',
                'phone_code' => '49',
                'mt_region' => 'europe',
                'region' => 'Europe',
            ],
            [
                'name' => 'Jordan',
                'nationality' => 'Jordanian',
                'country_code' => 'JO',
                'country_number' => '962',
                'nationality_code' => '400',
                'iso_country_code' => 'JOR',
                'phone_code' => '962',
                'mt_region' => 'jordan',
                'region' => 'Arab States',
            ],
            [
                'name' => 'Kenya',
                'nationality' => 'Kenyan',
                'country_code' => 'KE',
                'country_number' => '404',
                'nationality_code' => '404',
                'iso_country_code' => 'KEN',
                'phone_code' => '254',
                'mt_region' => 'africa',
                'region' => 'Africa',
            ],
            [
                'name' => 'Saudi Arabia',
                'nationality' => 'Saudi, Saudi Arabian',
                'country_code' => 'SA',
                'country_number' => '682',
                'nationality_code' => '682',
                'iso_country_code' => 'SAU',
                'phone_code' => '966',
                'mt_region' => 'saudi arabia and bahrain',
                'region' => 'Arab States',
            ],
            [
                'name' => 'United Arab Emirates',
                'nationality' => 'Emirati, Emirian, Emiri',
                'country_code' => 'AE',
                'country_number' => '784',
                'nationality_code' => '784',
                'iso_country_code' => 'ARE',
                'phone_code' => '971',
                'mt_region' => 'emirates',
                'region' => 'Arab States',
            ],
            [
                'name' => 'United Kingdom',
                'nationality' => 'British, UK',
                'country_code' => 'GB',
                'country_number' => '826',
                'nationality_code' => '826',
                'iso_country_code' => 'GBR',
                'phone_code' => '44',
                'mt_region' => 'europe',
                'region' => 'Europe',
            ],
            [
                'name' => 'United States',
                'nationality' => 'American',
                'country_code' => 'US',
                'country_number' => '1',
                'nationality_code' => '840',
                'iso_country_code' => 'USA',
                'phone_code' => '1',
                'mt_region' => 'north america',
                'region' => 'North America',
            ],
        ];

        foreach ($countries as $data) {
            $data['websites'] = ['all'];
            $data['nationalities_websites'] = ['all'];

            Country::query()->updateOrCreate(
                ['country_code' => $data['country_code']],
                $data
            );
        }
    }
}
