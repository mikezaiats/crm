<?php

namespace App\Helpers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Config;

class SqlFunctions
{
    protected string $driver;

    protected function __construct(string $driver)
    {
        $this->driver = $driver;
    }

    /**
     * Create instance from model class or connection name.
     *
     * @param  string|Model  $context  Model class name, Model instance, or connection name
     */
    public static function for(string|Model $context): static
    {
        if ($context instanceof Model) {
            $connection = $context->getConnectionName();
        } elseif (class_exists($context) && is_subclass_of($context, Model::class)) {
            $connection = (new $context)->getConnectionName();
        } else {
            $connection = $context; // Assume connection name string
        }

        $driver = Config::get("database.connections.{$connection}.driver", 'mysql');

        return new static($driver);
    }

    /**
     * Get time difference in minutes between two datetime columns.
     *
     * MySQL: TIME_TO_SEC(TIMEDIFF(col1, col2)) / 60
     * PostgreSQL: EXTRACT(EPOCH FROM (col1 - col2)) / 60
     */
    public function dateDiffMinutes(string $column1, string $column2): string
    {
        if ($this->driver === 'pgsql') {
            return "EXTRACT(EPOCH FROM ({$column1} - {$column2})) / 60";
        }

        return "TIME_TO_SEC(TIMEDIFF({$column1}, {$column2})) / 60";
    }

    /**
     * Extract date part (year, month, day, etc.) from a column.
     *
     * Handles MySQL-specific functions and converts them to PostgreSQL equivalents.
     *
     * MySQL: YEAR(column), MONTHNAME(column), DAYOFYEAR(column)
     * PostgreSQL: EXTRACT(YEAR FROM column), TO_CHAR(column, 'FMMonth'), EXTRACT(DOY FROM column)
     */
    public function extractDate(string $part, string $column): string
    {
        $part = strtoupper($part);

        if ($this->driver === 'pgsql') {
            return match ($part) {
                'MONTHNAME' => "TO_CHAR({$column}, 'FMMonth')",
                'DAYOFYEAR' => "EXTRACT(DOY FROM {$column})",
                'DAYOFMONTH' => "EXTRACT(DAY FROM {$column})",
                'DAYOFWEEK' => "EXTRACT(DOW FROM {$column})",
                'WEEKDAY' => "(EXTRACT(DOW FROM {$column}) + 6) % 7", // MySQL WEEKDAY: 0=Monday, PG DOW: 0=Sunday
                'YEARWEEK' => "TO_CHAR({$column}, 'IYYY') || TO_CHAR({$column}, 'IW')",
                'WEEK' => "EXTRACT(WEEK FROM {$column})",
                default => "EXTRACT({$part} FROM {$column})",
            };
        }

        // MySQL syntax
        return match ($part) {
            'DAYOFMONTH' => "DAY({$column})",
            default => "{$part}({$column})",
        };
    }

    /**
     * Get a zero value compatible with numeric/decimal columns in CASE statements.
     *
     * PostgreSQL requires explicit casting for type consistency in CASE expressions.
     * MySQL handles implicit conversion automatically.
     */
    public function numericZero(): string
    {
        if ($this->driver === 'pgsql') {
            return '0::numeric';
        }

        return '0';
    }

    /**
     * Cast a column to numeric type.
     *
     * PostgreSQL requires explicit casting when columns are stored as varchar.
     * MySQL handles implicit conversion automatically.
     */
    public function toNumeric(string $column): string
    {
        if ($this->driver === 'pgsql') {
            return "{$column}::numeric";
        }

        return $column;
    }

    /**
     * Build a SUM with CASE expression that's compatible with both MySQL and PostgreSQL.
     *
     * @param  string  $condition  The condition (e.g., "entry = 1")
     * @param  string  $column  The column to sum when condition is true
     */
    public function sumCase(string $condition, string $column): string
    {
        $zero = $this->numericZero();

        return "SUM(CASE WHEN {$condition} THEN {$column} ELSE {$zero} END)";
    }

    /**
     * ROUND function with proper numeric handling for PostgreSQL.
     *
     * PostgreSQL requires explicit numeric casting for ROUND to work properly.
     */
    public function round(string $expression, int $decimals = 2): string
    {
        if ($this->driver === 'pgsql') {
            return "ROUND(({$expression})::numeric, {$decimals})";
        }

        return "ROUND({$expression}, {$decimals})";
    }

