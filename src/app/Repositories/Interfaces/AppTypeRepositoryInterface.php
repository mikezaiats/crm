<?php

namespace App\Repositories\Interfaces;

/**
 * @mixin BaseRepositoryInterface
 */
interface AppTypeRepositoryInterface
{
    /**
     * @return array
     */
    public function getAllRegistrableTypes(): array;
}
