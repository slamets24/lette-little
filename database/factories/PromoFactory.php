<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class PromoFactory extends Factory
{
    public function definition(): array
    {
        return ['name' => fake()->words(3, true), 'type' => 'bxgy', 'is_active' => true, 'scope' => 'all', 'buy_qty' => 2, 'free_qty' => 1, 'free_pick' => 'cheapest', 'target_ids' => [], 'components' => []];
    }
}
