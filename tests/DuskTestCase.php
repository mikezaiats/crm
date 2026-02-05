<?php

namespace Tests;

use Facebook\WebDriver\Chrome\ChromeOptions;
use Facebook\WebDriver\Remote\DesiredCapabilities;
use Facebook\WebDriver\Remote\RemoteWebDriver;
use Illuminate\Support\Collection;
use Illuminate\Foundation\Testing\RefreshDatabaseState;
use Illuminate\Support\Facades\File;
use Laravel\Dusk\TestCase as BaseTestCase;
use PHPUnit\Framework\Attributes\BeforeClass;
use Tests\Concerns\HasTestingSetup;
use Tests\Seeders\TestingSeeder;

abstract class DuskTestCase extends BaseTestCase
{
    use HasTestingSetup;

    /**
     * Disable automatic seeding by DatabaseTruncation.
     * Seeding is handled manually in setUp() to run only once.
     */
    protected bool $seed = false;

    /**
     * @var bool
     */
    protected static bool $duskSeeded = false;

    /**
     * Only truncate tables that are modified during tests.
     * Seed data tables (roles, countries, etc.) are left untouched.
     * Add new table names here when tests modify additional tables.
     */
    protected array $tablesToTruncate = [
        'users',
        'applications',
        'user_passwords',
        'application_utm_data',
        'app_available_offers',
        'app_available_groups',
        'user_eligibilities',
        'app_wallets',
        'app_classifications',
        'social_accounts',
        'contact_requests',
    ];

    protected static function requiredEnvFile(): string
    {
        $envPath = dirname(__DIR__) . '/.env';
        $env = 'local';

        if (file_exists($envPath)) {
            $content = file_get_contents($envPath);
            if (preg_match('/^APP_ENV\s*=\s*(.+)$/m', $content, $matches)) {
                $env = trim($matches[1]);
            }
        }

        return ".env.dusk.{$env}";
    }

    protected static function schemaLoadingMessage(): string
    {
        return 'Loading schema for Dusk tests...';
    }

    protected function setUp(): void
    {
        parent::setUp();

        // Seed once — subsequent tests reuse seed data via $tablesToTruncate
        if (! static::$duskSeeded) {
            $screenshotsPath = base_path('tests/Browser/screenshots');
            if (is_dir($screenshotsPath)) {
                File::cleanDirectory($screenshotsPath);
            }

            register_shutdown_function(function () use ($screenshotsPath) {
                array_map('unlink', glob($screenshotsPath . '/*.png'));
            });

            $this->seed(TestingSeeder::class);
            static::$duskSeeded = true;
        }
    }

    /**
     * Prepare for Dusk test execution.
     */
    #[BeforeClass]
    public static function prepare(): void
    {
        if (! static::runningInSail()) {
            static::startChromeDriver(['--port=9515']);
        }
    }

    /**
     * Create the RemoteWebDriver instance.
     */
    protected function driver(): RemoteWebDriver
    {
        $options = (new ChromeOptions)->addArguments(collect([
            $this->shouldStartMaximized() ? '--start-maximized' : '--window-size=1920,1080',
            '--disable-search-engine-choice-screen',
            '--disable-smooth-scrolling',
        ])->unless($this->hasHeadlessDisabled(), function (Collection $items) {
            return $items->merge([
                '--disable-gpu',
                '--headless=new',
            ]);
        })->all());

        return RemoteWebDriver::create(
            $_ENV['DUSK_DRIVER_URL'] ?? env('DUSK_DRIVER_URL') ?? 'http://localhost:9515',
            DesiredCapabilities::chrome()->setCapability(
                ChromeOptions::CAPABILITY, $options
            )
        );
    }
}
