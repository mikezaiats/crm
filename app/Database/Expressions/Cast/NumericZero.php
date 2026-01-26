<?php

namespace App\Database\Expressions\Cast;

use App\Database\Expressions\Expression;
use App\Database\Expressions\Grammar\GrammarInterface;

class NumericZero extends Expression
{
    protected function toSql(GrammarInterface $grammar): string
    {
        return $grammar->numericZero();
    }
}
