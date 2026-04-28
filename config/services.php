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

    'wazuh' => [
        'enabled' => env('WAZUH_ENABLED', false),
        'base_url' => env('WAZUH_BASE_URL'),
        'username' => env('WAZUH_USERNAME'),
        'password' => env('WAZUH_PASSWORD'),
        'verify_tls' => env('WAZUH_VERIFY_TLS', true),
        'token_cache_minutes' => env('WAZUH_TOKEN_CACHE_MINUTES', 50),
        'retry_attempts' => env('WAZUH_RETRY_ATTEMPTS', 3),
        'retry_delay_ms' => env('WAZUH_RETRY_DELAY_MS', 1000),
    ],

    'gemini' => [
        'api_key' => env('GEMINI_API_KEY'),
        'model' => env('GEMINI_MODEL', 'gemini-pro'),
    ],

];
