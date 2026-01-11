<?php

namespace App\Repositories;

use App\Models\City;
use App\Repositories\Interfaces\CityRepositoryInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

/**
 * @property Request province_id
 * @property Request name
 */
class CityRepository implements CityRepositoryInterface
{
    /**
     * @return mixed
     */
    public function getAll(): mixed
    {
        $cities = $this->getResultOfSearchedData(City::query());

        $cities->with('province.country');

        return City::getTranslatedContent($cities, session('locale'))->latest('id')->paginate();
    }

    /**
     * @param  array  $validated
     * @return mixed
     */
    public function create(array $validated): mixed
    {
        return City::query()->create($validated);
    }

    /**
     * @param $id
     * @param  null  $locale
     * @return mixed
     */
    public function edit($id, $locale = null): mixed
    {
        return City::query()
            ->with('province.country')
            ->findOrFail($id)
            ->translationObject($locale);
    }

    /**
     * @param  array  $validatedData
     * @param $id
     * @return mixed
     */
    public function update(array $validatedData, $id): mixed
    {
        return City::query()
            ->findOrFail($id)
            ->update($validatedData);
    }

    /**
     * @param $id
     * @return  mixed
     */
    public function destroy($id): mixed
    {
        return City::query()->findOrFail($id)->delete();
    }

    public function getAllWithoutPaginate()
    {
        $cities = $this->getResultOfSearchedData(City::query());

        return City::getTranslatedContent($cities, session('locale'))->latest('id');
    }

    /**
     * @param  Model|Builder  $cities
     * @return Model|Builder
     */
    protected function getResultOfSearchedData(Model | Builder $cities): Model | Builder
    {
        $request = request();

        if ($request->has('name')) {
            $cities->name($request->name);
        }

        if ($request->has('province_id')) {
            $cities
                ->whereRelation(
                    'province',
                    'id',
                    '=',
                    $request->province_id
                );
        } elseif ($request->has('country_id')) {
            $cities
                ->whereRelation(
                    'province.country',
                    'id',
                    '=',
                    $request->country_id
                );
        } else {
            $cities->with('province.country');
        }

        return $cities;
    }
}
