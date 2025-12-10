<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $this->call([
            PermissionsTableSeeder::class,
            HandleOrganicAppsSeeder::class,
            FixDuplicatedDataSeeder::class,
            EditDotEnvSeeder::class,
            AddCorporateDocumentTypesSeeder::class,
            RejectionMessageSeeder::class,
        ]);
    }
}
