<?php

namespace App\Repositories\Interfaces;

use Illuminate\Support\Collection;

interface RegulationEntityRepositoryInterface
{
    /**
     * Get all active payment gateways .
     *
     * @return array
     */
    public function getAllActivePluckNameAndId(): array;

    public function getAllActive(): Collection;
}
