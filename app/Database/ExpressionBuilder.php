<?php

namespace App\Database;

use App\Database\Expressions\Aggregate\Avg;
use App\Database\Expressions\Aggregate\Count;
use App\Database\Expressions\Aggregate\GroupConcat;
use App\Database\Expressions\Aggregate\Max;
use App\Database\Expressions\Aggregate\Min;
use App\Database\Expressions\Aggregate\Sum;
use App\Database\Expressions\Aggregate\SumCase;
use App\Database\Expressions\Cast\NumericZero;
use App\Database\Expressions\Cast\ToInteger;
use App\Database\Expressions\Cast\ToNumeric;
use App\Database\Expressions\Cast\ToText;
use App\Database\Expressions\Conditional\Coalesce;
use App\Database\Expressions\Expression;
use App\Database\Expressions\Math\Round;
use App\Database\Expressions\String\Concat;
use App\Database\Expressions\String\ConcatDateParts;
use App\Database\Expressions\String\Lower;
use App\Database\Expressions\String\Substring;
use App\Database\Expressions\String\Upper;
use App\Database\Expressions\Time\DateAdd;
use App\Database\Expressions\Time\DateDiffMinutes;
use App\Database\Expressions\Time\DateFormat;
use App\Database\Expressions\Time\DateSub;
use App\Database\Expressions\Time\Extract;
use App\Database\Expressions\Time\IsWeekday;
use App\Database\Expressions\Time\IsWeekend;
use App\Database\Expressions\Time\Now;

class ExpressionBuilder
{
    /**
     * List of expression methods (for hasMethod check).
     */
    protected static array $methods = [
        // Aggregates
        'sum', 'sumCase', 'avg', 'count', 'min', 'max', 'groupConcat',
        // Time
        'now', 'subDays', 'subHours', 'subMinutes', 'addDays', 'addHours', 'addMinutes',
        'dateDiffMinutes', 'extract', 'dateFormat', 'isWeekend', 'isWeekday',
        // Cast
        'toNumeric', 'toInteger', 'toText', 'numericZero',
        // String
        'concat', 'concatDateParts', 'substring', 'upper', 'lower',
        // Conditional
        'coalesce',
        // Math
        'round',
    ];

    /**
     * Check if a method exists on the expression builder.
     */
    public static function hasMethod(string $method): bool
    {
        return in_array($method, self::$methods);
    }

    // ─── Aggregates ───────────────────────────────────────────

    public static function sum(string|Expression $column): Sum
    {
        return new Sum($column);
    }

    public static function sumCase(string $condition, string|Expression $column): SumCase
    {
        return new SumCase($condition, $column);
    }

    public static function avg(string|Expression $column): Avg
    {
        return new Avg($column);
    }

    public static function count(string|Expression $column = '*'): Count
    {
        return new Count($column);
    }

    public static function min(string|Expression $column): Min
    {
        return new Min($column);
    }

    public static function max(string|Expression $column): Max
    {
        return new Max($column);
    }

    public static function groupConcat(
        string|Expression $column,
        string $separator = ',',
        bool $distinct = false,
        ?string $orderBy = null
    ): GroupConcat {
        return new GroupConcat($column, $separator, $distinct, $orderBy);
    }

    // ─── Time ─────────────────────────────────────────────────

    public static function now(): Now
    {
        return new Now();
    }

    public static function subDays(int $value): DateSub
    {
        return new DateSub($value, 'DAY');
    }

    public static function subHours(int $value): DateSub
    {
        return new DateSub($value, 'HOUR');
    }

    public static function subMinutes(int $value): DateSub
    {
        return new DateSub($value, 'MINUTE');
    }

    public static function addDays(string|Expression $column, int $value): DateAdd
    {
        return new DateAdd($column, $value, 'DAY');
    }

    public static function addHours(string|Expression $column, int $value): DateAdd
    {
        return new DateAdd($column, $value, 'HOUR');
    }

    public static function addMinutes(string|Expression $column, int $value): DateAdd
    {
        return new DateAdd($column, $value, 'MINUTE');
    }

    public static function dateDiffMinutes(string|Expression $column1, string|Expression $column2): DateDiffMinutes
    {
        return new DateDiffMinutes($column1, $column2);
    }

    public static function extract(string $part, string|Expression $column): Extract
    {
        return new Extract($part, $column);
    }

    public static function dateFormat(string|Expression $column, string $format): DateFormat
    {
        return new DateFormat($column, $format);
    }

    public static function isWeekend(string|Expression $column): IsWeekend
    {
        return new IsWeekend($column);
    }

    public static function isWeekday(string|Expression $column): IsWeekday
    {
        return new IsWeekday($column);
    }

    // ─── Casting ──────────────────────────────────────────────

    public static function toNumeric(string|Expression $column): ToNumeric
    {
        return new ToNumeric($column);
    }

    public static function toInteger(string|Expression $column): ToInteger
    {
        return new ToInteger($column);
    }

    public static function toText(string|Expression $column): ToText
    {
        return new ToText($column);
    }

    public static function numericZero(): NumericZero
    {
        return new NumericZero();
    }

    // ─── String ───────────────────────────────────────────────

    public static function concat(string|Expression ...$parts): Concat
    {
        return new Concat(...$parts);
    }

    public static function concatDateParts(array $dateParts, string|Expression $column): ConcatDateParts
    {
        return new ConcatDateParts($dateParts, $column);
    }

    public static function substring(string|Expression $column, int $start, ?int $length = null): Substring
    {
        return new Substring($column, $start, $length);
    }

    public static function upper(string|Expression $column): Upper
    {
        return new Upper($column);
    }

    public static function lower(string|Expression $column): Lower
    {
        return new Lower($column);
    }

    // ─── Conditional ──────────────────────────────────────────

    public static function coalesce(string|Expression $column, string|Expression $default): Coalesce
    {
        return new Coalesce($column, $default);
    }

    // ─── Math ─────────────────────────────────────────────────

    public static function round(string|Expression $expression, int $decimals = 2): Round
    {
        return new Round($expression, $decimals);
    }
}
