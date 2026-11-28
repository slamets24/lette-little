<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Testimonial;
use App\Models\User;
use App\Services\ProductReviewService;
use App\Services\PublicPageCache;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class ProductReviewTest extends TestCase
{
    use RefreshDatabase;

    public function test_paid_purchaser_can_submit_one_review_for_an_order_item(): void
    {
        $user = User::factory()->create();
        $item = $this->paidItem($user);
        $this->actingAs($user)->post(route('reviews.store', $item), ['rating' => 4, 'comment' => 'Bahannya lembut dan ukurannya sesuai.'])
            ->assertRedirect()->assertSessionHasNoErrors();
        $review = Testimonial::query()->sole();
        $this->assertSame($user->id, $review->user_id);
        $this->assertNull($review->approved_at);
        $this->post(route('reviews.store', $item), ['rating' => 5, 'comment' => 'Percobaan ulasan kedua.'])->assertSessionHasErrors('order_item');
    }

    public function test_review_requires_owned_paid_non_cancelled_order(): void
    {
        $owner = User::factory()->create();
        $item = $this->paidItem($owner);
        $payload = ['rating' => 5, 'comment' => 'Kualitas produk sesuai harapan.'];
        $this->actingAs(User::factory()->create())->post(route('reviews.store', $item), $payload)->assertForbidden();
        $item->order->payment->update(['status' => PaymentStatus::Pending]);
        $this->actingAs($owner)->post(route('reviews.store', $item), $payload)->assertSessionHasErrors('order_item');
        $item->order->payment->update(['status' => PaymentStatus::Completed]);
        $item->order->update(['status' => OrderStatus::Cancelled]);
        $this->post(route('reviews.store', $item), $payload)->assertSessionHasErrors('order_item');
        $this->assertDatabaseCount('testimonials', 0);
    }

    public function test_only_approved_reviews_are_public_and_deleting_hides_them(): void
    {
        $item = $this->paidItem(User::factory()->create());
        $review = Testimonial::factory()->for($item, 'orderItem')->create(['approved_at' => null]);
        $product = $item->variant->product;
        $service = app(ProductReviewService::class);
        $this->assertSame(0, $service->forProduct($product)['total']);
        $this->actingAs(User::factory()->admin()->create())->post(route('admin.reviews.approve', $review))->assertRedirect();
        $this->assertSame(1, $service->forProduct($product)['total']);
        $this->get(route('shop.show', $product))->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('Product')
                ->where('reviews.total', 1)->where('reviews.data.0.id', $review->id));
        $this->delete(route('admin.reviews.destroy', $review))->assertForbidden();
        $this->actingAs(User::factory()->superAdmin()->create())->delete(route('admin.reviews.destroy', $review))->assertRedirect();
        $this->assertSoftDeleted($review);
        $this->assertSame(0, $service->forProduct($product)['total']);
    }

    public function test_admin_transcription_requires_a_real_customer_review_and_unique_paid_item(): void
    {
        $item = $this->paidItem(User::factory()->create());
        $payload = ['order_item_id' => $item->id, 'customer_name' => 'Pembeli', 'rating' => 4, 'comment' => 'Ulasan pelanggan dari pesan layanan.'];
        $this->actingAs(User::factory()->superAdmin()->create())->post(route('admin.reviews.store'), $payload)->assertSessionHasErrors('customer_confirmed');
        $this->post(route('admin.reviews.store'), [...$payload, 'customer_confirmed' => true])->assertRedirect();
        $this->assertDatabaseCount('testimonials', 1);
        $this->post(route('admin.reviews.store'), [...$payload, 'customer_confirmed' => true])->assertSessionHasErrors('order_item');
    }

    public function test_homepage_uses_only_real_approved_reviews_of_paid_orders(): void
    {
        $item = $this->paidItem(User::factory()->create());
        $review = Testimonial::factory()->for($item, 'orderItem')->create(['approved_at' => now()]);
        Testimonial::factory()->create(['approved_at' => now()]);
        $this->get(route('home'))->assertOk()->assertInertia(fn (Assert $page) => $page->component('Welcome')
            ->has('approvedReviews', 1)->where('approvedReviews.0.id', $review->id));
    }

    public function test_cancelling_a_reviewed_order_hides_its_review_on_the_cached_home_page(): void
    {
        $item = $this->paidItem(User::factory()->create());
        Testimonial::factory()->for($item, 'orderItem')->create(['approved_at' => now()]);
        $this->get(route('home'))->assertInertia(fn (Assert $page) => $page->has('approvedReviews', 1));

        $item->order->update(['status' => OrderStatus::Cancelled]);

        $this->get(route('home'))->assertInertia(fn (Assert $page) => $page->has('approvedReviews', 0));
    }

    public function test_a_payment_that_stops_being_completed_hides_its_review_on_the_cached_home_page(): void
    {
        $item = $this->paidItem(User::factory()->create());
        Testimonial::factory()->for($item, 'orderItem')->create(['approved_at' => now()]);
        $this->get(route('home'))->assertInertia(fn (Assert $page) => $page->has('approvedReviews', 1));

        $item->order->payment->update(['status' => PaymentStatus::Pending]);

        $this->get(route('home'))->assertInertia(fn (Assert $page) => $page->has('approvedReviews', 0));
    }

    public function test_order_changes_other_than_status_keep_the_home_page_cache(): void
    {
        $item = $this->paidItem(User::factory()->create());
        $this->get(route('home'))->assertInertia(fn (Assert $page) => $page->has('approvedReviews', 0));
        Testimonial::withoutEvents(fn () => Testimonial::factory()->for($item, 'orderItem')->create(['approved_at' => now()]));

        $item->order->update(['notes' => 'Tolong bungkus kado.']);

        $this->get(route('home'))->assertInertia(fn (Assert $page) => $page->has('approvedReviews', 0));
    }

    public function test_order_status_changes_that_keep_reviews_visible_do_not_flush_the_cache(): void
    {
        $order = Order::factory()->create(['status' => OrderStatus::Packed]);
        $cache = $this->spy(PublicPageCache::class);

        $order->update(['status' => OrderStatus::Shipped]);

        $cache->shouldNotHaveReceived('flush');
    }

    public function test_cancelling_an_order_flushes_the_cache(): void
    {
        $order = Order::factory()->create(['status' => OrderStatus::Shipped]);
        $cache = $this->spy(PublicPageCache::class);

        $order->update(['status' => OrderStatus::Cancelled]);

        $cache->shouldHaveReceived('flush')->once();
    }

    public function test_payment_status_changes_flush_only_when_entering_or_leaving_completed(): void
    {
        $payment = Payment::factory()->for(Order::factory())->create(['status' => PaymentStatus::Pending]);
        $cache = $this->spy(PublicPageCache::class);

        $payment->update(['status' => PaymentStatus::Failed]);
        $cache->shouldNotHaveReceived('flush');

        $payment->update(['status' => PaymentStatus::Completed]);
        $cache->shouldHaveReceived('flush')->once();
    }

    public function test_restoring_a_deleted_order_shows_its_review_on_the_cached_home_page_again(): void
    {
        $item = $this->paidItem(User::factory()->create());
        Testimonial::factory()->for($item, 'orderItem')->create(['approved_at' => now()]);
        $item->order->delete();
        $this->get(route('home'))->assertInertia(fn (Assert $page) => $page->has('approvedReviews', 0));

        Order::withTrashed()->findOrFail($item->order_id)->restore();

        $this->get(route('home'))->assertInertia(fn (Assert $page) => $page->has('approvedReviews', 1));
    }

    public function test_cached_home_reviews_link_to_a_relative_product_path(): void
    {
        $item = $this->paidItem(User::factory()->create());
        Testimonial::factory()->for($item, 'orderItem')->create(['approved_at' => now()]);
        $this->withHeaders(['X-Forwarded-Host' => 'evil.example'])->get('http://lette.wasmer.app/')->assertOk();

        $response = $this->get('https://www.lettelittle.com/');

        $response->assertInertia(fn (Assert $page) => $page->where('approvedReviews.0.product_url', '/shop/'.$item->variant->product->slug));
        $this->assertStringNotContainsString('evil.example', (string) $response->getContent());
        $this->assertStringNotContainsString('lette.wasmer.app', (string) $response->getContent());
    }

    private function paidItem(User $user): OrderItem
    {
        $order = Order::factory()->create(['user_id' => $user->id, 'status' => OrderStatus::Completed]);
        Payment::factory()->for($order)->create(['status' => PaymentStatus::Completed]);

        return OrderItem::factory()->for($order)->create();
    }
}
