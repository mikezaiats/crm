<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class YouTubeUrl implements ValidationRule
{
    /**
     * YouTube URL regex pattern.
     * Matches: youtube.com/watch?v=VIDEO_ID, youtube.com/v/VIDEO_ID, youtu.be/VIDEO_ID
     */
    private const YOUTUBE_REGEX = '/^(https?:\/\/)?(www\.)?(youtube\.com\/(watch\?v=|v\/)|youtu\.be\/)([\w-]{11})/';

    /**
     * @param string $attribute
     * @param mixed $value
     * @param Closure $fail
     *
     * @return void
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (!preg_match(self::YOUTUBE_REGEX, $value)) {
            $fail(__('content.add_valid_embed_url'));
        }
    }
}
