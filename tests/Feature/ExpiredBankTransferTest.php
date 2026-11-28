<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Enums\PaymentProvider;
use App\Enums\PaymentStatus;
use App\Enums\StockMovementType;
use App\Jobs\SyncStockAcrossChannelsJob;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\ProductVariant;
use App\Services\Order\ExpiredBankTransferCanceller;
use App\Services\Order\OrderFulfillmentManager;
use Illuminate\Console\Scheduling\Event;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Mockery;
use Mockery\MockInterface;
use RuntimeException;
use Tests\TestCase;

class ExpiredBankTransferTest extends TestCase
{
    use RefreshDatabase;

    private const RESERVED_QUANTITY = 2;

    private const STOCK_AFTER_RESERVATION = 10;

    protected function setUp(): void
    {
        parent::setUp();

        Queue::fake();
        config(['orders.bank_transfer_expiry_hours' => 24, 'marketplace.enabled' => true]);
    }

    public function test_unpaid_bank_transfer_older_than_window_is_cancelled_and_stock_released(): void
    {
        [$order, $variant] = $this->createReservedOrder(hoursAgo: 25);

        $this->artisan('orders:cancel-expired-transfers')->assertSuccessful();

        $this->assertSame(OrderStatus::Cancelled, $order->fresh()->status);
        $this->assertSame(PaymentStatus::Failed, $order->payment()->firstOrFail()->status);
        $this->assertSame(self::STOCK_AFTER_RESERVATION + self::RESERVED_QUANTITY, $variant->fresh()->stock);
        Queue::assertPushedTimes(SyncStockAcrossChannelsJob::class, 1);
        Queue::assertPushed(SyncStockAcrossChannelsJob::class, fn (SyncStockAcrossChannelsJob $job): bool => $job->variantId === $variant->id);
    }

    public function test_running_twice_releases_stock_and_syncs_only_once(): void
    {
        [$order, $variant] = $this->createReservedOrder(hoursAgo: 25);

        $this->artisan('orders:cancel-expired-transfers')->assertSuccessful();
        $this->artisan('orders:cancel-expired-transfers')->assertSuccessful();

        $this->assertSame(self::STOCK_AFTER_RESERVATION + self::RESERVED_QUANTITY, $variant->fresh()->stock);
        $this->assertSame(1, $variant->stockMovements()
            ->where('type', StockMovementType::Cancellation)
            ->where('reference_id', $order->id)
            ->count());
        Queue::assertPushedTimes(SyncStockAcrossChannelsJob::class, 1);
    }

    public function test_order_with_repeated_variant_releases_total_stock_and_syncs_variant_once(): void
    {
        [$order, $variant] = $this->createReservedOrder(hoursAgo: 25);
        OrderItem::factory()->for($order)->create([
            'product_variant_id' => $variant->id,
            'quantity' => self::RESERVED_QUANTITY,
        ]);

        $this->artisan('orders:cancel-expired-transfers')->assertSuccessful();
        $this->artisan('orders:cancel-expired-transfers')->assertSuccessful();

        $this->assertSame(self::STOCK_AFTER_RESERVATION + (2 * self::RESERVED_QUANTITY), $variant->fresh()->stock);
        Queue::assertPushedTimes(SyncStockAcrossChannelsJob::class, 1);
        Queue::assertPushed(SyncStockAcrossChannelsJob::class, fn (SyncStockAcrossChannelsJob $job): bool => $job->variantId === $variant->id);
    }

    public function test_order_within_window_is_not_touched(): void
    {
        [$order, $variant] = $this->createReservedOrder(hoursAgo: 23);

        $this->artisan('orders:cancel-expired-transfers')->assertSuccessful();

        $this->assertUntouched($order, $variant);
    }

    public function test_paid_order_is_not_touched(): void
    {
        [$order, $variant] = $this->createReservedOrder(hoursAgo: 25, orderStatus: OrderStatus::Paid, paymentStatus: PaymentStatus::Completed);

        $this->artisan('orders:cancel-expired-transfers')->assertSuccessful();

        $this->assertSame(OrderStatus::Paid, $order->fresh()->status);
        $this->assertSame(self::STOCK_AFTER_RESERVATION, $variant->fresh()->stock);
        Queue::assertNothingPushed();
    }

