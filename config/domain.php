<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Employee login to domain
    |--------------------------------------------------------------------------
    | to allow the employees to login and see all their clients from one domain
    | if this enabled, employees will be able to see all of their clients only from this domain
    | other domains will be restricted only to display clients based on entity
    |
    */

    'cross_domain' => [
        'status' => env('CROSS_DOMAIN_STATUS'),
        'url' => env('CROSS_DOMAIN_URL'),
    ],
];
