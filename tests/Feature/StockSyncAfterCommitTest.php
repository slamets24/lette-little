<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Jobs\SyncStockAcrossChannelsJob;
use App\Models\MarketplaceMapping;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\ProductVariant;
use App\Services\Order\OrderFulfillmentManager;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Exceptions;
use Illuminate\Support\Facades\Http;
use RuntimeException;
use Tests\TestCase;

class StockSyncAfterCommitTest extends TestCase
{
    use RefreshDatabase;

    private const SHOPEE_STOCK_URL = 'https://partner.test-stable.shopeemobile.com/api/v2/product/update_stock*';

    private const FAILING_MODEL_ID = 666;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'queue.default' => 'sync',
            'marketplace.enabled' => true,
            'marketplace.shopee.partner_id' => '123456',
            'marketplace.shopee.partner_key' => 'shopee_partner_secret_key',
            'marketplace.shopee.shop_id' => '998877',
            'marketplace.shopee.access_token' => 'shopee_token_123',
            'marketplace.shopee.base_url' => 'https://partner.test-stable.shopeemobile.com',
        ]);

        Http::fake([
            self::SHOPEE_STOCK_URL => function (Request $request) {
                $modelId = $request->data()['stock_list'][0]['model_id'];

                return $modelId === self::FAILING_MODEL_ID
                    ? Http::response(['error' => 'error_server'], 500)
                    : Http::response(['error' => ''], 200);
            },
        ]);
    }

    public function test_sync_runs_only_after_the_transaction_commits(): void
    {
        $variant = $this->createMappedVariant(modelId: 101);

        DB::transaction(function () use ($variant): void {
            SyncStockAcrossChannelsJob::dispatchAfterCommit($variant->id);

            Http::assertNothingSent();
        });

        $this->assertSyncedStock(101, $variant->fresh()->available_stock);
    }

    public function test_rolled_back_transaction_does_not_sync(): void
    {
        $variant = $this->createMappedVariant(modelId: 101);

        try {
            DB::transaction(function () use ($variant): void {
                SyncStockAcrossChannelsJob::dispatchAfterCommit($variant->id);

                throw new RuntimeException('Rollback.');
            });
        } catch (RuntimeException) {
        }

        Http::assertNothingSent();
    }

    public function test_job_sends_the_stock_current_when_it_runs(): void
    {
        $variant = $this->createMappedVariant(modelId: 101);

        DB::transaction(function () use ($variant): void {
            SyncStockAcrossChannelsJob::dispatchAfterCommit($variant->id);
            $variant->decrement('stock', 3);
        });

        $this->assertSame(7, $variant->fresh()->available_stock);
        $this->assertSyncedStock(101, 7);
    }

    public function test_cancellation_syncs_every_released_variant(): void
    {
        [$order, $variants] = $this->createPendingOrder([101, 102]);

        $this->app->make(OrderFulfillmentManager::class)->transition($order, OrderStatus::Cancelled);

        Http::assertSentCount(2);
        $this->assertSyncedStock(101, $variants[0]->fresh()->available_stock);
        $this->assertSyncedStock(102, $variants[1]->fresh()->available_stock);
    }

    public function test_failing_variant_sync_is_reported_without_stopping_other_variants_or_cancellation(): void
    {
        Exceptions::fake();
        [$order, $variants] = $this->createPendingOrder([self::FAILING_MODEL_ID, 102]);

        $cancelled = $this->app->make(OrderFulfillmentManager::class)->transition($order, OrderStatus::Cancelled);

        $this->assertSame(OrderStatus::Cancelled, $cancelled->status);
        $this->assertSame(OrderStatus::Cancelled, $order->fresh()->status);
        $this->assertSyncedStock(102, $variants[1]->fresh()->available_stock);
        Exceptions::assertReported(fn (RuntimeException $exception): bool => str_contains($exception->getMessage(), "variant [{$variants[0]->id}]"));
        $this->assertFalse(MarketplaceMapping::query()->where('product_variant_id', $variants[0]->id)->value('is_synced'));
        $this->assertTrue(MarketplaceMapping::query()->where('product_variant_id', $variants[1]->id)->value('is_synced'));
    }

    private function assertSyncedStock(int $modelId, int $expectedStock): void
    {
        Http::assertSent(fn (Request $request): bool => $request->data()['stock_list'][0]['model_id'] === $modelId
            && $request->data()['stock_list'][0]['normal_stock'] === $expectedStock);
    }

    /**
     * @param  list<int>  $modelIds
     * @return array{0: Order, 1: list<ProductVariant>}
     */
    private function createPendingOrder(array $modelIds): array
    {
        $order = Order::factory()->create(['status' => OrderStatus::PendingPayment]);
        Payment::factory()->for($order)->create(['status' => PaymentStatus::Pending]);

        $variants = array_map(function (int $modelId) use ($order): ProductVariant {
            $item = OrderItem::factory()->for($order)->create(['quantity' => 2]);
            $variant = $item->variant()->firstOrFail();
            $this->createMapping($variant, $modelId);

            return $variant;
        }, $modelIds);

        return [$order, $variants];
    }

    private function createMappedVariant(int $modelId): ProductVariant
    {
        $variant = OrderItem::factory()->create()->variant()->firstOrFail();
        $this->createMapping($variant, $modelId);

        return $variant;
    }

    private function createMapping(ProductVariant $variant, int $modelId): void
    {
        MarketplaceMapping::query()->create([
            'product_variant_id' => $variant->id,
            'marketplace' => 'shopee',
            'marketplace_product_id' => '5000',
            'marketplace_variant_id' => (string) $modelId,
            'is_synced' => false,
        ]);
    }
}
