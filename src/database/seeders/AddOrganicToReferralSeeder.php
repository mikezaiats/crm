<?php

namespace Database\Seeders;

use App\Models\AffiliateWebsite;
use App\Models\AppRelationCountryAssign;
use App\Models\Referral;
use Illuminate\Database\Seeder;

class AddOrganicToReferralSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $site_ids = AffiliateWebsite::pluck('id')->toArray();
        $site_ids = json_encode($site_ids);

        Referral::updateOrCreate(
            ['name' => 'Organic'],
            [
                'ref_code' => 'organic',
                'websites' => $site_ids
            ],
        );

        $organic_id = (string) Referral::where('ref_code', 'organic')->value('id');

        $assign = AppRelationCountryAssign::whereJsonLength('referral_ids', '>', 1)->get();
        foreach ($assign as $item) {
            $item->referral_ids = array_diff($item->referral_ids, ['30']);
            $item->referral_ids = array_unique(array_merge($item->referral_ids, [$organic_id]));
            $item->save();

            $this->command->info('Updated AppRelationCountryAssign ID: ' . $item->id);
        }

        $this->command->info('Organic referral added and assigned where applicable.');
    }
}
