<?php

namespace App\Http\Controllers;

use App\Http\Requests\ShippingRateRequest;
use App\Services\Cart\CartManager;
use App\Services\Shipping\BiteshipService;
use Illuminate\Http\JsonResponse;

class ShippingRateController extends Controller
{
    public function __invoke(ShippingRateRequest $request, CartManager $carts, BiteshipService $biteship): JsonResponse
    {
        $cart = $carts->resolve($request);
        abort_unless($cart && $cart->items()->exists(), 422, 'Keranjang masih kosong.');
        $carts->sync($cart);
        $payload = $carts->present($cart);
        abort_unless($payload['count'] > 0, 422, 'Keranjang tidak berisi produk yang tersedia.');

        return response()->json(['rates' => $biteship->ratesForCart($cart->items, $request->validated('postal_code'), max(0, (int) ($payload['total'] ?? $payload['subtotal'])))]);
    }
}
