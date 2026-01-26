<?php

namespace App\Database\Expressions\Time;

use App\Database\Expressions\Expression;
use App\Database\Expressions\Grammar\GrammarInterface;

class DateSub extends Expression
{
    public function __construct(
        protected int $value,
        protected string $unit = 'DAY'
    ) {}

    protected function toSql(GrammarInterface $grammar): string
    {
        return $grammar->dateSub($this->value, $this->unit);
    }
}
