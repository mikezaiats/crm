<?php

declare(strict_types=1);

namespace Tests\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            [
                'name' => 'admin',
                'display_name' => 'System Admin',
                'is_department' => 0,
                'is_manager' => 0,
                'ip_addresses' => '[]',
                'permissions' => '[]',
                'settings' => '[]',
                'website_ids' => '[]',
                'authorized_regions' => '[]',
                'authorized_roles' => '[]',
                'authorized_ams' => '[]',
                'managed_roles' => '[]',
                'registrable' => 0,
            ],
            [
                'name' => 'client',
                'display_name' => 'Clients',
                'is_department' => 0,
                'is_manager' => 0,
                'ip_addresses' => '[]',
                'permissions' => '[]',
                'settings' => '[]',
                'website_ids' => '[]',
                'authorized_regions' => '[]',
                'authorized_roles' => '[]',
                'authorized_ams' => '[]',
                'managed_roles' => '[]',
                'registrable' => 1,
            ],
        ];

        foreach ($roles as $data) {
            Role::query()->updateOrCreate(
                ['name' => $data['name']],
                $data
            );
        }
    }
}
