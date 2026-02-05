<?php

declare(strict_types=1);

namespace Tests\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Symfony\Component\Console\Output\ConsoleOutput;

class TestingSeeder extends Seeder
{
    private ConsoleOutput $output;

    public function run(): void
    {
        $this->output = new ConsoleOutput();

        $this->done('Schema loaded');
        $this->done('Connected to: ' . DB::connection()->getDatabaseName());

        $this->running('Seeding database');

        $seeders = [
            RoleSeeder::class,
            AffiliateWebsiteSeeder::class,
            CountrySeeder::class,
            AppTypeSeeder::class,
        ];

        foreach ($seeders as $seeder) {
            $this->output->writeln('     <comment>↳</comment> ' . class_basename($seeder));
            $this->flush();
            $this->call($seeder);
        }

        $this->done('Seeding complete');
    }

    private function running(string $message): void
    {
        $this->output->writeln("  <comment>⏳</comment> {$message}...");
        $this->flush();
    }

    private function done(string $message): void
    {
        $this->output->writeln("  <info>✓</info> {$message}");
        $this->flush();
    }

    private function flush(): void
    {
        if (ob_get_level() > 0) {
            ob_flush();
        }
        flush();
    }
}
