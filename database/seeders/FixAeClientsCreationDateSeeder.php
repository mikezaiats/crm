<?php

namespace Database\Seeders;

use App\Models\Application;
use Illuminate\Database\Seeder;
use App\Models\IngotAe\Registration as IngotAeRegistration;
use Throwable;

class FixAeClientsCreationDateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        try {
            $data = IngotAeRegistration::all();

            $this->command->info('Fixing AE Clients creation dates...');
            $this->command->line('Total records found: ' . $data->count());

            foreach ($data as $item) {
                $app = Application::find($item->application_id);
                if ($app) {
                    if ($item->created_at != $app->created_at) {
                        $item->created_at = $app->created_at;
                        $item->save();

                        $this->command->info('Updated AE Client ID: ' . $item->id . ' with creation date: ' . $app->created_at);
                    }
                } else {
                    $item->delete();

                    $this->command->warn('No application found for AE Client ID: ' . $item->id);
                }
            }

            $this->command->info('AE Clients creation dates fix completed.');
        } catch (Throwable $exception) {
            $this->command->error('Error occurred: ' . $exception->getMessage());
        }
    }
}
