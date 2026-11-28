<?php

namespace Tests\Feature;

use App\Jobs\SyncStockAcrossChannelsJob;
use App\Models\MarketplaceMapping;
use App\Models\OrderItem;
use App\Models\ProductVariant;
use App\Services\Marketplace\VariantStockSynchronizer;
use Carbon\CarbonInterval;
use Illuminate\Contracts\Cache\Lock;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Exceptions;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Sleep;
use RuntimeException;
use Tests\TestCase;

class StockSyncOrderingTest extends TestCase
{
    use RefreshDatabase;

    private const SHOPEE_STOCK_URL = 'https://partner.test-stable.shopeemobile.com/api/v2/product/update_stock*';

    private const STALE_STOCK = 10;

    private const LATEST_STOCK = 8;

    private const LOCK_WAIT_SECONDS = 5;

    private const LOCK_RETRY_DELAY_SECONDS = 10;

    private ProductVariant $variant;

    /**
     * @var list<int>
     */
    private array $sentStocks = [];

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'queue.default' => 'sync',
            'marketplace.enabled' => true,
            'marketplace.stock_sync.lock_wait_seconds' => self::LOCK_WAIT_SECONDS,
            'marketplace.stock_sync.lock_retry_delay_seconds' => self::LOCK_RETRY_DELAY_SECONDS,
            'marketplace.shopee.partner_id' => '123456',
            'marketplace.shopee.partner_key' => 'shopee_partner_secret_key',
            'marketplace.shopee.shop_id' => '998877',
            'marketplace.shopee.access_token' => 'shopee_token_123',
            'marketplace.shopee.base_url' => 'https://partner.test-stable.shopeemobile.com',
        ]);

        Sleep::fake(syncWithCarbon: true);

        $this->variant = OrderItem::factory()->create()->variant()->firstOrFail();
        $this->variant->update(['stock' => self::STALE_STOCK, 'stock_reserved' => 0]);

        MarketplaceMapping::query()->create([
            'product_variant_id' => $this->variant->id,
            'marketplace' => 'shopee',
            'marketplace_product_id' => '5000',
            'marketplace_variant_id' => '101',
            'is_synced' => false,
        ]);

        Http::fake([
            self::SHOPEE_STOCK_URL => function (Request $request) {
                $this->sentStocks[] = $request->data()['stock_list'][0]['normal_stock'];

                return Http::response(['error' => ''], 200);
            },
        ]);
    }

    public function test_delayed_sync_cannot_overwrite_newer_stock(): void
    {
        $competingJob = (new SyncStockAcrossChannelsJob($this->variant->id))->withFakeQueueInteractions();
        $this->sellWhileFirstSyncIsInFlight($competingJob);

        $this->app->call([new SyncStockAcrossChannelsJob($this->variant->id), 'handle']);

        $competingJob->assertReleased(self::LOCK_RETRY_DELAY_SECONDS);
        $this->assertSame([self::STALE_STOCK], $this->sentStocks);

        $retriedJob = (new SyncStockAcrossChannelsJob($this->variant->id))->withFakeQueueInteractions();
        $this->app->call([$retriedJob, 'handle']);

        $retriedJob->assertNotReleased();
        $this->assertSame([self::STALE_STOCK, self::LATEST_STOCK], $this->sentStocks);
    }

    public function test_sync_queue_job_reports_a_bounded_lock_timeout_instead_of_hanging(): void
    {
        Exceptions::fake();
        $lock = $this->holdVariantLock();
        $sleptSeconds = 0.0;
        Sleep::whenFakingSleep(function (CarbonInterval $duration) use (&$sleptSeconds): void {
            $sleptSeconds += $duration->totalSeconds;
        });

        SyncStockAcrossChannelsJob::dispatchAfterCommit($this->variant->id);

        $this->assertLessThanOrEqual(self::LOCK_WAIT_SECONDS, $sleptSeconds);
        Exceptions::assertReported(fn (RuntimeException $exception): bool => str_contains($exception->getMessage(), "stock sync lock of variant [{$this->variant->id}]"));
        Http::assertNothingSent();

        $lock->release();
        $this->variant->update(['stock' => self::LATEST_STOCK]);
        SyncStockAcrossChannelsJob::dispatchAfterCommit($this->variant->id);

        $this->assertSame([self::LATEST_STOCK], $this->sentStocks);
    }

    public function test_lock_is_released_when_the_sync_throws(): void
    {
        MarketplaceMapping::updating(function (): void {
            throw new RuntimeException('Database unavailable.');
        });

        try {
            $this->app->make(VariantStockSynchronizer::class)->sync($this->variant->id);
            $this->fail('The sync should have thrown.');
        } catch (RuntimeException $exception) {
            $this->assertSame('Database unavailable.', $exception->getMessage());
        }

        $this->assertTrue(Cache::lock(VariantStockSynchronizer::lockKey($this->variant->id))->get());
    }

    public function test_initial_stock_command_waits_for_the_same_variant_lock(): void
    {
        $lock = $this->holdVariantLock();

        $this->artisan('marketplace:sync-initial-stock', ['--marketplace' => 'shopee'])
            ->expectsOutputToContain('is being synced by another process')
            ->assertFailed();

        Http::assertNothingSent();

        $lock->release();
        $this->variant->update(['stock' => self::LATEST_STOCK]);

        $this->artisan('marketplace:sync-initial-stock', ['--marketplace' => 'shopee'])->assertSuccessful();

        $this->assertSame([self::LATEST_STOCK], $this->sentStocks);
    }

    /**
     * Once the first sync has read the stock, a sale lowers it and a second
     * sync for the same variant starts before the first request is sent.
     */
    private function sellWhileFirstSyncIsInFlight(SyncStockAcrossChannelsJob $competingJob): void
    {
        $hasSold = false;

        ProductVariant::retrieved(function (ProductVariant $variant) use (&$hasSold, $competingJob): void {
            if ($hasSold || $variant->id !== $this->variant->id) {
                return;
            }

            $hasSold = true;
            ProductVariant::query()->whereKey($variant->id)->update(['stock' => self::LATEST_STOCK]);
            $this->app->call([$competingJob, 'handle']);
        });
    }

    private function holdVariantLock(): Lock
    {
        $lock = Cache::lock(VariantStockSynchronizer::lockKey($this->variant->id), (int) config('marketplace.stock_sync.lock_seconds'));
        $this->assertTrue($lock->get());

        return $lock;
    }
}
