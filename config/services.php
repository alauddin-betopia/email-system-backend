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
        'token' => env('POSTMARK_TOKEN'),
    ],

    'resend' => [
        'key' => env('RESEND_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
        'transport' => 'ses',
        'configuration_set' => env('SES_CONFIGURATION_SET'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'voting_system_admin' => [
        'url' => env('VOTING_SYSTEM_ADMIN_URL'),
        'sso_secret' => env('JWT_SECRET'),
    ],

    'election_panel' => [
        'url' => env('ELECTION_URL'),
        'sso_secret' => env('JWT_SECRET'),
    ],

    'encryption' => [
        'secret_key' => env('ENCRYPTION_SECRET_KEY'),
    ],

    'llm' => [
        'api_url' => env('LLM_API_URL', 'http://localhost:11434/v1'),
        'model' => env('LLM_MODEL', 'llama3.2:3b'),
        'api_key' => env('LLM_API_KEY', ''),
        'request_timeout' => env('LLM_REQUEST_TIMEOUT', 120),
    ],

];
