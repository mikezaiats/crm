<?php

namespace App\Repositories\Interfaces;

use Illuminate\Support\Collection;

interface RegulationEntityRepositoryInterface
{
    /**
     * Get all active payment methods .
     *
     * @return array
     */
    public function getAllActivePluckNameAndId(): array;

    public function getAllActive(): Collection;
}
