<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class DashboardPeriodTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_uses_the_selected_period_for_the_summary_and_chart(): void
    {
        $this->travelTo(now()->startOfDay()->addHours(12));
        $this->actingAs(User::factory()->admin()->create());
        foreach ([0, 20, 45] as $daysAgo) {
            Order::factory()->create([
                'status' => OrderStatus::PendingPayment,
                'created_at' => now()->subDays($daysAgo),
                'updated_at' => now()->subDays($daysAgo),
            ]);
        }

        foreach ([7 => '1', 30 => '2'] as $range => $count) {
            $this->get(route('dashboard', ['range' => $range]))
                ->assertOk()
                ->assertInertia(fn (Assert $page) => $page
                    ->component('Dashboard')
                    ->where('range', $range)
                    ->where('kpiStats.orders.value', $count)
                    ->has('series', $range)
                    ->has('pipeline.stages', 5)
                    ->where('pipeline.stages.1.href', route('admin.orders.index', ['status' => 'paid']))
                );
        }
    }

    public function test_unsupported_dashboard_period_falls_back_to_seven_days(): void
    {
        $this->actingAs(User::factory()->admin()->create())
            ->get(route('dashboard', ['range' => 1000]))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->where('range', 7)
                ->has('series', 7)
            );
    }
}
