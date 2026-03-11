<?php

namespace App\Extensions;

use Illuminate\Database\Eloquent\Builder as EloquentBuilder;

class CustomBuilder extends EloquentBuilder
{
    protected int $chunkSize = 5000;

    protected ?array $chunkedWhereIn = null;

    protected ?array $chunkedWhereNotIn = null;

    public function whereIn($column, $values, $boolean = 'and', $not = false)
    {
        $values = $this->flattenValues($values);

        if (count($values) > $this->chunkSize) {
            $this->chunkedWhereIn = [$column, $values, $boolean, $not];

            return $this;
        }

        return parent::whereIn($column, $values, $boolean, $not);
    }

    public function whereNotIn($column, $values, $boolean = 'and')
    {
        $values = $this->flattenValues($values);

        if (count($values) > $this->chunkSize) {
            $this->chunkedWhereNotIn = [$column, $values, $boolean];

            return $this;
        }

        return parent::whereNotIn($column, $values, $boolean);
    }

    public function get($columns = ['*'])
    {
        if (empty($this->chunkedWhereIn) && empty($this->chunkedWhereNotIn)) {
            return parent::get($columns); 
        }

        $allResults = $this->model->newCollection();

        if ($this->chunkedWhereIn) {
            [$column, $values, $boolean, $not] = $this->chunkedWhereIn;
            $chunks = array_chunk($values, $this->chunkSize);
            $mode = 'in';
        } else {
            [$column, $values, $boolean] = $this->chunkedWhereNotIn;
            $chunks = array_chunk($values, $this->chunkSize);
            $mode = 'not_in';
        }

        foreach ($chunks as $chunk) {
            $query = clone $this;
            $query->chunkedWhereIn = null;
            $query->chunkedWhereNotIn = null;

            if ($mode === 'in') {
                $chunkResults = $query->whereIn($column, $chunk, $boolean, $not)->get($columns);
            } else {
                $chunkResults = $query->whereNotIn($column, $chunk, $boolean)->get($columns);
            }

            // push model instances into the Eloquent collection
            foreach ($chunkResults as $model) {
                $allResults->push($model);
            }
        }

        return $allResults; 
    }

    protected function flattenValues($values): array
    {
        return collect($values)
            ->flatten()
            ->map(fn ($v) => is_array($v) ? reset($v) : $v)
            ->all();
    }
}
