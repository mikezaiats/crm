<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class EditDotEnvSeeder extends Seeder
{
    // 'KEY' => 'value',
    private array $newKeys = [
        'IDWISE_CORPORATE_ENABLED' => 'true',
        'IDWISE_JO_CORPORATE_JOURNEY_ID' => '177a2f66-2d56-4ad3-81e4-8a703a821255',
        'IDWISE_GLOBAL_CORPORATE_JOURNEY_ID' => '371069db-4200-4ead-a88b-c5e2e064f9d5',
        'IDWISE_AFRICA_CORPORATE_JOURNEY_ID' => 'b1d943ed-3f17-4899-92c9-5f6ae3039abc',
        'IDWISE_JSC_USERNAME' => '2e092780-316e-454b-8e1f-f256275d83d4',
        'IDWISE_JSC_PASSWORD' => 'YeBDjFlWniQr0t4yEugwUf8vwLPkSCmIJb7cs73K',
        'IDWISE_AFRICA_USERNAME' => '7c8ef90c-aa64-4a52-a803-a376656ca37e',
        'IDWISE_AFRICA_PASSWORD' => 'f0RqcLyWE73XAjUSikOITMsflzVMhZHpCo83x6aB',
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
        $usesCrlf = Str::contains($original, "\r\n");
        if ($usesCrlf) {
            $envContent = str_replace("\n", "\r\n", $envContent);
        }

        file_put_contents($envPath, $envContent, LOCK_EX);

        $this->command->info('.env file updated successfully.');

        $this->command->call('optimize:clear');
    }
}
