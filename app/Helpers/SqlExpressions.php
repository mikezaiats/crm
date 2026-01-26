<?php

namespace App\Helpers;

/**
 * Database-agnostic SQL expressions helper.
 *
 * Provides methods that return correct SQL syntax for MySQL or PostgreSQL.
 */
class SqlExpressions
{
    /**
     * Get the difference between two datetime columns in minutes.
     */
    public static function dateDiffMinutes(string $col1, string $col2, ?string $connection = null): string
    {
        return self::isPostgres($connection)
            ? "EXTRACT(EPOCH FROM ({$col1} - {$col2})) / 60"
            : "TIME_TO_SEC(TIMEDIFF({$col1}, {$col2})) / 60";
    }

    /**
     * Get a date/time that is N days before now.
     */
    public static function subDays(int $days, ?string $connection = null): string
    {
        return self::isPostgres($connection)
            ? "NOW() - INTERVAL '{$days} days'"
            : "DATE_SUB(NOW(), INTERVAL {$days} DAY)";
    }

    /**
     * Cast a column to numeric type.
     */
    public static function toNumeric(string $column, ?string $connection = null): string
    {
        return self::isPostgres($connection)
            ? "{$column}::numeric"
            : $column;
    }

    /**
     * Get a zero literal that is compatible with numeric operations.
     */
    public static function numericZero(?string $connection = null): string
    {
        return self::isPostgres($connection) ? '0::numeric' : '0';
    }

    /**
     * Round an expression to specified decimal places.
     */
    public static function round(string $expression, int $decimals = 2, ?string $connection = null): string
    {
        if (self::isPostgres($connection)) {
            return "ROUND(({$expression})::numeric, {$decimals})";
        }

        return "ROUND({$expression}, {$decimals})";
    }

    /**
     * SUM aggregate function.
     */
    public static function sum(string $column, ?string $connection = null): string
    {
        return "SUM({$column})";
    }

    /**
     * SUM with CASE WHEN condition.
     */
    public static function sumCase(string $condition, string $column, ?string $connection = null): string
    {
        $zero = self::numericZero($connection);

        return "SUM(CASE WHEN {$condition} THEN {$column} ELSE {$zero} END)";
    }

    /**
     * Extract a date part from a column.
     */
    public static function extract(string $part, string $column, ?string $connection = null): string
    {
        $part = strtoupper($part);

        if (self::isPostgres($connection)) {
            return "EXTRACT({$part} FROM {$column})";
        }

        // MySQL uses functions like YEAR(), MONTH(), DAY(), HOUR(), etc.
        return "{$part}({$column})";
    }

    /**
     * Concatenate date parts (e.g., YEAR-MONTH) into a string.
     */
    public static function concatDateParts(array $parts, string $column, ?string $connection = null): string
    {
        if (empty($parts)) {
            return "''";
        }

        $extractedParts = [];

        if (self::isPostgres($connection)) {
            foreach ($parts as $part) {
                $part = strtoupper($part);
                $extractedParts[] = "EXTRACT({$part} FROM {$column})::text";
            }
            return 'CONCAT(' . implode(", '-', ", $extractedParts) . ')';
        }

        // MySQL
        foreach ($parts as $part) {
            $part = strtoupper($part);
            $extractedParts[] = "{$part}({$column})";
        }
        return 'CONCAT(' . implode(", '-', ", $extractedParts) . ')';
    }

    /**
     * Coalesce function - return first non-null value.
     */
    public static function coalesce(string $column, string $default, ?string $connection = null): string
    {
        return "COALESCE({$column}, {$default})";
    }

    /**
     * Check if the connection uses PostgreSQL.
     */
    private static function isPostgres(?string $connection): bool
    {
        $connection = $connection ?? config('database.default');
        return config("database.connections.{$connection}.driver") === 'pgsql';
    }
}
