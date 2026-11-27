<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class AdminCustomerListTest extends TestCase
{
    use RefreshDatabase;

    public function test_superadmin_can_search_customers_and_see_only_their_order_counts(): void
    {
        $customer = User::factory()->create(['name' => 'Maya Putri', 'email' => 'maya@example.com']);
        Order::factory()->count(2)->create(['user_id' => $customer->id]);
        User::factory()->create(['name' => 'Other Customer']);
        User::factory()->admin()->create(['name' => 'Maya Admin']);
        $this->actingAs(User::factory()->superAdmin()->create())
            ->get(route('admin.users.index', ['type' => 'customer', 'search' => 'Maya']))
            ->assertOk()->assertInertia(fn (Assert $page) => $page->component('admin/users/Index')
            ->has('customers.data', 1)->where('customers.data.0.email', 'maya@example.com')
            ->where('customers.data.0.orders_count', 2)->where('filters.type', 'customer'));
    }

    public function test_customers_are_paginated_and_admins_remain_separate(): void
    {
        User::factory()->count(17)->create();
        User::factory()->admin()->create(['email' => 'ops@example.com']);
        $this->actingAs(User::factory()->superAdmin()->create())
            ->get(route('admin.users.index', ['type' => 'customer']))
            ->assertOk()->assertInertia(fn (Assert $page) => $page->has('customers.data', 15)->where('customers.total', 17));
        $this->get(route('admin.users.index', ['type' => 'admin', 'search' => 'ops@example.com']))
            ->assertOk()->assertInertia(fn (Assert $page) => $page->has('users', 1)->where('users.0.email', 'ops@example.com'));
    }

    public function test_customer_listing_preserves_superadmin_authorization(): void
    {
        $this->actingAs(User::factory()->admin()->create())
            ->get(route('admin.users.index', ['type' => 'customer']))->assertForbidden();
        $this->actingAs(User::factory()->create())
            ->get(route('admin.users.index', ['type' => 'customer']))->assertForbidden();
    }

    public function test_invalid_customer_filters_are_rejected(): void
    {
        $this->actingAs(User::factory()->superAdmin()->create())
            ->get(route('admin.users.index', ['type' => 'all', 'search' => str_repeat('x', 121)]))
            ->assertSessionHasErrors(['type', 'search']);
    }
}
