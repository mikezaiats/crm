<?php

namespace Database\Seeders;

use App\Models\AffiliateWebsite;
use App\Models\PaymentGateway;
use App\Models\PaymentGatewayConfig;
use Illuminate\Database\Seeder;

class DeusXPayPaymentConfigSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $paymentGateway = PaymentGateway::updateOrCreate([
            'slug' => 'deus-x-pay',
        ], [
            'name' => 'DeusXPay',
            'deposit_fees' => '0',
            'withdrawal_fees' => '0',
            'icon' => 'pleaseUploadImage.jpg',
            'withdrawal_icon' => null,
            'currencies' => '["1"]',
            'countries_withdraw' => '["all"]',
            'allow_withdraw' => 1,
            'deposit_type' => 1,
            'min_deposit' => 1,
            'max_deposit' => 10000,
            'websites' => json_encode(['3']),
        ]);

        $configs = [
            'BASE_URL' => 'https://preprod-api.deusxpay.com',
            'PROFILE_ID' => 'c282b569-b6d4-460c-9e23-2c1cf7c682bc',
            'API_KEY' => 'aGF5dm4tYXBpLWtleS0xMzcxNjgxNC04YTY1LTRjMjYtOWJlZC0zODY4NTZmOGIxYTg6QXJqQU5idVg1aGJlTzNFeVNMbHFTVUFreTVQbXFlN0g=',
            'API_SECRET' => '29b47420ba4220824578ea5dc6647c04c4cffc0f1cf50aac8b967e7968e9da92',
            'WEBHOOK_TOKEN' => '2CQYBlYXYLnH7zj2s9slsdoooye0qSr5',
        ];

        AffiliateWebsite::query()
            ->whereNotNull('regulation_entity_id')
            ->whereIn('iso', ['global', 'africa'])
            ->each(function ($affiliateWebsite) use ($configs, $paymentGateway) {
                foreach ($configs as $key => $config) {
                    PaymentGatewayConfig::query()
                        ->updateOrCreate([
                            'affiliate_website_id' => $affiliateWebsite->id,
                            'payment_gateway_id' => $paymentGateway->id,
                            'key' => $key,
                        ], [
                            'value' => $config,
                        ]);
                }
            });
    }
}
