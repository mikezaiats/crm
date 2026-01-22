<?php

namespace App\Repositories\Interfaces;

use App\Models\User;

/**
 * @mixin BaseRepositoryInterface
 */
interface TradingPlatformRepositoryInterface
{
    /**
     * @return array
     */
    public function getAllPluckNameAndId(): array;

    public function getTradingPlatformByUserPluckNameAndId(User $user): array;
}
