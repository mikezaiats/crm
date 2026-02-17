<?php

namespace App\Console\Commands;

use Exception;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class TestErrorLogging extends Command
{
    protected $signature = 'app:test-error-logging';

    protected $description = 'Generate test error logs covering all cases for the error log viewer';

    public function handle(): void
    {
        $this->info('Generating test error logs...');

        // 1. Simple error with exception and table_name
        try {
            throw new Exception('Failed to update user profile');
        } catch (Exception $e) {
            report_error(['table_name' => 'users', 'user_id' => 1, 'application_id' => 100], $e);
            $this->line('1. Exception with user context + table_name');
        }

        // 2. Error without exception (message only)
        report_error(['error' => 'MT5 connection timeout after 30 seconds', 'table_name' => 'mt_accounts']);
        $this->line('2. Message only, no exception');

        // 3. Critical level
        Log::channel('errors')->critical('Database connection pool exhausted', [
            'table_name' => 'connections',
            'user_id' => null,
            'application_id' => null,
            'ip_address' => '192.168.1.50',
            'url' => 'https://portal.example.com/api/accounts',
            'request' => null,
            'debug' => ['pool_size' => 100, 'active' => 100, 'waiting' => 12],
        ]);
        $this->line('3. CRITICAL level with debug data');

        // 4. Alert level
        Log::channel('errors')->alert('Payment gateway unreachable', [
            'table_name' => 'transactions',
            'user_id' => 42,
            'application_id' => 200,
            'ip_address' => '10.0.0.1',
            'url' => 'https://portal.example.com/deposit',
            'request' => ['amount' => 500, 'currency' => 'USD', 'gateway' => 'stripe'],
        ]);
        $this->line('4. ALERT level with request data');

        // 5. Emergency level
        Log::channel('errors')->emergency('System out of disk space', [
            'table_name' => null,
            'user_id' => null,
            'application_id' => null,
            'ip_address' => null,
            'url' => null,
            'request' => null,
            'debug' => ['disk_usage' => '99.8%', 'partition' => '/var/log'],
        ]);
        $this->line('5. EMERGENCY level with minimal context');

        // 6. Nested exception with trace (tests vendor filtering)
        try {
            $this->causeNestedError();
        } catch (Exception $e) {
            report_error(['table_name' => 'orders', 'user_id' => 7, 'debug' => ['order_id' => 12345]], $e);
            $this->line('6. Nested exception with deep trace');
        }

        // 7. Sensitive data redaction test
        report_error([
            'error' => 'Authentication failed for API request',
            'table_name' => 'webhook_logs',
            'request' => [
                'username' => 'john@example.com',
                'password' => 'super_secret_123',
                'token' => 'Bearer abc123xyz',
                'api_key' => 'sk_live_secretkey',
                'amount' => 1000,
            ],
        ]);
        $this->line('7. Sensitive data redaction test');

        // 8. Error with IP and URL context
        try {
            throw new RuntimeException('Invalid withdrawal amount: negative value');
        } catch (RuntimeException $e) {
            report_error([
                'table_name' => 'transactions',
                'user_id' => 55,
                'application_id' => 301,
                'ip_address' => '203.0.113.42',
                'url' => 'https://portal.example.com/api/v1/withdraw',
                'request' => ['amount' => -500, 'currency' => 'EUR', 'account' => 'MT5-12345'],
            ], $e);
            $this->line('8. RuntimeException with full context');
        }

        // 9. Error with large debug payload
        report_error([
            'error' => 'Bulk import failed at row 847',
            'table_name' => 'applications',
            'user_id' => 1,
            'debug' => [
                'total_rows' => 1000,
                'processed' => 846,
                'failed_row' => ['name' => 'Test User', 'email' => 'invalid-email', 'phone' => '+1234567890'],
                'validation_errors' => ['email' => 'The email field must be a valid email address.'],
            ],
        ]);
        $this->line('9. Large debug payload');

        // 10. Error with no optional fields (bare minimum)
        report_error(['error' => 'Unexpected null response from external API']);
        $this->line('10. Bare minimum error (message only)');

        $this->newLine();
        $this->info('Done! 10 test errors generated.');
        $this->info('View them at: /admin/error-log-viewer');
    }

    private function causeNestedError(): void
    {
        $this->levelOne();
    }

    private function levelOne(): void
    {
        $this->levelTwo();
    }

    private function levelTwo(): void
    {
        throw new Exception('Deep nested error: record not found in MT5 server');
    }
}
