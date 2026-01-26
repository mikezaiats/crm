<?php

namespace App\Database\Expressions\Conditional;

use App\Database\Expressions\Expression;
use App\Database\Expressions\Grammar\GrammarInterface;

class Coalesce extends Expression
{
    public function __construct(
        protected string|Expression $column,
        protected string|Expression $default
    ) {}

    protected function toSql(GrammarInterface $grammar): string
    {
        $column = $this->resolveValue($this->column, $grammar);
        $default = $this->resolveValue($this->default, $grammar);

        return $grammar->coalesce($column, $default);
    }
}
