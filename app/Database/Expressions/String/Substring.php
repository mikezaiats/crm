<?php

namespace App\Database\Expressions\String;

use App\Database\Expressions\Expression;
use App\Database\Expressions\Grammar\GrammarInterface;

class Substring extends Expression
{
    public function __construct(
        protected string|Expression $column,
        protected int $start,
        protected ?int $length = null
    ) {}

    protected function toSql(GrammarInterface $grammar): string
    {
        $column = $this->resolveValue($this->column, $grammar);

        return $grammar->substring($column, $this->start, $this->length);
    }
}
