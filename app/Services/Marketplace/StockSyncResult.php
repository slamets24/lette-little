<?php

namespace App\Services\Marketplace;

final readonly class StockSyncResult
{
    /**
     * @param  list<int>  $syncedMappingIds
     * @param  list<int>  $failedMappingIds
     */
    public function __construct(
        public array $syncedMappingIds = [],
        public array $failedMappingIds = [],
    ) {}

    public function hasFailures(): bool
    {
        return $this->failedMappingIds !== [];
    }
}
