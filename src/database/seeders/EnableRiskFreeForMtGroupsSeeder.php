<?php

namespace Database\Seeders;

use App\Models\MtGroup;
use Illuminate\Database\Seeder;

class EnableRiskFreeForMtGroupsSeeder extends Seeder
{
    public function run(): void
    {
        $this->updateMtGroupsWithCutoff(
            $this->getGroupNames(),
            '0000-00-00'
        );
    }

    private function updateMtGroupsWithCutoff(array $groupNames, string $cutoffDate): void
    {
        foreach ($groupNames as $Name) {
            $mtGroup = MtGroup::where('name', $Name)->first();
            if (!$mtGroup) {
                $this->command->warn("MT group not found: {$Name}");

                continue;
            }

            $mtGroup->first_free_trader = 1;
            $mtGroup->zero_risk_free_cutoff_date = $cutoffDate;
            $mtGroup->save();

            $this->command->info(
                "Updated MT group: {$mtGroup->name} with cutoff date: {$cutoffDate}"
            );
        }
    }

    private function getGroupNames(): array
    {
        return [

        ];
    }
}
