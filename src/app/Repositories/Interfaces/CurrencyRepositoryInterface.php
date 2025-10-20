<?php

namespace App\Repositories\Interfaces;

/**
 * @mixin BaseRepositoryInterface
 */
interface CurrencyRepositoryInterface
{
    /**
     * @return array
     */
    public function getAllTranslatedWalletable(): array;
}
