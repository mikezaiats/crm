<?php

namespace App\Database\Expressions\Grammar;

class PostgresGrammar implements GrammarInterface
{
    // ─── Aggregates ───────────────────────────────────────────

    public function sum(string $column): string
    {
        return "SUM({$column})";
    }

    public function sumCase(string $condition, string $column): string
    {
        return "SUM(CASE WHEN {$condition} THEN {$column} ELSE 0::numeric END)";
    }

    public function avg(string $column): string
    {
        return "AVG({$column})";
    }

    public function count(string $column): string
    {
        return "COUNT({$column})";
    }

    public function min(string $column): string
    {
        return "MIN({$column})";
    }

    public function max(string $column): string
    {
        return "MAX({$column})";
    }

    public function groupConcat(string $column, string $separator, bool $distinct, ?string $orderBy): string
    {
        $distinctStr = $distinct ? 'DISTINCT ' : '';
        $orderClause = $orderBy ? " ORDER BY {$orderBy}" : '';

        return "STRING_AGG({$distinctStr}{$column}::text, '{$separator}'{$orderClause})";
    }

    // ─── Time ─────────────────────────────────────────────────

    public function now(): string
    {
        return 'NOW()';
    }

    public function dateSub(int $value, string $unit): string
    {
        $unit = strtolower($unit) . 's'; // DAY -> days

        return "NOW() - INTERVAL '{$value} {$unit}'";
    }

    public function dateAdd(string $column, int $value, string $unit): string
    {
        $unit = strtolower($unit) . 's';

        return "{$column} + INTERVAL '{$value} {$unit}'";
    }

    public function dateDiffMinutes(string $column1, string $column2): string
    {
        return "EXTRACT(EPOCH FROM ({$column1} - {$column2})) / 60";
    }

    public function extract(string $part, string $column): string
    {
        $part = strtoupper($part);

        return match ($part) {
            'MONTHNAME' => "TO_CHAR({$column}, 'FMMonth')",
            'DAYOFYEAR' => "EXTRACT(DOY FROM {$column})",
            'DAYOFMONTH' => "EXTRACT(DAY FROM {$column})",
            'DAYOFWEEK' => "EXTRACT(DOW FROM {$column})",
            'WEEKDAY' => "(EXTRACT(DOW FROM {$column}) + 6) % 7",
            'YEARWEEK' => "TO_CHAR({$column}, 'IYYY') || TO_CHAR({$column}, 'IW')",
            'WEEK' => "EXTRACT(WEEK FROM {$column})",
            default => "EXTRACT({$part} FROM {$column})",
        };
    }

    public function dateFormat(string $column, string $format): string
    {
        $pgFormat = $this->convertMysqlDateFormatToPostgres($format);

        return "TO_CHAR({$column}, '{$pgFormat}')";
    }

    public function isWeekend(string $column): string
    {
        return "EXTRACT(DOW FROM {$column}) IN (0, 6)";
    }

    public function isWeekday(string $column): string
    {
        return "EXTRACT(DOW FROM {$column}) NOT IN (0, 6)";
    }

    // ─── Casting ──────────────────────────────────────────────

    public function toNumeric(string $column): string
    {
        return "{$column}::numeric";
    }

    public function toInteger(string $column): string
    {
        return "{$column}::integer";
    }

    public function toText(string $column): string
    {
        return "{$column}::text";
    }

    public function numericZero(): string
    {
        return '0::numeric';
    }

    // ─── String ───────────────────────────────────────────────

    public function concat(array $parts): string
    {
        $partsStr = implode(', ', $parts);

        return "CONCAT({$partsStr})";
    }

    public function substring(string $column, int $start, ?int $length): string
    {
        if ($length !== null) {
            return "SUBSTRING({$column} FROM {$start} FOR {$length})";
        }

        return "SUBSTRING({$column} FROM {$start})";
    }

    public function upper(string $column): string
    {
        return "UPPER({$column})";
    }

    public function lower(string $column): string
    {
        return "LOWER({$column})";
    }

    // ─── Conditional ──────────────────────────────────────────

    public function coalesce(string $column, string $default): string
    {
        return "COALESCE({$column}, {$default})";
    }

    // ─── Math ─────────────────────────────────────────────────

    public function round(string $expression, int $decimals): string
    {
        return "ROUND(({$expression})::numeric, {$decimals})";
    }

    // ─── Helpers ──────────────────────────────────────────────

    protected function convertMysqlDateFormatToPostgres(string $mysqlFormat): string
    {
        $replacements = [
            '%Y' => 'YYYY',
            '%y' => 'YY',
            '%m' => 'MM',
            '%c' => 'FMMM',
            '%d' => 'DD',
            '%e' => 'FMDD',
            '%H' => 'HH24',
            '%h' => 'HH12',
            '%i' => 'MI',
            '%s' => 'SS',
            '%p' => 'AM',
            '%M' => 'FMMonth',
            '%b' => 'Mon',
            '%W' => 'FMDay',
            '%a' => 'Dy',
            '%j' => 'DDD',
            '%u' => 'IW',
        ];

        return str_replace(array_keys($replacements), array_values($replacements), $mysqlFormat);
    }
}
