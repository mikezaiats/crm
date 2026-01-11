<?php

namespace App\Repositories\Interfaces;

use App\Models\AffiliateWebsite;

interface AffiliateWebsiteRepositoryInterface
{
    public function getAll();

    public function findByName(string $name): ?AffiliateWebsite;
}
