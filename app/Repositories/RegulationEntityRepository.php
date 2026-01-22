<?php

namespace App\Repositories;

use App\Models\RegulationEntity;
use App\Repositories\Interfaces\RegulationEntityRepositoryInterface;
use App\Traits\Repositories\CacheableRepository;
use Illuminate\Support\Collection;

class RegulationEntityRepository extends BaseRepository implements RegulationEntityRepositoryInterface
{
    use CacheableRepository;

    public $modelClass = RegulationEntity::class;

    public function getAllActivePluckNameAndId(): array
    {
        return $this->putToCache(
            key: 'all-active-pluck-name-id',
            callback: fn () => $this->query()
                ->whereHas('affiliateWebsite')
                ->pluck('name', 'id')
                ->toArray()
        );
    }

    public function getAllActive(): Collection
    {
        return $this->putToCache(
            key: 'all-active',
            callback: fn () => $this->query()
                ->whereHas('affiliateWebsite')
                ->get()
        );
    }
}
