<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Services\Seo\FaqContent;
use App\Services\Seo\PageMeta;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Inertia\Inertia;
use Inertia\Response;

class StorefrontPageController extends Controller
{
    /**
     * Display the collection overview with an ItemList of the categories.
     */
    public function collection(): Response
    {
        $categories = Category::query()
            ->active()
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get(['id', 'name', 'slug']);

        return Inertia::render('Collection', [
            'seo' => PageMeta::page('collection', jsonLd: $this->categoryListJsonLd($categories)),
        ]);
    }

    /**
     * Build the schema.org ItemList of the category pages, or nothing when
     * there are no active categories.
     *
     * @param  EloquentCollection<int, Category>  $categories
     * @return list<array<string, mixed>>
     */
    private function categoryListJsonLd(EloquentCollection $categories): array
    {
        if ($categories->isEmpty()) {
            return [];
        }

        return [[
            '@context' => 'https://schema.org',
            '@type' => 'ItemList',
            'name' => config('seo.pages.collection.title'),
            'itemListElement' => $categories->values()->map(fn (Category $category, int $index): array => [
                '@type' => 'ListItem',
                'position' => $index + 1,
                'name' => $category->name,
                'url' => route('shop.category', $category->slug),
            ])->all(),
        ]];
    }

    /**
     * Display a static storefront page with its metadata from config/seo.php.
     */
    public function page(string $component, string $seoKey): Response
    {
        return Inertia::render($component, [
            'seo' => PageMeta::page($seoKey),
        ]);
    }

    /**
     * Display the FAQ page from the shared FAQ content.
     */
    public function faq(): Response
    {
        return Inertia::render('Faq', [
            'faqs' => FaqContent::items(),
            'seo' => PageMeta::page('faq', jsonLd: [FaqContent::jsonLd()]),
        ]);
    }
}
