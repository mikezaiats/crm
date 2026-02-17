<?php

namespace App\Logging;

use Monolog\Formatter\NormalizerFormatter;
use Monolog\LogRecord;
use Throwable;

class ReadableErrorFormatter extends NormalizerFormatter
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

    public function __construct()
    {
        parent::__construct('Y-m-d H:i:s');
    }

    public function format(LogRecord $record): string
    {
        $context = $record->context;
        $exception = $context['exception'] ?? null;

        $entry = [
            'timestamp' => $record->datetime->format('Y-m-d H:i:s'),
            'level' => strtoupper($record->level->getName()),
            'message' => (string) ($record->message ?? ''),
        ];

        $this->addIfNotNull($entry, 'table_name', $context['table_name'] ?? null);
        $this->addIfNotNull($entry, 'user_id', $context['user_id'] ?? null);
        $this->addIfNotNull($entry, 'application_id', $context['application_id'] ?? null);
        $this->addIfNotNull($entry, 'ip_address', $context['ip_address'] ?? null);
        $this->addIfNotNull($entry, 'url', $context['url'] ?? null);

        $request = $context['request'] ?? null;
        if ($request !== null) {
            $entry['request'] = $this->redactSensitive(
                is_string($request) ? json_decode($request, true) ?? $request : $request
            );
        }

        if ($exception instanceof Throwable) {
            $entry['file'] = $this->stripBasePath($exception->getFile());
            $entry['line'] = $exception->getLine();
            $entry['trace'] = $this->filterTrace($exception);
        }

        $this->addIfNotNull($entry, 'debug', $context['debug'] ?? null);

        return json_encode($entry, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE) . "\n";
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

    /**
     * @param array<string, mixed> $entry
     */
    private function addIfNotNull(array &$entry, string $key, mixed $value): void
    {
        if ($value !== null) {
            $entry[$key] = $value;
        }
    }

    private function redactSensitive(mixed $data): mixed
    {
        if (!is_array($data)) {
            return $data;
        }

        foreach ($data as $key => $value) {
            if (in_array(strtolower((string) $key), self::SENSITIVE_KEYS, true)) {
                $data[$key] = '[redacted]';
            } elseif (is_array($value)) {
                $data[$key] = $this->redactSensitive($value);
            }
        }

        return $data;
    }
}
