<?php

namespace Tests\Feature;

use Illuminate\Console\Scheduling\Event;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class PruneExpiredCacheRowsTest extends TestCase
{
    use RefreshDatabase;

    private const COMMAND = 'cache:prune-expired-rows';

    public function test_expired_rows_are_deleted_and_live_rows_are_kept(): void
    {
        config(['cache.default' => 'database']);
        DB::table('cache')->insert([
            ['key' => 'expired', 'value' => 'a', 'expiration' => now()->subMinute()->getTimestamp()],
            ['key' => 'live', 'value' => 'b', 'expiration' => now()->addHour()->getTimestamp()],
        ]);

        $this->artisan(self::COMMAND)->assertSuccessful();

        $this->assertSame(['live'], DB::table('cache')->pluck('key')->all());
    }

    public function test_other_cache_stores_are_left_alone(): void
    {
        config(['cache.default' => 'array']);
        DB::table('cache')->insert(['key' => 'expired', 'value' => 'a', 'expiration' => now()->subMinute()->getTimestamp()]);

        $this->artisan(self::COMMAND)->assertSuccessful();

        $this->assertSame(1, DB::table('cache')->count());
    }

    public function test_prune_runs_daily(): void
    {
        $event = collect($this->app->make(Schedule::class)->events())
            ->first(fn (Event $event): bool => str_contains($event->command ?? '', self::COMMAND));

        $this->assertNotNull($event);
        $this->assertSame('0 0 * * *', $event->expression);
    }
}
