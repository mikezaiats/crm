<?php

namespace App\Helpers;

class GetYoutubeVideoIdHelper
{
    public static function getYoutubeVideoId($video_id)
    {
        if (filter_var($video_id, FILTER_VALIDATE_URL) !== false) {
            // http://www.youtube.com/v/abcxyz123
            if (strpos($video_id, '/v/') !== false) {
                [, $video_id] = explode('/v/', $video_id);
            } elseif (strpos($video_id, '/watch?v=') !== false) {
                // http://www.youtube.com/watch?v=abcxyz123
                $video_query = parse_url($video_id, PHP_URL_QUERY);
                parse_str($video_query, $video_params);
                $video_id = $video_params['v'];
            }
        }

        $headers = get_headers("https://www.youtube.com/oembed?url=http://www.youtube.com/watch?v=$video_id");

        if (strpos($headers[0], '200')) {
            return $video_id;
        }
    }
}
