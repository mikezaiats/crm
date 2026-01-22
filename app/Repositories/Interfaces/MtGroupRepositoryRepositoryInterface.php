<?php

namespace App\Repositories\Interfaces;

interface MtGroupRepositoryRepositoryInterface
{
    public function getAllActiveByUserPluckNameAndId($accountType, $platformId): array;
}
