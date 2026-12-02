<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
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

    'duitku' => [
        'merchant_code' => env('DUITKU_MERCHANT_CODE'),
        'api_key' => env('DUITKU_API_KEY'),
        'is_production' => env('DUITKU_IS_PRODUCTION', false),
        'callback_url' => env('DUITKU_CALLBACK_URL'),
    ],

    'rajaongkir' => [
        'api_key' => env('RAJAONGKIR_API_KEY', 'iPZByBqe215b40d47369e8e3kFYL2eaG'),
        'origin_id' => env('RAJAONGKIR_ORIGIN_ID', 26022),
        'origin_name' => env('RAJAONGKIR_ORIGIN_NAME', 'Jl. Lawu No. 284, Mega Metropolitan Cinere, Kota Depok 16514'),
    ],

];
