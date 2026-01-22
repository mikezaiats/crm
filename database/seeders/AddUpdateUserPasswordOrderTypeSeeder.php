<?php

namespace Database\Seeders;

use App\Models\OrderType;
use Illuminate\Database\Seeder;

class AddUpdateUserPasswordOrderTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        OrderType::query()->updateOrCreate(
            ['key' => 'update_user_password'],
            [
                'name' => 'Update User Password',
                'cancelable' => '0',
            ]
        );
    }
}
