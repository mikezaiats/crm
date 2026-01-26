<?php

namespace App\Database\Expressions\String;

use App\Database\Expressions\Expression;
use App\Database\Expressions\Grammar\GrammarInterface;
use App\Database\Expressions\Grammar\PostgresGrammar;

class ConcatDateParts extends Expression
{
    public function __construct(
        protected array $dateParts,
        protected string|Expression $column
    ) {}

    protected function toSql(GrammarInterface $grammar): string
    {
        $column = $this->resolveValue($this->column, $grammar);
        $isPostgres = $grammar instanceof PostgresGrammar;

        $parts = [];
        foreach ($this->dateParts as $part) {
            $extracted = $grammar->extract($part, $column);
            // PostgreSQL EXTRACT returns double precision, need to cast to text
            if ($isPostgres && ! in_array(strtoupper($part), ['MONTHNAME', 'YEARWEEK'])) {
                $parts[] = "({$extracted})::text";
            } else {
                $parts[] = $extracted;
            }
        }

        return $grammar->concat($parts);
    }
}
