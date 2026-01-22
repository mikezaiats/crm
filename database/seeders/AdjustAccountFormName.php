<?php

namespace Database\Seeders;

use App\Models\AccountForm;
use Illuminate\Database\Seeder;

class AdjustAccountFormName extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        AccountForm::query()
            ->where('key', 'swap-Free account-terms-and-conditions')
            ->update([
                'key' => 'swap-free-account-terms-and-conditions'
            ]);

        $this->command->info('Adjusted AccountForm names successfully.');
    }
}
