<?php

namespace App\Repositories\Interfaces;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

interface BaseRepositoryInterface
{
    /**
     * Find item by ID .
     *
     * @param array|int|string|null $id
     * @param array $columns
     * @param array $with
     * @param bool $exception
     *
     * @return mixed
     */
    public function findById(
        int|string|array|null $id,
        array $columns = ['*'],
        array $with = [],
        bool $exception = true
    ): mixed;

    /**
     * Find item by specific column .
     *
     * @param string $column
     * @param int|string|null $value
     * @param array $with
     * @param bool $exception
     *
     * @return Model|null
     */
    public function findBy(string $column, int|string|null $value, array $with = [], bool $exception = false): Model|null;

    /**
     * Find item by specific column .
     *
     * @param string $column
     * @param int|string|null $value
     * @param array $with
     * @param bool $exception
     * @return mixed
     */
    public function findByTranslated(string $column, int|string|null $value, array $with = [], bool $exception = false): mixed;

    /**
     * Get all items .
     *
     * @param array $columns
     * @param array $with
     *
     * @return Collection
     */
    public function getAll(array $columns = ['*'], array $with = []): Collection;

    /**
     * Get all items with pagination .
     *
     * @param array $columns
     * @param array $with
     *
     * @return LengthAwarePaginator
     */
    public function getAllPaginated(array $columns = ['*'], array $with = []): LengthAwarePaginator;

    /**
     * Get all items order by latest created .
     *
     * @param string|null $column
     * @param array $columns
     * @param array $with
     *
     * @return array|Collection
     */
    public function getAllLatest(?string $column = null, array $columns = ['*'], array $with = []): Collection|array;

    /**
     * Get all items order by latest created with pagination .
     *
     * @param string|null $column
     * @param array $columns
     * @param array $with
     *
     * @return LengthAwarePaginator
     */
    public function getAllLatestPaginated(
        ?string $column = null,
        array $columns = ['*'],
        array $with = []
    ): LengthAwarePaginator;

    /**
     * Get all items group by given column .
     *
     * @param string $column
     * @param array $with
     *
     * @return mixed
     */
    public function getAllGroupByColumn(string $column, array $with = []): mixed;

    /**
     * Get all items translated .
     *
     * @param array $columns
     * @param array $with
     * @param string|null $locale
     * @return array|Collection
     */
    public function getAllTranslated(array $columns = ['*'], array $with = [], ?string $locale = null): Collection|array;

    /**
     * Get all items translated with pagination .
     *
     * @param array $columns
     * @param array $with
     *
     * @return LengthAwarePaginator
     */
    public function getAllTranslatedPaginated(array $columns = ['*'], array $with = []): LengthAwarePaginator;

    /**
     * Get all items translated order by latest created .
     *
     * @param string|null $column
     * @param array $columns
     * @param array $with
     *
     * @return array|Collection
     */
    public function getAllLatestTranslated(
        ?string $column = null,
        array $columns = ['*'],
        array $with = []
    ): Collection|array;

    /**
     * Find item by id with translated .
     *
     * @param array|int|string $id
     * @param array $columns
     * @param array $with
     *
     * @return mixed
     */
    public function findByIdTranslated(int|string|array $id, array $columns = ['*'], array $with = []): mixed;

    /**
     * Store an item .
     *
     * @param array $data
     *
     * @return Model
     */
    public function store(array $data): Model;

    /**
     * Update an item .
     *
     * @param int|Model|string $model
     * @param array $data
     *
     * @return bool|Model
     */
    public function update(Model|int|string $model, array $data): bool|Model;

    /**
     * Update or create item .
     *
     * @param array $attributes
     * @param array $values
     *
     * @return Builder|Model
     */
    public function updateOrCreate(array $attributes, array $values = []): Model|Builder;

    /**
     * First or create item .
     *
     * @param array $attributes
     * @param array $values
     *
     * @return Builder|Model
     */
    public function firstOrCreate(array $attributes, array $values = []): Model|Builder;

    /**
     * Destroy and delete an item .
     *
     * @param int|Model|null $model
     *
     * @return bool|null
     */
    public function destroy(int|Model|null $model = null): ?bool;
}
