<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\User;
use App\Services\SalesReportService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class AdminOperationsTest extends TestCase
{
    use RefreshDatabase;

    public function test_operations_pages_require_an_admin(): void
    {
        foreach (['admin.reports.sales', 'admin.carts.index', 'admin.reviews.index', 'admin.restore.index'] as $name) {
            $this->get(route($name))->assertRedirect(route('login'));
            $this->actingAs(User::factory()->create())->get(route($name))->assertForbidden();
            auth()->logout();
        }
    }

    public function test_sales_report_filters_orders_and_aggregates_only_matching_payments(): void
    {
        $paid = Order::factory()->create(['subtotal' => 100000, 'shipping_cost' => 20000, 'total' => 120000]);
        Payment::factory()->for($paid)->create(['status' => PaymentStatus::Completed, 'amount' => 120000]);
        OrderItem::factory()->for($paid)->create(['quantity' => 2, 'line_total' => 100000]);
        Order::factory()->create(['total' => 999999]);

        $this->actingAs(User::factory()->admin()->create())
            ->get(route('admin.reports.sales', ['preset' => 'all', 'payment_status' => 'completed']))
            ->assertOk()->assertInertia(fn (Assert $page) => $page
            ->component('admin/reports/Sales')->has('orders.data', 1)
            ->where('summary.total_orders', 1)->where('summary.net_revenue', 120000)
            ->where('summary.total_items_sold', 2)->where('topProducts.0.total_sold', 2));
    }

    public function test_export_uses_the_same_filters_and_neutralizes_spreadsheet_formulas(): void
    {
        Order::factory()->create(['order_number' => '=SUM(1,1)']);
        Order::factory()->create(['order_number' => 'EXCLUDED']);
        $response = $this->actingAs(User::factory()->admin()->create())
            ->get(route('admin.reports.sales.export', ['preset' => 'all', 'search' => '=SUM']));
        $response->assertOk()->assertDownload();
        $csv = $response->streamedContent();
        $this->assertStringContainsString("'=SUM(1,1)", $csv);
        $this->assertStringNotContainsString('EXCLUDED', $csv);
    }

    public function test_sales_report_rejects_invalid_date_ranges(): void
    {
        $this->actingAs(User::factory()->admin()->create())
            ->get(route('admin.reports.sales', ['from' => '2026-11-30', 'to' => '2026-11-01']))
            ->assertSessionHasErrors('to');
    }

    public function test_report_can_filter_with_only_an_end_date(): void
    {
        $this->actingAs(User::factory()->admin()->create())
            ->get(route('admin.reports.sales', ['preset' => 'all', 'to' => '2026-11-01']))
            ->assertOk()->assertSessionHasNoErrors();
    }

    public function test_last_month_filter_does_not_overflow_at_the_end_of_a_month(): void
    {
        $this->travelTo(Carbon::parse('2026-03-31 12:00:00'));
        $filters = app(SalesReportService::class)->filters(['preset' => 'last_month']);
        $this->assertSame('2026-02-01', $filters['from']);
        $this->assertSame('2026-02-28', $filters['to']);
    }

    public function test_admin_can_inspect_paginated_carts_but_only_superadmin_can_delete_items(): void
    {
        $orderItem = OrderItem::factory()->create();
        $cart = Cart::factory()->create();
        $item = CartItem::factory()->for($cart)->create(['product_variant_id' => $orderItem->product_variant_id, 'quantity' => 3]);
        $this->actingAs(User::factory()->admin()->create())->get(route('admin.carts.index'))->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('admin/carts/Index')
                ->has('carts.data', 1)->where('carts.data.0.total_quantity', 3));
        $this->delete(route('admin.carts.destroy', $item))->assertForbidden();
        $this->actingAs(User::factory()->superAdmin()->create())
            ->delete(route('admin.carts.destroy', $item))->assertRedirect();
        $this->assertModelMissing($item);
    }

    public function test_only_superadmin_can_restore_and_permanently_delete_whitelisted_records(): void
    {
        $order = Order::factory()->create();
        $order->delete();
        $this->actingAs(User::factory()->admin()->create())
            ->post(route('admin.restore.restore', ['type' => 'orders', 'id' => $order->id]))->assertForbidden();
        $this->actingAs(User::factory()->superAdmin()->create())
            ->post(route('admin.restore.restore', ['type' => 'orders', 'id' => $order->id]))->assertRedirect();
        $this->assertNotSoftDeleted($order);
        $order->refresh()->delete();
        $this->delete(route('admin.restore.destroy', ['type' => 'orders', 'id' => $order->id]))->assertRedirect();
        $this->assertModelMissing($order);
        $this->post(route('admin.restore.restore', ['type' => 'users', 'id' => 1]))->assertNotFound();
    }

    public function test_paid_orders_cannot_be_permanently_erased(): void
    {
        $order = Order::factory()->create(['status' => OrderStatus::Paid]);
        Payment::factory()->for($order)->create(['status' => PaymentStatus::Completed]);
        $order->delete();
        $this->actingAs(User::factory()->superAdmin()->create())
            ->delete(route('admin.restore.destroy', ['type' => 'orders', 'id' => $order->id]))
            ->assertSessionHasErrors('record');
        $this->assertSoftDeleted($order);
    }

    public function test_superadmin_can_reset_only_regular_admin_passwords(): void
    {
        $admin = User::factory()->admin()->create();
        $owner = User::factory()->superAdmin()->create();
        $payload = ['password' => 'ChangedPassword123!', 'password_confirmation' => 'ChangedPassword123!'];
        $this->actingAs($admin)->patch(route('admin.users.password', $admin), $payload)->assertForbidden();
        $this->actingAs($owner)->patch(route('admin.users.password', $owner), $payload)->assertForbidden();
        $this->patch(route('admin.users.password', $admin), $payload)->assertRedirect();
        $this->assertTrue(Hash::check($payload['password'], $admin->refresh()->password));
    }
}
