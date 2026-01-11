<?php

namespace App\Repositories\Interfaces;

/**
 * @mixin BaseRepositoryInterface
 */
interface OrderTypeRepositoryInterface
{
    /**
     * @return array
     */
    public function getAllPluckNameAndId(): array;
}
