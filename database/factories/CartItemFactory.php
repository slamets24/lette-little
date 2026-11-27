<?php

namespace Database\Factories;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\OrderItem;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<CartItem> */
class CartItemFactory extends Factory
{
    public function definition(): array
    {
        return ['cart_id' => Cart::factory(), 'product_variant_id' => fn () => OrderItem::factory()->create()->product_variant_id, 'quantity' => 1];
    }
}
