<?php

// Copyright (c) Microsoft Corporation.
// Licensed under the MIT License.

// Access environment through the config helper
// This will avoid issues when using Laravel's config caching
// https://laravel.com/docs/8.x/configuration#configuration-caching
return [
    'appId' => env('AZURE_OAUTH_APP_ID'),
    'appSecret' => env('AZURE_OAUTH_APP_SECRET'),
    'redirectUri' => env('AZURE_OAUTH_REDIRECT_URI'),
    'scopes' => env('AZURE_OAUTH_SCOPES'),
    'authority' => env('AZURE_OAUTH_AUTHORITY'),
    'authorizeEndpoint' => env('AZURE_OAUTH_AUTHORIZE_ENDPOINT'),
    'tokenEndpoint' => env('AZURE_OAUTH_TOKEN_ENDPOINT'),
    'resource' => env('AZURE_OAUTH_RESOURCE'),
    'clientId' => env('AZURE_OAUTH_CLIENT_ID'),
    'tenantId' => env('AZURE_OAUTH_TENANT_ID'),
    'interval' => env('AZURE_MICROSOFT_GRAPH_INTERVAL'),
    'getTokenUrI' => env('AZURE_GET_TOKEN_URI'),
];
