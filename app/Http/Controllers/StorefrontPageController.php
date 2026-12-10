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
                title: 'Koleksi Baju Anak 2–5 Tahun',
                description: 'Jelajahi kategori koleksi baju anak usia 2–5 tahun dari LETTE LITTLE (Made light. Made gentle.).',
                jsonLd: [
                    '@context' => 'https://schema.org',
                    '@type' => 'ItemList',
                    'name' => 'Koleksi Baju Anak 2–5 Tahun',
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
                title: 'Pertanyaan Umum (FAQ)',
                description: 'Jawaban atas pertanyaan yang sering diajukan tentang ukuran, perawatan, pembayaran, dan pengiriman Lette Little.',
                jsonLd: FaqContent::jsonLd(),
            ),
        ]);
    }
}
