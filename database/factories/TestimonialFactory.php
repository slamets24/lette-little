<?php

namespace Database\Factories;

use App\Models\OrderItem;
use App\Models\Testimonial;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Testimonial> */
class TestimonialFactory extends Factory
{
    public function definition(): array
    {
        return ['order_item_id' => OrderItem::factory(), 'customer_name' => fake()->name(), 'rating' => 4, 'comment' => fake()->sentence(12), 'approved_at' => null];
    }
}
