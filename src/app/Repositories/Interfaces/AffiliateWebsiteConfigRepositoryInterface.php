<?php

namespace App\Repositories\Interfaces;

use App\Models\AffiliateWebsite;

/**
 * @mixin BaseRepositoryInterface
 */
interface AffiliateWebsiteConfigRepositoryInterface
{
    /**
     * @param AffiliateWebsite|string $affiliateWebsite
     * @return array
     */
    public function getConfigForWebsite(AffiliateWebsite|string $affiliateWebsite): array;
}
