<?php

namespace App\Repositories;

use App\Models\TransactionType;
use App\Repositories\Interfaces\TransactionTypeRepositoryInterface;
use App\Traits\Repositories\CacheableRepository;
use Illuminate\Support\Collection;

class TransactionTypeRepository extends BaseRepository implements TransactionTypeRepositoryInterface
{
    use CacheableRepository;

    public $modelClass = TransactionType::class;

    public function getAllPluckNameAndId(): array
    {
        return $this->putToCache(
            key: 'transaction_types_pluck_name_and_id',
            callback: function () {
                return $this->query()
                    ->pluck('name', 'id')
                    ->toArray();
            }
        );
    }

    public function getByKeys(array $keys): Collection
    {
        return $this->putToCache(
            key: 'transaction_types_by_keys',
            callback: function () use ($keys) {
                return $this->query()
                    ->whereIn('name', $keys)
                    ->get();
            }
        );
    }
}
