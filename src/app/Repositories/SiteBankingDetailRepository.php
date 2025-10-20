<?php

namespace App\Repositories;

use App\Models\SiteBankingDetail;
use App\Repositories\Interfaces\SiteBankingDetailRepositoryInterface;
use App\Traits\Repositories\CacheableRepository;

class SiteBankingDetailRepository extends BaseRepository implements SiteBankingDetailRepositoryInterface
{
    use CacheableRepository;

    public $modelClass = SiteBankingDetail::class;

    public function getAllWithCurrencyCode()
    {
        return $this->putToCache(
            key: 'all_with_currency_name',
            callback: fn () => $this->query()
                ->withAggregate('currency', 'code')
                ->get()
        );
    }
}
