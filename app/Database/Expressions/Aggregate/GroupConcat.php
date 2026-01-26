<?php

namespace App\Database\Expressions\Aggregate;

use App\Database\Expressions\Expression;
use App\Database\Expressions\Grammar\GrammarInterface;

class GroupConcat extends Expression
{
    public function __construct(
        protected string|Expression $column,
        protected string $separator = ',',
        protected bool $distinct = false,
        protected ?string $orderBy = null
    ) {}

    protected function toSql(GrammarInterface $grammar): string
    {
        $column = $this->resolveValue($this->column, $grammar);

        return $grammar->groupConcat($column, $this->separator, $this->distinct, $this->orderBy);
    }
}
