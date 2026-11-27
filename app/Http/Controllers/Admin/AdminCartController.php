<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\CartItem;
use App\Services\AdminCartService;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class AdminCartController extends Controller
{
    public function index(AdminCartService $carts): Response
    {
        return Inertia::render('admin/carts/Index', [
            'carts' => $carts->carts(), 'totalQuantity' => (int) CartItem::query()->sum('quantity'),
            'cartCount' => Cart::query()->whereHas('items')->count(),
        ]);
    }

    public function destroy(CartItem $cartItem): RedirectResponse
    {
        $cartItem->delete();

        return back()->with('success', 'Produk dihapus dari keranjang.');
    }
}
