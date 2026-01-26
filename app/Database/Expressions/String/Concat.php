<?php

namespace App\Database\Expressions\String;

use App\Database\Expressions\Expression;
use App\Database\Expressions\Grammar\GrammarInterface;

class Concat extends Expression
{
    protected array $parts;

    public function __construct(string|Expression ...$parts)
    {
        $this->parts = $parts;
    }

    protected function toSql(GrammarInterface $grammar): string
    {
        $resolvedParts = array_map(
            fn ($part) => $this->resolveValue($part, $grammar),
            $this->parts
        );

        return $grammar->concat($resolvedParts);
    }
}
