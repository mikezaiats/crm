<?php

namespace App\Extensions;

use BackedEnum;
use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Support\Arr;

class CustomBuilder extends EloquentBuilder
{
    /**
     * Max values per PDO-bound WHERE IN chunk.
     * PDO binding limit per query is 65535; 5000 balances query count vs query size.
     */
    protected int $chunkSize = 5000;

    /**
     * Max values per raw integer WHERE IN chunk (no PDO bindings, no param limit).
     * Constrained only by SQL string length and query optimizer performance.
     */
    protected int $rawChunkSize = 10000;

    /**
     * Intercepts large value lists and chunks them inline.
     *
     * NOT IN: chained as ... AND NOT IN(chunk1) AND NOT IN(chunk2) — equivalent to NOT IN(all).
     * IN:     grouped as WHERE (col IN(chunk1) OR col IN(chunk2)) — preserves semantics.
     *
     * orWhereNotIn with a large list cannot be safely chunked, so it falls back directly.
     */
    public function whereIn($column, $values, $boolean = 'and', $not = false): static
    {
        $values = $this->flattenValues($values);

        if (count($values) <= $this->chunkSize) {
            return parent::whereIn($column, $values, $boolean, $not);
        }

        if ($not) {
            if ($boolean === 'or') {
                // orWhereNotIn cannot be safely split — fall back to direct execution.
                // WARNING: if count($values) > 65535, PDO binding limit will be exceeded.
                return parent::whereIn($column, $values, $boolean, true);
            }

            // AND NOT IN chunk1 AND NOT IN chunk2 … = AND NOT IN (all values).
            foreach (array_chunk($values, $this->chunkSize) as $chunk) {
                parent::whereIn($column, $chunk, 'and', true);
            }

            return $this;
        }

        // Group OR-connected chunks under a single AND/OR condition.
        return $this->where(function ($query) use ($column, $values) {
            foreach (array_chunk($values, $this->chunkSize) as $chunk) {
                $query->orWhereIn($column, $chunk);
            }
        }, boolean: $boolean);
    }

    public function whereNotIn($column, $values, $boolean = 'and'): static
    {
        return $this->whereIn($column, $values, $boolean, true);
    }

    /**
     * Explicitly defined to prevent proxy to Query Builder bypassing our override.
     */
    public function orWhereIn($column, $values): static
    {
        return $this->whereIn($column, $values, 'or');
    }

    /**
     * Explicitly defined to prevent proxy to Query Builder bypassing our override.
     * Large orWhereNotIn falls back to direct execution (see whereIn guard above).
     * WARNING: lists larger than 65535 values will exceed the PDO binding limit.
     */
    public function orWhereNotIn($column, $values): static
    {
        return $this->whereIn($column, $values, 'or', true);
    }

    /**
     * Raw integer IN — no PDO bindings, used internally by whereKey for integer PKs.
     * Chunking strategy mirrors whereIn: NOT IN is AND-chained, IN is OR-grouped.
     */
    public function whereIntegerInRaw($column, $values, $boolean = 'and', $not = false): static
    {
        $values = $this->flattenIntegerValues($values);

        if (count($values) <= $this->rawChunkSize) {
            $this->getQuery()->whereIntegerInRaw($column, $values, $boolean, $not);

            return $this;
        }

        if ($not) {
            if ($boolean === 'or') {
                // orWhereNotInRaw cannot be safely split — fall back to direct execution.
                // No PDO binding risk since raw integers are inlined into the SQL string.
                $this->getQuery()->whereIntegerInRaw($column, $values, $boolean, true);

                return $this;
            }

            // AND NOT IN chunk1 AND NOT IN chunk2 … = AND NOT IN (all values).
            foreach (array_chunk($values, $this->rawChunkSize) as $chunk) {
                $this->getQuery()->whereIntegerInRaw($column, $chunk, 'and', true);
            }

            return $this;
        }

        // Group OR-connected raw chunks under a single AND/OR condition.
        return $this->where(function ($query) use ($column, $values) {
            foreach (array_chunk($values, $this->rawChunkSize) as $chunk) {
                $query->getQuery()->whereIntegerInRaw($column, $chunk, 'or');
            }
        }, boolean: $boolean);
    }

    public function whereIntegerNotInRaw($column, $values, $boolean = 'and'): static
    {
        return $this->whereIntegerInRaw($column, $values, $boolean, true);
    }

    public function orWhereIntegerInRaw($column, $values): static
    {
        return $this->whereIntegerInRaw($column, $values, 'or');
    }

    public function orWhereIntegerNotInRaw($column, $values): static
    {
        return $this->whereIntegerInRaw($column, $values, 'or', true);
    }

    protected function flattenValues(mixed $values): array
    {
        if ($values instanceof Arrayable) {
            $values = $values->toArray();
        }

        return Arr::flatten((array) $values);
    }

    protected function flattenIntegerValues(mixed $values): array
    {
        if ($values instanceof Arrayable) {
            $values = $values->toArray();
        }

        return array_map(
            fn ($v) => (int) ($v instanceof BackedEnum ? $v->value : $v),
            Arr::flatten((array) $values)
        );
    }
}
