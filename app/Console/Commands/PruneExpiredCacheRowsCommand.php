<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

/**
 * Delete expired rows from the database cache table.
 *
 * The database cache store removes an expired row only when its key is read
 * again, so keys that are never read again, such as retired public page
 * generations, would otherwise stay in the table forever.
 */
class PruneExpiredCacheRowsCommand extends Command
{
    private const DATABASE_DRIVER = 'database';

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'cache:prune-expired-rows';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Delete expired rows from the database cache table';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $store = (string) config('cache.default');
        $storeConfig = (array) config("cache.stores.{$store}");

        if (($storeConfig['driver'] ?? null) !== self::DATABASE_DRIVER) {
            $this->info("The {$store} cache store is not a database store; nothing to prune.");

            return self::SUCCESS;
        }

        $deleted = DB::connection($storeConfig['connection'] ?? null)
            ->table($storeConfig['table'])
            ->where('expiration', '<=', now()->getTimestamp())
            ->delete();

        $this->info(sprintf('Deleted %d expired cache row(s).', $deleted));

        return self::SUCCESS;
    }
}
