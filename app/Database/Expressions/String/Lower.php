<?php

namespace App\Database\Expressions\String;

use App\Database\Expressions\Expression;
use App\Database\Expressions\Grammar\GrammarInterface;

class Lower extends Expression
{
    public function __construct(
        protected string|Expression $column
    ) {}

    protected function toSql(GrammarInterface $grammar): string
    {
        $column = $this->resolveValue($this->column, $grammar);

        return $grammar->lower($column);
    }
}
