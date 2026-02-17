<?php

namespace App\Logging;

use Monolog\Formatter\NormalizerFormatter;
use Monolog\LogRecord;
use Throwable;

class GelfFormatter extends NormalizerFormatter
{
    /** @var list<string> */
    private const SENSITIVE_KEYS = [
        'password',
        'password_confirmation',
        'authorization',
        'cookie',
        'set-cookie',
        'api_key',
        'token',
        'access_token',
        'refresh_token',
        'secret',
        'credit_card',
        'cc',
        'ssn',
    ];

    public function __construct(private ?string $systemName = null)
    {
        parent::__construct('Y-m-d\TH:i:s.uP');

        $this->systemName = $systemName ?: (\function_exists('gethostname') ? gethostname() : 'app');
    }

    public function format(LogRecord $record): string
    {
        $message = (string) ($record->message ?? '');
        $levelName = strtoupper($record->level->getName());

        // GELF base payload
        $gelf = [
            'version' => '1.1',
            'host' => $this->systemName,
            'short_message' => $message ?: '(no message)',
            'timestamp' => (float) $record->datetime->format('U.u'),
            'level' => $this->toSyslog($levelName),
        ];

        // Extract exception BEFORE normalizing (normalize converts Throwable to array)
        $rawException = $record->context['exception'] ?? null;
        $rawContext = $record->context;
        unset($rawContext['exception']);

        $context = $this->normalize($rawContext);
        $extra = $this->normalize($record->extra);

        // Build clean full_message from exception
        if ($rawException instanceof Throwable) {
            $filteredTrace = $this->filterTrace($rawException);
            $traceStr = !empty($filteredTrace) ? "\n\nStack Trace:\n  " . implode("\n  ", $filteredTrace) : '';
            $gelf['full_message'] = $rawException->getMessage() . "\n"
                . $this->stripBasePath($rawException->getFile()) . ':' . $rawException->getLine()
                . $traceStr;
            $gelf['_file'] = $this->stripBasePath($rawException->getFile());
            $gelf['_line'] = $rawException->getLine();
            $gelf['_exception_class'] = get_class($rawException);
        }

        // A couple basics
        if (!is_array($extra)) {
            $extra = [];
        }
        $extra += ['env' => config('app.env'), 'level_name' => $levelName];

        // Merge context & extra as GELF additional fields (prefixed with _)
        foreach (['context' => $context, 'extra' => $extra] as $bag) {
            if (!is_array($bag)) {
                continue;
            }

            foreach ($bag as $k => $v) {
                // Omit null fields
                if ($v === null) {
                    continue;
                }

                // Redact sensitive keys
                $lk = strtolower((string) $k);
                if (in_array($lk, self::SENSITIVE_KEYS, true)) {
                    $v = '[redacted]';
                }

                $gelf['_' . $k] = (is_scalar($v)) ? $v : json_encode($v, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
            }
        }

        // Null-terminated JSON is expected for GELF over TCP/UDP
        return json_encode($gelf, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE) . "\0";
    }

    /**
     * @return list<string>
     */
    private function filterTrace(Throwable $exception): array
    {
        $frames = [];

        foreach ($exception->getTrace() as $frame) {
            $file = $frame['file'] ?? null;

            if ($file === null || str_contains($file, '/vendor/')) {
                continue;
            }

            $short = $this->stripBasePath($file);
            $line = $frame['line'] ?? '?';
            $frames[] = "{$short}:{$line}";
        }

        return $frames;
    }

    private function stripBasePath(string $path): string
    {
        $basePath = base_path() . '/';

        if (str_starts_with($path, $basePath)) {
            return substr($path, strlen($basePath));
        }

        return $path;
    }

    private function toSyslog(string $level): int
    {
        return match (strtoupper($level)) {
            'EMERGENCY' => 0,
            'ALERT' => 1,
            'CRITICAL' => 2,
            'ERROR' => 3,
            'WARNING' => 4,
            'NOTICE' => 5,
            'DEBUG' => 7,
            default => 6,
        };
    }
}
