<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Marketplace API Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration settings for omnichannel synchronization with external
    | marketplaces (Shopee, TikTok Shop, Tokopedia).
    |
    */

    /*
    | Master switch for every marketplace integration. While false no stock
    | sync is queued or sent, the webhooks respond 404 and marketplace:*
    | commands exit without work. Read it via MarketplaceFeature::enabled().
    */

    'enabled' => (bool) env('MARKETPLACE_ENABLED', false),

    'shopee' => [
        'partner_id' => env('SHOPEE_PARTNER_ID'),
        'partner_key' => env('SHOPEE_PARTNER_KEY'),
        'shop_id' => env('SHOPEE_SHOP_ID'),
        'access_token' => env('SHOPEE_ACCESS_TOKEN'),
        'base_url' => env('SHOPEE_BASE_URL', 'https://partner.shopeemobile.com'),
        'webhook_secret' => env('SHOPEE_WEBHOOK_SECRET'),
    ],

    'tiktok' => [
        'app_key' => env('TIKTOK_APP_KEY'),
        'app_secret' => env('TIKTOK_APP_SECRET'),
        'shop_cipher' => env('TIKTOK_SHOP_CIPHER'),
        'access_token' => env('TIKTOK_ACCESS_TOKEN'),
        'base_url' => env('TIKTOK_BASE_URL', 'https://open-api.tiktokglobalshop.com'),
        'webhook_secret' => env('TIKTOK_WEBHOOK_SECRET'),
    ],

    'tokopedia' => [
        'client_id' => env('TOKOPEDIA_CLIENT_ID'),
        'client_secret' => env('TOKOPEDIA_CLIENT_SECRET'),
        'fs_id' => env('TOKOPEDIA_FS_ID'),
        'shop_id' => env('TOKOPEDIA_SHOP_ID'),
        'base_url' => env('TOKOPEDIA_BASE_URL', 'https://fs.tokopedia.net'),
        'webhook_secret' => env('TOKOPEDIA_WEBHOOK_SECRET'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Stock Sync Ordering
    |--------------------------------------------------------------------------
    |
    | Syncs of the same variant hold a cache lock so the last request a
    | marketplace receives carries the latest stock. lock_seconds is the
    | maximum time a lock is held before it expires (keep it at or above the
    | job timeout); lock_wait_seconds bounds how long a sync (and a request on
    | the sync queue) waits for it; a queued job that cannot get the lock is
    | released for lock_retry_delay_seconds.
    |
    */

    'stock_sync' => [
        'lock_seconds' => (int) env('MARKETPLACE_STOCK_SYNC_LOCK_SECONDS', 60),
        'lock_wait_seconds' => (int) env('MARKETPLACE_STOCK_SYNC_LOCK_WAIT_SECONDS', 5),
        'lock_retry_delay_seconds' => (int) env('MARKETPLACE_STOCK_SYNC_LOCK_RETRY_DELAY_SECONDS', 10),
    ],

];
