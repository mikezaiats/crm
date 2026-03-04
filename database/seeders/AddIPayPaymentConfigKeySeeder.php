<?php

namespace Database\Seeders;

use App\Models\AffiliateWebsiteConfig;
use App\Models\PaymentGateway;
use App\Models\PaymentGatewayConfig;
use Illuminate\Database\Seeder;

class AddIPayPaymentConfigKeySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $baseApi = 'https://apis.ipayafrica.com/payments/v2';

        $paymentGateway = PaymentGateway::where('slug', 'iPay')->first();
        $websites = json_decode($paymentGateway->websites, true);

        foreach ($websites as $website) {
            PaymentGatewayConfig::query()
                ->updateOrCreate([
                    'affiliate_website_id' => $website,
                    'payment_gateway_id' => $paymentGateway->id,
                    'key' => 'IPAY_BASE_API',
                ], [
                    'value' => $baseApi,
                ]);
        }
    }
}
