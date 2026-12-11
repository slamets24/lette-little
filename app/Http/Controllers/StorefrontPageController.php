<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Services\Seo\FaqContent;
use App\Services\Seo\PageMeta;
use Inertia\Inertia;
use Inertia\Response;

class StorefrontPageController extends Controller
{
    /**
     * Display the collection overview with an ItemList of the categories.
     */
    public function collection(): Response
    {
        $categories = Category::activeForStorefront();

        return Inertia::render('Collection', [
            'categories' => $categories->map->toStorefront()->values(),
            'meta' => PageMeta::make(
                title: 'Collection: Baby & Toddler Clothing 0–5 Years',
                heading: 'Baby & Toddler Clothing Collection',
                description: 'Explore the LETTE LITTLE collection of baby and toddler clothing for ages 0–5. Koleksi baju bayi dan balita, per kategori.',
                jsonLd: [
                    '@context' => 'https://schema.org',
                    '@type' => 'ItemList',
                    'name' => 'Collection',
                    'itemListElement' => $categories->values()->map(fn (Category $category, int $index): array => [
                        '@type' => 'ListItem',
                        'position' => $index + 1,
                        'name' => $category->name,
                        'url' => route('shop.category', $category->slug),
                    ])->all(),
                ],
            ),
        ]);
    }

    /**
     * Display the FAQ page from the shared FAQ content.
     */
    public function faq(): Response
    {
        return Inertia::render('Faq', [
            'faqs' => FaqContent::items(),
            'meta' => PageMeta::make(
                title: 'FAQ',
                description: 'Answers about Lette Little sizing, care, payment, and delivery. Ukuran baju anak, cara mencuci, dan pengiriman.',
                jsonLd: FaqContent::jsonLd(),
            ),
        ]);
    }
}
