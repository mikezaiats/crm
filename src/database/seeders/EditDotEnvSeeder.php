<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class EditDotEnvSeeder extends Seeder
{
    // 'KEY' => 'value',
    private array $newKeys = [
        'IP_GEOLOCATION_API_KEY' => 'd156764392c9',
        'IP_GEOLOCATION_BASE_URL' => 'https://ipfly.world/api',
        'LOG_CHANNEL' => 'graylog',
        'GRAYLOG_HOST' => 'graylog.ingot-extsrv.com',
        'GRAYLOG_PORT' => '12210',
        'GRAYLOG_PROTOCOL' => 'tcp',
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
            $pattern = '/^[ \t]*#?[ \t]*' . preg_quote($key, '/') . '[ \t]*=.*$/m';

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
            $pattern = '/^[ \t]*#?[ \t]*' . preg_quote($key, '/') . '[ \t]*=.*$/m';
            $replacement = $key . '="' . $value . '"';

            if (preg_match($pattern, $envContent)) {
                // Replace ALL occurrences to avoid duplicates
                $envContent = preg_replace($pattern, $replacement, $envContent);
                $this->command->info("Updated {$key} in .env file (uncommented if needed).");
            } else {
                // Ensure there’s exactly one trailing newline before appending
                $envContent = rtrim($envContent, "\r\n") . PHP_EOL . $replacement . PHP_EOL;
                $this->command->info("Added {$key} to .env file.");
            }
        }

        $envContent = str_replace("\r\n", "\n", $envContent);

        $envContent = preg_replace("/\n{3,}/", "\n\n", $envContent);

        $envContent = trim($envContent) . "\n";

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
