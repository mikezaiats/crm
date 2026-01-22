<?php

namespace App\Repositories\Interfaces;

/**
 * @mixin BaseRepositoryInterface
 */
interface SiteBankingDetailRepositoryInterface
{
    public function getAllWithCurrencyCode();
}
