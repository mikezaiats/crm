<?php

namespace App\Repositories;

use App\Models\AffiliateWebsite;
use App\Repositories\Interfaces\AffiliateWebsiteRepositoryInterface;
use App\Traits\Repositories\CacheableRepository;

class AffiliateWebsiteRepository extends BaseRepository implements AffiliateWebsiteRepositoryInterface
{
    use CacheableRepository;

    public $modelClass = AffiliateWebsite::class;

    public function findByName(string $name): ?AffiliateWebsite
    {
        return $this->putToCache(
            key: 'affiliate_website_name_' . $name,
            callback: function () use ($name) {
                return $this->query()
                    ->where('name', $name)
                    ->orWhereJsonContains('aliases', $name)
                    ->first();
            }
        );
    }
}
