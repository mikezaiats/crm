<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Default Queue Connection Name
    |--------------------------------------------------------------------------
    |
    | Laravel's queue API supports an assortment of back-ends via a single
    | API, giving you convenient access to each back-end using the same
    | syntax for every one. Here you may define a default connection.
    |
     */

    'default' => env('QUEUE_CONNECTION', 'sync'),

    /*
    |--------------------------------------------------------------------------
    | Queue Connections
    |--------------------------------------------------------------------------
    |
    | Here you may configure the connection information for each server that
    | is used by your application. A default configuration has been added
    | for each back-end shipped with Laravel. You are free to add more.
    |
    | Drivers: "sync", "database", "beanstalkd", "sqs", "redis", "null"
    |
     */

    'queues_names' => [
        'web' => [
            'default' => env('QUEUE_DEFAULT_NAME', 'Web_Default'),
            'third_party' => env('QUEUE_THIRD_PARTY_NAME', 'Web_ThirdParty'),
            'notify' => env('QUEUE_NOTIFY_NAME', 'Web_Notification'),
            'transaction' => env('QUEUE_TRANSACTION_NAME', 'Web_Transaction'),
            'long_run' => env('QUEUE_LONG_RUN_NAME', 'Web_LongRun'),
        ],
        'cron' => [
            'default' => env('CRON_QUEUE_DEFAULT_NAME', 'Cron_Default'),
            'notify' => env('CRON_QUEUE_NOTIFY_NAME', 'Cron_Notification'),
            'long_run' => env('CRON_QUEUE_LONG_RUN_NAME', 'Cron_LongRun'),
        ]
    ],

    'connections' => [
        'sync' => [
            'driver' => 'sync',
        ],

        'database' => [
            'driver' => 'database',
            'table' => 'jobs',
            'queue' => env('QUEUE_DEFAULT_NAME', 'Web_Default'),
            'queue_third_party' => env('QUEUE_THIRD_PARTY_NAME', 'Web_ThirdParty'),
            'queue_notify' => env('QUEUE_NOTIFY_NAME', 'Web_Notification'),
            'queue_transaction' => env('QUEUE_TRANSACTION_NAME', 'Web_Transaction'),
            'queue_long_run' => env('QUEUE_LONG_RUN_NAME', 'Web_LongRun'),
            'retry_after' => 9000,
        ],

        'beanstalkd' => [
            'driver' => 'beanstalkd',
            'host' => 'localhost',
            'queue' => env('QUEUE_DEFAULT_NAME', 'Web_Default'),
            'retry_after' => 90,
            'block_for' => 0,
        ],

        'sqs' => [
            'driver' => 'sqs',
            'key' => env('AWS_ACCESS_KEY_ID'),
            'secret' => env('AWS_SECRET_ACCESS_KEY'),
            'prefix' => env('SQS_PREFIX', 'https://sqs.us-east-1.amazonaws.com/your-account-id'),
            'queue' => env('SQS_QUEUE', 'Web_Default'),
            'suffix' => env('SQS_SUFFIX'),
            'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
        ],

        'redis' => [
            'driver' => 'redis',
            'connection' => 'default',
            'queue' => env('QUEUE_DEFAULT_NAME', 'Web_Default'),
            'retry_after' => 90,
            'block_for' => null,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Job Batching
    |--------------------------------------------------------------------------
    |
    | The following options configure the database and table that store job
    | batching information. These options can be updated to any database
    | connection and table which has been defined by your application.
    |
    */
    'batching' => [
        'database' => env('DB_CONNECTION', 'sqlite'),
        'table' => 'job_batches',
    ],

    /*
    |--------------------------------------------------------------------------
    | Failed Queue Jobs
    |--------------------------------------------------------------------------
    |
    | These options configure the behavior of failed queue job logging so you
    | can control which database and table are used to store the jobs that
    | have failed. You may change them to any database / table you wish.
    |
     */

    'failed' => [
        'driver' => env('QUEUE_FAILED_DRIVER', 'database-uuids'),
        'database' => env('DB_CONNECTION', 'mysql'),
        'table' => 'failed_jobs',
    ],
];