    /**
     * CONCAT function that works in both MySQL and PostgreSQL.
     *
     * While CONCAT works in both, PostgreSQL also supports || operator.
     * This method ensures consistent behavior.
     */
    public function concat(array $parts): string
    {
        $partsStr = implode(', ', $parts);

        return "CONCAT({$partsStr})";
    }

    /**
     * Concatenate date parts for grouping (e.g., MonthYear).
     *
     * This is specifically for combining extractDate results.
     */
    public function concatDateParts(array $dateParts, string $column): string
    {
        $parts = [];
        foreach ($dateParts as $part) {
            $extracted = $this->extractDate($part, $column);
            // For PostgreSQL, EXTRACT returns double precision, need to cast to text for CONCAT
            if ($this->driver === 'pgsql' && !in_array(strtoupper($part), ['MONTHNAME', 'YEARWEEK'])) {
                $parts[] = "({$extracted})::text";
            } else {
                $parts[] = $extracted;
            }
        }

        return $this->concat($parts);
    }

    /**
     * GROUP_CONCAT for MySQL, STRING_AGG for PostgreSQL.
     *
     * @param  string  $column  The column to aggregate
     * @param  string  $separator  The separator (default: ',')
     * @param  bool  $distinct  Whether to use DISTINCT
     * @param  string|null  $orderBy  Optional ORDER BY clause
     */
    public function groupConcat(string $column, string $separator = ',', bool $distinct = false, ?string $orderBy = null): string
    {
        $distinctStr = $distinct ? 'DISTINCT ' : '';

        if ($this->driver === 'pgsql') {
            $orderClause = $orderBy ? " ORDER BY {$orderBy}" : '';

            return "STRING_AGG({$distinctStr}{$column}::text, '{$separator}'{$orderClause})";
        }

        // MySQL GROUP_CONCAT
        $orderClause = $orderBy ? " ORDER BY {$orderBy}" : '';

        return "GROUP_CONCAT({$distinctStr}{$column}{$orderClause} SEPARATOR '{$separator}')";
    }

    /**
     * Get the driver name.
     */
    public function getDriver(): string
    {
        return $this->driver;
    }

    /**
     * Check if the current driver is PostgreSQL.
     */
    public function isPostgres(): bool
    {
        return $this->driver === 'pgsql';
    }

    /**
     * Check if the current driver is MySQL.
     */
    public function isMysql(): bool
    {
        return $this->driver === 'mysql';
    }

    /**
     * Generate date subtraction expression.
     *
     * MySQL: DATE_SUB(NOW(), INTERVAL X unit)
     * PostgreSQL: NOW() - INTERVAL 'X unit'
     *
     * @param  int  $value  The number to subtract
     * @param  string  $unit  The unit (DAY, HOUR, MINUTE, etc.)
     */
    public function dateSubtract(int $value, string $unit = 'DAY'): string
    {
        $unit = strtoupper($unit);

        if ($this->driver === 'pgsql') {
            $unitLower = strtolower($unit) . 's'; // DAY -> days, HOUR -> hours

            return "NOW() - INTERVAL '{$value} {$unitLower}'";
        }

        return "DATE_SUB(NOW(), INTERVAL {$value} {$unit})";
    }

    /**
     * Generate date addition expression.
     *
     * MySQL: DATE_ADD(column, INTERVAL X unit)
     * PostgreSQL: column + INTERVAL 'X unit'
     *
     * @param  string  $column  The date column
     * @param  int  $value  The number to add
     * @param  string  $unit  The unit (DAY, HOUR, MINUTE, etc.)
     */
    public function dateAdd(string $column, int $value, string $unit = 'DAY'): string
    {
        $unit = strtoupper($unit);

        if ($this->driver === 'pgsql') {
            $unitLower = strtolower($unit) . 's';

            return "{$column} + INTERVAL '{$value} {$unitLower}'";
        }

        return "DATE_ADD({$column}, INTERVAL {$value} {$unit})";
    }

