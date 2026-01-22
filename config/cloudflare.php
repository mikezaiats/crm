<?php

return [
    'challenges_url' => env('CLOUDFLARE_CHALLENGES_URL', 'https://challenges.cloudflare.com/turnstile/v0/siteverify'),
    'site_key' => env('CLOUDFLARE_SITE_KEY'),
    'secret_key' => env('CLOUDFLARE_SECRET_KEY'),
];
