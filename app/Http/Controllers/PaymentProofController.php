<?php

namespace App\Http\Controllers;

use App\Http\Requests\Admin\RejectPaymentProofRequest;
use App\Http\Requests\StorePaymentProofRequest;
use App\Models\Order;
use App\Services\Order\OrderFulfillmentManager;
use App\Services\PaymentProofService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PaymentProofController extends Controller
{
    public function store(StorePaymentProofRequest $request, Order $order, PaymentProofService $proofs): RedirectResponse
    {
        $proofs->upload($order, $request->file('proof'));

        return back()->with('success', 'Bukti pembayaran terkirim dan menunggu pemeriksaan admin.');
    }

    public function show(Request $request, Order $order, PaymentProofService $proofs): StreamedResponse
    {
        abort_unless($request->user()?->isAdmin() || $proofs->canAccess($request, $order), 404);

        return $proofs->download($order);
    }

    public function approve(Order $order, PaymentProofService $proofs, OrderFulfillmentManager $fulfillment): RedirectResponse
    {
        $proofs->approve($order, $fulfillment);

        return back()->with('success', 'Pembayaran disetujui dan pesanan ditandai lunas.');
    }

    public function reject(RejectPaymentProofRequest $request, Order $order, PaymentProofService $proofs): RedirectResponse
    {
        $proofs->reject($order, $request->validated('reason'));

        return back()->with('success', 'Bukti ditolak. Pelanggan dapat mengunggah ulang.');
    }
}
