<?php

namespace App\Models\Concerns;

use App\Services\PublicPageCache;
use Illuminate\Support\Facades\DB;

/**
 * Flush the public page cache after the model is written and committed.
 */
trait FlushesPublicPageCache
{
    public static function bootFlushesPublicPageCache(): void
    {
        $flush = fn () => DB::afterCommit(fn () => app(PublicPageCache::class)->flush());

        static::created($flush);
        static::updated($flush);
        static::deleted($flush);
    }
}
