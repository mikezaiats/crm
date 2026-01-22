<?php

$host_name = '';
if (!app()->runningInConsole()) {
    $host_name = request()->getSchemeAndHttpHost();
}

return [
    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as  AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
     */

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION'),
    ],

    'facebook' => [
        'client_id' => env('SM_FACEBOOK_CLIENT_ID'),
        'client_secret' => env('SM_FACEBOOK_CLIENT_SECRET'),
        'redirect' => $host_name . env('SM_FACEBOOK_REDIRECT'),
    ],

    'google' => [
        'client_id' => env('SM_GOOGLE_CLIENT_ID'),
        'client_secret' => env('SM_GOOGLE_CLIENT_SECRET'),
        'redirect' => $host_name . env('SM_GOOGLE_REDIRECT'),
    ],

    'linkedin' => [
        'client_id' => env('SM_LINKEDIN_CLIENT_ID'),
        'client_secret' => env('SM_LINKEDIN_CLIENT_SECRET'),
        'redirect' => $host_name . env('SM_LINKEDIN_REDIRECT'),
    ],

    'microsoft' => [
        'client_id' => env('SM_MICROSOFT_CLIENT_ID'),
        'client_secret' => env('SM_MICROSOFT_CLIENT_SECRET'),
        'redirect' => $host_name . env('SM_MICROSOFT_REDIRECT'),
    ],

    'google_developer' => [
        'api_key' => env('GOOGLE_API'),
    ],

    'swift' => [
        'api_key' => env('SWIFT_API_KEY')
    ],

    'chainalysis' => [
        'api_key' => env('CHAINALYSIS_API_KEY'),
        'base_url' => env('CHAINALYSIS_BASE_URL')
    ],

    'jormall_sms' => [
        'url' => env('JOR_MALL_URL'),
        'name' => env('JOR_MALL_ACC_NAME'),
        'password' => env('JOR_MALL_ACC_PASS'),
    ],

    'cellxpert' => [
        'api_username' => env('CELLXPERT_API_USERNAME'),
        'api_password' => env('CELLXPERT_API_PASSWORD')
    ],

    'getresponse' => [
        'api_key' => env('GETRESPONSE_API_KEY'),
        'enabled' => env('GETRESPONSE_ENABLED'),
    ],

    'smtp2go' => [
        'base_url' => env('SMTP2GO_BASE_URL'),
        'api_key' => env('SMTP2GO_API_KEY'),
    ],

    'sumsub' => [
        'uri_service' => env('SUMSUB_URI_SERVICE'),
        'app_token' => env('SUMSUB_APP_TOKEN'),
        'secret_key' => env('SUMSUB_SECRET_KEY'),
    ],

    'maqsam' => [
        'api_url' => env('MAQSAM_API_URL'),
        'access_key_id' => env('MAQSAM_ACCESS_KEY_ID'),
        'access_secret' => env('MAQSAM_ACCESS_SECRET'),
        'mime' => env('MAQSAM_MIME'),
    ],

    'manaf' => [
        'api_url' => env('MANAF_API_URL'),
        'soap_url' => env('MANAF_SOAP_URL'),
        'username' => env('MANAF_USERNAME'),
        'pKey' => env('MANAF_PRIVATE_KEY'),
        'pubKey' => env('MANAF_PUBLIC_KEY'),
        'ClientSecret' => env('MANAF_CLIENT_SECRET'),
        'enabled' => env('MANAF_ENABLED'),
    ],

    'taxation' => [
        'api_url' => env('TAXATION_API_URL'),
        'client_id' => env('TAXATION_CLIENT_ID'),
        'client_secret' => env('TAXATION_CLIENT_SECRET'),
        'seller_name' => env('TAXATION_SELLER_NAME'),
        'seller_tin' => env('TAXATION_SELLER_TIN'),
        'seller_source_income' => env('TAXATION_SELLER_SOURCE_INCOME'),
        'buyer_name' => env('TAXATION_BUYER_NAME'),
        'buyer_tin' => env('TAXATION_BUYER_TIN'),
    ],

    'adjust' => [
        'base_url' => env('ADJUST_BASE_URL'),
        'enabled' => env('ADJUST_ENABLED', false),
        'environment' => env('ADJUST_ENVIRONMENT', 'sandbox'),
        'api_token' => env('ADJUST_API_TOKEN'),
        'app_token' => env('ADJUST_APP_TOKEN'),
    ],

    'customer-io' => [
        'base_url' => env('CUSTOMER_IO_BASE_URL'),
        'enabled' => env('CUSTOMER_IO_ENABLED', false),
    ],

    'mobile_webhook' => [
        'base_url' => env('MOBILE_WEBHOOK_BASE_URL'),
        'api_key' => env('MOBILE_WEBHOOK_API_KEY'),
        'enabled' => env('MOBILE_WEBHOOK_ENABLED', false),
        'timeout' => env('MOBILE_WEBHOOK_TIMEOUT', 3),
    ],

    'trading_central' => [
        'api_key' => env('TRADING_CENTRAL_API_KEY'),
        'base_url' => env('TRADING_CENTRAL_BASE_URL'),
    ],

    'idwise_corporate' => [
        'enabled' => env('IDWISE_CORPORATE_ENABLED', false),
    ],

    'ip_geolocation' => [
        'api_key' => env('IP_GEOLOCATION_API_KEY'),
        'base_url' => env('IP_GEOLOCATION_BASE_URL')
    ],

    'scamalytics' => [
        'api_key' => env('SCAMALYTICS_API_KEY'),
        'base_url' => env('SCAMALYTICS_BASE_URL')
    ],
];
