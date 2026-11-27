<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Models\OrderItem;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SalesReportService
{
    /** @param array<string, mixed> $input
     * @return array<string, mixed>
     */
    public function filters(array $input): array
    {
        $preset = $input['preset'] ?? 'this_month';
        $now = CarbonImmutable::now();
        [$from, $to] = match ($preset) {
            'today' => [$now->startOfDay(), $now->endOfDay()],
            'yesterday' => [$now->subDay()->startOfDay(), $now->subDay()->endOfDay()],
            '7d' => [$now->subDays(6)->startOfDay(), $now->endOfDay()],
            '30d' => [$now->subDays(29)->startOfDay(), $now->endOfDay()],
            'last_month' => [$now->subMonthNoOverflow()->startOfMonth(), $now->subMonthNoOverflow()->endOfMonth()],
            'this_year' => [$now->startOfYear(), $now->endOfDay()],
            'all', 'custom' => [null, null],
            default => [$now->startOfMonth(), $now->endOfDay()],
        };

        if (! empty($input['from']) || ! empty($input['to'])) {
            $preset = 'custom';
            $from = empty($input['from']) ? null : CarbonImmutable::parse($input['from'])->startOfDay();
            $to = empty($input['to']) ? null : CarbonImmutable::parse($input['to'])->endOfDay();
        }

        return [
            'preset' => $preset,
            'from' => $from?->toDateString() ?? '',
            'to' => $to?->toDateString() ?? '',
            'status' => $input['status'] ?? '',
            'payment_status' => $input['payment_status'] ?? '',
            'payment_method' => $input['payment_method'] ?? '',
            'search' => trim($input['search'] ?? ''),
        ];
    }

    /** @param array<string, mixed> $filters
     * @return Builder<Order>
     */
    public function query(array $filters): Builder
    {
        return Order::query()
            ->when($filters['from'] !== '', fn (Builder $query) => $query->where('created_at', '>=', CarbonImmutable::parse($filters['from'])->startOfDay()))
            ->when($filters['to'] !== '', fn (Builder $query) => $query->where('created_at', '<=', CarbonImmutable::parse($filters['to'])->endOfDay()))
            ->when($filters['status'] !== '', fn (Builder $query) => $query->where('status', $filters['status']))
            ->when($filters['payment_status'] !== '', fn (Builder $query) => $query->whereHas('payment', fn (Builder $payment) => $payment->where('status', $filters['payment_status'])))
            ->when($filters['payment_method'] !== '', fn (Builder $query) => $query->whereHas('payment', fn (Builder $payment) => $payment->where('provider', $filters['payment_method'])))
            ->when($filters['search'] !== '', fn (Builder $query) => $query->where(function (Builder $query) use ($filters): void {
                $search = '%'.$filters['search'].'%';
                $query->where('order_number', 'like', $search)
                    ->orWhereHas('customer', fn (Builder $customer) => $customer->where(function (Builder $customer) use ($search): void {
                        $customer->where('name', 'like', $search)->orWhere('email', 'like', $search)->orWhere('phone', 'like', $search);
                    }));
            }));
    }

    /** @param Builder<Order> $query
     * @return array<string, int|float>
     */
    public function summary(Builder $query): array
    {
        $all = (clone $query)->selectRaw('COUNT(*) AS order_count, COALESCE(SUM(subtotal), 0) AS gross_sales, COALESCE(SUM(discount_total), 0) AS discounts, COALESCE(SUM(shipping_cost), 0) AS shipping, COALESCE(SUM(total), 0) AS revenue')->first();
        $paid = (clone $query)->where('status', '!=', OrderStatus::Cancelled)
            ->whereHas('payment', fn (Builder $payment) => $payment->where('status', PaymentStatus::Completed));
        $paidCount = (clone $paid)->count();
        $revenue = (int) (clone $paid)->sum('total');
        $total = (int) $all->order_count;

        return [
            'total_orders' => $total,
            'paid_orders' => $paidCount,
            'pending_orders' => (clone $query)->whereHas('payment', fn (Builder $payment) => $payment->where('status', PaymentStatus::Pending))->count(),
            'cancelled_orders' => (clone $query)->where('status', OrderStatus::Cancelled)->count(),
            'gross_sales' => (int) $all->gross_sales,
            'total_shipping' => (int) $all->shipping,
            'total_discounts' => (int) $all->discounts,
            'total_revenue_all' => (int) $all->revenue,
            'net_revenue' => $revenue,
            'average_order_value' => $paidCount > 0 ? (int) round($revenue / $paidCount) : 0,
            'total_items_sold' => (int) OrderItem::query()->whereIn('order_id', (clone $paid)->select('orders.id'))->sum('quantity'),
            'success_rate' => $total > 0 ? round($paidCount / $total * 100, 1) : 0,
        ];
    }

    /** @param Builder<Order> $query
     * @return Collection<int, array<string, mixed>>
     */
    public function topProducts(Builder $query): Collection
    {
        return OrderItem::query()
            ->whereIn('order_id', (clone $query)->select('orders.id')->where('status', '!=', OrderStatus::Cancelled)
                ->whereHas('payment', fn (Builder $payment) => $payment->where('status', PaymentStatus::Completed)))
            ->select('product_name', 'variant_sku')->selectRaw('SUM(quantity) AS total_sold, SUM(line_total) AS total_revenue')
            ->groupBy('product_name', 'variant_sku')->orderByDesc('total_sold')->limit(10)->get()
            ->map(fn (OrderItem $item): array => ['name' => $item->product_name, 'sku' => $item->variant_sku, 'total_sold' => (int) $item->total_sold, 'total_revenue' => (int) $item->total_revenue]);
    }

    /** @return array<string, mixed> */
    public function present(Order $order): array
    {
        return [
            'id' => $order->id, 'order_number' => $order->order_number,
            'created_at' => $order->created_at?->toISOString(),
            'customer_name' => $order->customer?->name ?? 'Pembeli',
            'customer_email' => $order->customer?->email,
            'status' => $order->status->value, 'payment_status' => $order->payment?->status->value,
            'payment_method' => $order->payment?->provider,
            'items_count' => (int) ($order->items_sum_quantity ?? 0),
            'subtotal' => $order->subtotal, 'shipping_cost' => $order->shipping_cost, 'total' => $order->total,
        ];
    }

    /** @param Builder<Order>|null $query */
    public function export(?Builder $query = null): StreamedResponse
    {
        return response()->streamDownload(function () use ($query): void {
            $stream = fopen('php://output', 'wb');
            fwrite($stream, "\xEF\xBB\xBF");
            fputcsv($stream, ['Nomor pesanan', 'Tanggal', 'Nama pembeli', 'Email', 'Status pesanan', 'Status pembayaran', 'Metode pembayaran', 'Jumlah produk', 'Subtotal', 'Ongkir', 'Total'], ',', '"', '');
            if ($query) {
                foreach ((clone $query)->with(['customer:id,name,email', 'payment:id,order_id,status,provider'])->withSum('items', 'quantity')->lazyById(500) as $order) {
                    $row = $this->present($order);
                    fputcsv($stream, array_map(fn (mixed $value): mixed => is_string($value) && preg_match('/^[\s]*[=+\-@\t\r]/u', $value) ? "'".$value : $value, [
                        $row['order_number'], $row['created_at'], $row['customer_name'], $row['customer_email'], $row['status'], $row['payment_status'], $row['payment_method'], $row['items_count'], $row['subtotal'], $row['shipping_cost'], $row['total'],
                    ]), ',', '"', '');
                }
            }
            fclose($stream);
        }, $query ? 'laporan-penjualan-'.now()->format('Ymd-His').'.csv' : 'template-laporan-penjualan.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
