<?php

namespace App\Models\Concerns;

use App\Services\PublicPageCache;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

/**
 * Flush the public page cache when the model's status changes or the model
 * is deleted, after the write is committed. The home page shows only reviews
 * whose order is paid and not cancelled, so those changes must reach it.
 */
trait FlushesPublicPageCacheOnStatusChange
{
    public static function bootFlushesPublicPageCacheOnStatusChange(): void
    {
        $flush = fn () => DB::afterCommit(fn () => app(PublicPageCache::class)->flush());

        static::updated(function (Model $model) use ($flush): void {
            if ($model->wasChanged('status')) {
                $flush();
            }
        });
        static::deleted($flush);
    }
}
