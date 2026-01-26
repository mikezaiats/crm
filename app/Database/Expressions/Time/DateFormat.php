<?php

namespace App\Database\Expressions\Time;

use App\Database\Expressions\Expression;
use App\Database\Expressions\Grammar\GrammarInterface;

class DateFormat extends Expression
{
    public function __construct(
        protected string|Expression $column,
        protected string $format
    ) {}

    protected function toSql(GrammarInterface $grammar): string
    {
        $column = $this->resolveValue($this->column, $grammar);

        return $grammar->dateFormat($column, $this->format);
    }
}
