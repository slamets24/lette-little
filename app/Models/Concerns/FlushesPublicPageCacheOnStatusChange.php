<?php

namespace App\Models\Concerns;

use App\Services\PublicPageCache;
use BackedEnum;
use Illuminate\Support\Facades\DB;

/**
 * Flush the public page cache, after the write is committed, when a change
 * can add or remove a review on the home page: the model enters or leaves
 * its home review status, or it is deleted or restored. The home page shows
 * only reviews whose order is not cancelled and whose payment is completed.
 */
trait FlushesPublicPageCacheOnStatusChange
{
    /**
     * The status whose entry or exit shows or hides the model's reviews.
     */
    abstract protected function homeReviewStatus(): BackedEnum;

    public static function bootFlushesPublicPageCacheOnStatusChange(): void
    {
        $flush = fn () => DB::afterCommit(fn () => app(PublicPageCache::class)->flush());

        static::updated(function (self $model) use ($flush): void {
            if ($model->statusChangeAffectsHomeReviews()) {
                $flush();
            }
        });
        static::deleted($flush);

        if (method_exists(static::class, 'restored')) {
            static::restored($flush);
        }
    }

    private function statusChangeAffectsHomeReviews(): bool
    {
        if (! $this->wasChanged('status')) {
            return false;
        }

        $status = $this->homeReviewStatus();

        return ($this->getOriginal('status') === $status) !== ($this->status === $status);
    }
}
