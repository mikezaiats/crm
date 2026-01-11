<?php

namespace Database\Seeders;

use App\Models\OrderType;
use Illuminate\Database\Seeder;

class AddExpiredPOIOrderType extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        OrderType::query()->updateOrCreate(
            ['key' => 'expired_poi'],
            [
                'name' => 'Update Expired POI',
                'cancelable' => '0',
            ]
        );
    }
}
