<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class EventPromoFactory extends Factory
{
    public function definition(): array
    {
        return ['name' => fake()->words(3, true), 'is_active' => true, 'schedule_mode' => 'always', 'discount_enabled' => true, 'discount_percent' => 10, 'discount_scope' => 'all', 'selected_product_ids' => [], 'popup_enabled' => false, 'popup_version' => 1];
    }
}
