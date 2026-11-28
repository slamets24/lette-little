<?php

namespace App\Services\Marketplace;

class MarketplaceFeature
{
    private const ENABLED_CONFIG_KEY = 'marketplace.enabled';

    public const DISABLED_MESSAGE = 'marketplace disabled';

    /**
     * Whether the Shopee/TikTok integration (stock sync, webhooks and
     * marketplace:* commands) is switched on.
     */
    public static function enabled(): bool
    {
        return (bool) config(self::ENABLED_CONFIG_KEY);
    }
}
