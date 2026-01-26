<?php

namespace App\Database\Expressions\Grammar;

interface GrammarInterface
{
    // ─── Aggregates ───────────────────────────────────────────
    public function sum(string $column): string;

    public function sumCase(string $condition, string $column): string;

    public function avg(string $column): string;

    public function count(string $column): string;

    public function min(string $column): string;

    public function max(string $column): string;

    public function groupConcat(string $column, string $separator, bool $distinct, ?string $orderBy): string;

    // ─── Time ─────────────────────────────────────────────────
    public function now(): string;

    public function dateSub(int $value, string $unit): string;

    public function dateAdd(string $column, int $value, string $unit): string;

    public function dateDiffMinutes(string $column1, string $column2): string;

    public function extract(string $part, string $column): string;

    public function dateFormat(string $column, string $format): string;

    public function isWeekend(string $column): string;

    public function isWeekday(string $column): string;

    // ─── Casting ──────────────────────────────────────────────
    public function toNumeric(string $column): string;

    public function toInteger(string $column): string;

    public function toText(string $column): string;

    public function numericZero(): string;

    // ─── String ───────────────────────────────────────────────
    public function concat(array $parts): string;

    public function substring(string $column, int $start, ?int $length): string;

    public function upper(string $column): string;

    public function lower(string $column): string;

    // ─── Conditional ──────────────────────────────────────────
    public function coalesce(string $column, string $default): string;

    // ─── Math ─────────────────────────────────────────────────
    public function round(string $expression, int $decimals): string;
}
