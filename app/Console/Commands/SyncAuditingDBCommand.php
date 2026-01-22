<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class SyncAuditingDBCommand extends Command
{
    protected $signature = 'sync-auditing-db {--batch=100 : How many rows per batch}';

    protected $description = 'Sync auditing.activity_log from source DB to target DB incrementally';

    public function handle(): int
    {
        // Move these to .env in real usage (shown here as-is because you provided them)
        $source_db_config = [
            'driver' => 'mysql',
            'host' => '172.31.10.152',
            'port' => '3306',
            'database' => 'auditing',
            'username' => 'ehab',
            'password' => '20yiiYwYtWM@237',
        ];

        $target_db_config = [
            'driver' => 'mysql',
            'host' => 'localhost',
            'port' => '3306',
            'database' => 'auditing',
            'username' => 'root',
            'password' => '',
        ];

        $table = 'activity_log';

        // Register runtime connections
        config([
            'database.connections.source_audit' => $source_db_config,
            'database.connections.target_audit' => $target_db_config,
        ]);

        $source = DB::connection('source_audit');
        $target = DB::connection('target_audit');

        $batchSize = max(1, (int) $this->option('batch'));

        // Quick connectivity check
        $source->select('SELECT 1');
        $target->select('SELECT 1');

        // We sync by ID (fast + deterministic)
        $lastTargetId = (int) ($target->table($table)->max('id') ?? 0);

        $this->info("Target max(id) = {$lastTargetId}");

        $totalInserted = 0;

        while (true) {
            $rows = $source->table($table)
                ->where('id', '>', $lastTargetId)
                ->orderBy('id', 'asc')
                ->limit($batchSize)
                ->get();

            if ($rows->isEmpty()) {
                $this->info('No more rows to sync.');

                break;
            }

            // Convert stdClass rows to arrays
            $payload = array_map(fn ($r) => (array) $r, $rows->all());

            $maxIdInBatch = (int) max(array_column($payload, 'id'));

            // insertOrIgnore prevents duplicate key errors if target already has some rows
            $inserted = $target->table($table)->insertOrIgnore($payload);
            $this->info("Inserted {$inserted} rows (id {$lastTargetId} -> {$maxIdInBatch})");

            $totalInserted += (int) $inserted;
            $lastTargetId = $maxIdInBatch;
        }

        $this->info("Done. Total inserted: {$totalInserted}");

        return self::SUCCESS;
    }
}
