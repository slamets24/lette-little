<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreShipmentRequest;
use App\Http\Requests\Admin\UpdateWaybillRequest;
use App\Models\Order;
use App\Services\Shipping\BiteshipService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderShippingController extends Controller
{
    public function store(StoreShipmentRequest $request, Order $order, BiteshipService $biteship): RedirectResponse
    {
        $biteship->createShipment($order, $request->validated());

        return to_route('admin.orders.show', $order)->with('toast', ['type' => 'success', 'message' => 'Pengiriman Biteship berhasil dibuat.']);
    }

    public function label(Order $order): View
    {
        abort_unless(filled($order->tracking_number), 404);

        return view('shipping.label', ['order' => $order->load(['customer', 'address', 'items'])]);
    }

    public function waybill(UpdateWaybillRequest $request, Order $order): RedirectResponse
    {
        DB::transaction(function () use ($request, $order): void {
            $locked = Order::query()->lockForUpdate()->findOrFail($order->id);
            if ($locked->payment?->status !== PaymentStatus::Completed || ! in_array($locked->status, [OrderStatus::Paid, OrderStatus::Packed, OrderStatus::Shipped], true)) {
                throw ValidationException::withMessages(['tracking_number' => 'Resi hanya dapat diubah pada pesanan lunas yang belum selesai.']);
            }
            $locked->forceFill($request->validated())->save();
        });

        return to_route('admin.orders.show', $order)->with('toast', ['type' => 'success', 'message' => 'Nomor resi berhasil disimpan.']);
    }

    public function officialLabel(Order $order, BiteshipService $biteship): RedirectResponse
    {
        abort_unless(filled($order->biteship_order_id), 404);
        try {
            return redirect()->away($biteship->officialLabelUrl($order));
        } catch (ValidationException) {
            return to_route('admin.orders.show', $order)->withErrors(['shipping_label' => 'Label resmi belum dapat diunduh. Periksa akses Shipping Label API di akun Biteship; fitur ini memerlukan paket Grow atau lebih tinggi.']);
        }
    }
}
