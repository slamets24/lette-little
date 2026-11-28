<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Collection;
use App\Models\EventPromo;
use App\Models\Product;
use App\Models\StoreContentSetting;
use App\Services\PublicPageCache;
use Database\Seeders\CatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class PublicPageCacheTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(CatalogSeeder::class);
    }

    public function test_shop_listing_is_served_from_the_cache(): void
    {
        $this->get(route('shop'))->assertOk();

        DB::table('products')->where('slug', 'cloud-dress')->update(['name' => 'Renamed Without Events']);

        $this->assertContains('Cloud Dress', $this->productNames($this->get(route('shop'))));
    }

    public function test_filtered_listings_are_not_cached(): void
    {
        $this->get(route('shop', ['q' => 'dress']))->assertOk();

        DB::table('products')->where('slug', 'cloud-dress')->update(['name' => 'Cloud Dress Renamed']);

        $this->assertContains('Cloud Dress Renamed', $this->productNames($this->get(route('shop', ['q' => 'dress']))));
    }

    public function test_updating_a_product_refreshes_the_shop_and_home_pages(): void
    {
        $this->get(route('shop'))->assertOk();
        $this->get(route('home'))->assertOk();

        Product::query()->where('slug', 'cloud-dress')->firstOrFail()->update(['name' => 'Cloud Dress Two', 'is_featured' => true]);

        $this->assertContains('Cloud Dress Two', $this->productNames($this->get(route('shop'))));
        $this->assertContains('Cloud Dress Two', $this->productNames($this->get(route('home')), 'featuredProducts'));
    }

    public function test_deactivating_a_product_removes_it_from_the_cached_listing(): void
    {
        $this->get(route('shop'))->assertOk();

        Product::query()->where('slug', 'cloud-dress')->firstOrFail()->update(['is_active' => false]);

        $this->assertNotContains('Cloud Dress', $this->productNames($this->get(route('shop'))));
    }

    public function test_stock_changes_refresh_the_cached_listing(): void
    {
        $product = Product::query()->where('slug', 'cloud-dress')->firstOrFail();
        $this->get(route('shop'))->assertOk();

        $product->variants->each(fn ($variant) => $variant->decrement('stock', $variant->stock));

        $listed = collect($this->get(route('shop'))->viewData('page')['props']['products'])->firstWhere('slug', 'cloud-dress');
        $this->assertSame('Sold out', $listed['stock_label']);
    }

    public function test_category_changes_refresh_the_cached_filters(): void
    {
        $this->get(route('shop'))->assertOk();

        Category::query()->where('slug', 'dresses')->firstOrFail()->update(['name' => 'Party Dresses']);

        $categories = $this->get(route('shop'))->viewData('page')['props']['categories'];
        $this->assertContains('Party Dresses', array_column($categories, 'name'));
    }

    public function test_new_collections_refresh_the_cached_filters(): void
    {
        $this->get(route('shop'))->assertOk();

        Collection::query()->create(['name' => 'Holiday', 'slug' => 'holiday', 'is_active' => true, 'sort_order' => 1]);

        $collections = $this->get(route('shop'))->viewData('page')['props']['collections'];
        $this->assertContains('holiday', array_column($collections, 'slug'));
    }

    public function test_changing_featured_products_refreshes_the_home_page(): void
    {
        $this->get(route('home'))->assertOk();
        $product = Product::query()->where('slug', 'cloud-dress')->firstOrFail();

        StoreContentSetting::putValue('featured_product_ids', [$product->id]);

        $this->assertSame(['Cloud Dress'], $this->productNames($this->get(route('home')), 'featuredProducts'));
    }

    public function test_a_new_active_promotion_reprices_the_cached_listing(): void
    {
        $original = $this->cloudDressPrice();

        EventPromo::query()->create([
            'name' => 'Flash sale',
            'is_active' => true,
            'schedule_mode' => 'always',
            'discount_enabled' => true,
            'discount_percent' => 50,
            'discount_scope' => 'all',
        ]);

        $this->assertSame(intdiv($original + 1, 2), $this->cloudDressPrice());
    }

    public function test_an_empty_catalog_is_cached_and_refreshed_when_products_arrive(): void
    {
        Product::query()->get()->each->delete();

        $this->assertSame([], $this->productNames($this->get(route('shop'))));

        Product::withTrashed()->where('slug', 'cloud-dress')->firstOrFail()->restore();

        $this->assertSame(['Cloud Dress'], $this->productNames($this->get(route('shop'))));
    }

    public function test_cached_listings_keep_their_lists_when_the_store_serializes_values(): void
    {
        config(['cache.stores.array.serialize' => true]);
        Cache::forgetDriver('array');

        $this->get(route('shop'))->assertOk();
        $listed = collect($this->get(route('shop'))->viewData('page')['props']['products'])->firstWhere('slug', 'cloud-dress');

        $this->assertTrue(array_is_list($listed['available_sizes']));
        $this->assertTrue(array_is_list($listed['swatches']));
        $this->assertNotEmpty($listed['available_sizes']);
    }

    public function test_a_read_that_finishes_after_a_flush_does_not_store_stale_data(): void
    {
        $cache = app(PublicPageCache::class);

        $staleRead = $cache->remember(PublicPageCache::SHOP_PRODUCTS, PublicPageCache::NO_VARIANT, function () use ($cache): array {
            $cache->flush();

            return ['old'];
        });

        $nextRead = $cache->remember(PublicPageCache::SHOP_PRODUCTS, PublicPageCache::NO_VARIANT, fn (): array => ['new']);

        $this->assertSame(['old'], $staleRead);
        $this->assertSame(['new'], $nextRead);
    }

    public function test_a_product_saved_while_the_listing_is_being_built_shows_on_the_next_visit(): void
    {
        $cache = app(PublicPageCache::class);

        $cache->remember(PublicPageCache::SHOP_PRODUCTS, PublicPageCache::NO_VARIANT, function (): array {
            Product::query()->where('slug', 'cloud-dress')->firstOrFail()->update(['name' => 'Cloud Dress Renamed']);

            return [];
        });

        $this->assertContains('Cloud Dress Renamed', $this->productNames($this->get(route('shop'))));
    }

    public function test_entries_are_reused_until_the_next_flush(): void
    {
        $cache = app(PublicPageCache::class);
        $cache->remember(PublicPageCache::HOME, PublicPageCache::NO_VARIANT, fn (): array => ['first']);

        $this->assertSame(['first'], $cache->remember(PublicPageCache::HOME, PublicPageCache::NO_VARIANT, fn (): array => ['second']));

        $cache->flush();

        $this->assertSame(['third'], $cache->remember(PublicPageCache::HOME, PublicPageCache::NO_VARIANT, fn (): array => ['third']));
    }

    public function test_a_flush_deletes_the_retired_generation_entries_from_the_database_store(): void
    {
        config(['cache.default' => 'database']);
        $cache = app(PublicPageCache::class);
        $cache->remember(PublicPageCache::HOME, PublicPageCache::NO_VARIANT, fn (): array => ['first']);
        $cache->remember(PublicPageCache::SHOP_PRODUCTS, PublicPageCache::NO_VARIANT, fn (): array => ['first']);
        $this->assertSame(2, $this->storedEntryRows());

        $cache->flush();

        $this->assertSame(0, $this->storedEntryRows());

        $cache->remember(PublicPageCache::HOME, PublicPageCache::NO_VARIANT, fn (): array => ['second']);
        $this->assertSame(1, $this->storedEntryRows());
    }

    public function test_a_first_visit_from_another_host_does_not_leak_that_host_into_cached_pages(): void
    {
        foreach (['/', '/shop'] as $path) {
            $this->withHeaders(['X-Forwarded-Host' => 'evil.example'])->get('http://lette.wasmer.app'.$path)->assertOk();

            $response = $this->get('https://www.lettelittle.com'.$path)->assertOk();

            $this->assertStringNotContainsString('evil.example', (string) $response->getContent(), $path);
            $this->assertStringNotContainsString('lette.wasmer.app', (string) $response->getContent(), $path);
        }
    }

    public function test_cached_product_links_are_relative_and_the_item_list_uses_the_visited_host(): void
    {
        $this->get('http://lette.wasmer.app/shop')->assertOk();

        $response = $this->get('https://www.lettelittle.com/shop')->assertOk();

        $listed = collect($response->viewData('page')['props']['products'])->firstWhere('slug', 'cloud-dress');
        $this->assertSame('/shop/cloud-dress', $listed['href']);
        $response->assertSee('"url":"https:\/\/www.lettelittle.com\/shop\/cloud-dress"', false);
    }

    /**
     * @return list<string>
     */
    private function productNames(TestResponse $response, string $prop = 'products'): array
    {
        $response->assertOk();

        return array_column($response->viewData('page')['props'][$prop], 'name');
    }

    private function cloudDressPrice(): int
    {
        return collect($this->get(route('shop'))->viewData('page')['props']['products'])->firstWhere('slug', 'cloud-dress')['price'];
    }

    private function storedEntryRows(): int
    {
        return DB::table('cache')->where('key', 'like', '%public-pages.%')->where('key', 'not like', '%public-pages.generation')->count();
    }
}
