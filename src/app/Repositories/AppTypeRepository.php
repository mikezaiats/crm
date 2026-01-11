<?php

namespace App\Repositories;

use App\Models\AppType;
use App\Repositories\Interfaces\AppTypeRepositoryInterface;
use App\Traits\Repositories\CacheableRepository;

class AppTypeRepository extends BaseRepository implements AppTypeRepositoryInterface
{
    use CacheableRepository;

    public $modelClass = AppType::class;

    public function getAllRegistrableTypes(): array
    {
        return $this->putToCache(
            key: 'all-registrable-types',
            callback: function () {
                return $this->query()
                    ->whereIn('name', AppType::$registrable)
                    ->pluck('display_name', 'id')
                    ->toArray();
            }
        );
    }
}
