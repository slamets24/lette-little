<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\ProductVariant;
use App\Models\StoreContentSetting;
use App\Models\User;
use App\Services\Shipping\BiteshipService;
use Database\Seeders\CatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class BiteshipShippingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Mail::fake();
        config(['services.biteship.api_key' => 'test-key', 'services.biteship.base_url' => 'https://api.biteship.com', 'services.biteship.origin_postal_code' => '40111', 'services.biteship.origin_contact_name' => 'Lette Little', 'services.biteship.origin_contact_phone' => '08123456789', 'services.biteship.origin_address' => 'Alamat gudang pengujian', 'services.biteship.item_weight_grams' => 250, 'services.biteship.webhook_secret' => 'test-webhook-secret']);
        StoreContentSetting::putValue('shipping_settings', ['biteship_enabled' => true, 'couriers' => ['jne']]);
    }

    public function test_rates_use_cart_quantities_and_apply_only_the_configured_subsidy(): void
    {
        StoreContentSetting::putValue('shipping_settings', ['biteship_enabled' => true, 'couriers' => ['jne'], 'free_shipping_enabled' => true, 'free_shipping_threshold' => 100000, 'free_shipping_max_subsidy' => 10000]);
        Http::fake(['api.biteship.com/*' => Http::response(['pricing' => [['courier_code' => 'jne', 'courier_name' => 'JNE', 'courier_service_code' => 'reg', 'courier_service_name' => 'Reguler', 'duration' => '2-3 hari', 'price' => 18000], ['courier_code' => 'jnt', 'courier_service_code' => 'ez', 'price' => 15000]]])]);

        $rates = app(BiteshipService::class)->ratesForCart([['product_name' => 'Baju bayi', 'quantity' => 2, 'unit_price' => 75000, 'sku' => 'LL-QA']], '10110', 150000);

        $this->assertCount(1, $rates);
        $this->assertSame(8000, $rates[0]['price']);
        $this->assertSame(18000, $rates[0]['original_price']);
        Http::assertSent(fn ($request): bool => $request['items'][0]['quantity'] === 2 && $request['items'][0]['weight'] === 250 && $request['destination_postal_code'] === 10110);
    }

    public function test_shipping_api_failure_does_not_silently_offer_free_delivery(): void
    {
        Http::fake(['api.biteship.com/*' => Http::response([], 503)]);
        $this->expectException(ValidationException::class);
        app(BiteshipService::class)->ratesForCart([['product_name' => 'Baju bayi', 'quantity' => 1, 'unit_price' => 75000]], '10110', 75000);
    }

    public function test_admin_can_create_a_paid_order_shipment_only_once(): void
    {
        $order = $this->paidOrder();
        Http::fake(['api.biteship.com/v1/orders' => Http::response(['id' => 'shipment-qa', 'status' => 'confirmed', 'courier' => ['waybill_id' => 'JNE123456', 'link' => 'https://example.test/tracking']])]);
        $this->actingAs(User::factory()->admin()->create())
            ->post(route('admin.orders.shipment', $order), ['courier_code' => 'jne', 'courier_service_code' => 'reg', 'collection_method' => 'drop_off'])
            ->assertRedirect()->assertSessionHasNoErrors();
        $this->assertSame('shipment-qa', $order->fresh()->biteship_order_id);
        $this->assertSame('JNE123456', $order->fresh()->tracking_number);

        $this->post(route('admin.orders.shipment', $order), ['courier_code' => 'jne', 'courier_service_code' => 'reg'])
            ->assertSessionHasErrors('shipping');
        Http::assertSentCount(1);
    }

    public function test_unpaid_orders_cannot_book_a_shipment_and_customers_cannot_access_admin_labels(): void
    {
        $order = Order::factory()->create();
        Http::fake();
        $this->actingAs(User::factory()->admin()->create())
            ->post(route('admin.orders.shipment', $order), ['courier_code' => 'jne', 'courier_service_code' => 'reg'])
            ->assertSessionHasErrors('shipping');
        Http::assertNothingSent();
        $this->actingAs(User::factory()->create())->get(route('admin.orders.shipping-label', $order))->assertForbidden();
    }

    public function test_webhooks_require_the_secret_and_do_not_regress_completed_orders(): void
    {
        $order = $this->paidOrder();
        $order->forceFill(['biteship_order_id' => 'shipment-qa'])->save();
        $this->postJson(route('shipping.biteship.webhook'), ['order_id' => 'shipment-qa', 'status' => 'delivered'])->assertUnauthorized();
        $this->withHeader('X-Biteship-Token', 'test-webhook-secret')
            ->postJson(route('shipping.biteship.webhook'), ['order_id' => 'shipment-qa', 'status' => 'delivered', 'courier_waybill_id' => 'JNE123456'])
            ->assertOk();
        $this->assertSame(OrderStatus::Completed, $order->fresh()->status);
        $this->postJson(route('shipping.biteship.webhook'), ['order_id' => 'shipment-qa', 'status' => 'picked'])
            ->assertOk();
        $this->assertSame(OrderStatus::Completed, $order->fresh()->status);
    }

    public function test_shipping_label_contains_only_the_authorized_order(): void
    {
        $order = $this->paidOrder();
        $order->forceFill(['tracking_number' => 'JNE123456', 'courier' => 'JNE'])->save();
        $this->actingAs(User::factory()->admin()->create())
            ->get(route('admin.orders.shipping-label', $order))
            ->assertOk()->assertSee('JNE123456')->assertSee($order->order_number);
    }

    public function test_admin_can_open_the_official_biteship_label_and_api_failure_is_explained(): void
    {
        $order = $this->paidOrder();
        $order->forceFill(['biteship_order_id' => 'shipment-qa'])->save();
        Http::fake(['api.biteship.com/v1/orders/shipment-qa/shipping_labels*' => Http::sequence()->push(['success' => true, 'shipping_label' => ['file_url' => 'https://labels.example.test/qa.pdf']])->push([], 403)]);
        $this->actingAs(User::factory()->admin()->create())
            ->get(route('admin.orders.official-label', $order))
            ->assertRedirect('https://labels.example.test/qa.pdf');
        Http::assertSent(fn ($request): bool => $request->method() === 'GET' && $request['paper_size'] === '10x15cm');

        $this->get(route('admin.orders.official-label', $order))
            ->assertRedirect(route('admin.orders.show', $order))
            ->assertSessionHasErrors('shipping_label');
    }

    public function test_admin_can_correct_a_shipped_order_waybill_without_repeating_fulfillment(): void
    {
        $order = $this->paidOrder();
        $order->forceFill(['status' => OrderStatus::Shipped, 'tracking_number' => 'OLD'])->save();
        $this->actingAs(User::factory()->admin()->create())
            ->patch(route('admin.orders.waybill', $order), ['courier' => 'JNE', 'tracking_number' => 'CORRECTED'])
            ->assertRedirect()->assertSessionHasNoErrors();
        $this->assertSame('CORRECTED', $order->fresh()->tracking_number);
        $this->assertSame(OrderStatus::Shipped, $order->fresh()->status);
        $order->forceFill(['status' => OrderStatus::Completed])->save();
        $this->patch(route('admin.orders.waybill', $order), ['courier' => 'JNE', 'tracking_number' => 'CHANGED'])
            ->assertSessionHasErrors('tracking_number');
        $this->assertSame('CORRECTED', $order->fresh()->tracking_number);
    }

    public function test_in_transit_webhook_advances_shipping_and_waybill_updates_preserve_status(): void
    {
        $order = $this->paidOrder();
        $order->forceFill(['biteship_order_id' => 'shipment-transit', 'shipping_status' => 'confirmed'])->save();
        $this->withHeader('X-Biteship-Token', 'test-webhook-secret')
            ->postJson(route('shipping.biteship.webhook'), [
                'event' => 'order.status', 'order_id' => 'shipment-transit',
                'status' => 'in_transit', 'courier_waybill_id' => 'TRANSIT-1',
            ])->assertOk();
        $this->assertSame(OrderStatus::Shipped, $order->fresh()->status);
        $this->assertSame('in_transit', $order->fresh()->shipping_status);
        $this->postJson(route('shipping.biteship.webhook'), [
            'event' => 'order.waybill_id', 'order_id' => 'shipment-transit', 'courier_waybill_id' => 'TRANSIT-2',
        ])->assertOk();
        $this->assertSame('in_transit', $order->fresh()->shipping_status);
        $this->assertSame('TRANSIT-2', $order->fresh()->tracking_number);
        $this->postJson(route('shipping.biteship.webhook'), [
            'event' => 'order.status', 'order_id' => 'shipment-transit', 'status' => 'confirmed',
        ])->assertOk();
        $this->assertSame('in_transit', $order->fresh()->shipping_status);
    }

    public function test_superadmin_flag_alone_can_manage_shipping_and_empty_synced_carts_cannot_quote(): void
    {
        $order = $this->paidOrder();
        $this->actingAs(User::factory()->create(['is_super_admin' => true, 'is_admin' => false]))
            ->patch(route('admin.orders.waybill', $order), ['courier' => 'JNE', 'tracking_number' => 'SUPER-1'])
            ->assertRedirect()->assertSessionHasNoErrors();
        $this->assertSame('SUPER-1', $order->fresh()->tracking_number);

        $variant = ProductVariant::query()->firstOrFail();
        $this->post(route('cart.items.store'), ['product_variant_id' => $variant->id, 'quantity' => 1]);
        $variant->update(['is_active' => false]);
        Http::fake();
        $this->postJson(route('shipping.rates'), ['postal_code' => '10110'])->assertUnprocessable();
        Http::assertNothingSent();
    }

    private function paidOrder(): Order
    {
        $order = Order::factory()->create(['status' => OrderStatus::Packed]);
        $order->payment()->create(['provider' => 'midtrans', 'status' => PaymentStatus::Completed, 'amount' => $order->total]);
        $this->seed(CatalogSeeder::class);
        $variant = ProductVariant::query()->firstOrFail();
        OrderItem::factory()->create(['order_id' => $order->id, 'product_variant_id' => $variant->id, 'product_name' => 'Baju bayi', 'variant_sku' => $variant->sku, 'variant_size' => 'M', 'variant_color' => 'Krem', 'unit_price' => 75000, 'quantity' => 1, 'line_total' => 75000]);

        return $order;
    }
}
