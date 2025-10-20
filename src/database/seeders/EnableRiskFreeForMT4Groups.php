<?php

namespace Database\Seeders;

use App\Models\MtGroup;
use Illuminate\Database\Seeder;

class EnableRiskFreeForMT4Groups extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $mtGroups = [

        ];

        $mtGroups = MtGroup::query()->whereIn('name', $mtGroups)->get();

        foreach ($mtGroups as $group) {
            $group->first_free_trader = true;
            $group->zero_risk_free_cutoff_date = '2025-09-22';
            $group->save();

            $this->command->info('Updated group: ' . $group->name);
        }
    }
}