    public function test_other_payment_methods_are_not_touched(): void
    {
        [$order, $variant] = $this->createReservedOrder(hoursAgo: 25, provider: PaymentProvider::Midtrans);

        $this->artisan('orders:cancel-expired-transfers')->assertSuccessful();

        $this->assertUntouched($order, $variant);
    }

    public function test_order_with_payment_proof_awaiting_review_is_not_touched(): void
    {
        [$order, $variant] = $this->createReservedOrder(hoursAgo: 25, proof: ['payment_proof_path' => 'payment-proofs/proof.jpg']);

        $this->artisan('orders:cancel-expired-transfers')->assertSuccessful();

        $this->assertUntouched($order, $variant);
    }

    public function test_order_with_rejected_payment_proof_is_cancelled(): void
    {
        [$order, $variant] = $this->createReservedOrder(hoursAgo: 25, proof: [
            'payment_proof_path' => 'payment-proofs/proof.jpg',
            'payment_proof_rejection_reason' => 'Nominal tidak sesuai.',
        ]);

        $this->artisan('orders:cancel-expired-transfers')->assertSuccessful();

        $this->assertSame(OrderStatus::Cancelled, $order->fresh()->status);
        $this->assertSame(self::STOCK_AFTER_RESERVATION + self::RESERVED_QUANTITY, $variant->fresh()->stock);
    }

    public function test_failure_on_one_order_does_not_stop_the_batch(): void
    {
        [$failingOrder] = $this->createReservedOrder(hoursAgo: 26);
        [$order, $variant] = $this->createReservedOrder(hoursAgo: 25);
        $this->partialMock(OrderFulfillmentManager::class, function (MockInterface $mock) use ($failingOrder): void {
            $mock->shouldReceive('transition')
                ->with(Mockery::on(fn (Order $target): bool => $target->id === $failingOrder->id), OrderStatus::Cancelled)
                ->andThrow(new RuntimeException('Simulated failure.'));
            $mock->shouldReceive('transition')
                ->with(Mockery::on(fn (Order $target): bool => $target->id !== $failingOrder->id), OrderStatus::Cancelled)
                ->passthru();
        });

        $result = $this->app->make(ExpiredBankTransferCanceller::class)->cancelExpired();

        $this->assertSame(['cancelled' => 1, 'failed' => 1], $result);
        $this->assertSame(OrderStatus::PendingPayment, $failingOrder->fresh()->status);
        $this->assertSame(OrderStatus::Cancelled, $order->fresh()->status);
        $this->assertSame(self::STOCK_AFTER_RESERVATION + self::RESERVED_QUANTITY, $variant->fresh()->stock);
        $this->artisan('orders:cancel-expired-transfers')
            ->expectsOutput('Cancelled 0 expired order(s); 1 failed.')
            ->assertFailed();
    }

    public function test_command_is_scheduled_every_fifteen_minutes_without_overlapping(): void
    {
        $event = collect($this->app->make(Schedule::class)->events())
            ->first(fn (Event $event): bool => str_contains($event->command ?? '', 'orders:cancel-expired-transfers'));

        $this->assertNotNull($event);
        $this->assertSame('*/15 * * * *', $event->expression);
        $this->assertTrue($event->withoutOverlapping);
    }

    private function assertUntouched(Order $order, ProductVariant $variant): void
    {
        $this->assertSame(OrderStatus::PendingPayment, $order->fresh()->status);
        $this->assertSame(PaymentStatus::Pending, $order->payment()->firstOrFail()->status);
        $this->assertSame(self::STOCK_AFTER_RESERVATION, $variant->fresh()->stock);
        Queue::assertNothingPushed();
    }

    /**
     * @param  array<string, string>  $proof
     * @return array{0: Order, 1: ProductVariant}
     */
    private function createReservedOrder(
        int $hoursAgo,
        PaymentProvider $provider = PaymentProvider::BankTransfer,
        OrderStatus $orderStatus = OrderStatus::PendingPayment,
        PaymentStatus $paymentStatus = PaymentStatus::Pending,
        array $proof = [],
    ): array {
        $order = Order::factory()->create([
            'status' => $orderStatus,
            'created_at' => now()->subHours($hoursAgo),
            ...$proof,
        ]);
        Payment::factory()->for($order)->create(['provider' => $provider->value, 'status' => $paymentStatus]);
        $item = OrderItem::factory()->for($order)->create(['quantity' => self::RESERVED_QUANTITY]);

        return [$order, $item->variant()->firstOrFail()];
    }
}
