<?php

namespace App\Repositories;

use App\Models\TradingServer;
use App\Repositories\Interfaces\TradingServerRepositoryInterface;
use App\Traits\Repositories\CacheableRepository;

class TradingServerRepository extends BaseRepository implements TradingServerRepositoryInterface
{
    use CacheableRepository;

    public $modelClass = TradingServer::class;

    public function getAllPluckNameAndId(): array
    {
        return $this->putToCache(
            key: 'all_pluck_name_and_id',
            callback: function () {
                return $this->query()
                    ->pluck('display_name', 'id')
                    ->toArray();
            }
        );
    }

    public function getAllPluckNameAndIdAndDisplayName(): array
    {
        return $this->putToCache(
            key: 'order-types:pluck-name-id-display_name',
            callback: fn () => $this->query()
                ->get(['id', 'name', 'display_name'])
                ->mapWithKeys(fn ($item) => [$item->id => ['name' => $item->name, 'display_name' => $item->display_name]])
                ->toArray()
        );
    }
}
