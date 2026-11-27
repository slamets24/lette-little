<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\EventPromo;
use App\Models\Order;
use App\Models\Product;
use App\Models\StoreContentSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ZeroTotalCheckoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_zero_total_orders_are_paid_without_contacting_the_payment_gateway(): void
    {
        Mail::fake();
        Http::fake();
        StoreContentSetting::putValue('shipping_settings', ['biteship_enabled' => false, 'flat_shipping_cost' => 0]);
        EventPromo::factory()->create(['discount_percent' => 100]);
        $product = Product::factory()->create();
        $variant = $product->variants()->create(['sku' => 'FREE-CHECKOUT', 'size' => 'M', 'color' => 'Krem', 'price' => 100000, 'stock' => 5, 'is_active' => true]);

        foreach (['bank_transfer', 'midtrans'] as $method) {
            $this->actingAs(User::factory()->create())->post(route('cart.items.store'), ['product_variant_id' => $variant->id, 'quantity' => 1]);
            $this->post(route('checkout.store'), [
                'name' => 'Pembeli', 'email' => 'pembeli@example.test', 'phone' => '081234567890',
                'address_line_1' => 'Jl. Pengujian 1', 'city' => 'Bandung', 'province' => 'Jawa Barat',
                'postal_code' => '40111', 'country' => 'ID', 'payment_method' => $method,
            ])->assertSessionHasNoErrors();
            $order = Order::query()->latest('id')->firstOrFail();
            $this->assertSame(0, $order->total);
            $this->assertSame(OrderStatus::Paid, $order->status);
            $this->assertSame(PaymentStatus::Completed, $order->payment->status);
            $this->assertSame(0, $order->payment->amount);
        }

        Http::assertNothingSent();
        $this->assertSame(3, $variant->fresh()->stock);
    }
}
