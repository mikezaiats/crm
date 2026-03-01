<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Symfony\Component\Finder\Finder;

class MigrateModelsToBaseModel extends Command
{
    protected $signature = 'models:use-base-model
                            {--dry-run : Preview changes without writing files}';

    protected $description = 'Migrate all Eloquent models from extending Model to extending BaseModel';

    public function handle(): int
    {
        $dryRun = $this->option('dry-run');
        $modelsPath = app_path('Models');

        $finder = (new Finder())
            ->files()
            ->in($modelsPath)
            ->name('*.php')
            ->notName('BaseModel.php');

        $migrated = [];
        $skipped = [];

        foreach ($finder as $file) {
            $path = $file->getRealPath();
            $contents = file_get_contents($path);

            // Already using BaseModel — skip
            if (str_contains($contents, 'extends BaseModel')) {
                $skipped[] = $file->getRelativePathname();

                continue;
            }

            // Must extend Model (plain or with interfaces)
            if (!preg_match('/extends\s+Model(\s|$|\s+implements)/', $contents)) {
                $skipped[] = $file->getRelativePathname();

                continue;
            }

            $updated = $this->migrateContents($contents);

            if ($updated === $contents) {
                $skipped[] = $file->getRelativePathname();

                continue;
            }

            $migrated[] = $file->getRelativePathname();

            if (!$dryRun) {
                file_put_contents($path, $updated);
            }
        }

        if ($migrated) {
            $this->info($dryRun ? '[DRY RUN] Would migrate:' : 'Migrated:');
            foreach ($migrated as $name) {
                $this->line("  <fg=green>✓</> {$name}");
            }
        }

        if ($skipped) {
            $this->newLine();
            $this->line('<fg=gray>Skipped (' . count($skipped) . ' already correct or non-Eloquent)</>');
        }

        $this->newLine();
        $this->info(count($migrated) . ' model(s) ' . ($dryRun ? 'would be' : 'were') . ' migrated.');

        return self::SUCCESS;
    }

    private function migrateContents(string $contents): string
    {
        // Replace the import: use Illuminate\Database\Eloquent\Model;
        // → use App\Models\BaseModel;
        // Handle cases where both may end up present after replacement.
        $contents = preg_replace(
            '/^use Illuminate\\\\Database\\\\Eloquent\\\\Model;$/m',
            'use App\\Models\\BaseModel;',
            $contents
        );

        // Replace: extends Model  →  extends BaseModel
        $contents = preg_replace(
            '/\bextends\s+Model\b/',
            'extends BaseModel',
            $contents
        );

        return $contents;
    }
}
