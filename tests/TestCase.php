<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Tests\Concerns\HasTestingSetup;
use Tests\Seeders\TestingSeeder;

abstract class TestCase extends BaseTestCase
{
    use HasTestingSetup;

    /**
     * Seed the database once before all tests (used by RefreshDatabase).
     * This runs ONCE after schema loads, before any transactions.
     */
    protected string $seeder = TestingSeeder::class;
}
