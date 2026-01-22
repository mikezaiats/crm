<?php

namespace Database\Seeders;

use App\Models\OrderType;
use Illuminate\Database\Seeder;

class AddNewOrderTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        OrderType::query()
            ->updateOrCreate([
                'key' => 'change_application_type'
            ], [
                'name' => 'Change Application Type',
            ]);
    }
}
