<?php

namespace App\Models;

use App\Models\Concerns\FlushesPublicPageCache;
use Database\Factories\TestimonialFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Testimonial extends Model
{
    /** @use HasFactory<TestimonialFactory> */
    use FlushesPublicPageCache, HasFactory, SoftDeletes;

    protected $fillable = ['order_item_id', 'user_id', 'customer_name', 'rating', 'comment', 'approved_at'];

    /** @return BelongsTo<OrderItem, $this> */
    public function orderItem(): BelongsTo
    {
        return $this->belongsTo(OrderItem::class);
    }

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    protected function casts(): array
    {
        return ['rating' => 'integer', 'approved_at' => 'datetime'];
    }
}
