<?php

namespace App\Services;

use App\Models\EventPromo;
use Closure;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

/**
 * Caches the catalog data behind the public storefront pages.
 *
 * Entries are stored as plain JSON-shaped arrays: the cache store does not
 * unserialize objects, so a collection left inside would come back broken.
 * Each entry remembers the variant it was built for, such as the active
 * promotion, so a different variant rebuilds it instead of serving stale
 * prices. Catalog models flush every entry when they change.
 *
 * Entry keys include a generation token. A flush starts a new generation, so
 * a slow read that began before the flush stores its result under the old
 * generation, where no later read looks; the stale result simply expires.
 */
class PublicPageCache
{
    public const HOME = 'home';

    public const SHOP_PRODUCTS = 'shop-products';

    public const CATALOG_FACETS = 'catalog-facets';

    private const PREFIX = 'public-pages.';

    private const GENERATION_KEY = self::PREFIX.'generation';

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
        $entryKey = self::PREFIX.$this->generation().'.'.$key;
        $cached = Cache::get($entryKey);

        if (is_array($cached) && ($cached['variant'] ?? null) === $variant) {
            return $cached['data'];
        }

        $data = $this->toPlainArray($callback());
        Cache::put($entryKey, ['variant' => $variant, 'data' => $data], (int) config('cache.public_pages_ttl'));

        return $data;
    }

    /**
     * Retire every public page entry by starting a new generation.
     */
    public function flush(): void
    {
        Cache::forever(self::GENERATION_KEY, $this->newGeneration());
    }

    /**
     * Turn collections and other serializable objects into plain arrays, the
     * same shape Inertia sends to the browser.
     *
     * @param  array<array-key, mixed>  $data
     * @return array<array-key, mixed>
     */
    private function toPlainArray(array $data): array
    {
        return json_decode(json_encode($data, JSON_THROW_ON_ERROR), true, flags: JSON_THROW_ON_ERROR);
    }

    private function generation(): string
    {
        $generation = Cache::get(self::GENERATION_KEY);

        if (is_string($generation)) {
            return $generation;
        }

        Cache::add(self::GENERATION_KEY, $this->newGeneration());

        return (string) Cache::get(self::GENERATION_KEY);
    }

    private function newGeneration(): string
    {
        return Str::random(16);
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
