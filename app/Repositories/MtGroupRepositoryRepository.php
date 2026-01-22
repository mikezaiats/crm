<?php

namespace App\Repositories;

use App\Models\MtGroup;
use App\Repositories\Interfaces\MtGroupRepositoryRepositoryInterface;

class MtGroupRepositoryRepository extends BaseRepository implements MtGroupRepositoryRepositoryInterface
{
    public function getAllActiveByUserPluckNameAndId($accountType, $platformId): array
    {
        return MtGroup::getAvailableTradingGroups([
            'account_type' => $accountType,
            'trading_platform' => $platformId,
        ]);
    }
}
