<?php

namespace App\Extensions;

use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Closure;

class CustomBuilder extends EloquentBuilder
{
    protected int $chunkSize = 10000;

    public function whereIn($column, $values, $boolean = 'and', $not = false)
    {
        if ($values instanceof Closure || $values instanceof EloquentBuilder || $values instanceof QueryBuilder) {
            return parent::whereIn($column, $values, $boolean, $not);
        }

        $values = $this->flattenValues($values);

        if (count($values) <= $this->chunkSize) {
            return parent::whereIn($column, $values, $boolean, $not);
        }

        if ($not) {
            // NOT IN all chunks: AND(NOT IN chunk1 AND NOT IN chunk2 ...) — grouped by boolean
            return $this->where(function (self $query) use ($column, $values) {
                foreach (array_chunk($values, $this->chunkSize) as $chunk) {
                    $query->whereNotIn($column, $chunk);
                }
            }, boolean: $boolean);
        }

        // IN any chunk: AND/OR(IN chunk1 OR IN chunk2 ...) — grouped by boolean
        return $this->where(function (self $query) use ($column, $values) {
            foreach (array_chunk($values, $this->chunkSize) as $chunk) {
                $query->orWhereIn($column, $chunk);
            }
        }, boolean: $boolean);
    }

    public function whereNotIn($column, $values, $boolean = 'and')
    {
        if ($values instanceof Closure || $values instanceof EloquentBuilder || $values instanceof QueryBuilder) {
            return parent::whereNotIn($column, $values, $boolean);
        }

        $values = $this->flattenValues($values);

        if (count($values) <= $this->chunkSize) {
            return parent::whereNotIn($column, $values, $boolean);
        }

        // NOT IN all chunks: AND/OR(NOT IN chunk1 AND NOT IN chunk2 ...) — grouped by boolean
        return $this->where(function (self $query) use ($column, $values) {
            foreach (array_chunk($values, $this->chunkSize) as $chunk) {
                $query->whereNotIn($column, $chunk);
            }
        }, boolean: $boolean);
    }

    protected function flattenValues($values): array
    {
        return collect($values)->flatten()->all();
    }
}
