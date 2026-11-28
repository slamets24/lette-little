<?php

namespace Tests\Feature;

use App\Jobs\SyncStockAcrossChannelsJob;
use App\Models\MarketplaceMapping;
use App\Models\OrderItem;
use App\Models\ProductVariant;
use App\Models\User;
use App\Services\Admin\ProductCatalogManager;
use App\Services\Marketplace\MarketplaceFeature;
use App\Services\Order\OrderFulfillmentManager;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class MarketplaceFeatureFlagTest extends TestCase
{
    use RefreshDatabase;

    private const WEBHOOK_ROUTES = ['api.webhooks.shopee', 'api.webhooks.tiktok'];

    private const INITIAL_STOCK = 15;

    private ProductVariant $variant;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'marketplace.shopee.partner_id' => '123456',
            'marketplace.shopee.partner_key' => 'shopee_partner_secret_key',
            'marketplace.shopee.shop_id' => '998877',
            'marketplace.shopee.access_token' => 'shopee_token_123',
            'marketplace.shopee.base_url' => 'https://partner.test-stable.shopeemobile.com',
        ]);
        Http::fake(['*' => Http::response(['error' => ''])]);
        Queue::fake();

        $this->variant = OrderItem::factory()->create()->variant()->firstOrFail();
        $this->variant->update(['stock' => self::INITIAL_STOCK, 'stock_reserved' => 0]);

        MarketplaceMapping::query()->create([
            'product_variant_id' => $this->variant->id,
            'marketplace' => 'shopee',
            'marketplace_product_id' => '10001',
            'marketplace_variant_id' => '20001',
            'is_synced' => false,
        ]);
    }

    public function test_flag_defaults_to_disabled(): void
    {
        $this->assertFalse(MarketplaceFeature::enabled());
    }

    public function test_disabled_checkout_does_not_dispatch_sync(): void
    {
        $this->checkout();

        $this->assertSame(self::INITIAL_STOCK - 1, $this->variant->fresh()->stock);
        $this->assertNothingSyncedOrSent();
    }

    public function test_disabled_cancellation_does_not_dispatch_sync(): void
    {
        $order = $this->variant->orderItems()->firstOrFail()->order;

        app(OrderFulfillmentManager::class)->releaseStockOnce($order);

        $this->assertGreaterThan(self::INITIAL_STOCK, $this->variant->fresh()->stock);
        $this->assertNothingSyncedOrSent();
    }

    public function test_disabled_admin_catalog_does_not_dispatch_sync(): void
    {
        $catalog = app(ProductCatalogManager::class);
        $product = $catalog->create($this->productPayload(stock: 5));

        $catalog->update($product, $this->productPayload(stock: 9, variantId: $product->variants()->value('id')));

        $this->assertSame(9, $product->variants()->value('stock'));
        $this->assertNothingSyncedOrSent();
    }

    public function test_disabled_webhooks_respond_not_found_without_touching_stock(): void
    {
        foreach (self::WEBHOOK_ROUTES as $routeName) {
            $this->postJson(route($routeName), ['code' => 3])->assertNotFound();
        }

        $this->assertSame(self::INITIAL_STOCK, $this->variant->fresh()->stock);
        $this->assertNothingSyncedOrSent();
    }

    public function test_disabled_command_reports_disabled_and_exits_successfully(): void
    {
        foreach ([[], ['--queue' => true], ['--marketplace' => 'shopee']] as $options) {
            $this->artisan('marketplace:sync-initial-stock', $options)
                ->expectsOutput(MarketplaceFeature::DISABLED_MESSAGE)
                ->assertExitCode(0);
        }

        $this->assertFalse(MarketplaceMapping::query()->firstOrFail()->is_synced);
        $this->assertNothingSyncedOrSent();
    }

    public function test_disabled_direct_dispatch_returns_without_queueing(): void
    {
        SyncStockAcrossChannelsJob::dispatch($this->variant->id)->afterCommit();
        DB::transaction(fn () => SyncStockAcrossChannelsJob::dispatchAfterCommit($this->variant->id));

        $this->assertNothingSyncedOrSent();
    }

    public function test_disabled_job_already_on_the_queue_sends_nothing(): void
    {
        app()->call([new SyncStockAcrossChannelsJob($this->variant->id), 'handle']);

        $this->assertFalse(MarketplaceMapping::query()->firstOrFail()->is_synced);
        Http::assertNothingSent();
    }

    public function test_enabled_checkout_and_admin_catalog_dispatch_sync(): void
    {
        config(['marketplace.enabled' => true]);

        $this->checkout();
        $product = app(ProductCatalogManager::class)->create($this->productPayload(stock: 5));

        Queue::assertPushed(SyncStockAcrossChannelsJob::class, fn (SyncStockAcrossChannelsJob $job): bool => $job->variantId === $this->variant->id);
        Queue::assertPushed(SyncStockAcrossChannelsJob::class, fn (SyncStockAcrossChannelsJob $job): bool => $job->variantId === $product->variants()->value('id'));
    }

    public function test_enabled_webhooks_are_reachable(): void
    {
        config(['marketplace.enabled' => true]);

        foreach (self::WEBHOOK_ROUTES as $routeName) {
            $this->postJson(route($routeName), ['code' => 3])->assertUnauthorized();
        }
    }

    public function test_enabled_command_and_job_push_stock_to_marketplace(): void
    {
        config(['marketplace.enabled' => true]);

        $this->artisan('marketplace:sync-initial-stock')
            ->doesntExpectOutput(MarketplaceFeature::DISABLED_MESSAGE)
            ->assertSuccessful();
        app()->call([new SyncStockAcrossChannelsJob($this->variant->id), 'handle']);

        $this->assertTrue(MarketplaceMapping::query()->firstOrFail()->is_synced);
        Http::assertSentCount(2);
    }

    private function checkout(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('cart.items.store'), [
            'product_variant_id' => $this->variant->id,
            'quantity' => 1,
        ]);

        $this->actingAs($user)->post(route('checkout.store'), [
            'name' => 'Aditya Pratama',
            'email' => 'aditya@example.com',
            'phone' => '081234567890',
            'address_line_1' => 'Jl. Pahlawan No. 45',
            'city' => 'Jakarta Selatan',
            'province' => 'DKI Jakarta',
            'postal_code' => '12190',
            'country' => 'ID',
            'payment_method' => 'bank_transfer',
        ])->assertSessionHasNoErrors();
    }

    /**
     * @return array<string, mixed>
     */
    private function productPayload(int $stock, ?int $variantId = null): array
    {
        return [
            'category_id' => $this->variant->product->category_id,
            'name' => 'Linen Baby Set',
            'slug' => 'linen-baby-set',
            'base_price' => 299000,
            'is_active' => true,
            'variants' => [[
                'id' => $variantId,
                'sku' => 'LL-LBS-03-CRM',
                'size' => '0-3M',
                'color' => 'Cream',
                'price' => 299000,
                'stock' => $stock,
                'is_active' => true,
            ]],
        ];
    }

    private function assertNothingSyncedOrSent(): void
    {
        Queue::assertNotPushed(SyncStockAcrossChannelsJob::class);
        Http::assertNothingSent();
    }
}
