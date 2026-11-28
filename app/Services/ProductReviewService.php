<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ProductReviewService
{
    /** @return Builder<OrderItem> */
    public function eligibleItems(?User $user = null, ?Product $product = null): Builder
    {
        return OrderItem::query()
            ->whereDoesntHave('testimonial', fn (Builder $review) => $review->withTrashed())
            ->whereHas('order', fn (Builder $order) => $order
                ->where('status', '!=', OrderStatus::Cancelled)
                ->when($user, fn (Builder $order) => $order->where('user_id', $user->id))
                ->whereHas('payment', fn (Builder $payment) => $payment->where('status', PaymentStatus::Completed)))
            ->when($product, fn (Builder $item) => $item->whereHas('variant', fn (Builder $variant) => $variant->where('product_id', $product->id)));
    }

    /** @return array<string, mixed> */
    public function forProduct(Product $product, ?User $user = null): array
    {
        $query = $this->approved()->whereHas('orderItem.variant', fn (Builder $variant) => $variant->where('product_id', $product->id));
        $summary = (clone $query)->selectRaw('COUNT(*) AS review_count, AVG(rating) AS average_rating')->first();

        return [
            'total' => (int) $summary->review_count,
            'average' => $summary->average_rating === null ? null : round((float) $summary->average_rating, 1),
            'data' => (clone $query)->latest()->limit(12)->get(['id', 'customer_name', 'rating', 'comment', 'created_at'])
                ->map(fn (Testimonial $review): array => [
                    'id' => $review->id, 'customer_name' => $review->customer_name, 'rating' => $review->rating,
                    'comment' => $review->comment, 'created_at' => $review->created_at?->toDateString(),
                ])->all(),
            'eligibleItems' => $user ? $this->eligibleItems($user, $product)->with('order:id,order_number')->latest('id')->limit(100)->get()
                ->map(fn (OrderItem $item): array => ['id' => $item->id, 'order_number' => $item->order->order_number, 'variant' => $item->variant_size.' / '.$item->variant_color])->all() : [],
        ];
    }

    /** @return array<int, array<string, mixed>> */
    public function latestApproved(): array
    {
        return $this->approved()->with('orderItem.variant.product:id,name,slug')
            ->whereHas('orderItem.variant.product', fn (Builder $product) => $product->where('is_active', true)
                ->whereHas('category', fn (Builder $category) => $category->where('is_active', true)))
            ->latest()->limit(6)->get()->map(fn (Testimonial $review): array => [
                'id' => $review->id, 'customer_name' => $review->customer_name,
                'rating' => $review->rating, 'comment' => $review->comment,
                'product_name' => $review->orderItem->product_name,
                'product_url' => route('shop.show', $review->orderItem->variant->product, absolute: false),
            ])->all();
    }

    /** @return Builder<Testimonial> */
    private function approved(): Builder
    {
        return Testimonial::query()->whereNotNull('approved_at')
            ->whereHas('orderItem.order', fn (Builder $order) => $order->where('status', '!=', OrderStatus::Cancelled)
                ->whereHas('payment', fn (Builder $payment) => $payment->where('status', PaymentStatus::Completed)));
    }

    /** @param array<string, mixed> $data */
    public function submit(User $user, OrderItem $item, array $data): Testimonial
    {
        return $this->createForItem($item->id, [...$data, 'customer_name' => $user->name], $user, false);
    }

    /** @param array<string, mixed> $data */
    public function transcribe(array $data): Testimonial
    {
        return $this->createForItem((int) $data['order_item_id'], $data, null, true);
    }

    /** @param array<string, mixed> $data */
    private function createForItem(int $id, array $data, ?User $owner, bool $approved): Testimonial
    {
        return DB::transaction(function () use ($id, $data, $owner, $approved): Testimonial {
            $item = OrderItem::query()->lockForUpdate()->findOrFail($id);
            if (! $this->eligibleItems($owner)->whereKey($id)->exists()) {
                throw ValidationException::withMessages(['order_item' => 'Pesanan harus lunas, tidak dibatalkan, dan belum memiliki ulasan.']);
            }
            $order = Order::query()->lockForUpdate()->findOrFail($item->order_id);
            $review = Testimonial::query()->create([
                'order_item_id' => $id, 'user_id' => $order->user_id, 'customer_name' => $data['customer_name'],
                'rating' => $data['rating'], 'comment' => $data['comment'], 'approved_at' => $approved ? now() : null,
            ]);
            if (! $order->items()->whereDoesntHave('testimonial', fn (Builder $reviews) => $reviews->withTrashed())->exists()) {
                $order->update(['testimonial_submitted_at' => now()]);
            }

            return $review;
        });
    }

    /** @return array<string, mixed> */
    public function adminIndex(): array
    {
        return [
            'reviews' => Testimonial::query()->with(['orderItem.order:id,order_number', 'orderItem.variant.product:id,name'])
                ->latest()->paginate(20)->withQueryString()->through(fn (Testimonial $review): array => $this->present($review)),
            'missingCount' => $this->eligibleItems()->count(),
        ];
    }

    /** @return array<string, mixed> */
    public function present(Testimonial $review): array
    {
        return [
            'id' => $review->id, 'customer_name' => $review->customer_name, 'rating' => $review->rating, 'comment' => $review->comment,
            'approved' => $review->approved_at !== null, 'created_at' => $review->created_at?->toDateString(),
            'product_name' => $review->orderItem?->product_name, 'order_number' => $review->orderItem?->order?->order_number,
        ];
    }

    /** @return array<int, array<string, mixed>> */
    public function formItems(): array
    {
        return $this->eligibleItems()->with(['order.customer:id,name', 'order:id,order_number,customer_id'])
            ->latest('id')->limit(100)->get()->map(fn (OrderItem $item): array => [
                'id' => $item->id, 'order_number' => $item->order->order_number, 'product_name' => $item->product_name,
                'variant' => $item->variant_size.' / '.$item->variant_color, 'customer_name' => $item->order->customer?->name ?? 'Pembeli',
            ])->all();
    }
}
