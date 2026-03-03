<?php

namespace Database\Seeders;

use App\Models\AffiliateWebsite;
use App\Models\Country;
use App\Models\Currency;
use App\Models\PaymentGateway;
use Illuminate\Database\Seeder;

class AddLocalTransferEgyptPaymentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $newPayment = PaymentGateway::updateOrCreate([
            'slug' => 'local-egypt-transfer',
        ], [
            'name' => 'Local Transfer Egypt',
            'min_deposit' => 1,
            'max_deposit' => 100000,
            'min_withdrawal' => 0,
            'max_withdrawal' => 0,
            'websites' => json_encode(AffiliateWebsite::query()->whereIn('iso', ['global'])->pluck('id')),
            'currencies' => json_encode(Currency::query()->whereIn('code', ['USD', 'EGP'])->pluck('id')),
            'allow_withdraw' => true,
            'deposit_type' => 0,
            'deposit_fees' => 0,
            'withdrawal_fees' => 0,
            'icon' => 'local-transfer.png',
            'countries' => json_encode(Country::whereIn('country_code', ['EG'])->pluck('id')),
            'countries_withdraw' => json_encode(Country::whereIn('country_code', ['EG'])->pluck('id')),
        ]);

        $this->command->info('Payment Gateway Local Transfer Egypt added or updated successfully. ID: ' . $newPayment->name);
    }
}
