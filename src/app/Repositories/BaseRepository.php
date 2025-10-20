<?php

namespace App\Repositories;

use App\Repositories\Interfaces\BaseRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Throwable;
use Exception;

class BaseRepository implements BaseRepositoryInterface
{
    /**
     * @var string
     */
    public $modelClass;

    /**
     * @return Model|string
     *
     * @throws Exception
     */
    public function getModelInstance(): Model|string
    {
        if (!$this->modelClass) {
            throw new Exception(
                message: 'Please set the $modelClass property in the repository class.'
            );
        }

        return resolve($this->modelClass);
    }

    /**
     * @return Builder
     *
     * @throws Exception
     */
    public function query(): Builder
    {
        return $this->getModelInstance()::query();
    }

    /**
     * @param array $data
     *
     * @return Model
     *
     * @throws Exception
     */
    public function store(array $data): Model
    {
        return $this->query()
            ->create(attributes: $data);
    }

    /**
     * @param int|Model|string $model
     * @param array $data
     *
     * @return Model
     *
     * @throws Exception
     */
    public function update(Model|int|string $model, array $data): Model
    {
        if (!is_object($model)) {
            $model = $this->query()->findOrFail($model);

            return tap($model)->update($data);
        }

        return tap($model)->update(attributes: $data);
    }

    /**
     * @param array $attributes
     * @param array $values
     *
     * @return Builder|Model
     *
     * @throws Exception
     */
    public function updateOrCreate(array $attributes, array $values = []): Model|Builder
    {
        return $this->query()
            ->updateOrCreate($attributes, $values);
    }

    /**
     * @param array $attributes
     * @param array $values
     *
     * @return Builder|Model
     *
     * @throws Exception
     */
    public function firstOrCreate(array $attributes, array $values = []): Model|Builder
    {
        return $this->query()
            ->firstOrCreate($attributes, $values);
    }

    /**
     * @param int|Model|null $model
     *
     * @return bool|null
     *
     * @throws Exception
     * @throws Throwable
     */
    public function destroy(Model|int|null $model = null): ?bool
    {
        if (is_null($model)) {
            return $this->query()->delete();
        }

        if (is_int($model)) {
            return $this->query()->findOrFail($model)->delete();
        }

        return $model->deleteOrFail();
    }

    /**
     * @param array $columns
     * @param array $with
     *
     * @return Collection
     * @throws Exception
     */
    public function getAll(array $columns = ['*'], array $with = []): Collection
    {
        return $this->query()
            ->with(relations: $with)
            ->get(columns: $columns);
    }

    /**
     * @param array $columns
     * @param array $with
     *
     * @return LengthAwarePaginator
     *
     * @throws Exception
     */
    public function getAllPaginated(array $columns = ['*'], array $with = []): LengthAwarePaginator
    {
        return $this->query()
            ->with(relations: $with)
            ->paginate(columns: $columns);
    }

    /**
     * @param string|null $column
     * @param array $columns
     * @param array $with
     *
     * @return array|Collection
     *
     * @throws Exception
     */
    public function getAllLatest(?string $column = null, array $columns = ['*'], array $with = []): Collection|array
    {
        return $this->query()
            ->with(relations: $with)
            ->latest(column: $column)
            ->get(columns: $columns);
    }

    /**
     * @param string|null $column
     * @param array $columns
     * @param array $with
     *
     * @return LengthAwarePaginator
     *
     * @throws Exception
     */
    public function getAllLatestPaginated(
        ?string $column = null,
        array $columns = ['*'],
        array $with = []
    ): LengthAwarePaginator {
        return $this->query()
            ->with(relations: $with)
            ->latest(column: $column)
            ->customPaginate(columns: $columns);
    }

    /**
     * @param string $column
     * @param int|string|null $value
     * @param array $with
     * @param bool $exception
     *
     * @return Model|null
     *
     * @throws Exception
     */
    public function findBy(string $column, int|string|null $value, array $with = [], bool $exception = false): Model|null
    {
        $query = $this->query()
            ->with($with)
            ->where($column, $value);

        if ($exception) {
            return $query->firstOrFail();
        }

        return $query->first();
    }

    /**
     * @param string $column
     * @param int|string|null $value
     * @param array $with
     * @param bool $exception
     * @return mixed
     *
     * @throws Exception
     */
    public function findByTranslated(string $column, int|string|null $value, array $with = [], bool $exception = false): mixed
    {
        return $this->query()
            ->with($with)
            ->filters()
            ->translated()
            ->where($column, $value)
            ->when(
                $exception,
                fn ($query) => $query->firstOrFail(),
                fn ($query) => $query->first()
            );
    }

    /**
     * @param array|int|string|null $id
     * @param array $columns
     * @param array $with
     * @param bool $exception
     *
     * @return mixed
     *
     * @throws Exception
     */
    public function findById(
        int|string|array|null $id,
        array $columns = ['*'],
        array $with = [],
        bool $exception = true
    ): mixed {
        if (is_null($id)) {
            return null;
        }

        $query = $this->query()
            ->with(relations: $with);

        if (!$exception) {
            return $query->find(id: $id, columns: $columns);
        }

        return $query->findOrFail(id: $id, columns: $columns);
    }

    /**
     * @param string $column
     * @param array $with
     *
     * @return mixed
     *
     * @throws Exception
     */
    public function getAllGroupByColumn(string $column, array $with = []): mixed
    {
        return $this->query()
            ->select($column)
            ->with(relations: $with)
            ->groupBy($column)
            ->get();
    }

    /**
     * @param array $columns
     * @param array $with
     * @param string|null $locale
     * @return array|Collection
     *
     *
     * @throws Exception
     */
    public function getAllTranslated(array $columns = ['*'], array $with = [], ?string $locale = null): Collection|array
    {
        return $this->query()
            ->with($with)
            ->translated(locale: $locale)
            ->get(columns: $columns);
    }

    /**
     * @param array $columns
     * @param array $with
     *
     * @return LengthAwarePaginator
     *
     * @throws Exception
     */
    public function getAllTranslatedPaginated(array $columns = ['*'], array $with = []): LengthAwarePaginator
    {
        return $this->query()
            ->with($with)
            ->translated()
            ->paginate(columns: $columns);
    }

    /**
     * @param array|int|string $id
     * @param array $columns
     * @param array $with
     *
     * @return mixed
     *
     * @throws Exception
     */
    public function findByIdTranslated(int|array|string $id, array $columns = ['*'], array $with = []): mixed
    {
        return $this->query()
            ->with(relations: $with)
            ->translated()
            ->find(id: $id, columns: $columns);
    }

    /**
     * @param string|null $column
     * @param array $columns
     * @param array $with
     *
     * @return array|Collection
     *
     * @throws Exception
     */
    public function getAllLatestTranslated(
        ?string $column = null,
        array $columns = ['*'],
        array $with = []
    ): Collection|array {
        return $this->query()
            ->with($with)
            ->translated()
            ->latest($column)
            ->get(columns: $columns);
    }
}
