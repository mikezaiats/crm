<?php

namespace App\Repositories;

use App\Models\OrderType;
use App\Repositories\Interfaces\OrderTypeRepositoryInterface;
use App\Traits\Repositories\CacheableRepository;

class OrderTypeRepository extends BaseRepository implements OrderTypeRepositoryInterface
{
    use CacheableRepository;

    public $modelClass = OrderType::class;

    public function getAllPluckNameAndId(): array
    {
        return $this->putToCache(
            key: 'order-types:pluck-name-id',
            callback: fn () => $this->query()
                ->pluck('name', 'id')
                ->toArray()
        );
    }
}
