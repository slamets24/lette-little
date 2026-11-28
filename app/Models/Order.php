<?php

namespace App\Models;

use App\Enums\OrderStatus;
use App\Models\Concerns\FlushesPublicPageCacheOnStatusChange;
use BackedEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    use FlushesPublicPageCacheOnStatusChange, HasFactory, SoftDeletes;

    /**
     * @var list<string>
     */
    protected $fillable = ['order_number', 'user_id', 'customer_id', 'address_id', 'subtotal', 'shipping_cost', 'total', 'discount_total', 'promo_name', 'notes', 'courier', 'tracking_number', 'status', 'testimonial_submitted_at', 'shipping_details', 'biteship_order_id', 'shipping_status', 'payment_proof_path', 'payment_proof_disk', 'payment_proof_uploaded_at', 'payment_proof_rejection_reason'];

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsTo<Customer, $this>
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * @return BelongsTo<Address, $this>
     */
    public function address(): BelongsTo
    {
        return $this->belongsTo(Address::class);
    }

    /**
     * @return HasMany<OrderItem, $this>
     */
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * @return HasOne<Payment, $this>
     */
    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class);
    }

    /**
     * Use order numbers in customer order URLs.
     */
    public function getRouteKeyName(): string
    {
        return 'order_number';
    }

    protected function homeReviewStatus(): BackedEnum
    {
        return OrderStatus::Cancelled;
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'subtotal' => 'integer',
            'shipping_cost' => 'integer',
            'total' => 'integer',
            'discount_total' => 'integer',
            'testimonial_submitted_at' => 'datetime',
            'shipping_details' => 'array',
            'payment_proof_uploaded_at' => 'datetime',
            'status' => OrderStatus::class,
        ];
    }
}
