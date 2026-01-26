<?php

namespace App\Database\Expressions\Cast;

use App\Database\Expressions\Expression;
use App\Database\Expressions\Grammar\GrammarInterface;

class ToNumeric extends Expression
{
    public function __construct(
        protected string|Expression $column
    ) {}

    protected function toSql(GrammarInterface $grammar): string
    {
        $column = $this->resolveValue($this->column, $grammar);

        return $grammar->toNumeric($column);
    }
}
