<?php

namespace App\Logging;

use Monolog\Formatter\NormalizerFormatter;
use Monolog\LogRecord;
use Throwable;

class GelfFormatter extends NormalizerFormatter
{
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

        // Normalize context & extra (WebProcessor fills many web fields into $extra)
        $context = $this->normalize($record->context);
        $extra = $this->normalize($record->extra);

        // If exception exists, move it to full_message (keep it simple)
        if (isset($context['exception'])) {
            $ex = $context['exception'];

            if ($ex instanceof Throwable) {
                $gelf['full_message'] = $ex->getMessage() . "\n" . $ex->getTraceAsString();
            } elseif (is_array($ex)) {
                $gelf['full_message'] = json_encode($ex, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
            } elseif (is_string($ex)) {
                $gelf['full_message'] = $ex;
            } else {
                $gelf['full_message'] = (string) print_r($ex, true);
            }

            unset($context['exception']);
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
                // quick redaction for common sensitive keys
                $lk = strtolower((string) $k);
                if (in_array($lk, ['password', 'authorization', 'cookie', 'set-cookie', 'api_key', 'token', 'access_token', 'refresh_token', 'secret', 'credit_card', 'cc', 'ssn'], true)) {
                    $v = '[redacted]';
                }

                $gelf['_' . $k] = (is_scalar($v) || $v === null) ? $v : json_encode($v, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
            }
        }

        // Null-terminated JSON is expected for GELF over TCP/UDP
        return json_encode($gelf, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE) . "\0";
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
            'INFO' => 6,
            'DEBUG' => 7,
            default => 6,
        };
    }
}
