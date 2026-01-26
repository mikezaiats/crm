<?php

namespace App\Database\Expressions\Math;

use App\Database\Expressions\Expression;
use App\Database\Expressions\Grammar\GrammarInterface;

class Round extends Expression
{
    public function __construct(
        protected string|Expression $expression,
        protected int $decimals = 2
    ) {}

    protected function toSql(GrammarInterface $grammar): string
    {
        $expression = $this->resolveValue($this->expression, $grammar);

        return $grammar->round($expression, $this->decimals);
    }
}
