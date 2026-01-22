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
     * Accepts both 'YEAR' (MySQL-style) and 'year' (semantic).
     *
     * MySQL: YEAR(column)
     * PostgreSQL: EXTRACT(YEAR FROM column)
     */
    public function extractDate(string $part, string $column): string
    {
        $part = strtoupper($part); // Normalize: 'year' -> 'YEAR'

        if ($this->driver === 'pgsql') {
            return "EXTRACT({$part} FROM {$column})";
        }

        return "{$part}({$column})";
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
}
