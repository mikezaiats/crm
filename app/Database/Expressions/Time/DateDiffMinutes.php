<?php

namespace App\Database\Expressions\Time;

use App\Database\Expressions\Expression;
use App\Database\Expressions\Grammar\GrammarInterface;

class DateDiffMinutes extends Expression
{
    public function __construct(
        protected string|Expression $column1,
        protected string|Expression $column2
    ) {}

    protected function toSql(GrammarInterface $grammar): string
    {
        $column1 = $this->resolveValue($this->column1, $grammar);
        $column2 = $this->resolveValue($this->column2, $grammar);

        return $grammar->dateDiffMinutes($column1, $column2);
    }
}
