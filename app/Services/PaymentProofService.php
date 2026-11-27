<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Enums\PaymentProvider;
use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Services\Order\OrderFulfillmentManager;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class PaymentProofService
{
    public function canAccess(Request $request, Order $order): bool
    {
        if ($request->user()) {
            return $order->user_id === $request->user()->id;
        }

        return in_array($order->id, $request->session()->get('completed_order_ids', []), true);
    }

    /** @return array<string, mixed> */
    public function present(Order $order, bool $canUpload = false): array
    {
        return [
            'uploaded_at' => $order->payment_proof_uploaded_at?->toISOString(),
            'rejection_reason' => $order->payment_proof_rejection_reason,
            'download_url' => $order->payment_proof_path ? route('orders.payment-proof.show', $order) : null,
            'can_upload' => $canUpload && $order->status === OrderStatus::PendingPayment && $order->payment?->provider === PaymentProvider::BankTransfer->value && $order->payment?->status === PaymentStatus::Pending,
        ];
    }

    public function upload(Order $order, UploadedFile $file): void
    {
        $disk = (string) config('filesystems.payment_proof_disk', 'local');
        $path = Storage::disk($disk)->putFile('payment-proofs', $file, ['visibility' => 'private']);
        if (! $path) {
            throw ValidationException::withMessages(['proof' => 'Bukti pembayaran belum tersimpan. Silakan coba lagi.']);
        }

        try {
            DB::transaction(function () use ($order, $disk, $path): void {
                $locked = Order::query()->lockForUpdate()->findOrFail($order->id);
                $this->assertPendingTransfer($locked);
                if ($locked->payment_proof_path && ! $locked->payment_proof_rejection_reason) {
                    throw ValidationException::withMessages(['proof' => 'Bukti pembayaran sedang diperiksa. Tunggu hasil pemeriksaan admin.']);
                }
                $oldDisk = $locked->payment_proof_disk;
                $oldPath = $locked->payment_proof_path;
                $locked->update([
                    'payment_proof_path' => $path, 'payment_proof_disk' => $disk,
                    'payment_proof_uploaded_at' => now(), 'payment_proof_rejection_reason' => null,
                ]);
                if ($oldPath) {
                    DB::afterCommit(fn () => Storage::disk($oldDisk ?: $disk)->delete($oldPath));
                }
            });
        } catch (Throwable $exception) {
            Storage::disk($disk)->delete($path);
            throw $exception;
        }
    }

    public function approve(Order $order, OrderFulfillmentManager $fulfillment): void
    {
        DB::transaction(function () use ($order, $fulfillment): void {
            $locked = Order::query()->lockForUpdate()->findOrFail($order->id);
            $this->assertPendingTransfer($locked);
            if (! $locked->payment_proof_path || $locked->payment_proof_rejection_reason) {
                throw ValidationException::withMessages(['proof' => 'Pelanggan perlu mengunggah bukti pembayaran yang dapat diperiksa.']);
            }
            $fulfillment->transition($locked, OrderStatus::Paid);
        });
    }

    public function reject(Order $order, string $reason): void
    {
        DB::transaction(function () use ($order, $reason): void {
            $locked = Order::query()->lockForUpdate()->findOrFail($order->id);
            $this->assertPendingTransfer($locked);
            if (! $locked->payment_proof_path) {
                throw ValidationException::withMessages(['proof' => 'Belum ada bukti pembayaran untuk diperiksa.']);
            }
            $locked->update(['payment_proof_rejection_reason' => $reason]);
        });
    }

    public function download(Order $order): StreamedResponse
    {
        abort_unless($order->payment_proof_path && $order->payment_proof_disk, 404);
        $disk = Storage::disk($order->payment_proof_disk);
        abort_unless($disk->exists($order->payment_proof_path), 404);

        return $disk->download($order->payment_proof_path, 'bukti-pembayaran-'.Str::slug($order->order_number).'.'.pathinfo($order->payment_proof_path, PATHINFO_EXTENSION), [
            'Cache-Control' => 'private, no-store', 'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    private function assertPendingTransfer(Order $order): void
    {
        $order->loadMissing('payment');
        if ($order->status !== OrderStatus::PendingPayment || $order->payment?->provider !== PaymentProvider::BankTransfer->value || $order->payment?->status !== PaymentStatus::Pending) {
            throw ValidationException::withMessages(['proof' => 'Bukti hanya dapat diproses untuk transfer bank yang menunggu pembayaran.']);
        }
    }
}
