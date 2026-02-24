<?php

use App\Logging\GelfFormatter;
use Monolog\Handler\NullHandler;
use Monolog\Handler\SocketHandler;
use Monolog\Handler\StreamHandler;
use Monolog\Handler\SyslogUdpHandler;
use Monolog\Processor\WebProcessor;

return [

    /*
    |--------------------------------------------------------------------------
    | Default Log Channel
    |--------------------------------------------------------------------------
    |
    | This option defines the default log channel that gets used when writing
    | messages to the logs. The name specified in this option should match
    | one of the channels defined in the "channels" configuration array.
    |
     */

    'default' => env('LOG_CHANNEL', 'stack'),

    /*
    |--------------------------------------------------------------------------
    | Deprecations Log Channel
    |--------------------------------------------------------------------------
    |
    | This option controls the log channel that should be used to log warnings
    | regarding deprecated PHP and library features. This allows you to get
    | your application ready for upcoming major versions of dependencies.
    |

    /*
    |--------------------------------------------------------------------------
    | Log Channels
    |--------------------------------------------------------------------------
    |
    | Here you may configure the log channels for your application. Out of
    | the box, Laravel uses the Monolog PHP logging library. This gives
    | you a variety of powerful log handlers / formatters to utilize.
    |
    | Available Drivers: "single", "daily", "slack", "syslog",
    |                    "errorlog", "monolog",
    |                    "custom", "stack", "graylog
    |
     */

    'channels' => [
        'graylog' => [
            'driver' => 'monolog',
            'handler' => SocketHandler::class,
            'with' => [
                'connectionString' => sprintf(
                    '%s://%s:%s',
                    env('GRAYLOG_PROTOCOL', 'tcp'),
                    env('GRAYLOG_HOST', '127.0.0.1'),
                    env('GRAYLOG_PORT', 12201)
                ),
                'timeout' => 2,
                'persistent' => false,
            ],
            'formatter' => GelfFormatter::class,
            'processors' => [
                WebProcessor::class,
            ],
        ],

        'stack' => [
            'driver' => 'stack',
            'channels' => ['single'],
            'ignore_exceptions' => false,
        ],

        'single' => [
            'driver' => 'single',
            'path' => storage_path('logs/laravel.log'),
            'level' => env('LOG_LEVEL', 'debug'),
            'permission' => 0664,
        ],

        'daily' => [
            'driver' => 'daily',
            'path' => storage_path('logs/laravel.log'),
            'level' => env('LOG_LEVEL', 'debug'),
            'days' => 15,
            'permission' => 0664,
        ],

        'slack' => [
            'driver' => 'slack',
            'url' => env('LOG_SLACK_WEBHOOK_URL'),
            'username' => 'Laravel Log',
            'emoji' => ':boom:',
            'level' => env('LOG_LEVEL', 'critical'),
        ],

        'papertrail' => [
            'driver' => 'monolog',
            'level' => env('LOG_LEVEL', 'debug'),
            'handler' => SyslogUdpHandler::class,
            'handler_with' => [
                'host' => env('PAPERTRAIL_URL'),
                'port' => env('PAPERTRAIL_PORT'),
            ],
        ],

        'stderr' => [
            'driver' => 'monolog',
            'handler' => StreamHandler::class,
            'formatter' => env('LOG_STDERR_FORMATTER'),
            'with' => [
                'stream' => 'php://stderr',
            ],
        ],

        'syslog' => [
            'driver' => 'syslog',
            'level' => env('LOG_LEVEL', 'debug'),
        ],

        'errorlog' => [
            'driver' => 'errorlog',
            'level' => env('LOG_LEVEL', 'debug'),
        ],

        'null' => [
            'driver' => 'monolog',
            'handler' => NullHandler::class,
        ],

        'emergency' => [
            'path' => storage_path('logs/laravel.log'),
        ],

        'debug' => [
            'driver' => 'daily',
            'path' => storage_path('logs/debug.log'),
            'level' => env('LOG_LEVEL', 'debug'),
            'days' => 7,
            'permission' => 0664,
        ],

        'metatrader' => [
            'driver' => 'daily',
            'path' => storage_path('logs/metatrader/log.log'),
            'level' => env('LOG_LEVEL', 'debug'),
            'days' => 7,
            'permission' => 0664,
        ],

        'tx_automation' => [
            'driver' => 'graylog',
            'path' => storage_path('logs/tx_automation/log.log'),
            'level' => env('LOG_LEVEL', 'debug'),
            'days' => 7,
            'permission' => 0664,
        ],

        'errors' => [
            'driver' => 'stack',
            'channels' => array_map(
                fn ($ch) => match (trim($ch)) {
                    'file' => 'errors_file',
                    'graylog' => 'graylog',
                    default => trim($ch),
                },
                explode(',', env('ERROR_LOG_CHANNELS', 'file,graylog'))
            ),
            'ignore_exceptions' => true,
        ],

        'errors_file' => [
            'driver' => 'daily',
            'path' => storage_path('logs/errors/errors.log'),
            'level' => 'debug',
            'days' => 30,
            'permission' => 0664,
            'tap' => [App\Logging\ErrorLogCustomizer::class],
        ],
    ],
];
