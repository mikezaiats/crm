<?php

namespace Database\Seeders;

use App\Models\AccountForm;
use App\Models\AccountFormCategory;
use App\Models\AffiliateWebsite;
use Illuminate\Database\Seeder;

class JorAccountFormSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $account_form_category_id = AccountFormCategory::query()
            ->where('name', 'INGOT Brokers Documents')
            ->value('id');

        if (!$account_form_category_id) {
            $this->command->error('AccountFormCategory "INGOT Brokers Documents" not found.');
        }

        $websites = AffiliateWebsite::query()
            ->where('iso', 'jo')
            ->value('id');

        if (!$websites) {
            $this->command->error('No AffiliateWebsite found for ISO "jo".');
        }

        AccountForm::query()->create([
            'key' => 'annex-no-5-prohibited-activities-and-practices',
            'name' => 'Annex No. 5 - Prohibited Activities and Practices',
            'file' => 'jor-annex-no-5-prohibited-activities-and-practices.pdf',
            'account_form_category_id' => $account_form_category_id,
            'countries' => json_encode(['all']),
            'websites' => json_encode(["$websites"]),
        ]);

        $this->command->info('Account form "Annex No. 5" created successfully for Jordan.');
    }
}
