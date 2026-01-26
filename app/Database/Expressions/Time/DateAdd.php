<?php

namespace App\Database\Expressions\Time;

use App\Database\Expressions\Expression;
use App\Database\Expressions\Grammar\GrammarInterface;

class DateAdd extends Expression
{
    public function __construct(
        protected string|Expression $column,
        protected int $value,
        protected string $unit = 'DAY'
    ) {}

    protected function toSql(GrammarInterface $grammar): string
    {
        $column = $this->resolveValue($this->column, $grammar);

        return $grammar->dateAdd($column, $this->value, $this->unit);
    }
}
