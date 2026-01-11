<?php

namespace App\Repositories;

use App\Models\AffiliateWebsite;
use App\Models\AffiliateWebsiteConfig;
use App\Repositories\Interfaces\AffiliateWebsiteConfigRepositoryInterface;
use App\Traits\Repositories\CacheableRepository;

class AffiliateWebsiteConfigRepository extends BaseRepository implements AffiliateWebsiteConfigRepositoryInterface
{
    use CacheableRepository;

    public $modelClass = AffiliateWebsiteConfig::class;

    public function getConfigForWebsite(AffiliateWebsite|string $affiliateWebsite): array
    {
        if (is_string($affiliateWebsite)) {
            $affiliateWebsite = str_ireplace(['http://', 'https://'], '', $affiliateWebsite);
            $key = $affiliateWebsite;
        } else {
            $key = $affiliateWebsite->id;
            if (!$affiliateWebsite->relationLoaded('affiliateWebsiteConfig')) {
                $affiliateWebsite->load('affiliateWebsiteConfig');
            }
        }

        return $this->putToCache(
            key: ['configs', $key],
            callback: function () use ($affiliateWebsite) {
                if (is_string($affiliateWebsite)) {
                    $affiliateWebsite = AffiliateWebsite::query()
                        ->where('name', $affiliateWebsite)
                        ->orWhereJsonContains('aliases', $affiliateWebsite)
                        ->first();
                }

                return $affiliateWebsite?->affiliateWebsiteConfig?->pluck('value', 'key')->toArray() ?? [];
            }
        );
    }
}
