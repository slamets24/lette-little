<?php

namespace Tests\Feature;

use App\Models\Category;
use Database\Seeders\CatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\TestResponse;
use Inertia\Testing\AssertableInertia as Assert;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class ServerRenderedSeoTest extends TestCase
{
    use RefreshDatabase;

    private const SEO_KEYS = ['title', 'description', 'canonical', 'og_image', 'robots', 'json_ld'];

    /**
     * Static public pages: route name, Inertia component and config/seo.php key.
     *
     * @return array<string, array{string, string}>
     */
    public static function configuredPages(): array
    {
        return [
            'shop' => ['shop', 'Shop'],
            'collection' => ['collection', 'Collection'],
            'faq' => ['faq', 'Faq'],
            'about' => ['about', 'About'],
            'journal' => ['journal', 'Journal'],
            'size guide' => ['size-guide', 'SizeGuide'],
            'care guide' => ['care-guide', 'CareGuide'],
            'shipping and returns' => ['shipping-returns', 'ShippingReturns'],
            'privacy' => ['privacy', 'Privacy'],
            'terms' => ['terms', 'Terms'],
        ];
    }

    public function test_home_renders_the_owner_approved_title_from_config(): void
    {
        $response = $this->get(route('home'));

        $this->assertSame('Lette Little — Premium Baby Clothes Indonesia', config('seo.pages.home.title'));
        $this->assertHead($response, [
            'title' => config('seo.pages.home.title'),
            'description' => config('seo.pages.home.description'),
            'canonical' => rtrim(route('home'), '/').'/',
        ]);
        $response->assertSee('<meta property="og:title" content="Lette Little — Premium Baby Clothes Indonesia">', false);
        $response->assertSee('<html lang="en"', false);
        $response->assertInertia(fn (Assert $page) => $page
            ->component('Welcome')
            ->where('seo.title', 'Lette Little — Premium Baby Clothes Indonesia')
        );
    }

    public function test_home_uses_english_html_language_when_application_locale_differs(): void
    {
        app()->setLocale('id');

        $this->get(route('home'))->assertSee('<html lang="en"', false);
    }

    public function test_auth_page_keeps_the_application_locale(): void
    {
        app()->setLocale('id');

        $this->get(route('login'))->assertSee('<html lang="id"', false);
    }

    #[DataProvider('configuredPages')]
    public function test_public_page_renders_its_configured_metadata_on_the_server(string $routeName, string $component): void
    {
        $response = $this->get(route($routeName));

        $this->assertHead($response, [
            'title' => config("seo.pages.{$routeName}.title").' — '.config('seo.site_name'),
            'description' => config("seo.pages.{$routeName}.description"),
            'canonical' => route($routeName),
        ]);
        $response->assertInertia(fn (Assert $page) => $page
            ->component($component)
            ->where('seo.title', config("seo.pages.{$routeName}.title").' — '.config('seo.site_name'))
        );
    }

    public function test_product_page_renders_its_own_metadata_and_canonical(): void
    {
        $this->seed(CatalogSeeder::class);

        $response = $this->get(route('shop.show', ['cloud-dress', 'utm_source' => 'ig']));

        $this->assertHead($response, [
            'title' => 'Cloud Dress — '.config('seo.site_name'),
            'canonical' => route('shop.show', 'cloud-dress'),
        ]);
        $this->assertContains('Product', $this->jsonLdTypes($response));
    }

    public function test_category_page_renders_its_own_metadata(): void
    {
        $this->seed(CatalogSeeder::class);
        $category = Category::query()->where('slug', 'dresses')->firstOrFail();

        $this->assertHead($this->get(route('shop.category', 'dresses')), [
            'title' => $category->name.' — '.config('seo.site_name'),
            'description' => $category->description,
            'canonical' => route('shop.category', 'dresses'),
        ]);
    }

    public function test_seo_prop_follows_the_shared_contract(): void
    {
        $this->get(route('home'))->assertInertia(fn (Assert $page) => $page
            ->has('seo', fn (Assert $seo) => $seo
                ->whereType('title', 'string')
                ->whereType('description', 'string')
                ->whereType('canonical', 'string')
                ->whereType('og_image', 'string|null')
                ->whereType('robots', 'string')
                ->whereType('json_ld', 'array')
            )
        );

        $seo = $this->get(route('about'))->viewData('page')['props']['seo'];

        $this->assertSame(self::SEO_KEYS, array_keys($seo));
        $this->assertSame([], $seo['json_ld']);
    }

    public function test_each_json_ld_document_gets_its_own_script_tag(): void
    {
        $response = $this->get(route('home'));

        $this->assertSame(1, substr_count($response->getContent(), '<script type="application/ld+json">'));
        $this->assertSame(0, substr_count($this->get(route('about'))->getContent(), 'application/ld+json'));
    }

    public function test_public_pages_render_without_a_catalog(): void
    {
        foreach (['home', 'shop', 'collection'] as $routeName) {
            $response = $this->get(route($routeName));

            $response->assertOk();
            $this->assertNotEmpty($this->headValue($response, '#<title>(.*?)</title>#'));
        }
    }

    /**
     * Assert the server-rendered head carries the expected metadata.
     *
     * @param  array{title?: string, description?: string, canonical?: string}  $expected
     */
    private function assertHead(TestResponse $response, array $expected): void
    {
        $response->assertOk();

        $patterns = [
            'title' => '#<title>(.*?)</title>#',
            'description' => '#<meta name="description" content="([^"]*)">#',
            'canonical' => '#<link rel="canonical" href="([^"]*)">#',
        ];

        foreach ($expected as $field => $value) {
            $this->assertSame($value, $this->headValue($response, $patterns[$field]), "Unexpected {$field}.");
        }
    }

    private function headValue(TestResponse $response, string $pattern): ?string
    {
        preg_match($pattern, $response->getContent(), $matches);

        return isset($matches[1]) ? html_entity_decode($matches[1], ENT_QUOTES) : null;
    }

    /**
     * @return list<string>
     */
    private function jsonLdTypes(TestResponse $response): array
    {
        preg_match_all('#<script type="application/ld\+json">(.*?)</script>#s', $response->getContent(), $matches);

        return collect($matches[1])
            ->map(fn (string $json) => json_decode($json, true, flags: JSON_THROW_ON_ERROR))
            ->flatMap(fn (array $document) => $document['@graph'] ?? [$document])
            ->pluck('@type')
            ->all();
    }
}
