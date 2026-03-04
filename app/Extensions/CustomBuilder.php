<?php

namespace App\Extensions;

use BackedEnum;
use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Arr;
use Illuminate\Support\LazyCollection;

class CustomBuilder extends EloquentBuilder
{
    /**
     * Max values per PDO-bound WHERE IN chunk.
     * PDO binding limit per query is 65535; 5000 balances query count vs query size.
     */
    protected int $chunkSize = 5000;

    /**
     * Max values per raw integer WHERE IN chunk (no PDO bindings, no param limit).
     * Higher than $chunkSize since there are no PDO params involved.
     * Constrained only by SQL string length and query optimizer performance.
     */
    protected int $rawChunkSize = 10000;

    /**
     * Maximum number of query combinations allowed from the cartesian chunk product.
     * If exceeded, deferred conditions are resolved directly to avoid a query explosion.
     */
    private const MAX_CHUNK_COMBINATIONS = 100;

    /**
     * Deferred large IN/NOT IN conditions to be chunked at query execution time.
     *
     * @var array<int, array{column: string, values: array, boolean: string, not: bool, raw: bool}>
     */
    protected array $chunkedConditions = [];

    /**
     * Intercepts large value lists and defers them for chunked execution.
     * orWhereNotIn cannot be safely chunked without grouped subqueries, so it falls back directly.
     */
    public function whereIn($column, $values, $boolean = 'and', $not = false): static
    {
        $values = $this->flattenValues($values);

        if (count($values) > $this->chunkSize) {
            if ($not && $boolean === 'or') {
                $this->getQuery()->whereIn($column, $values, $boolean, $not);

                return $this;
            }

            $this->chunkedConditions[] = ['column' => $column, 'values' => $values, 'boolean' => $boolean, 'not' => $not, 'raw' => false];

            return $this;
        }

        return parent::whereIn($column, $values, $boolean, $not);
    }

    public function whereNotIn($column, $values, $boolean = 'and'): static
    {
        return $this->whereIn($column, $values, $boolean, true);
    }

    /**
     * Explicitly defined to prevent proxy to Query Builder which would bypass our whereIn override.
     */
    public function orWhereIn($column, $values): static
    {
        return $this->whereIn($column, $values, 'or');
    }

    /**
     * Explicitly defined to prevent proxy to Query Builder which would bypass our whereIn override.
     * Large orWhereNotIn falls back to direct execution (see whereIn guard above).
     */
    public function orWhereNotIn($column, $values): static
    {
        return $this->whereIn($column, $values, 'or', true);
    }

