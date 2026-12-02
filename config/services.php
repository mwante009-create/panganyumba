<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Resend, Postmark, AWS, and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'sms' => [
        'provider'   => env('SMS_PROVIDER', 'generic'), // generic | beem | africastalking
        'endpoint'   => env('SMS_ENDPOINT'),             // generic: full POST URL
        'token'      => env('SMS_TOKEN'),                // generic: Bearer token
        'api_key'    => env('SMS_API_KEY'),              // beem / africastalking
        'secret_key' => env('SMS_SECRET_KEY'),           // beem only
        'username'   => env('SMS_USERNAME', 'sandbox'),  // africastalking only
        'from'       => env('SMS_FROM', 'PangaNyumba'),  // sender ID
    ],

    'selcom' => [
        'base_url' => env('SELCOM_BASE_URL'),
        'api_key' => env('SELCOM_API_KEY'),
        'api_secret' => env('SELCOM_API_SECRET'),
        'vendor' => env('SELCOM_VENDOR'),
        'pin' => env('SELCOM_PIN'),
        'callback_token' => env('SELCOM_CALLBACK_TOKEN'),
    ],

];
