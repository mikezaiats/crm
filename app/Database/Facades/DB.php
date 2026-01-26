<?php

namespace App\Database\Facades;

use App\Database\ExpressionBuilder;
use Illuminate\Support\Facades\DB as LaravelDB;

/**
 * Extended DB facade with database-agnostic expression support.
 *
 * This facade extends Laravel's DB facade to add expression methods
 * that automatically generate correct SQL for MySQL, PostgreSQL, etc.
 *
 * All standard Laravel DB methods work unchanged:
 *   DB::table('users'), DB::select(), DB::raw(), DB::beginTransaction(), etc.
 *
 * New expression methods:
 *   DB::sum('column'), DB::toNumeric('column'), DB::subDays(30), etc.
 *
 * @method static \App\Database\Expressions\Aggregate\Sum sum(string|\App\Database\Expressions\Expression $column)
 * @method static \App\Database\Expressions\Aggregate\SumCase sumCase(string $condition, string|\App\Database\Expressions\Expression $column)
 * @method static \App\Database\Expressions\Aggregate\Avg avg(string|\App\Database\Expressions\Expression $column)
 * @method static \App\Database\Expressions\Aggregate\Count count(string|\App\Database\Expressions\Expression $column = '*')
 * @method static \App\Database\Expressions\Aggregate\Min min(string|\App\Database\Expressions\Expression $column)
 * @method static \App\Database\Expressions\Aggregate\Max max(string|\App\Database\Expressions\Expression $column)
 * @method static \App\Database\Expressions\Aggregate\GroupConcat groupConcat(string|\App\Database\Expressions\Expression $column, string $separator = ',', bool $distinct = false, ?string $orderBy = null)
 * @method static \App\Database\Expressions\Time\Now now()
 * @method static \App\Database\Expressions\Time\DateSub subDays(int $value)
 * @method static \App\Database\Expressions\Time\DateSub subHours(int $value)
 * @method static \App\Database\Expressions\Time\DateSub subMinutes(int $value)
 * @method static \App\Database\Expressions\Time\DateAdd addDays(string|\App\Database\Expressions\Expression $column, int $value)
 * @method static \App\Database\Expressions\Time\DateAdd addHours(string|\App\Database\Expressions\Expression $column, int $value)
 * @method static \App\Database\Expressions\Time\DateAdd addMinutes(string|\App\Database\Expressions\Expression $column, int $value)
 * @method static \App\Database\Expressions\Time\DateDiffMinutes dateDiffMinutes(string|\App\Database\Expressions\Expression $column1, string|\App\Database\Expressions\Expression $column2)
 * @method static \App\Database\Expressions\Time\Extract extract(string $part, string|\App\Database\Expressions\Expression $column)
 * @method static \App\Database\Expressions\Time\DateFormat dateFormat(string|\App\Database\Expressions\Expression $column, string $format)
 * @method static \App\Database\Expressions\Time\IsWeekend isWeekend(string|\App\Database\Expressions\Expression $column)
 * @method static \App\Database\Expressions\Time\IsWeekday isWeekday(string|\App\Database\Expressions\Expression $column)
 * @method static \App\Database\Expressions\Cast\ToNumeric toNumeric(string|\App\Database\Expressions\Expression $column)
 * @method static \App\Database\Expressions\Cast\ToInteger toInteger(string|\App\Database\Expressions\Expression $column)
 * @method static \App\Database\Expressions\Cast\ToText toText(string|\App\Database\Expressions\Expression $column)
 * @method static \App\Database\Expressions\Cast\NumericZero numericZero()
 * @method static \App\Database\Expressions\String\Concat concat(string|\App\Database\Expressions\Expression ...$parts)
 * @method static \App\Database\Expressions\String\ConcatDateParts concatDateParts(array $dateParts, string|\App\Database\Expressions\Expression $column)
 * @method static \App\Database\Expressions\String\Substring substring(string|\App\Database\Expressions\Expression $column, int $start, ?int $length = null)
 * @method static \App\Database\Expressions\String\Upper upper(string|\App\Database\Expressions\Expression $column)
 * @method static \App\Database\Expressions\String\Lower lower(string|\App\Database\Expressions\Expression $column)
 * @method static \App\Database\Expressions\Conditional\Coalesce coalesce(string|\App\Database\Expressions\Expression $column, string|\App\Database\Expressions\Expression $default)
 * @method static \App\Database\Expressions\Math\Round round(string|\App\Database\Expressions\Expression $expression, int $decimals = 2)
 *
 * @see \Illuminate\Database\DatabaseManager
 * @see \App\Database\ExpressionBuilder
 */
class DB extends LaravelDB
{
    /**
     * Handle dynamic, static calls to the object.
     *
     * @param  string  $method
     * @param  array  $args
     * @return mixed
     */
    public static function __callStatic($method, $args)
    {
        // Check if it's one of our expression methods
        if (ExpressionBuilder::hasMethod($method)) {
            return ExpressionBuilder::$method(...$args);
        }

        // Otherwise, delegate to Laravel's DB facade
        return parent::__callStatic($method, $args);
    }
}
