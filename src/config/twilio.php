<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Third Party Service
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party twilio service
    |
    */

    'account_sid' => env('TWILIO_ACCOUNT_SID'),
    'service_sid' => env('TWILIO_SERVICE_SID'),
    'auth_token' => env('TWILIO_AUTH_TOKEN'),
    'sender_name' => env('TWILIO_SENDER_NAME'),
    'sender_number' => env('TWILIO_SENDER_NUMBER'),
    'available_channels' => ['sms'],
];
