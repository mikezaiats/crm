<?php

namespace App\Repositories\Interfaces;

use Illuminate\Support\Collection;

/**
 * @mixin BaseRepositoryInterface
 */
interface TransactionTypeRepositoryInterface
{
    /**
     * @return array
     */
    public function getAllPluckNameAndId(): array;

    public function getByKeys(array $keys): Collection;
}
