<?php

namespace Database\Seeders;

use App\Models\AffiliateWebsiteConfig;
use Illuminate\Database\Seeder;

class CustomerIOConfigSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $configs = [
            // INGOT Brokers (testing)
            // [
            //     'affiliate_website_id' => 3,
            //     'key' => 'customerio_site_id',
            //     'value' => 'fb1910a959f1f515097d',
            //     'type' => 'text',
            // ],
            // [
            //     'affiliate_website_id' => 3,
            //     'key' => 'customerio_api_key',
            //     'value' => '1e8087c3aa8cc9811771',
            //     'type' => 'text',
            // ],

            // INGOT AU PTY LTD
            [
                'affiliate_website_id' => 1,
                'key' => 'customerio_site_id',
                'value' => '8378e451d446bb98b98f',
                'type' => 'text',
            ],
            [
                'affiliate_website_id' => 1,
                'key' => 'customerio_api_key',
                'value' => '90f6334c2968fbb5b76b',
                'type' => 'text',
            ],

            // INGOT Global Ltd.
            [
                'affiliate_website_id' => 3,
                'key' => 'customerio_site_id',
                'value' => '318da3af6e1c46c145f6',
                'type' => 'text',
            ],
            [
                'affiliate_website_id' => 3,
                'key' => 'customerio_api_key',
                'value' => '9ea1219aba6b3ee57e65',
                'type' => 'text',
            ],

            // INGOT KE Ltd.
            [
                'affiliate_website_id' => 4,
                'key' => 'customerio_site_id',
                'value' => 'aba27b35d987a58a913f',
                'type' => 'text',
            ],
            [
                'affiliate_website_id' => 4,
                'key' => 'customerio_api_key',
                'value' => '93fe89025aec503b2a61',
                'type' => 'text',
            ],

            // INGOT Financial Brokerage Ltd.
            [
                'affiliate_website_id' => 2,
                'key' => 'customerio_site_id',
                'value' => '25182c239093338175e5',
                'type' => 'text',
            ],
            [
                'affiliate_website_id' => 2,
                'key' => 'customerio_api_key',
                'value' => 'ddfde449e903dcbf75a4',
                'type' => 'text',
            ],
        ];

        foreach ($configs as $config) {
            AffiliateWebsiteConfig::query()->updateOrCreate(
                [
                    'affiliate_website_id' => $config['affiliate_website_id'],
                    'key' => $config['key'],
                ],
                [
                    'value' => $config['value'],
                    'type' => $config['type'],
                ]
            );
        }
    }
}
