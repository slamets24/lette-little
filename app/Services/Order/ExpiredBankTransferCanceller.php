<?php

namespace App\Services\Order;

use App\Enums\OrderStatus;
use App\Enums\PaymentProvider;
use App\Enums\PaymentStatus;
use App\Models\Order;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Throwable;

class ExpiredBankTransferCanceller
{
    private const CHUNK_SIZE = 100;

    public function __construct(private readonly OrderFulfillmentManager $fulfillment) {}

    /**
     * Cancel expired unpaid bank transfer orders and release their stock.
     *
     * @return array{cancelled: int, failed: int}
     */
    public function cancelExpired(): array
    {
        $result = ['cancelled' => 0, 'failed' => 0];

        $this->expiredQuery()->select('id')->chunkById(self::CHUNK_SIZE, function ($orders) use (&$result): void {
            foreach ($orders as $order) {
                $outcome = $this->cancelOne($order->id);

                if ($outcome !== null) {
                    $result[$outcome]++;
                }
            }
        });

        return $result;
    }

    /**
     * @return 'cancelled'|'failed'|null
     */
    private function cancelOne(int $orderId): ?string
    {
        try {
            return DB::transaction(function () use ($orderId): ?string {
                $order = $this->expiredQuery()->whereKey($orderId)->lockForUpdate()->first();

                if (! $order) {
                    return null;
                }

                $this->fulfillment->transition($order, OrderStatus::Cancelled);

                return 'cancelled';
            });
        } catch (Throwable $exception) {
            report($exception);

            return 'failed';
        }
    }

    /**
     * @return Builder<Order>
     */
    private function expiredQuery(): Builder
    {
        $expiryHours = (int) config('orders.bank_transfer_expiry_hours');

        return Order::query()
            ->where('status', OrderStatus::PendingPayment)
            ->where('created_at', '<=', now()->subHours($expiryHours))
            ->whereHas('payment', fn (Builder $payment) => $payment
                ->where('provider', PaymentProvider::BankTransfer->value)
                ->where('status', PaymentStatus::Pending))
            ->where(fn (Builder $proof) => $proof
                ->whereNull('payment_proof_path')
                ->orWhereNotNull('payment_proof_rejection_reason'));
    }
}
