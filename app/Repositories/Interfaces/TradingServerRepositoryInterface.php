<?php

namespace App\Repositories\Interfaces;

/**
 * @mixin BaseRepositoryInterface
 */
interface TradingServerRepositoryInterface
{
    /**
     * @return array
     */
    public function getAllPluckNameAndId(): array;
}
