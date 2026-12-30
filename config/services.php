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
    // OpenRouter: pengganti n8n + Ollama
    'openrouter' => [
        'key' => env('OPENROUTER_API_KEY'),
        'url' => 'https://openrouter.ai/api/v1/chat/completions',
        'model' => env('OPENROUTER_MODEL', 'openrouter/free'),                          // ringkasan laporan
        'chat_model' => env('OPENROUTER_CHAT_MODEL', env('OPENROUTER_MODEL', 'openrouter/free')), // chatbot Sobat
        'timeout' => env('OPENROUTER_TIMEOUT', 40),
    ],

    // (Lama) n8n. Tidak dipakai lagi, dibiarkan agar AiCallbackController tidak error.
        'n8n' => [
            'webhook_url' => env('N8N_WEBHOOK_URL'),
            'chat_url' => env('N8N_CHAT_WEBHOOK_URL'),
            'secret' => env('N8N_WEBHOOK_SECRET'),
            'timeout' => env('N8N_TIMEOUT', 15),
            'callback_url' => env('N8N_CALLBACK_URL'),
    ],
];