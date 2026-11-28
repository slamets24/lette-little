<?php

namespace App\Models;

use App\Enums\PaymentStatus;
use App\Models\Concerns\FlushesPublicPageCacheOnStatusChange;
use BackedEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    use FlushesPublicPageCacheOnStatusChange, HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = ['order_id', 'provider', 'status', 'amount', 'external_reference', 'raw_payload', 'settled_at'];

    /**
     * @return BelongsTo<Order, $this>
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    protected function homeReviewStatus(): BackedEnum
    {
        return PaymentStatus::Completed;
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'amount' => 'integer',
            'raw_payload' => 'array',
            'settled_at' => 'datetime',
            'status' => PaymentStatus::class,
        ];
    }
}
