<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class EditDotEnvSeeder extends Seeder
{
    // 'KEY' => 'value',
    private array $newKeys = [
        // 'LOG_CHANNEL' => 'graylog',
        // 'GRAYLOG_HOST' => 'graylog.ingot-extsrv.com',
        // 'GRAYLOG_PORT' => '12210',
        // 'GRAYLOG_PROTOCOL' => 'tcp',
        // 'IDWISE_JO_CORPORATE_JOURNEY_ID' => '177a2f66-2d56-4ad3-81e4-8a703a821255',
        // 'IDWISE_GLOBAL_CORPORATE_JOURNEY_ID' => '371069db-4200-4ead-a88b-c5e2e064f9d5',
        // 'IDWISE_AFRICA_CORPORATE_JOURNEY_ID' => 'b1d943ed-3f17-4899-92c9-5f6ae3039abc',
        // 'IDWISE_GLOBAL_USERNAME' => 'e1c68eb1-c3d9-4f53-ba3d-2328c62b2db4',
        // 'IDWISE_GLOBAL_PASSWORD' => 'bcvyPk3dZzq6KsahxiAGjNwRoOlgSE6pm4U1CyJf',
        // 'IDWISE_AFRICA_USERNAME' => '7c8ef90c-aa64-4a52-a803-a376656ca37e',
        // 'IDWISE_AFRICA_PASSWORD' => 'f0RqcLyWE73XAjUSikOITMsflzVMhZHpCo83x6aB',
        // 'IDWISE_JSC_USERNAME' => '2e092780-316e-454b-8e1f-f256275d83d4',
        // 'IDWISE_JSC_PASSWORD' => 'cV3XzSQIRPT1YWObD7Ed29ZguexUGnMoCZJF5thr',
        // 'IDWISE_GLOBAL_CLIENT_KEY' => 'QmFzaWMgWlRGak5qaGxZakV0WXpOa09TMDBaalV6TFdKaE0yUXRNak15T0dNMk1tSXlaR0kwT2pWVE1sUmthVWQwT1ROV1UyTjJhMFppY0hnd1EyVXpWVTVzTmtoRk5ITnhWMjgzZFhwdVprOD0=',
        // 'IDWISE_GLOBAL_JOURNEY_ID' => 'e1c68eb1-c3d9-4f53-ba3d-2328c62b2db4',
        // 'IDWISE_DOCUMENT_UPLOAD_JOURNEY_GLOBAL' => 'e1c68eb1-c3d9-4f53-ba3d-2328c62b2db4-no-selfie',
        // 'IDWISE_DOCUMENT_UPLOAD_JOURNEY_SV' => 'e1c68eb1-c3d9-4f53-ba3d-2328c62b2db4-no-selfie',
        // 'IDWISE_GLOBAL_ID_ONLY_JOURNEY_ID' => '44d6b20b-14a4-4b23-898a-02f9a8c2a30c',
        // 'IDWISE_GLOBAL_ID_UTILITY_JOURNEY_ID' => '6df459fa-cf79-4599-b110-e3696677cf5a',

        // 'IDWISE_AFRICA_USERNAME' => '7c8ef90c-aa64-4a52-a803-a376656ca37e',
        // 'IDWISE_AFRICA_PASSWORD' =>'YmRIX8biD9HPhaV9jJ4B7lFxSAnCtbyUecrqZWop',
        // 'IDWISE_AFRICA_CLIENT_KEY' =>'QmFzaWMgTjJNNFpXWTVNR010WVdFMk5DMDBZVFV5TFdFNE1ETXRZVE0zTmpZMU5tTmhNemRsT2tVelQwdFlaV3BWWVc0MlozbDNhMUV3TVRsdmNsSkVOVmw2UW1NMFZtUkpZa1pqYlhSQmFHWT0=',
        // 'IDWISE_AFRICA_JOURNEY_ID' =>'7c8ef90c-aa64-4a52-a803-a376656ca37e',
        // 'IDWISE_DOCUMENT_UPLOAD_JOURNEY_AFRICA' =>'7c8ef90c-aa64-4a52-a803-a376656ca37e-no-selfie',
    ];

    // 'KEY_TO_DELETE',
    private array $deleteKeys = [

    ];

    public function run(): void
    {
        if (!is_local_env()) {
            $this->command->info('Production environment detected; skipping .env edits.');

            return;
        }

        $envPath = base_path('.env');

        if (!file_exists($envPath)) {
            $this->command->error('.env file not found.');

            return;
        }

        if (empty($this->newKeys) && empty($this->deleteKeys)) {
            $this->command->info('No changes to be made to .env file.');

            return;
        }

        $envContent = file_get_contents($envPath);

        foreach ($this->deleteKeys as $key) {
            $pattern = '/^[ \t]*#?[ \t]*'.preg_quote($key, '/').'[ \t]*=.*$/m';

            if (preg_match($pattern, $envContent)) {
                // Remove all occurrences (in case of duplicates)
                $envContent = preg_replace($pattern, '', $envContent);
                $this->command->info("Deleted {$key} from .env file (active or commented).");
            } else {
                $this->command->info("{$key} not found (no changes).");
            }
        }

        foreach ($this->newKeys as $key => $value) {
            // Same “active or commented” matcher
            $pattern = '/^[ \t]*#?[ \t]*'.preg_quote($key, '/').'[ \t]*=.*$/m';
            $replacement = $key.'="'.$value.'"';

            if (preg_match($pattern, $envContent)) {
                // Replace ALL occurrences to avoid duplicates
                $envContent = preg_replace($pattern, $replacement, $envContent);
                $this->command->info("Updated {$key} in .env file (uncommented if needed).");
            } else {
                // Ensure there’s exactly one trailing newline before appending
                $envContent = rtrim($envContent, "\r\n").PHP_EOL.$replacement.PHP_EOL;
                $this->command->info("Added {$key} to .env file.");
            }
        }

        $envContent = str_replace("\r\n", "\n", $envContent);

        $envContent = preg_replace("/\n{3,}/", "\n\n", $envContent);

        $envContent = trim($envContent)."\n";

        $original = file_get_contents($envPath);
        $usesCrlf = str_contains($original, "\r\n");
        if ($usesCrlf) {
            $envContent = str_replace("\n", "\r\n", $envContent);
        }

        file_put_contents($envPath, $envContent, LOCK_EX);

        $this->command->info('.env file updated successfully.');

        $this->command->call('optimize:clear');
    }
}
