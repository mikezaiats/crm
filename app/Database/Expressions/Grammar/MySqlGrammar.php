<?php

namespace App\Database\Expressions\Grammar;

class MySqlGrammar implements GrammarInterface
{
    // ─── Aggregates ───────────────────────────────────────────

    public function sum(string $column): string
    {
        return "SUM({$column})";
    }

    public function sumCase(string $condition, string $column): string
    {
        return "SUM(CASE WHEN {$condition} THEN {$column} ELSE 0 END)";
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

        return "GROUP_CONCAT({$distinctStr}{$column}{$orderClause} SEPARATOR '{$separator}')";
    }

    // ─── Time ─────────────────────────────────────────────────

    public function now(): string
    {
        return 'NOW()';
    }

    public function dateSub(int $value, string $unit): string
    {
        $unit = strtoupper($unit);

        return "DATE_SUB(NOW(), INTERVAL {$value} {$unit})";
    }

    public function dateAdd(string $column, int $value, string $unit): string
    {
        $unit = strtoupper($unit);

        return "DATE_ADD({$column}, INTERVAL {$value} {$unit})";
    }

    public function dateDiffMinutes(string $column1, string $column2): string
    {
        return "TIME_TO_SEC(TIMEDIFF({$column1}, {$column2})) / 60";
    }

    public function extract(string $part, string $column): string
    {
        $part = strtoupper($part);

        return match ($part) {
            'DAYOFMONTH' => "DAY({$column})",
            default => "{$part}({$column})",
        };
    }

    public function dateFormat(string $column, string $format): string
    {
        return "DATE_FORMAT({$column}, '{$format}')";
    }

    public function isWeekend(string $column): string
    {
        return "WEEKDAY({$column}) IN (5, 6)";
    }

    public function isWeekday(string $column): string
    {
        return "WEEKDAY({$column}) NOT IN (5, 6)";
    }

    // ─── Casting ──────────────────────────────────────────────

    public function toNumeric(string $column): string
    {
        return $column;
    }

    public function toInteger(string $column): string
    {
        return "CAST({$column} AS SIGNED)";
    }

    public function toText(string $column): string
    {
        return "CAST({$column} AS CHAR)";
    }

    public function numericZero(): string
    {
        return '0';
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
            return "SUBSTR({$column}, {$start}, {$length})";
        }

        return "SUBSTR({$column}, {$start})";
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
        return "ROUND({$expression}, {$decimals})";
    }
}
