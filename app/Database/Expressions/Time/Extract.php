<?php

namespace App\Database\Expressions\Time;

use App\Database\Expressions\Expression;
use App\Database\Expressions\Grammar\GrammarInterface;

class Extract extends Expression
{
    public function __construct(
        protected string $part,
        protected string|Expression $column
    ) {}

    protected function toSql(GrammarInterface $grammar): string
    {
        $column = $this->resolveValue($this->column, $grammar);

        return $grammar->extract($this->part, $column);
    }
}
