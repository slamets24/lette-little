<?php

namespace App\Services\Marketplace;

use App\Models\MarketplaceMapping;
use App\Models\ProductVariant;
use Illuminate\Contracts\Cache\LockTimeoutException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Throwable;

class VariantStockSynchronizer
{
    private const LOCK_KEY_PREFIX = 'marketplace-stock-sync:variant:';

    public function __construct(private readonly MarketplaceManager $manager) {}

    /**
     * Push the variant's available stock to its marketplace mappings. Syncs of
     * the same variant are serialized by a cache lock and the stock is read
     * inside it, so the last request a marketplace receives carries the latest
     * stock.
     *
     * @throws LockTimeoutException when another sync of the variant holds the lock past the configured wait
     */
    public function sync(int $variantId, ?string $excludedMarketplace = null, ?string $onlyMarketplace = null): StockSyncResult
    {
        return Cache::lock(self::lockKey($variantId), (int) config('marketplace.stock_sync.lock_seconds'))
            ->block(
                (int) config('marketplace.stock_sync.lock_wait_seconds'),
                fn (): StockSyncResult => $this->pushCurrentStock($variantId, $excludedMarketplace, $onlyMarketplace),
            );
    }

    public static function lockKey(int $variantId): string
    {
        return self::LOCK_KEY_PREFIX.$variantId;
    }

    private function pushCurrentStock(int $variantId, ?string $excludedMarketplace, ?string $onlyMarketplace): StockSyncResult
    {
        $variant = ProductVariant::query()->with('marketplaceMappings')->find($variantId);

        if (! $variant) {
            Log::warning('Stock sync skipped: variant not found', ['variant_id' => $variantId]);

            return new StockSyncResult;
        }

        $stock = $variant->available_stock;
        $syncedMappingIds = [];
        $failedMappingIds = [];

        foreach ($variant->marketplaceMappings as $mapping) {
            if (! $this->isTargeted($mapping, $excludedMarketplace, $onlyMarketplace)) {
                continue;
            }

            if ($this->pushToMapping($mapping, $stock)) {
                $syncedMappingIds[] = $mapping->id;

                continue;
            }

            $failedMappingIds[] = $mapping->id;
        }

        return new StockSyncResult($syncedMappingIds, $failedMappingIds);
    }

    private function isTargeted(MarketplaceMapping $mapping, ?string $excludedMarketplace, ?string $onlyMarketplace): bool
    {
        $marketplace = strtolower($mapping->marketplace);

        if ($excludedMarketplace !== null && $marketplace === strtolower($excludedMarketplace)) {
            return false;
        }

        return $onlyMarketplace === null || $marketplace === strtolower($onlyMarketplace);
    }

    private function pushToMapping(MarketplaceMapping $mapping, int $stock): bool
    {
        try {
            $success = $this->manager->driver($mapping->marketplace)->updateStock($mapping, $stock);
        } catch (Throwable $exception) {
            Log::error('Exception while syncing stock to marketplace', [
                'mapping_id' => $mapping->id,
                'marketplace' => $mapping->marketplace,
                'error' => $exception->getMessage(),
            ]);

            $success = false;
        }

        $mapping->update($success ? ['is_synced' => true, 'last_synced_at' => now()] : ['is_synced' => false]);

        return $success;
    }
}
