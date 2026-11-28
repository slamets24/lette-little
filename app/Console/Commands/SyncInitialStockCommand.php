<?php

namespace App\Console\Commands;

use App\Jobs\SyncStockAcrossChannelsJob;
use App\Models\MarketplaceMapping;
use App\Services\Marketplace\MarketplaceFeature;
use App\Services\Marketplace\StockSyncResult;
use App\Services\Marketplace\VariantStockSynchronizer;
use Illuminate\Console\Command;
use Illuminate\Contracts\Cache\LockTimeoutException;

class SyncInitialStockCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'marketplace:sync-initial-stock
                            {--marketplace= : Specific marketplace to sync (shopee|tiktok)}
                            {--queue : Queue the sync jobs instead of running synchronously}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Synchronize initial warehouse stock from website database to connected marketplaces';

    /**
     * Execute the console command.
     */
    public function handle(VariantStockSynchronizer $synchronizer): int
    {
        if (! MarketplaceFeature::enabled()) {
            $this->info(MarketplaceFeature::DISABLED_MESSAGE);

            return self::SUCCESS;
        }

        $marketplace = $this->option('marketplace');
        $asQueue = (bool) $this->option('queue');

        $query = MarketplaceMapping::query()->with('variant');

        if ($marketplace) {
            $query->where('marketplace', strtolower($marketplace));
        }

        $mappings = $query->get();

        if ($mappings->isEmpty()) {
            $this->info('No marketplace mappings found to sync.');

            return self::SUCCESS;
        }

        $this->info(sprintf('Found %d mapping(s) to synchronize.', $mappings->count()));

        $bar = $this->output->createProgressBar($mappings->count());
        $bar->start();

        $successCount = 0;
        $failCount = 0;

        foreach ($mappings->groupBy('product_variant_id') as $variantMappings) {
            $variant = $variantMappings->first()->variant;

            if (! $variant || ! $variant->is_active) {
                $this->newLine();
                $this->warn(sprintf('Skipping mapping ID(s) %s: Variant is missing or inactive.', $variantMappings->pluck('id')->implode(', ')));
                $bar->advance($variantMappings->count());

                continue;
            }

            if ($asQueue) {
                SyncStockAcrossChannelsJob::dispatch($variant->id);
                $successCount += $variantMappings->count();
            } else {
                $result = $this->syncVariant($synchronizer, $variant->id, $variantMappings->pluck('id')->all(), $marketplace);
                $successCount += count($result->syncedMappingIds);
                $failCount += count($result->failedMappingIds);
            }

            $bar->advance($variantMappings->count());
        }

        $bar->finish();
        $this->newLine(2);

        $this->table(
            ['Metric', 'Count'],
            [
                ['Total Processed', $mappings->count()],
                ['Succeeded / Queued', $successCount],
                ['Failed', $failCount],
            ]
        );

        return $failCount > 0 ? self::FAILURE : self::SUCCESS;
    }

    /**
     * @param  list<int>  $mappingIds
     */
    private function syncVariant(VariantStockSynchronizer $synchronizer, int $variantId, array $mappingIds, ?string $marketplace): StockSyncResult
    {
        try {
            $result = $synchronizer->sync($variantId, onlyMarketplace: $marketplace);
        } catch (LockTimeoutException) {
            $this->newLine();
            $this->error(sprintf('Variant ID %d is being synced by another process; try again later.', $variantId));

            return new StockSyncResult(failedMappingIds: $mappingIds);
        }

        if ($result->hasFailures()) {
            $this->newLine();
            $this->error(sprintf('Failed syncing mapping ID(s) %s.', implode(', ', $result->failedMappingIds)));
        }

        return $result;
    }
}
