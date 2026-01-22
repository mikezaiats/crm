<?php

use Illuminate\Support\Str;

return [

    /*
    |--------------------------------------------------------------------------
    | Default Database Connection Name
    |--------------------------------------------------------------------------
    |
    | Here you may specify which of the database connections below you wish
    | to use as your default connection for all database work. Of course
    | you may use many connections at once using the Database library.
    |
     */

    'default' => env('DB_CONNECTION', 'mysql'),

    /*
    |--------------------------------------------------------------------------
    | Database Connections
    |--------------------------------------------------------------------------
    |
    | Here are each of the database connections setup for your application.
    | Of course, examples of configuring each database platform that is
    | supported by Laravel is shown below to make development simple.
    |
    |
    | All database work in Laravel is done through the PHP PDO facilities
    | so make sure you have the driver for your particular database of
    | choice installed on your machine before you begin development.
    |
     */

    'connections' => [
        'mysql' => [
            'driver' => env('DB_DRIVER', 'mysql'),
            'url' => env('DATABASE_URL'),
            'host' => env('DB_HOST', '127.0.0.1'),
            'port' => env('DB_PORT', '3306'),
            'database' => env('DB_DATABASE', 'ingotbrokers'),
            'username' => env('DB_USERNAME', 'root'),
            'password' => env('DB_PASSWORD', ''),
            'unix_socket' => env('DB_SOCKET', ''),
            'charset' => 'utf8mb4',
            'collation' => 'utf8mb4_general_ci',
            'prefix' => '',
            'prefix_indexes' => true,
            'strict' => true,
            'engine' => 'innodb',
            'options' => extension_loaded('pdo_mysql') ? array_filter([
                PDO::ATTR_EMULATE_PREPARES => env('ATTR_EMULATE_PREPARES'),
            ]) : [],
        ],

        'auditing' => [
            'driver' => env('DB_AUDITING_DRIVER', 'mysql'),
            'host' => env('DB_AUDITING_HOST', '127.0.0.1'),
            'port' => env('DB_AUDITING_PORT', '3306'),
            'database' => env('DB_AUDITING_DATABASE', 'auditing'),
            'username' => env('DB_AUDITING_USERNAME', 'root'),
            'password' => env('DB_AUDITING_PASSWORD', ''),
            'unix_socket' => env('DB_AUDITING_SOCKET', ''),
            'charset' => 'utf8mb4',
            'collation' => 'utf8mb4_general_ci',
            'prefix' => '',
            'strict' => true,
            'engine' => 'innodb',
            'options' => extension_loaded('pdo_mysql') ? array_filter([
                PDO::MYSQL_ATTR_COMPRESS => env('MYSQL_ATTR_COMPRESS'),
                PDO::ATTR_TIMEOUT => env('DB_QUERY_TIMEOUT', 5),
            ]) : [],
        ],

        'meta_trader_real' => array_merge([
            'driver' => env('DB_META_TRADER_REAL_DRIVER', 'mysql'),
            'host' => env('DB_META_TRADER_REAL_HOST', '127.0.0.1'),
            'port' => env('DB_META_TRADER_REAL_PORT', '3306'),
            'database' => env('DB_META_TRADER_REAL_DATABASE', 'meta_trader_real'),
            'username' => env('DB_META_TRADER_REAL_USERNAME', 'meta_trader_real_user'),
            'password' => env('DB_META_TRADER_REAL_PASSWORD', ''),
            'prefix' => '',
            'strict' => true,
        ], env('DB_META_TRADER_REAL_DRIVER', 'mysql') === 'pgsql' ? [
            // PostgreSQL-specific settings
            'charset' => 'utf8',
            'schema' => env('DB_META_TRADER_REAL_SCHEMA', 'public'),
            'sslmode' => env('DB_META_TRADER_REAL_SSLMODE', 'prefer'),
        ] : [
            // MySQL-specific settings
            'unix_socket' => env('DB_MT5_SOCKET', ''),
            'charset' => 'utf8mb4',
            'collation' => 'utf8mb4_general_ci',
            'engine' => 'innodb',
            'options' => extension_loaded('pdo_mysql') ? array_filter([
                PDO::MYSQL_ATTR_COMPRESS => env('MYSQL_ATTR_COMPRESS'),
                PDO::ATTR_TIMEOUT => env('DB_QUERY_TIMEOUT', 5),
            ]) : [],
        ]),

        'meta_trader_demo' => array_merge([
            'driver' => env('DB_META_TRADER_DEMO_DRIVER', 'mysql'),
            'host' => env('DB_META_TRADER_DEMO_HOST', '127.0.0.1'),
            'port' => env('DB_META_TRADER_DEMO_PORT', '3306'),
            'database' => env('DB_META_TRADER_DEMO_DATABASE', 'meta_trader_demo'),
            'username' => env('DB_META_TRADER_DEMO_USERNAME', 'meta_trader_demo_user'),
            'password' => env('DB_META_TRADER_DEMO_PASSWORD', ''),
            'prefix' => '',
            'strict' => true,
        ], env('DB_META_TRADER_DEMO_DRIVER', 'mysql') === 'pgsql' ? [
            // PostgreSQL-specific settings
            'charset' => 'utf8',
            'schema' => env('DB_META_TRADER_DEMO_SCHEMA', 'public'),
            'sslmode' => env('DB_META_TRADER_DEMO_SSLMODE', 'prefer'),
        ] : [
            // MySQL-specific settings
            'unix_socket' => env('DB_MT5_SOCKET', ''),
            'charset' => 'utf8mb4',
            'collation' => 'utf8mb4_general_ci',
            'engine' => 'innodb',
            'options' => extension_loaded('pdo_mysql') ? array_filter([
                PDO::MYSQL_ATTR_COMPRESS => env('MYSQL_ATTR_COMPRESS'),
                PDO::ATTR_TIMEOUT => env('DB_QUERY_TIMEOUT', 5),
            ]) : [],
        ]),

        'cellxpert' => [
            'driver' => env('DB_CELLXPERT_DRIVER', 'mysql'),
            'host' => env('DB_CELLXPERT_HOST', '127.0.0.1'),
            'port' => env('DB_CELLXPERT_PORT', '3306'),
            'database' => env('DB_CELLXPERT_DATABASE', 'cellxpert'),
            'username' => env('DB_CELLXPERT_USERNAME', 'cellxpert_user'),
            'password' => env('DB_CELLXPERT_PASSWORD', ''),
            'unix_socket' => env('DB_CELLXPERT_SOCKET', ''),
            'charset' => 'utf8mb4',
            'collation' => 'utf8mb4_general_ci',
            'prefix' => '',
            'strict' => true,
            'engine' => 'innodb',
            'options' => extension_loaded('pdo_mysql') ? array_filter([
                PDO::MYSQL_ATTR_COMPRESS => env('MYSQL_ATTR_COMPRESS'),
                PDO::ATTR_TIMEOUT => env('DB_QUERY_TIMEOUT', 5),
            ]) : [],
        ],

        'traction' => [
            'driver' => env('DB_TRACTION_DRIVER', 'mysql'),
            'host' => env('DB_TRACTION_HOST', '127.0.0.1'),
            'port' => env('DB_TRACTION_PORT', '3306'),
            'database' => env('DB_TRACTION_DATABASE', 'traction'),
            'username' => env('DB_TRACTION_USERNAME', 'traction_user'),
            'password' => env('DB_TRACTION_PASSWORD', ''),
            'unix_socket' => env('DB_TRACTION_SOCKET', ''),
            'charset' => 'utf8mb4',
            'collation' => 'utf8mb4_general_ci',
            'prefix' => '',
            'strict' => true,
            'engine' => 'innodb',
            'options' => extension_loaded('pdo_mysql') ? array_filter([
                PDO::MYSQL_ATTR_COMPRESS => env('MYSQL_ATTR_COMPRESS'),
                PDO::ATTR_TIMEOUT => env('DB_QUERY_TIMEOUT', 5),
            ]) : [],
        ],

        'ingot_ae' => [
            'driver' => env('DB_INGOT_AE_DRIVER', 'mysql'),
            'host' => env('DB_INGOT_AE_HOST', '127.0.0.1'),
            'port' => env('DB_INGOT_AE_PORT', '3306'),
            'database' => env('DB_INGOT_AE_DATABASE', 'ingot_ae'),
            'username' => env('DB_INGOT_AE_USERNAME', 'ingot_ae_user'),
            'password' => env('DB_INGOT_AE_PASSWORD', ''),
            'unix_socket' => env('DB_INGOT_AE_SOCKET', ''),
            'charset' => 'utf8mb4',
            'collation' => 'utf8mb4_general_ci',
            'prefix' => '',
            'strict' => true,
            'engine' => 'innodb',
            'options' => extension_loaded('pdo_mysql') ? array_filter([
                PDO::MYSQL_ATTR_COMPRESS => env('MYSQL_ATTR_COMPRESS'),
                PDO::ATTR_TIMEOUT => env('DB_QUERY_TIMEOUT', 5),
            ]) : [],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Migration Repository Table
    |--------------------------------------------------------------------------
    |
    | This table keeps track of all the migrations that have already run for
    | your application. Using this information, we can determine which of
    | the migrations on disk haven't actually been run in the database.
    |
     */

    'migrations' => 'migrations',

    /*
    |--------------------------------------------------------------------------
    | Redis Databases
    |--------------------------------------------------------------------------
    |
    | Redis is an open source, fast, and advanced key-value store that also
    | provides a richer body of commands than a typical key-value system
    | such as APC or Memcached. Laravel makes it easy to dig right in.
    |
     */

    'redis' => [
        'client' => env('REDIS_CLIENT', 'phpredis'),

        'options' => [
            'persistent' => 1,
            'prefix' => env('REDIS_PREFIX', Str::slug(env('APP_NAME', 'ingot'), '_') . '_database_'),
        ],

        'default' => [
            'url' => env('REDIS_URL'),
            'host' => env('REDIS_HOST', '127.0.0.1'),
            'password' => env('REDIS_PASSWORD'),
            'port' => env('REDIS_PORT', 6379),
            'database' => env('REDIS_DB', 0),
            'read_timeout' => 0,
            'persistent' => 1,
        ],

        'cache' => [
            'url' => env('REDIS_URL'),
            'host' => env('REDIS_HOST', '127.0.0.1'),
            'password' => env('REDIS_PASSWORD'),
            'port' => env('REDIS_PORT', 6379),
            'database' => env('REDIS_CACHE_DB', 1),
        ],
    ],
];
