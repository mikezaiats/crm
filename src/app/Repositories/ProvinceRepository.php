<?php

namespace App\Repositories;

use App\Models\Province;
use App\Repositories\Interfaces\ProvinceRepositoryInterface;
use Illuminate\Support\Collection;

class ProvinceRepository implements ProvinceRepositoryInterface
{
    /**
     * @return Collection
     */
    public function pluckNamesAndIds(): Collection
    {
        return Province::query()->pluck('name', 'id');
    }
}
