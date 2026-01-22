<?php

namespace App\Repositories;

use App\Models\Currency;
use App\Repositories\Interfaces\CurrencyRepositoryInterface;
use App\Traits\Repositories\CacheableRepository;

class CurrencyRepository extends BaseRepository implements CurrencyRepositoryInterface
{
    use CacheableRepository;

    public $modelClass = Currency::class;

    public function getAllTranslatedWalletable(): array
    {
        return $this->putToCache(
            key: 'all-translated-registrable',
            callback: function () {
                return $this->query()
                    ->where('is_walletable', '1')
                    ->translated()
                    ->get()
                    ->pluck('code', 'id')
                    ->toArray();
            }
        );
    }
}
