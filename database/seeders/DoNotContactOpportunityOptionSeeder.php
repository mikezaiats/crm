<?php

namespace Database\Seeders;

use App\Models\OpportunityOption;
use Illuminate\Database\Seeder;

class DoNotContactOpportunityOptionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        OpportunityOption::query()->withTrashed()->updateOrCreate(
            ['name' => OpportunityOption::DO_NOT_CONTACT],
            [
                'display_name' => 'Do Not Contact',
                'active' => '1',
                'comment_required' => true,
                'deleted_at' => null,
            ]
        );
    }
}
