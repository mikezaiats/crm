<?php

namespace App\Database\Expressions\Time;

use App\Database\Expressions\Expression;
use App\Database\Expressions\Grammar\GrammarInterface;

class Now extends Expression
{
    protected function toSql(GrammarInterface $grammar): string
    {
        return $grammar->now();
    }
}
