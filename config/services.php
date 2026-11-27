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

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'resend' => [
        'key' => env('RESEND_KEY'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'midtrans' => [
        'server_key' => env('MIDTRANS_SERVER_KEY'),
        'client_key' => env('MIDTRANS_CLIENT_KEY'),
        'is_production' => env('MIDTRANS_IS_PRODUCTION', false),
    ],

    'bank_transfer' => [
        'bank' => env('BANK_TRANSFER_BANK'),
        'account_name' => env('BANK_TRANSFER_ACCOUNT_NAME'),
        'account_number' => env('BANK_TRANSFER_ACCOUNT_NUMBER'),
    ],

    'biteship' => [
        'api_key' => env('BITESHIP_API_KEY'),
        'base_url' => env('BITESHIP_BASE_URL', 'https://api.biteship.com'),
        'enabled' => env('BITESHIP_ENABLED', false),
        'couriers' => env('BITESHIP_COURIERS', 'jne,sicepat,jnt'),
        'fallback_shipping_cost' => (int) env('FLAT_SHIPPING_COST', 0),
        'origin_postal_code' => env('BITESHIP_ORIGIN_POSTAL_CODE'),
        'origin_contact_name' => env('BITESHIP_ORIGIN_CONTACT_NAME', env('APP_NAME', 'Lette Little')),
        'origin_contact_phone' => env('BITESHIP_ORIGIN_CONTACT_PHONE'),
        'origin_address' => env('BITESHIP_ORIGIN_ADDRESS'),
        'item_weight_grams' => (int) env('BITESHIP_ITEM_WEIGHT_GRAMS', 250),
        'webhook_secret' => env('BITESHIP_WEBHOOK_SECRET'),
        'webhook_header' => env('BITESHIP_WEBHOOK_HEADER', 'X-Biteship-Token'),
    ],

    'gemini' => [
        'key' => env('GEMINI_API_KEY'),
        'model' => env('GEMINI_MODEL', 'gemini-2.5-flash'),
    ],

    'whatsapp' => [
        'number' => env('WHATSAPP_NUMBER', '6283822458988'),
    ],

];
