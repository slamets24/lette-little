<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Services\Order\OrderManager;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderNumberTest extends TestCase
{
    use RefreshDatabase;

    public function test_archived_order_numbers_are_not_reused(): void
    {
        $prefix = 'LL-'.now()->format('Ym');
        $archived = Order::factory()->create(['order_number' => $prefix.'-0001']);
        $archived->delete();

        $this->assertSame($prefix.'-0002', app(OrderManager::class)->generateOrderNumber());
    }
}