    /**
     * Format a date column using a format string.
     *
     * MySQL: DATE_FORMAT(column, format)
     * PostgreSQL: TO_CHAR(column, format)
     *
     * Note: Format strings differ between MySQL and PostgreSQL.
     * This method converts common MySQL formats to PostgreSQL equivalents.
     *
     * @param  string  $column  The date column
     * @param  string  $format  MySQL-style format string
     */
    public function dateFormat(string $column, string $format): string
    {
        if ($this->driver === 'pgsql') {
            // Convert MySQL format to PostgreSQL format
            $pgFormat = $this->convertMysqlDateFormatToPostgres($format);

            return "TO_CHAR({$column}, '{$pgFormat}')";
        }

        return "DATE_FORMAT({$column}, '{$format}')";
    }

    /**
     * Convert MySQL date format string to PostgreSQL TO_CHAR format.
     */
    protected function convertMysqlDateFormatToPostgres(string $mysqlFormat): string
    {
        $replacements = [
            '%Y' => 'YYYY',      // 4-digit year
            '%y' => 'YY',        // 2-digit year
            '%m' => 'MM',        // Month (01-12)
            '%c' => 'FMMM',      // Month (1-12)
            '%d' => 'DD',        // Day (01-31)
            '%e' => 'FMDD',      // Day (1-31)
            '%H' => 'HH24',      // Hour (00-23)
            '%h' => 'HH12',      // Hour (01-12)
            '%i' => 'MI',        // Minutes
            '%s' => 'SS',        // Seconds
            '%p' => 'AM',        // AM/PM
            '%M' => 'FMMonth',   // Full month name
            '%b' => 'Mon',       // Abbreviated month name
            '%W' => 'FMDay',     // Full weekday name
            '%a' => 'Dy',        // Abbreviated weekday name
            '%j' => 'DDD',       // Day of year (001-366)
            '%u' => 'IW',        // Week number
            ' ' => ' ',          // Space (pass through)
        ];

        return str_replace(array_keys($replacements), array_values($replacements), $mysqlFormat);
    }

    /**
     * IFNULL for MySQL, COALESCE for PostgreSQL (COALESCE works in both).
     *
     * @param  string  $column  The column to check
     * @param  string  $default  The default value if null
     */
    public function ifNull(string $column, string $default): string
    {
        // COALESCE works in both MySQL and PostgreSQL
        return "COALESCE({$column}, {$default})";
    }

    /**
     * Get current timestamp.
     *
     * NOW() works in both MySQL and PostgreSQL.
     */
    public function now(): string
    {
        return 'NOW()';
    }

    /**
     * Cast to integer.
     */
    public function toInteger(string $column): string
    {
        if ($this->driver === 'pgsql') {
            return "{$column}::integer";
        }

        return "CAST({$column} AS SIGNED)";
    }

    /**
     * Cast to text/varchar.
     */
    public function toText(string $column): string
    {
        if ($this->driver === 'pgsql') {
            return "{$column}::text";
        }

        return "CAST({$column} AS CHAR)";
    }

    /**
     * SUBSTRING function.
     *
     * MySQL: SUBSTR(column, start, length) or SUBSTRING(column, start, length)
     * PostgreSQL: SUBSTRING(column FROM start FOR length)
     */
    public function substring(string $column, int $start, ?int $length = null): string
    {
        if ($this->driver === 'pgsql') {
            if ($length !== null) {
                return "SUBSTRING({$column} FROM {$start} FOR {$length})";
            }

            return "SUBSTRING({$column} FROM {$start})";
        }

        if ($length !== null) {
            return "SUBSTR({$column}, {$start}, {$length})";
        }

        return "SUBSTR({$column}, {$start})";
    }

    /**
     * Check if value is in a weekend (Saturday or Sunday).
     *
     * MySQL: WEEKDAY(column) IN (5, 6) -- 5=Saturday, 6=Sunday
     * PostgreSQL: EXTRACT(DOW FROM column) IN (0, 6) -- 0=Sunday, 6=Saturday
     */
    public function isWeekend(string $column): string
    {
        if ($this->driver === 'pgsql') {
            return "EXTRACT(DOW FROM {$column}) IN (0, 6)";
        }

        return "WEEKDAY({$column}) IN (5, 6)";
    }

    /**
     * Check if value is NOT in a weekend (Monday through Friday).
     */
    public function isWeekday(string $column): string
    {
        if ($this->driver === 'pgsql') {
            return "EXTRACT(DOW FROM {$column}) NOT IN (0, 6)";
        }

        return "WEEKDAY({$column}) NOT IN (5, 6)";
    }
}
