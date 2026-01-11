<?php

namespace App\Repositories\Interfaces;

interface CityRepositoryInterface
{
    /**
     * get all cities with searchable data
     *
     * @return mixed
     */
    public function getAll(): mixed;

    /**
     * create a new city
     *
     * @param  array  $validated
     * @return mixed
     */
    public function create(array $validated): mixed;

    /**
     * show the edit form
     *
     * @param $id
     * @param  null  $locale
     * @return mixed
     */
    public function edit($id, $locale = null): mixed;

    /**
     * update the data of existed city
     *
     * @param  array  $validatedData
     * @param $id
     * @return mixed
     */
    public function update(array $validatedData, $id): mixed;

    /**
     * remove City By id
     *
     * @param $id
     * @return mixed
     */
    public function destroy($id): mixed;

    public function getAllWithoutPaginate();
}
