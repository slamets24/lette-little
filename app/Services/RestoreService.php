<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\Category;
use App\Models\Collection;
use App\Models\EventPromo;
use App\Models\Order;
use App\Models\Product;
use App\Models\Promo;
use App\Models\Testimonial;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class RestoreService
{
    public const TYPES = [
        'products' => Product::class, 'categories' => Category::class, 'collections' => Collection::class,
        'promos' => Promo::class, 'event-promos' => EventPromo::class, 'testimonials' => Testimonial::class, 'orders' => Order::class,
    ];

    /** @return array<string, mixed> */
    public function index(string $type): array
    {
        $model = $this->model($type);

        return [
            'activeType' => $type,
            'counts' => collect(self::TYPES)->map(fn (string $class): int => $class::onlyTrashed()->count()),
            'records' => $model::onlyTrashed()->latest('deleted_at')->paginate(20)->withQueryString()
                ->through(fn (Model $record): array => [
                    'id' => $record->getKey(),
                    'name' => $record->name ?? $record->order_number ?? $record->customer_name ?? 'Data #'.$record->getKey(),
                    'detail' => $record->slug ?? $record->comment ?? null,
                    'deleted_at' => $record->deleted_at?->toISOString(),
                ]),
        ];
    }

    public function archiveOrder(Order $order): void
    {
        DB::transaction(function () use ($order): void {
            $order = Order::query()->lockForUpdate()->findOrFail($order->id);
            if (! in_array($order->status, [OrderStatus::Draft, OrderStatus::Cancelled, OrderStatus::Completed], true)) {
                throw ValidationException::withMessages(['record' => 'Selesaikan atau batalkan pesanan sebelum memindahkannya ke pemulihan data.']);
            }
            $order->delete();
        });
    }

    public function restore(string $type, int $id): void
    {
        DB::transaction(function () use ($type, $id): void {
            $model = $this->model($type);
            $record = $model::onlyTrashed()->lockForUpdate()->findOrFail($id);
            if ($record instanceof Product && ! Category::query()->whereKey($record->category_id)->exists()) {
                throw ValidationException::withMessages(['record' => 'Pulihkan kategori produk terlebih dahulu.']);
            }
            if ($record instanceof Category && $record->parent_id && ! Category::query()->whereKey($record->parent_id)->exists()) {
                throw ValidationException::withMessages(['record' => 'Pulihkan kategori induk terlebih dahulu.']);
            }
            if ($record instanceof Testimonial && ! $record->orderItem?->order) {
                throw ValidationException::withMessages(['record' => 'Pulihkan pesanan ulasan terlebih dahulu.']);
            }
            $record->restore();
        });
    }

    public function destroy(string $type, int $id): void
    {
        try {
            DB::transaction(function () use ($type, $id): void {
                $model = $this->model($type);
                $record = $model::onlyTrashed()->lockForUpdate()->findOrFail($id);
                if ($record instanceof Order && $record->payment()->whereIn('status', [PaymentStatus::Completed, PaymentStatus::Refunded])->exists()) {
                    throw ValidationException::withMessages(['record' => 'Pesanan yang memiliki pembayaran lunas atau pengembalian dana harus disimpan sebagai riwayat transaksi.']);
                }
                $record->forceDelete();
                if ($record instanceof Order && $record->payment_proof_path && $record->payment_proof_disk) {
                    DB::afterCommit(fn () => Storage::disk($record->payment_proof_disk)->delete($record->payment_proof_path));
                }
            });
        } catch (QueryException $exception) {
            if (str_starts_with((string) $exception->getCode(), '23')) {
                throw ValidationException::withMessages(['record' => 'Data masih digunakan oleh transaksi atau data lain. Pulihkan atau hapus hubungan tersebut terlebih dahulu.']);
            }

            throw $exception;
        }
    }

    /** @return class-string<Model> */
    private function model(string $type): string
    {
        abort_unless(isset(self::TYPES[$type]), 404);

        return self::TYPES[$type];
    }
}
