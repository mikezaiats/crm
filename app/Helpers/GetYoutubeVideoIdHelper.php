<?php

declare(strict_types=1);

namespace App\Helpers;

use Illuminate\Support\Str;

class GetYoutubeVideoIdHelper
{
    /**
     * @param string $url
     *
     * @return string|null
     */
    public static function getYoutubeVideoId(string $url): ?string
    {
        $query = parse_url($url, PHP_URL_QUERY);
        parse_str($query, $params);

        $video_id = $params['v'] ?? null;

        if (!$video_id) {
            return null;
        }

        $headers = get_headers("https://www.youtube.com/oembed?url=http://www.youtube.com/watch?v=$video_id");

        return match (!empty($headers) && Str::contains($headers[0], '200')) {
            true => $video_id,
            false => null
        };
    }
}
