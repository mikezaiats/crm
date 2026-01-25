<?php

namespace App\Providers;

use App\Helpers\SqlFunctions;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\ServiceProvider;

/**
 * Database Query Builder Macros Service Provider
 *
 * This provider registers custom macros on Laravel's Query Builder that automatically
 * handle MySQL/PostgreSQL syntax differences. The macros use SqlFunctions helper
 * internally to generate database-specific SQL, so developers don't need to think
 * about database compatibility.
 *
 * ## Why This Exists
 *
 * When querying MTSync models (which connect to PostgreSQL), we need SQL that works
 * differently than MySQL. For example:
 * - MySQL: `MONTHNAME(column)` → PostgreSQL: `TO_CHAR(column, 'FMMonth')`
 * - MySQL: `ROUND(expr, 2)` → PostgreSQL: `ROUND((expr)::numeric, 2)`
 *
 * Instead of manually calling SqlFunctions everywhere, these macros provide a clean,
 * chainable API that handles the differences automatically.
 *
 * ## How It Works
 *
 * 1. Chainable macros are registered on `Illuminate\Database\Query\Builder`
 * 2. "Getter" macros (that return strings) are also registered on `Illuminate\Database\Eloquent\Builder`
 *    for compatibility with Eloquent relations like `$this->mt4Trades()`
 * 3. When a macro is called, it detects the connection's database driver
 * 4. It uses SqlFunctions to generate the correct SQL for that driver
 * 5. The generated SQL is added to the query via `addSelect()` or `whereRaw()`
 *
 * ## Usage Examples
 *
 * ### Date Parts (handles MONTHNAME, YEAR, DAYOFWEEK, etc.)
 * ```php
 * // Instead of:
 * $sql = SqlFunctions::for(self::class);
 * $query->select(DB::raw($sql->extractDate('MONTHNAME', 'time') . ' as month'));
 *
 * // Use:
 * $query->selectDatePart('MONTHNAME', 'time', 'month');
 * ```
 *
 * ### Concatenated Date Parts (e.g., "January2024")
 * ```php
 * $query->selectDateParts(['MONTHNAME', 'YEAR'], 'time', 'date');
 * ```
 *
 * ### Conditional Sums (SUM with CASE WHEN)
 * ```php
 * // Instead of:
 * $sql = SqlFunctions::for(self::class);
 * $zero = $sql->numericZero();
 * $query->select(DB::raw("SUM(CASE WHEN profit > 0 THEN profit ELSE {$zero} END) AS deposit"));
 *
 * // Use:
 * $query->selectConditionalSum('profit > 0', 'profit', 'deposit');
 * ```
 *
 * ### Rounded Expressions
 * ```php
 * $query->selectRounded('SUM(volume)', 2, 'total_lots');
 * ```
 *
 * ### Volume Calculations (with numeric casting for PostgreSQL)
 * ```php
 * $query->selectVolumeAs('volume', 10000, 'lots');  // volume / 10000
 * $query->selectMt5VolumeLots('volume', 'lots');    // MT5-specific formula
 * $query->selectMt4VolumeSum('volume', 'total');    // MT4-specific sum
 * ```
 *
 * ### Where Clauses
 * ```php
 * $query->whereDateIn('time', ['2024-01-01', '2024-01-02']);
 * $query->whereDateDiffMinutes('close_time', 'open_time', '<=', 10);
 * ```
 *
 * ## Adding New Macros
 *
 * To add a new macro:
 *
 * 1. Choose the appropriate register method (or create a new one):
 *    - `registerSelectMacros()` - for SELECT expressions
 *    - `registerWhereMacros()` - for WHERE conditions
 *    - `registerMTSyncMacros()` - for MTSync-specific calculations
 *
 * 2. Define the macro using `Builder::macro()`:
 *    ```php
 *    Builder::macro('myMacroName', function (string $column, string $alias) {
 *        // Get SqlFunctions for the current connection's driver
 *        $sql = SqlFunctions::for($this->connection->getName());
 *
 *        // Generate database-specific SQL
 *        $expr = $sql->someMethod($column);
 *
 *        // Add to query and return $this for chaining
 *        return $this->addSelect(DB::raw("{$expr} as {$alias}"));
 *    });
 *    ```
 *
 * 3. Add PHPDoc above the macro explaining usage
 *
 * ## Important Notes
 *
 * - Chainable macros (returning `$this`) are registered on Query Builder and forwarded by Eloquent
 * - "Getter" macros (returning strings) must be registered on BOTH Query Builder and Eloquent Builder
 * - For Query Builder macros: use `$this->connection->getName()` to get the connection name
 * - For Eloquent Builder macros: use `$this->getQuery()->getConnection()->getName()`
 * - Return `$this` to allow method chaining
 * - Use `addSelect()` instead of `select()` to preserve existing selections
 *
 * @see \App\Helpers\SqlFunctions For the underlying database-specific SQL generation
 */
class DatabaseMacrosServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        $this->registerSelectMacros();
        $this->registerMTSyncMacros();
        $this->registerDateMacros();
        $this->registerWhereMacros();
        $this->registerEloquentBuilderMacros();
    }

    /**
     * Register general-purpose SELECT macros.
     *
     * These macros handle common SQL patterns that differ between MySQL and PostgreSQL:
     * - Date extraction (YEAR, MONTH, MONTHNAME, etc.)
     * - Conditional aggregations (SUM with CASE WHEN)
     * - Numeric rounding with proper type casting
     */
    protected function registerSelectMacros(): void
    {
        /**
         * Select a date part (YEAR, MONTH, MONTHNAME, etc.) with automatic driver detection.
         *
         * Usage: ->selectDatePart('MONTHNAME', 'time', 'month_name')
         */
        Builder::macro('selectDatePart', function (string $part, string $column, ?string $alias = null) {
            /** @var Builder $this */
            $sql = SqlFunctions::for($this->connection->getName());
            $expr = $sql->extractDate($part, $column);
            $alias = $alias ?? strtolower($part);

            return $this->addSelect(DB::raw("{$expr} as {$alias}"));
        });

        /**
         * Select concatenated date parts (e.g., MonthYear) with automatic driver detection.
         *
         * Usage: ->selectDateParts(['MONTH', 'YEAR'], 'time', 'date')
         */
        Builder::macro('selectDateParts', function (array $parts, string $column, string $alias) {
            /** @var Builder $this */
            $sql = SqlFunctions::for($this->connection->getName());
            $expr = $sql->concatDateParts($parts, $column);

            return $this->addSelect(DB::raw("{$expr} as {$alias}"));
        });

        /**
         * Select a conditional SUM (SUM(CASE WHEN...)) with automatic driver detection.
         *
         * Usage: ->selectConditionalSum('profit > 0', 'profit', 'deposit')
         */
        Builder::macro('selectConditionalSum', function (string $condition, string $column, string $alias) {
            /** @var Builder $this */
            $sql = SqlFunctions::for($this->connection->getName());
            $zero = $sql->numericZero();

            return $this->addSelect(DB::raw("SUM(CASE WHEN {$condition} THEN {$column} ELSE {$zero} END) AS {$alias}"));
        });

        /**
         * Select a SUM with alias.
         *
         * Usage: ->selectSumAs('profit', 'total_profit')
         */
        Builder::macro('selectSumAs', function (string $column, string $alias) {
            /** @var Builder $this */
            return $this->addSelect(DB::raw("SUM({$column}) as {$alias}"));
        });

        /**
         * Select a rounded expression with automatic driver detection.
         *
         * Usage: ->selectRounded('SUM(volume)', 2, 'total_lots')
         */
        Builder::macro('selectRounded', function (string $expression, int $decimals, string $alias) {
            /** @var Builder $this */
            $sql = SqlFunctions::for($this->connection->getName());
            $rounded = $sql->round($expression, $decimals);

            return $this->addSelect(DB::raw("{$rounded} as {$alias}"));
        });

        /**
         * Select a numeric expression with type casting for PostgreSQL compatibility.
         *
         * Usage: ->selectNumericExpr('volume / 10000', 'volume')
         */
        Builder::macro('selectNumericExpr', function (string $expression, string $alias) {
            /** @var Builder $this */
            $sql = SqlFunctions::for($this->connection->getName());

            // If expression contains a column reference, cast it for PostgreSQL
            if ($sql->isPostgres()) {
                // Handle common patterns like "column / number"
                $expression = preg_replace_callback(
                    '/(\w+)\s*([\/\*])\s*(\d+)/',
                    fn ($m) => "{$m[1]}::numeric {$m[2]} {$m[3]}",
                    $expression
                );
            }

            return $this->addSelect(DB::raw("{$expression} as {$alias}"));
        });

        /**
         * Select a column cast to numeric with optional division.
         *
         * Usage: ->selectVolumeAs('volume', 10000, 'lots')
         */
        Builder::macro('selectVolumeAs', function (string $column, int $divisor, string $alias) {
            /** @var Builder $this */
            $sql = SqlFunctions::for($this->connection->getName());
            $numericCol = $sql->toNumeric($column);

            return $this->addSelect(DB::raw("{$numericCol} / {$divisor} as {$alias}"));
        });
    }

    /**
     * Register MTSync-specific macros.
     *
     * These macros encapsulate business logic specific to MetaTrader data:
     * - MT5 volume calculations (with entry type handling)
     * - MT4 volume sums with proper numeric casting
     *
     * These are domain-specific and should only be used with MTSync models.
     */
    protected function registerMTSyncMacros(): void
    {
        /**
         * Select MT5 volume lots calculation (handles entry types 1 and 3).
         * Formula: SUM(entry=1 volumes) + SUM(entry=3 volumes)/2
         *
         * Usage: ->selectMt5VolumeLots('volume', 'lots')
         */
        Builder::macro('selectMt5VolumeLots', function (string $column, string $alias) {
            /** @var Builder $this */
            $sql = SqlFunctions::for($this->connection->getName());
            $zero = $sql->numericZero();
            $volume = $sql->toNumeric($column);
            $expr = $sql->round("SUM(CASE WHEN entry = 1 THEN {$volume} ELSE {$zero} END) + SUM(CASE WHEN entry = 3 THEN {$volume} ELSE {$zero} END)/2", 2);

            return $this->addSelect(\Illuminate\Support\Facades\DB::raw("{$expr} as {$alias}"));
        });

        /**
         * Select MT4 volume sum with numeric casting.
         *
         * Usage: ->selectMt4VolumeSum('volume', 'total')
         */
        Builder::macro('selectMt4VolumeSum', function (string $column, string $alias) {
            /** @var Builder $this */
            $sql = SqlFunctions::for($this->connection->getName());
            $volume = $sql->toNumeric($column);

            return $this->addSelect(\Illuminate\Support\Facades\DB::raw("SUM({$volume}) as {$alias}"));
        });
    }

    /**
     * Register date/time related macros.
     *
     * These macros handle date arithmetic that differs between MySQL and PostgreSQL:
     * - Date subtraction (NOW() - INTERVAL)
     * - Conditional sums based on date ranges
     */
    protected function registerDateMacros(): void
    {
        /**
         * Select a conditional SUM for records within a date range from now.
         *
         * Usage: ->selectSumAfterDate('open_time', 30, 'DAY', 'profit', 'thirty_days_profit')
         * Generates: SUM(CASE WHEN open_time >= DATE_SUB(NOW(), INTERVAL 30 DAY) THEN profit ELSE 0 END)
         */
        Builder::macro('selectSumAfterDate', function (string $dateColumn, int $value, string $unit, string $sumColumn, string $alias) {
            /** @var Builder $this */
            $sql = SqlFunctions::for($this->connection->getName());
            $dateExpr = $sql->dateSubtract($value, $unit);
            $zero = $sql->numericZero();

            return $this->addSelect(DB::raw("SUM(CASE WHEN {$dateColumn} >= {$dateExpr} THEN {$sumColumn} ELSE {$zero} END) AS {$alias}"));
        });

        /**
         * Select a conditional COUNT for records within a date range from now.
         *
         * Usage: ->selectCountAfterDate('open_time', 30, 'DAY', 'thirty_days_count')
         */
        Builder::macro('selectCountAfterDate', function (string $dateColumn, int $value, string $unit, string $alias) {
            /** @var Builder $this */
            $sql = SqlFunctions::for($this->connection->getName());
            $dateExpr = $sql->dateSubtract($value, $unit);

            return $this->addSelect(DB::raw("SUM(CASE WHEN {$dateColumn} >= {$dateExpr} THEN 1 ELSE 0 END) AS {$alias}"));
        });

        /**
         * Get a date subtraction expression for use in complex raw queries.
         * Returns the expression string, doesn't add to query.
         *
         * Usage: $expr = $query->getDateSubtractExpr(30, 'DAY');
         */
        Builder::macro('getDateSubtractExpr', function (int $value, string $unit): string {
            /** @var Builder $this */
            $sql = SqlFunctions::for($this->connection->getName());

            return $sql->dateSubtract($value, $unit);
        });

        /**
         * Get the numeric zero value for CASE statements.
         * Returns the expression string for PostgreSQL compatibility.
         *
         * Usage: $zero = $query->getNumericZero();
         */
        Builder::macro('getNumericZero', function (): string {
            /** @var Builder $this */
            $sql = SqlFunctions::for($this->connection->getName());

            return $sql->numericZero();
        });

        /**
         * Get a column cast to numeric for PostgreSQL compatibility.
         *
         * Usage: $volume = $query->getNumericColumn('volume');
         */
        Builder::macro('getNumericColumn', function (string $column): string {
            /** @var Builder $this */
            $sql = SqlFunctions::for($this->connection->getName());

            return $sql->toNumeric($column);
        });

        /**
         * Get a ROUND expression with proper numeric handling.
         *
         * Usage: $rounded = $query->getRoundExpr('AVG(profit)', 2);
         */
        Builder::macro('getRoundExpr', function (string $expression, int $decimals = 2): string {
            /** @var Builder $this */
            $sql = SqlFunctions::for($this->connection->getName());

            return $sql->round($expression, $decimals);
        });
    }

    /**
     * Register WHERE clause macros.
     *
     * These macros handle WHERE conditions that require database-specific syntax:
     * - Date comparisons
     * - Time difference calculations
     */
    protected function registerWhereMacros(): void
    {
        /**
         * Where DATE(column) IN array of dates.
         *
         * Usage: ->whereDateIn('time', ['2024-01-01', '2024-01-02'])
         */
        Builder::macro('whereDateIn', function (string $column, array $dates) {
            /** @var Builder $this */
            return $this->whereIn(DB::raw("DATE({$column})"), $dates);
        });

        /**
         * Where time difference in minutes meets a condition.
         *
         * Usage: ->whereDateDiffMinutes('close_time', 'open_time', '<=', 10)
         */
        Builder::macro('whereDateDiffMinutes', function (string $column1, string $column2, string $operator, $value) {
            /** @var Builder $this */
            $sql = SqlFunctions::for($this->connection->getName());
            $diffExpr = $sql->dateDiffMinutes($column1, $column2);

            return $this->whereRaw("{$diffExpr} {$operator} ?", [$value]);
        });
    }

    /**
     * Register macros on Eloquent Builder for compatibility with Eloquent relations.
     *
     * When using methods like $this->mt4Trades() which return HasMany relations,
     * the underlying builder is an Eloquent Builder, not a Query Builder.
     * Chainable macros are forwarded automatically, but "getter" macros that
     * return values (strings) need to be registered on both builders.
     */
    protected function registerEloquentBuilderMacros(): void
    {
        /**
         * Get a date subtraction expression for use in complex raw queries.
         */
        EloquentBuilder::macro('getDateSubtractExpr', function (int $value, string $unit): string {
            /** @var EloquentBuilder $this */
            $sql = SqlFunctions::for($this->getQuery()->getConnection()->getName());

            return $sql->dateSubtract($value, $unit);
        });

        /**
         * Get the numeric zero value for CASE statements.
         */
        EloquentBuilder::macro('getNumericZero', function (): string {
            /** @var EloquentBuilder $this */
            $sql = SqlFunctions::for($this->getQuery()->getConnection()->getName());

            return $sql->numericZero();
        });

        /**
         * Get a column cast to numeric for PostgreSQL compatibility.
         */
        EloquentBuilder::macro('getNumericColumn', function (string $column): string {
            /** @var EloquentBuilder $this */
            $sql = SqlFunctions::for($this->getQuery()->getConnection()->getName());

            return $sql->toNumeric($column);
        });

        /**
         * Get a ROUND expression with proper numeric handling.
         */
        EloquentBuilder::macro('getRoundExpr', function (string $expression, int $decimals = 2): string {
            /** @var EloquentBuilder $this */
            $sql = SqlFunctions::for($this->getQuery()->getConnection()->getName());

            return $sql->round($expression, $decimals);
        });
    }
}
