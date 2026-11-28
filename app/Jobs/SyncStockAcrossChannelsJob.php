<?php

namespace App\Jobs;

use App\Services\Marketplace\MarketplaceFeature;
use App\Services\Marketplace\VariantStockSynchronizer;
use Illuminate\Contracts\Cache\LockTimeoutException;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\PendingDispatch;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\Jobs\SyncJob;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Fluent;
use RuntimeException;
use Throwable;

class SyncStockAcrossChannelsJob implements ShouldQueue
{
    use Queueable;

    /**
     * Number of times the job may be attempted.
     */
    public int $tries = 3;

    /**
     * The number of seconds to wait before retrying the job.
     *
     * @var array<int, int>
     */
    public array $backoff = [10, 30, 60];

    /**
     * Timeout in seconds.
     */
    public int $timeout = 60;

    /**
     * Create a new job instance.
     */
    public function __construct(
        public int $variantId,
        public ?string $sourceMarketplace = null,
    ) {}

    /**
     * The single dispatch point of this job (dispatchAfterCommit goes through
     * it too): while the marketplace integration is off nothing is queued and
     * the returned Fluent absorbs chained calls such as afterCommit().
     *
     * @param  mixed  ...$arguments
     */
    public static function dispatch(...$arguments): PendingDispatch|Fluent
    {
        if (! MarketplaceFeature::enabled()) {
            return new Fluent;
        }

        return static::newPendingDispatch(new static(...$arguments));
    }

    /**
     * Sync the variant once the current transaction commits. Each variant is
     * isolated so a failing sync is reported without aborting other callbacks
     * or the caller (relevant when the queue connection is sync).
     */
    public static function dispatchAfterCommit(int $variantId): void
    {
        DB::afterCommit(function () use ($variantId): void {
            try {
                self::dispatch($variantId);
            } catch (Throwable $exception) {
                report($exception);
            }
        });
    }

    /**
     * Execute the job. A job queued before the integration was switched off
     * is dropped without contacting any marketplace.
     */
    public function handle(VariantStockSynchronizer $synchronizer): void
    {
        if (! MarketplaceFeature::enabled()) {
            return;
        }

        try {
            $result = $synchronizer->sync($this->variantId, $this->sourceMarketplace);
        } catch (LockTimeoutException $exception) {
            $this->releaseUntilLockIsFree($exception);

            return;
        }

        if ($result->hasFailures()) {
            throw new RuntimeException(
                sprintf('Failed syncing stock for mappings [%s] on variant [%d]', implode(', ', $result->failedMappingIds), $this->variantId)
            );
        }
    }

    /**
     * Another sync of this variant is running. A worker queue retries the job
     * later (bounded by $tries); a sync queue or direct call cannot re-queue,
     * so the timeout is surfaced instead of being dropped.
     */
    private function releaseUntilLockIsFree(LockTimeoutException $exception): void
    {
        if ($this->job === null || $this->job instanceof SyncJob) {
            throw new RuntimeException(
                sprintf('Timed out waiting for the stock sync lock of variant [%d]', $this->variantId),
                previous: $exception,
            );
        }

        $this->release((int) config('marketplace.stock_sync.lock_retry_delay_seconds'));
    }

    /**
     * Handle a job failure.
     */
    public function failed(?Throwable $exception): void
    {
        Log::error('SyncStockAcrossChannelsJob permanently failed after retries', [
            'variant_id' => $this->variantId,
            'source_marketplace' => $this->sourceMarketplace,
            'exception' => $exception?->getMessage(),
        ]);
    }
}
