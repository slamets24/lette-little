<?php

namespace App\Services;

use App\Models\EventPromo;
use Closure;
use Illuminate\Support\Facades\Cache;

/**
 * Caches the catalog data behind the public storefront pages.
 *
 * Entries are plain arrays (the cache store does not unserialize objects).
 * Each entry remembers the variant it was built for, such as the active
 * promotion, so a different variant rebuilds it instead of serving stale
 * prices. Catalog models flush every entry when they change.
 */
class PublicPageCache
{
    public const HOME = 'home';

    public const SHOP_PRODUCTS = 'shop-products';

    public const CATALOG_FACETS = 'catalog-facets';

    private const KEYS = [self::HOME, self::SHOP_PRODUCTS, self::CATALOG_FACETS];

    private const PREFIX = 'public-pages.';

    public const NO_VARIANT = 'all';

    private const NO_EVENT = 'none';

    /**
     * Return the cached entry for this variant, or build and store it.
     *
     * @template TValue of array
     *
     * @param  Closure(): TValue  $callback
     * @return TValue
     */
    public function remember(string $key, string $variant, Closure $callback): array
    {
        $cached = Cache::get(self::PREFIX.$key);

        if (is_array($cached) && ($cached['variant'] ?? null) === $variant) {
            return $cached['data'];
        }

        $data = $callback();
        Cache::put(self::PREFIX.$key, ['variant' => $variant, 'data' => $data], (int) config('cache.public_pages_ttl'));

        return $data;
    }

    /**
     * Drop every public page entry.
     */
    public function flush(): void
    {
        foreach (self::KEYS as $key) {
            Cache::forget(self::PREFIX.$key);
        }
    }

    /**
     * Identify the promotion that prices on a page depend on.
     */
    public static function eventVariant(?EventPromo $event): string
    {
        if (! $event) {
            return self::NO_EVENT;
        }

        return implode(':', [
            $event->id ?? 'weekly',
            $event->updated_at?->getTimestamp() ?? '',
            $event->discount_enabled ? $event->discount_percent : 0,
        ]);
    }
}
