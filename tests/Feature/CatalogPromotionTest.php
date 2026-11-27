<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Collection;
use App\Models\EventPromo;
use App\Models\Order;
use App\Models\Product;
use App\Models\Promo;
use App\Models\StoreContentSetting;
use App\Models\User;
use App\Services\Promotions\PromotionCalculator;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class CatalogPromotionTest extends TestCase
{
    use RefreshDatabase;

    public function test_category_hierarchy_rejects_cycles_and_used_categories_cannot_be_deleted(): void
    {
        $admin = User::factory()->superAdmin()->create();
        $parent = Category::factory()->create();
        $child = Category::factory()->create(['parent_id' => $parent->id]);
        $this->actingAs($admin)->patch(route('admin.categories.update', $parent), [
            'name' => $parent->name, 'slug' => $parent->slug, 'parent_id' => $child->id, 'is_active' => true, 'sort_order' => 0,
        ])->assertSessionHasErrors('parent_id');
        $this->delete(route('admin.categories.destroy', $parent))->assertSessionHasErrors('category');
        $this->assertNotSoftDeleted($parent);
    }

    public function test_collection_assignment_is_ordered_and_visible_in_storefront(): void
    {
        $first = Product::factory()->create();
        $second = Product::factory()->create();
        $this->actingAs(User::factory()->admin()->create())->post(route('admin.collections.store'), [
            'name' => 'Koleksi Hari Raya', 'slug' => '', 'is_active' => true, 'sort_order' => 1, 'product_ids' => [$second->id, $first->id],
        ])->assertSessionHasNoErrors();
        $collection = Collection::query()->firstOrFail();
        $this->assertSame([$second->id, $first->id], $collection->products->modelKeys());
        $this->get(route('shop', ['collection' => $collection->slug]))->assertInertia(fn (Assert $page) => $page
            ->has('products', 2)->where('filters.collection', $collection->slug));
        $collection->update(['is_active' => false]);
        $this->get(route('shop', ['collection' => $collection->slug]))->assertNotFound();
    }

    public function test_only_superadmins_can_move_catalog_records_to_restore(): void
    {
        $collection = Collection::factory()->create();
        $this->actingAs(User::factory()->admin()->create())->delete(route('admin.collections.destroy', $collection))->assertForbidden();
        $this->actingAs(User::factory()->superAdmin()->create())->delete(route('admin.collections.destroy', $collection))->assertRedirect();
        $this->assertSoftDeleted($collection);
    }

    public function test_event_priority_schedule_and_product_scope_affect_prices(): void
    {
        $this->travelTo(now()->setTimezone('Asia/Jakarta')->setDate(2026, 11, 23)->setTime(10, 0));
        $product = Product::factory()->create(['discount_percent' => 5]);
        $other = Product::factory()->create();
        EventPromo::factory()->create(['schedule_mode' => 'always', 'discount_percent' => 10]);
        EventPromo::factory()->create(['schedule_mode' => 'weekday', 'weekday' => 1, 'discount_percent' => 20]);
        $event = EventPromo::factory()->create([
            'schedule_mode' => 'daterange', 'starts_at' => '2026-11-23', 'ends_at' => '2026-11-24',
            'discount_percent' => 25, 'discount_scope' => 'products', 'selected_product_ids' => [$product->id],
        ]);
        $prices = app(PromotionCalculator::class);
        $this->assertSame(75000, $prices->unitPrice($product, 100000));
        $this->assertSame(100000, $prices->unitPrice($other, 100000));
        $event->update(['starts_at' => '2026-11-24']);
        $this->assertSame(80000, $prices->unitPrice($product, 100000));
        $event->update(['starts_at' => '2026-11-20', 'ends_at' => '2026-11-22']);
        $this->assertSame(80000, $prices->unitPrice($product, 100000));
    }

    public function test_buy_get_uses_cheapest_eligible_units_and_same_sku_does_not_mix_variants(): void
    {
        $promo = Promo::factory()->create(['type' => 'bxgy', 'buy_qty' => 2, 'free_qty' => 1]);
        $lines = [
            ['product_id' => 1, 'category_id' => 1, 'variant_id' => 1, 'quantity' => 2, 'unit_price' => 100000],
            ['product_id' => 2, 'category_id' => 1, 'variant_id' => 2, 'quantity' => 1, 'unit_price' => 60000],
        ];
        $prices = app(PromotionCalculator::class);
        $this->assertSame(60000, $prices->cartDiscount($lines)['discount']);
        $promo->update(['free_pick' => 'same_sku']);
        $this->assertSame(0, $prices->cartDiscount($lines)['discount']);
        $lines[0]['quantity'] = 3;
        $this->assertSame(100000, $prices->cartDiscount($lines)['discount']);
    }

    public function test_bundle_requires_every_component_and_overlapping_promos_do_not_reuse_units(): void
    {
        Promo::factory()->create(['type' => 'bundle', 'package_price' => 120000, 'components' => [
            ['product_id' => 1, 'quantity' => 1], ['product_id' => 2, 'quantity' => 2],
        ]]);
        $lines = [
            ['product_id' => 1, 'category_id' => 1, 'variant_id' => 1, 'quantity' => 2, 'unit_price' => 100000],
            ['product_id' => 2, 'category_id' => 1, 'variant_id' => 2, 'quantity' => 4, 'unit_price' => 50000],
        ];
        $prices = app(PromotionCalculator::class);
        $this->assertSame(160000, $prices->cartDiscount($lines)['discount']);
        $this->assertSame(0, $prices->cartDiscount([$lines[0]])['discount']);
        Promo::factory()->create(['buy_qty' => 1, 'free_qty' => 1]);
        $this->assertSame(160000, $prices->cartDiscount($lines)['discount']);
    }

    public function test_checkout_recalculates_event_and_cart_discount_and_preserves_payment_total(): void
    {
        Mail::fake();
        $product = Product::factory()->create();
        $variant = $product->variants()->create([
            'sku' => 'PROMO-TEST', 'size' => 'M', 'color' => 'Krem', 'price' => 100000, 'stock' => 10, 'is_active' => true,
        ]);
        EventPromo::factory()->create(['discount_percent' => 10]);
        Promo::factory()->create(['buy_qty' => 2, 'free_qty' => 1]);
        $this->actingAs(User::factory()->create())->post(route('cart.items.store'), ['product_variant_id' => $variant->id, 'quantity' => 3]);
        $this->get(route('checkout'))->assertInertia(fn (Assert $page) => $page
            ->where('cart.subtotal', 270000)->where('cart.discount', 90000)->where('cart.total', 180000));
        $this->post(route('checkout.store'), [
            'name' => 'Pembeli', 'email' => 'pembeli@example.com', 'phone' => '081234567890',
            'address_line_1' => 'Jl. Mawar 1', 'city' => 'Bandung', 'province' => 'Jawa Barat',
            'postal_code' => '40111', 'country' => 'ID', 'payment_method' => 'bank_transfer',
        ])->assertSessionHasNoErrors();
        $order = Order::query()->firstOrFail();
        $this->assertSame(270000, $order->subtotal);
        $this->assertSame(90000, $order->discount_total);
        $this->assertSame(180000, $order->total);
        $this->assertSame(180000, $order->payment->amount);
        $this->assertSame(90000, $order->items->first()->unit_price);
        $this->assertSame(7, $variant->fresh()->stock);
    }

    public function test_invalid_promo_targets_dates_and_discounts_are_rejected(): void
    {
        $this->actingAs(User::factory()->admin()->create())->post(route('admin.promos.store'), [
            'name' => 'Promo', 'type' => 'bxgy', 'scope' => 'products', 'buy_qty' => 0,
            'free_qty' => 1, 'free_pick' => 'cheapest', 'is_active' => true, 'target_ids' => [9999],
        ])->assertSessionHasErrors(['buy_qty', 'target_ids.0']);
        $this->post(route('admin.promos.events.store'), [
            'name' => 'Event', 'is_active' => true, 'schedule_mode' => 'daterange',
            'starts_at' => '2026-11-24', 'ends_at' => '2026-11-23', 'discount_enabled' => true,
            'discount_percent' => 101, 'discount_scope' => 'all', 'popup_enabled' => false,
        ])->assertSessionHasErrors(['ends_at', 'discount_percent']);
    }

    public function test_catalog_admin_pages_require_admin_access(): void
    {
        foreach (['categories', 'collections', 'promos'] as $section) {
            $this->get(route('admin.'.$section.'.index'))->assertRedirect(route('login'));
        }
        $this->actingAs(User::factory()->create());
        foreach (['categories', 'collections', 'promos'] as $section) {
            $this->get(route('admin.'.$section.'.index'))->assertForbidden();
        }
        $this->actingAs(User::factory()->admin()->create());
        foreach (['categories', 'collections', 'promos'] as $section) {
            $this->get(route('admin.'.$section.'.index'))->assertOk();
            $this->get(route('admin.'.$section.'.create'))->assertOk();
        }
        $this->get(route('admin.promos.events.create'))->assertOk();
    }

    public function test_category_images_and_size_charts_are_saved_and_removable(): void
    {
        Storage::fake('public');
        $image = fn () => UploadedFile::fake()->createWithContent('gambar.png', base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+jRZkAAAAASUVORK5CYII='));
        $this->actingAs(User::factory()->admin()->create())->post(route('admin.categories.store'), [
            'name' => 'Baju Bayi', 'slug' => '', 'sort_order' => 1, 'is_active' => true,
            'image' => $image(), 'size_chart' => $image(),
        ])->assertSessionHasNoErrors();
        $category = Category::query()->where('slug', 'baju-bayi')->firstOrFail();
        Storage::disk('public')->assertExists([$category->image_path, $category->size_chart_path]);
        $this->patch(route('admin.categories.update', $category), [
            'name' => $category->name, 'slug' => $category->slug, 'sort_order' => 2,
            'is_active' => false, 'remove_image' => true, 'remove_size_chart' => true,
        ])->assertSessionHasNoErrors();
        $this->assertNull($category->fresh()->image_path);
        $this->assertNull($category->fresh()->size_chart_path);
    }

    public function test_event_copy_is_inactive_and_can_be_edited_toggled_and_restored(): void
    {
        $event = EventPromo::factory()->create();
        $this->actingAs(User::factory()->admin()->create())->post(route('admin.promos.events.duplicate', $event))
            ->assertRedirect();
        $copy = EventPromo::query()->whereKeyNot($event->id)->firstOrFail();
        $this->assertFalse($copy->is_active);
        $this->get(route('admin.promos.events.edit', $copy))->assertOk();
        $this->patch(route('admin.promos.events.update', $copy), [
            'name' => 'Event baru', 'is_active' => false, 'schedule_mode' => 'weekday', 'weekday' => 5,
            'discount_enabled' => true, 'discount_percent' => 12.5, 'discount_scope' => 'all', 'popup_enabled' => false,
        ])->assertSessionHasNoErrors();
        $this->patch(route('admin.promos.events.toggle', $copy))->assertSessionHasNoErrors();
        $this->assertTrue($copy->fresh()->is_active);
        $this->actingAs(User::factory()->superAdmin()->create())->delete(route('admin.promos.events.destroy', $copy))->assertRedirect();
        $this->assertSoftDeleted($copy);
        $copy->refresh()->restore();
        $this->assertNotSoftDeleted($copy);
    }

    public function test_bundles_and_buy_get_promos_stack_only_on_remaining_units(): void
    {
        Promo::factory()->create(['name' => 'Paket', 'type' => 'bundle', 'package_price' => 120000, 'components' => [
            ['product_id' => 1, 'quantity' => 1], ['product_id' => 2, 'quantity' => 1],
        ]]);
        Promo::factory()->create(['name' => 'Gratis', 'buy_qty' => 2, 'free_qty' => 1]);
        Promo::factory()->create(['name' => 'Tidak boleh mengulang', 'buy_qty' => 1, 'free_qty' => 1]);
        $quote = app(PromotionCalculator::class)->cartDiscount([
            ['product_id' => 1, 'category_id' => 1, 'variant_id' => 1, 'quantity' => 1, 'unit_price' => 100000],
            ['product_id' => 2, 'category_id' => 1, 'variant_id' => 2, 'quantity' => 4, 'unit_price' => 50000],
        ]);
        $this->assertSame(80000, $quote['discount']);
        $this->assertSame('Paket, Gratis', $quote['promo_name']);
    }

    public function test_shop_price_filter_uses_discounted_price_and_deleted_cart_products_are_removed(): void
    {
        $product = Product::factory()->create(['discount_percent' => 20]);
        $variant = $product->variants()->create(['sku' => 'FILTER-PROMO', 'size' => 'M', 'color' => 'Krem', 'price' => 100000, 'stock' => 3, 'is_active' => true]);
        $this->get(route('shop', ['max_price' => 85000]))->assertInertia(fn (Assert $page) => $page->has('products', 1)->where('products.0.price', 80000));
        $this->get(route('shop', ['min_price' => 85000]))->assertInertia(fn (Assert $page) => $page->has('products', 0));
        $this->actingAs(User::factory()->create())->post(route('cart.items.store'), ['product_variant_id' => $variant->id, 'quantity' => 1]);
        $product->delete();
        $this->get(route('cart'))->assertOk()->assertInertia(fn (Assert $page) => $page->where('cart.count', 0));
        $this->post(route('cart.items.store'), ['product_variant_id' => $variant->id, 'quantity' => 1])->assertSessionHasErrors('product_variant_id');
    }

    public function test_weekday_settings_are_used_only_before_any_event_is_configured(): void
    {
        $this->travelTo(now()->setTimezone('Asia/Jakarta')->setDate(2026, 11, 23)->setTime(10, 0));
        StoreContentSetting::query()->create(['key' => 'weekday_sale', 'value' => ['enabled' => true, 'schedule_mode' => 'always', 'percent' => 15]]);
        $product = Product::factory()->create();
        $prices = app(PromotionCalculator::class);
        $this->assertSame(85000, $prices->unitPrice($product, 100000));
        EventPromo::factory()->create(['is_active' => false]);
        $this->assertSame(100000, $prices->unitPrice($product, 100000));
    }
}
