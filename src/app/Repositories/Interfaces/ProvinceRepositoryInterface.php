<?php

namespace App\Repositories\Interfaces;

use Illuminate\Support\Collection;

interface ProvinceRepositoryInterface
{
    /**
     * get the provinces as array of id => name
     *
     * @return mixed
     */
    public function pluckNamesAndIds(): Collection;
}
