<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Symfony\Component\Console\Output\ConsoleOutput;
use Tests\Seeders\TestingSeeder;

abstract class TestCase extends BaseTestCase
{
    /**
     * Seed the database once before all tests (used by RefreshDatabase).
     * This runs ONCE after schema loads, before any transactions.
     */
    protected string $seeder = TestingSeeder::class;

    /**
     * @var bool
     */
    protected static bool $initialized = false;

    /**
     * @return void
     */
    public static function setUpBeforeClass(): void
    {
        parent::setUpBeforeClass();

        if (self::$initialized) {
            return;
        }

        self::$initialized = true;

        // Safety check
        if (! file_exists(dirname(__DIR__) . '/.env.testing')) {
            (new ConsoleOutput())->writeln("\n  <error> ABORT: .env.testing file not found! </error>\n");
            exit(1);
        }

        // Pre-test output
        $output = new ConsoleOutput();
        $output->writeln('');
        $output->writeln('  <comment>⏳</comment> Loading schema dump...');

        if (ob_get_level() > 0) {
            ob_flush();
        }
        flush();
    }
}
