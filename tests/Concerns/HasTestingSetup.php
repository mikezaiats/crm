<?php

declare(strict_types=1);

namespace Tests\Concerns;

use Symfony\Component\Console\Output\ConsoleOutput;

trait HasTestingSetup
{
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
        $envFile = static::requiredEnvFile();

        if (! file_exists(dirname(__DIR__, 2) . '/' . $envFile)) {
            (new ConsoleOutput())->writeln("\n  <error> ABORT: {$envFile} file not found! </error>\n");
            exit(1);
        }

        // Pre-test output
        $output = new ConsoleOutput();
        $output->writeln('');
        $output->writeln('  <comment>⏳</comment> ' . static::schemaLoadingMessage());

        if (ob_get_level() > 0) {
            ob_flush();
        }
        flush();
    }

    protected static function requiredEnvFile(): string
    {
        return '.env.testing';
    }

    protected static function schemaLoadingMessage(): string
    {
        return 'Loading schema dump...';
    }
}
