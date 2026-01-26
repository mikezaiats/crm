<?php

namespace App\Helpers;

use App\Models\AffiliateWebsite;
use Illuminate\Routing\UrlGenerator;
use Illuminate\Support\Str;

class CustomUrlGenerator extends UrlGenerator
{
    public const PRIVATE_PATHS = [
        'user-documents',
        'tickets',
        'complaints',
        'ib-offers',
        'comments',
        'users',
        'attachments',
        'receipts'
    ];

    public const PUBLIC_PATHS = [
        'uploads',
        'webinars',
        'seos',
        'seminars',
        'account-forms',
        'payments',
        'newsroom',
        'educational',
        'blogs',
        'media',
        'sliders',
        'temp-user-documents'
    ];

    public function asset($path, $secure = null)
    {
        if (Str::contains($path, 'vendor')) {
            return parent::asset($path, $secure);
        }

        $asset_url = $this->forcedRoot ?? AffiliateWebsite::FALLBACK_SITE_NAME;
        if (!app()->runningInConsole() && !$this->forcedRoot) {
            $asset_url = request()->getHost();
        }

        $asset_url = source_host($asset_url);

        $baseUrl = $this->formatRoot($this->formatScheme($secure), $asset_url);

        $pattern = '/^\/?storage\/(' . implode('|', self::PUBLIC_PATHS) . ')(\/.*)?$/i';

        $isPublic = preg_match($pattern, $path);

        $query = http_build_query([
            'f' => $path,
        ]);

        if ($isPublic) {
            return urldecode("{$baseUrl}/media-assets?{$query}");
        }

        return urldecode("{$baseUrl}/media-resources?{$query}");
    }
}
