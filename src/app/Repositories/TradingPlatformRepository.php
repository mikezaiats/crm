<?php

namespace App\Repositories;

use App\Models\TradingPlatform;
use App\Repositories\Interfaces\TradingPlatformRepositoryInterface;
use App\Traits\Repositories\CacheableRepository;

class TradingPlatformRepository extends BaseRepository implements TradingPlatformRepositoryInterface
{
    use CacheableRepository;

    public $modelClass = TradingPlatform::class;

    public function getAllPluckNameAndId(): array
    {
        return $this->putToCache(
            key: 'all_pluck_name_and_id',
            callback: function () {
                return $this->query()
                    ->pluck('name', 'id')
                    ->toArray();
            }
        );
    }

    public function getTradingPlatformByUserPluckNameAndId($user): array
    {
        return TradingPlatform::getUserAvailablePlatforms(user: $user);
    }
}
