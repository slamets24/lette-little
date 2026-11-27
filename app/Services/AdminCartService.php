<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\CartItem;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class AdminCartService
{
    /** @return LengthAwarePaginator<int, array<string, mixed>> */
    public function carts(): LengthAwarePaginator
    {
        return Cart::query()->whereHas('items')->with(['user:id,name,email', 'items.variant.product.category'])
            ->orderByDesc('last_activity_at')->orderByDesc('id')->paginate(15)->withQueryString()
            ->through(function (Cart $cart): array {
                $items = $cart->items->map(fn (CartItem $item): array => [
                    'id' => $item->id, 'quantity' => $item->quantity, 'sku' => $item->variant?->sku,
                    'size' => $item->variant?->size, 'color' => $item->variant?->color,
                    'name' => $item->variant?->product?->name ?? 'Produk tidak tersedia',
                    'category' => $item->variant?->product?->category?->name,
                    'price' => $item->variant?->price ?? 0,
                    'line_total' => ($item->variant?->price ?? 0) * $item->quantity,
                ]);

                return [
                    'id' => $cart->id, 'owner_name' => $cart->user?->name ?? 'Tamu', 'owner_email' => $cart->user?->email,
                    'owner_type' => $cart->user_id ? 'customer' : 'guest', 'last_activity' => $cart->last_activity_at?->toISOString(),
                    'total_quantity' => (int) $items->sum('quantity'), 'total' => (int) $items->sum('line_total'), 'items' => $items,
                ];
            });
    }
}
