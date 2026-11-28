<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Services\Seo\FaqContent;
use Database\Seeders\CatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class SchemaQuickWinsTest extends TestCase
{
    use RefreshDatabase;

    public function test_journal_has_a_canonical_url(): void
    {
        $this->get(route('journal', ['utm_source' => 'ig']))
            ->assertOk()
            ->assertSee('<link rel="canonical" href="'.route('journal').'" data-inertia="canonical">', false)
            ->assertSee('<meta property="og:url" content="'.route('journal').'" data-inertia="og:url">', false);
    }

    public function test_organization_schema_has_a_logo_and_the_lettelittle_com_email(): void
    {
        $organization = collect($this->jsonLdNodes($this->get(route('home'))))->firstWhere('@type', 'Organization');

        $this->assertSame(url('/images/lette/logo-navbar.png'), $organization['logo']);
        $this->assertFileExists(public_path('images/lette/logo-navbar.png'));
        $this->assertSame('hello@lettelittle.com', $organization['contactPoint']['email']);
        $this->assertSame('hello@lettelittle.com', config('seo.organization.contact_email'));
    }

    public function test_faq_contact_answer_uses_the_configured_email(): void
    {
        $answer = FaqContent::plainAnswer(collect(FaqContent::items())->firstWhere('question', 'How do I contact you?')['answer']);

        $this->assertStringContainsString('hello@lettelittle.com', $answer);
    }

    public function test_empty_shop_renders_without_an_item_list(): void
    {
        $response = $this->get(route('shop'));

        $response->assertOk();
        $this->assertNotContains('ItemList', $this->jsonLdTypes($response));
    }

    public function test_category_without_products_renders_without_an_item_list(): void
    {
        Category::query()->create(['name' => 'Accessories', 'slug' => 'accessories', 'sort_order' => 1, 'is_active' => true]);

        $response = $this->get(route('shop.category', 'accessories'));

        $response->assertOk()->assertSee('<link rel="canonical" href="'.route('shop.category', 'accessories').'" data-inertia="canonical">', false);
        $this->assertNotContains('ItemList', $this->jsonLdTypes($response));
    }

    public function test_collection_without_categories_renders_without_an_item_list(): void
    {
        $response = $this->get(route('collection'));

        $response->assertOk();
        $this->assertSame([], $response->viewData('page')['props']['seo']['json_ld']);
        $response->assertDontSee('application/ld+json', false);
    }

    public function test_home_renders_its_schema_with_an_empty_catalog(): void
    {
        $types = $this->jsonLdTypes($this->get(route('home')));

        $this->assertContains('Organization', $types);
        $this->assertContains('WebSite', $types);
    }

    public function test_listings_with_items_keep_their_item_list(): void
    {
        $this->seed(CatalogSeeder::class);

        $this->assertContains('ItemList', $this->jsonLdTypes($this->get(route('shop'))));
        $this->assertContains('ItemList', $this->jsonLdTypes($this->get(route('collection'))));
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function jsonLdNodes(TestResponse $response): array
    {
        $response->assertOk();
        preg_match_all('#<script type="application/ld\+json" data-inertia="json-ld-\d+">(.*?)</script>#s', $response->getContent(), $matches);

        return collect($matches[1])
            ->map(fn (string $json) => json_decode($json, true, flags: JSON_THROW_ON_ERROR))
            ->flatMap(fn (array $document) => $document['@graph'] ?? [$document])
            ->values()
            ->all();
    }

    /**
     * @return list<string>
     */
    private function jsonLdTypes(TestResponse $response): array
    {
        return array_column($this->jsonLdNodes($response), '@type');
    }
}