    /**
     * Raw integer IN — no PDO bindings, used internally by whereKey for integer PKs.
     * Still chunked to avoid extremely long query strings on large datasets.
     * Explicitly defined to prevent proxy to Query Builder bypassing chunking.
     */
    public function whereIntegerInRaw($column, $values, $boolean = 'and', $not = false): static
    {
        $values = $this->flattenIntegerValues($values);

        if (count($values) > $this->rawChunkSize) {
            if ($not && $boolean === 'or') {
                $this->getQuery()->whereIntegerInRaw($column, $values, $boolean, $not);

                return $this;
            }

            $this->chunkedConditions[] = ['column' => $column, 'values' => $values, 'boolean' => $boolean, 'not' => $not, 'raw' => true];

            return $this;
        }

        $this->getQuery()->whereIntegerInRaw($column, $values, $boolean, $not);

        return $this;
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

    /**
     * Overridden because the parent calls $this->query->whereIn/whereIntegerInRaw directly,
     * bypassing our Eloquent-level chunking override.
     */
    public function whereKey($id): static
    {
        if ($id instanceof Arrayable) {
            $id = $id->toArray();
        }

        if (is_array($id) && count($id) > $this->rawChunkSize) {
            $column = $this->model->getQualifiedKeyName();

            return in_array($this->model->getKeyType(), ['int', 'integer'])
                ? $this->whereIntegerInRaw($column, $id)
                : $this->whereIn($column, $id);
        }

        return parent::whereKey($id);
    }

    /**
     * Overridden for the same reason as whereKey.
     */
    public function whereKeyNot($id): static
    {
        if ($id instanceof Arrayable) {
            $id = $id->toArray();
        }

        if (is_array($id) && count($id) > $this->rawChunkSize) {
            $column = $this->model->getQualifiedKeyName();

            return in_array($this->model->getKeyType(), ['int', 'integer'])
                ? $this->whereIntegerNotInRaw($column, $id)
                : $this->whereNotIn($column, $id);
        }

        return parent::whereKeyNot($id);
    }

    public function get($columns = ['*']): Collection
    {
        if (empty($this->chunkedConditions)) {
            return parent::get($columns);
        }

        $baseQuery = $this->getQuery();

        // limit/offset/distinct require global result ordering/counting — chunking would corrupt results.
        if (!is_null($baseQuery->limit) || !is_null($baseQuery->offset) || $baseQuery->distinct) {
            return $this->resolveChunkedConditionsDirectly()->get($columns);
        }

        $andIn = array_values(array_filter($this->chunkedConditions, fn ($c) => !$c['not'] && $c['boolean'] === 'and'));
        $andNotIn = array_values(array_filter($this->chunkedConditions, fn ($c) => $c['not'] && $c['boolean'] === 'and'));
        $orIn = array_values(array_filter($this->chunkedConditions, fn ($c) => !$c['not'] && $c['boolean'] === 'or'));
        // orNotIn entries are always resolved directly in whereIn/whereIntegerInRaw and never stored here.

        // Build base builder with all AND NOT IN conditions AND-chained across chunks.
        // NOT IN chunk1 AND NOT IN chunk2... is mathematically equivalent to NOT IN (all values).
        $base = clone $this;
        $base->chunkedConditions = [];

        foreach ($andNotIn as $condition) {
            foreach (array_chunk($condition['values'], $this->chunkSize) as $chunk) {
                $this->applyConditionToBuilder($base, $condition['column'], $chunk, 'and', true, $condition['raw']);
            }
        }

        // Cannot safely combine AND IN + OR IN via chunking without subquery grouping — fall back.
        if (!empty($andIn) && !empty($orIn)) {
            foreach (array_merge($andIn, $orIn) as $condition) {
                $this->applyConditionToBuilder($base, $condition['column'], $condition['values'], $condition['boolean'], false, $condition['raw']);
            }

            return $base->get($columns);
        }

        $inConditions = !empty($andIn) ? $andIn : $orIn;

        // Guard against cartesian explosion before building combinations.
        // e.g. 3 AND IN conditions each with 5 chunks = 125 combinations = 125 queries.
        $totalCombinations = (int) array_reduce(
            $inConditions,
            fn ($carry, $c) => $carry * ceil(count($c['values']) / $this->chunkSize),
            1
        );

        if ($totalCombinations > self::MAX_CHUNK_COMBINATIONS) {
            foreach ($inConditions as $condition) {
                $this->applyConditionToBuilder($base, $condition['column'], $condition['values'], $condition['boolean'], false, $condition['raw']);
            }

            return $base->get($columns);
        }

        // Build cartesian product of chunks across all IN conditions.
        //
        // For a single AND IN (2000 values): 2 queries of 1000 each, results merged.
        // For two AND INs (2000 × 2000): 2 × 2 = 4 queries, each applying one chunk per condition.
        //   This is semantically correct because AND requires ALL conditions to match simultaneously.
        // For OR IN conditions: each chunk combination is unioned and deduplicated by primary key.
        $combinations = [[]];

        foreach ($inConditions as $condition) {
            $chunks = array_chunk($condition['values'], $this->chunkSize);
            $next = [];

            foreach ($combinations as $combo) {
                foreach ($chunks as $chunk) {
                    $next[] = array_merge($combo, [[
                        'column' => $condition['column'],
                        'chunk' => $chunk,
                        'boolean' => $condition['boolean'],
                        'raw' => $condition['raw'],
                    ]]);
                }
            }

            $combinations = $next;
        }

        $allResults = $this->model->newCollection();
        $seenKeys = [];

        foreach ($combinations as $combo) {
            $chunkBuilder = clone $base;

            foreach ($combo as $part) {
                $this->applyConditionToBuilder($chunkBuilder, $part['column'], $part['chunk'], $part['boolean'], false, $part['raw']);
            }

            foreach ($chunkBuilder->get($columns) as $model) {
                $key = $model->getKey();

                if (!array_key_exists($key, $seenKeys)) {
                    $seenKeys[$key] = true;
                    $allResults->push($model);
                }
            }
        }

        return $allResults;
    }

    /**
     * Streams rows one at a time using a DB cursor — no full collection in PHP memory.
     * Resolves chunked IN conditions first into a single SQL statement before opening the cursor.
     * Use this instead of get() when processing large result sets.
     */
    public function cursor(): LazyCollection
    {
        if (!empty($this->chunkedConditions)) {
            return $this->resolveChunkedConditionsDirectly()->cursor();
        }

        return parent::cursor();
    }

    /**
     * Yields results in chunks from the database, keeping only $chunkSize models in memory at once.
     * Resolves chunked IN conditions first into a single SQL statement.
     * Use this instead of get() when processing large result sets.
     */
    public function lazy($chunkSize = 1000): LazyCollection
    {
        if (!empty($this->chunkedConditions)) {
            return $this->resolveChunkedConditionsDirectly()->lazy($chunkSize);
        }

        return parent::lazy($chunkSize);
    }

    /**
     * Apply a single IN/NOT IN condition directly to the underlying Query Builder,
     * bypassing the Eloquent-level override to avoid re-triggering chunking logic.
     */
    protected function applyConditionToBuilder(self $builder, string $column, array $values, string $boolean, bool $not, bool $raw): void
    {
        if ($raw) {
            $builder->getQuery()->whereIntegerInRaw($column, $values, $boolean, $not);
        } else {
            $builder->getQuery()->whereIn($column, $values, $boolean, $not);
        }
    }

    /**
     * Resolve all deferred conditions by passing values directly to the underlying Query Builder.
     * Used when limit/offset/distinct make per-chunk parallel queries unsafe.
     */
    protected function resolveChunkedConditionsDirectly(): static
    {
        $builder = clone $this;

        foreach ($builder->chunkedConditions as $condition) {
            $this->applyConditionToBuilder($builder, $condition['column'], $condition['values'], $condition['boolean'], $condition['not'], $condition['raw']);
        }

        $builder->chunkedConditions = [];

        return $builder;
    }

    protected function flattenValues(mixed $values): array
    {
        if ($values instanceof Arrayable) {
            $values = $values->toArray();
        }

        return array_map(
            fn ($v) => is_array($v) ? reset($v) : $v,
            Arr::flatten((array) $values)
        );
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
