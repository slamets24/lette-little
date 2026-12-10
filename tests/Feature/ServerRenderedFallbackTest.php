<?php

namespace Tests\Feature;

use App\Models\Category;
use Database\Seeders\CatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class ServerRenderedFallbackTest extends TestCase
{
    use RefreshDatabase;

    public function test_static_page_html_contains_heading_and_navigation_without_javascript(): void
    {
        $this->get(route('about'))
            ->assertOk()
            ->assertSee('<div id="app"><div data-seo-fallback', false)
            ->assertSee('<h1>Tentang Kami</h1>', false)
            ->assertSee('href="'.route('shop', absolute: false).'"', false);
    }

    public function test_faq_questions_and_answers_are_in_the_initial_html(): void
    {
        $this->get(route('faq'))
            ->assertOk()
            ->assertSee('<h2>Bagaimana cara memilih ukuran baju anak?</h2>', false)
            ->assertSee('Cuci dengan siklus lembut', false);
    }

    public function test_category_page_lists_active_products_in_the_initial_html(): void
    {
        $this->seed(CatalogSeeder::class);

        $this->get(route('shop.category', 'dresses'))
            ->assertOk()
            ->assertSee('<h1>Dresses</h1>', false)
            ->assertSee(route('shop.show', 'cloud-dress'), false)
            ->assertSee('Cloud Dress', false);
    }

    public function test_fallback_markup_is_escaped(): void
    {
        $category = Category::query()->create([
            'name' => '<b>Bold</b>',
            'slug' => 'bold',
            'is_active' => true,
        ]);

        $this->get(route('shop.category', $category->slug))
            ->assertOk()
            ->assertSee('<h1>&lt;b&gt;Bold&lt;/b&gt;</h1>', false);
    }

    public function test_storefront_declares_indonesian_language_and_locale(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('<html lang="id-ID"', false)
            ->assertSee('<meta property="og:locale" content="id_ID">', false);
    }

    public function test_home_and_collection_receive_active_categories_from_the_server(): void
    {
        Category::query()->create(['name' => 'Kemeja', 'slug' => 'kemeja', 'description' => 'Kemeja anak', 'is_active' => true]);
        Category::query()->create(['name' => 'Draft', 'slug' => 'draft', 'is_active' => false]);

        foreach (['home' => 'Welcome', 'collection' => 'Collection'] as $route => $component) {
            $this->get(route($route))
                ->assertOk()
                ->assertInertia(fn (Assert $page) => $page
                    ->component($component)
                    ->has('categories', 1)
                    ->where('categories.0.slug', 'kemeja')
                    ->where('categories.0.intro', 'Kemeja anak')
                );
        }

        $this->get(route('home'))->assertSee(route('shop.category', 'kemeja'), false);
    }

    public function test_fallback_is_skipped_when_server_rendered_markup_is_available(): void
    {
        config(['inertia.ssr.enabled' => true, 'inertia.ssr.ensure_bundle_exists' => false]);
        Http::fake([
            '*' => Http::response([
                'head' => [],
                'body' => '<div data-server-rendered="true" id="app"><h1>Rendered</h1></div>',
            ]),
        ]);

        $this->get(route('faq'))
            ->assertOk()
            ->assertSee('<h1>Rendered</h1>', false)
            ->assertDontSee('data-seo-fallback', false);
    }
}
