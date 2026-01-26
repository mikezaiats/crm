<?php

namespace App\Database\Expressions\Aggregate;

use App\Database\Expressions\Expression;
use App\Database\Expressions\Grammar\GrammarInterface;

class SumCase extends Expression
{
    public function __construct(
        protected string $condition,
        protected string|Expression $column
    ) {}

    protected function toSql(GrammarInterface $grammar): string
    {
        $column = $this->resolveValue($this->column, $grammar);

        return $grammar->sumCase($this->condition, $column);
    }
}
