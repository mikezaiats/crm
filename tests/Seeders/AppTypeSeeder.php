<?php

declare(strict_types=1);

namespace Tests\Seeders;

use App\Models\AppType;
use Illuminate\Database\Seeder;

class AppTypeSeeder extends Seeder
{
    public function run(): void
    {
        $appTypes = [
            [
                'name' => 'individual',
                'display_name' => 'Individual',
                'description' => null,
                'websites' => '["1", "2", "3", "4", "5"]',
            ],
            [
                'name' => 'corporate',
                'display_name' => 'Corporate',
                'description' => null,
                'websites' => '["1", "2", "3", "4", "5"]',
            ],
            [
                'name' => 'demo',
                'display_name' => 'Demo',
                'description' => null,
                'websites' => '["1", "2", "3", "4", "5"]',
            ],
            [
                'name' => 'agent',
                'display_name' => 'Agent',
                'description' => null,
                'websites' => '["3", "4"]',
            ],
            [
                'name' => 'agent-corporate',
                'display_name' => 'Agent Corporate',
                'description' => null,
                'websites' => '["1", "2", "3", "4", "5"]',
            ],
        ];

        foreach ($appTypes as $data) {
            AppType::query()->updateOrCreate(
                ['name' => $data['name']],
                $data
            );
        }
    }
}
