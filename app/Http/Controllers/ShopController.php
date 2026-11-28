<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Collection as ProductCollection;
use App\Models\EventPromo;
use App\Models\Product;
use App\Models\StoreContentSetting;
use App\Services\Admin\StoreContentManager;
use App\Services\ProductReviewService;
use App\Services\Promotions\PromotionCalculator;
use App\Services\PublicPageCache;
use App\Services\Seo\PageMeta;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class ShopController extends Controller
{
    /**
     * The return window stated on the Shipping & Returns page, in days.
     */
    public const RETURN_WINDOW_DAYS = 7;

    /**
     * Display the storefront home page.
     */
    public function home(ProductReviewService $reviews, PublicPageCache $cache): Response
    {
        $event = EventPromo::activeEvent();
        $catalog = $cache->remember(PublicPageCache::HOME, PublicPageCache::eventVariant($event), fn (): array => [
            'approvedReviews' => $reviews->latestApproved(),
            'featuredProducts' => $this->presentProducts($this->featuredProducts(), $event),
        ]);

        return Inertia::render('Welcome', [
            ...$catalog,
            'storeContent' => app(StoreContentManager::class)->storefront($event),
            'seo' => PageMeta::page('home', jsonLd: [$this->homeJsonLd()], canonical: $this->homeUrl()),
        ]);
    }

    /**
     * Display the customer product catalog.
     */
    public function index(Request $request): Response
    {
        return $this->renderCatalog($request);
    }

    /**
     * Display the catalog preselected to a single active category.
     */
    public function category(Request $request, Category $category): Response
    {
        abort_unless($category->is_active, 404);

        return $this->renderCatalog($request, $category);
    }

    /**
     * Display a single customer product detail page.
     */
    public function show(Request $request, Product $product, ProductReviewService $reviews): Response
    {
        $event = EventPromo::activeEvent();
        $prices = app(PromotionCalculator::class);
        abort_unless($product->is_active, 404);

        $product->load([
            'category:id,name,slug,is_active,size_chart_path',
            'images:id,product_id,path,alt_text,sort_order,is_primary',
            'variants' => fn ($query) => $query->active()->orderBy('size')->orderBy('color'),
        ]);

        abort_unless($product->category->is_active, 404);

        $relatedProducts = Product::query()
            ->active()
            ->where('category_id', $product->category_id)
            ->whereKeyNot($product->id)
            ->with($this->listingRelations())
            ->orderByDesc('is_featured')
            ->orderBy('name')
            ->limit(4)
            ->get();

        return Inertia::render('Product', [
            'reviews' => $reviews->forProduct($product, $request->user()),
            'product' => [
                'id' => $product->id,
                'name' => $product->name,
                'slug' => $product->slug,
                'description' => $product->description,
                'materials' => $product->materials,
                'care_instructions' => $product->care_instructions,
                'category' => [
                    'name' => $product->category->name,
                    'slug' => $product->category->slug,
                    'size_chart_url' => $product->category->size_chart_path ? Storage::disk('public')->url($product->category->size_chart_path) : null,
                ],
                'images' => $product->images->map(fn ($image) => [
                    'id' => $image->id,
                    'path' => $image->path,
                    'alt_text' => $image->alt_text ?? $product->name,
                    'is_primary' => $image->is_primary,
                ])->values(),
                'variants' => $product->variants->map(fn ($variant) => [
                    'id' => $variant->id,
                    'sku' => $variant->sku,
                    'size' => $variant->size,
                    'color' => $variant->color,
                    'color_hex' => $variant->color_hex,
                    'price' => $prices->unitPrice($product, $variant->price, $event),
                    'original_price' => $variant->price,
                    'stock' => $variant->stock,
                    'is_available' => $variant->stock > 0,
                ])->values(),
            ],
            'relatedProducts' => $this->presentProducts($relatedProducts, $event),
            'seo' => PageMeta::make(
                title: $product->name,
                description: $product->description,
                image: $product->images->first()?->path,
                jsonLd: [$this->productJsonLd($product, $event)],
                canonical: route('shop.show', $product),
            ),
        ]);
    }

    /**
     * Render the Shop page, optionally scoped to a category page.
     */
    private function renderCatalog(Request $request, ?Category $categoryPage = null): Response
    {
        $filters = $this->catalogFilters($request, $categoryPage);
        $event = EventPromo::activeEvent();
        $cache = app(PublicPageCache::class);
        $listProducts = fn (): array => $this->presentProducts($this->catalogProducts($filters, $event), $event);
        $products = $this->isUnfiltered($filters)
            ? $cache->remember(PublicPageCache::SHOP_PRODUCTS, PublicPageCache::eventVariant($event), $listProducts)
            : $listProducts();

        return Inertia::render('Shop', [
            ...$cache->remember(PublicPageCache::CATALOG_FACETS, PublicPageCache::NO_VARIANT, fn (): array => $this->catalogFacets()),
            'products' => $products,
            'filters' => $filters,
            'seo' => $this->catalogSeo($request, $products, $categoryPage),
        ]);
    }

    /**
     * Validate and normalise the catalog filters of a request.
     *
     * @return array{q: string, category: string, collection: string, size: string, in_stock: bool, min_price: int|null, max_price: int|null}
     */
    private function catalogFilters(Request $request, ?Category $categoryPage): array
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:120'],
            'category' => ['nullable', 'string', 'max:120'],
            'collection' => ['nullable', 'string', 'max:255'],
            'size' => ['nullable', 'string', 'max:24'],
            'in_stock' => ['nullable', 'boolean'],
            'min_price' => ['nullable', 'integer', 'min:0'],
            'max_price' => ['nullable', 'integer', 'min:0'],
        ]);

        return [
            'q' => $filters['q'] ?? '',
            'category' => $categoryPage->slug ?? $filters['category'] ?? '',
            'collection' => $filters['collection'] ?? '',
            'size' => $filters['size'] ?? '',
            'in_stock' => $request->boolean('in_stock'),
            'min_price' => $filters['min_price'] ?? null,
            'max_price' => $filters['max_price'] ?? null,
        ];
    }

    /**
     * Whether the listing shows the whole catalog, which is cached.
     *
     * @param  array<string, mixed>  $filters
     */
    private function isUnfiltered(array $filters): bool
    {
        return collect($filters)->every(fn (mixed $value): bool => $value === '' || $value === null || $value === false);
    }

    /**
     * Load the catalog products matching the filters.
     *
     * @param  array{q: string, category: string, collection: string, size: string, in_stock: bool, min_price: int|null, max_price: int|null}  $filters
     * @return Collection<int, Product>
     */
    private function catalogProducts(array $filters, ?EventPromo $event): Collection
    {
        $collection = $filters['collection'] ? ProductCollection::query()->where('slug', $filters['collection'])->where('is_active', true)->firstOrFail() : null;
        $products = ($collection ? $collection->products() : Product::query())
            ->active()
            ->whereHas('category', fn ($query) => $query->active())
            ->with($this->listingRelations())
            ->when($filters['q'], function ($query, string $search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%")
                        ->orWhere('materials', 'like', "%{$search}%");
                });
            })
            ->when($filters['category'], function ($query, string $category) {
                $query->whereHas('category', fn ($query) => $query->where('slug', $category));
            })
            ->when($filters['size'], function ($query, string $size) {
                $query->whereHas('variants', fn ($query) => $query->active()->where('size', $size));
            })
            ->when($filters['in_stock'], function ($query) {
                $query->whereHas('variants', fn ($query) => $query->active()->where('stock', '>', 0));
            })
            ->orderByDesc('is_featured')
            ->orderBy('name')
            ->get();

        if ($filters['min_price'] === null && $filters['max_price'] === null) {
            return $products;
        }

        $calculator = app(PromotionCalculator::class);

        return $products->filter(function (Product $product) use ($filters, $calculator, $event): bool {
            $prices = $product->variants->map(fn ($variant) => $calculator->unitPrice($product, $variant->price, $event));

            return ($filters['min_price'] === null || $prices->contains(fn (int $price) => $price >= $filters['min_price']))
                && ($filters['max_price'] === null || $prices->contains(fn (int $price) => $price <= $filters['max_price']));
        })->values();
    }

    /**
     * Build the category, collection and size filters of the Shop page.
     *
     * @return array{categories: list<array{id: int, name: string, slug: string}>, collections: list<array<string, mixed>>, sizes: list<string>}
     */
    private function catalogFacets(): array
    {
        return [
            'categories' => Category::query()
                ->active()
                ->orderBy('sort_order')
                ->orderBy('name')
                ->get(['id', 'name', 'slug'])
                ->map(fn (Category $category) => [
                    'id' => $category->id,
                    'name' => $category->name,
                    'slug' => $category->slug,
                ])
                ->all(),
            'collections' => ProductCollection::query()->where('is_active', true)->orderBy('sort_order')->get(['id', 'name', 'slug', 'subtitle', 'description', 'banner_image'])->toArray(),
            'sizes' => Product::query()
                ->active()
                ->whereHas('category', fn ($query) => $query->active())
                ->join('product_variants', 'products.id', '=', 'product_variants.product_id')
                ->where('product_variants.is_active', true)
                ->distinct()
                ->orderBy('product_variants.size')
                ->pluck('product_variants.size')
                ->values()
                ->all(),
        ];
    }

    /**
     * Build the `seo` prop for the shop listing or a category page.
     *
     * @param  list<array<string, mixed>>  $products
     * @return array<string, mixed>
     */
    private function catalogSeo(Request $request, array $products, ?Category $categoryPage): array
    {
        if ($categoryPage) {
            $name = $categoryPage->name;
            $canonical = route('shop.category', $categoryPage->slug);
            $lowercaseName = str($name)->lower()->value();

            return PageMeta::make(
                title: $name,
                description: $categoryPage->description
                    ?: "Shop Lette Little {$lowercaseName}: soft, breathable pieces for little ones, shipped across Indonesia.",
                jsonLd: $this->productListJsonLd($name, $canonical, $products),
                canonical: $canonical,
            );
        }

        return PageMeta::page(
            'shop',
            jsonLd: $this->productListJsonLd(config('seo.pages.shop.title'), route('shop'), $products),
            canonical: $this->shopCanonical($request),
        );
    }

    /**
     * Resolve the canonical URL of a /shop request.
     *
     * Filtered listings canonicalise to /shop, except a listing filtered by
     * category alone, which points to that category's own page.
     */
    private function shopCanonical(Request $request): string
    {
        $query = $request->query();

        if (array_keys($query) === ['category'] && is_string($query['category']) && $query['category'] !== '') {
            $category = Category::query()->active()->where('slug', $query['category'])->first();

            if ($category) {
                return route('shop.category', $category->slug);
            }
        }

        return route('shop');
    }

    /**
     * Build the schema.org ItemList for a product listing.
     *
     * An empty listing gets no ItemList at all.
     *
     * @param  list<array<string, mixed>>  $products
     * @return list<array<string, mixed>>
     */
    private function productListJsonLd(string $name, string $url, array $products): array
    {
        if ($products === []) {
            return [];
        }

        return [[
            '@context' => 'https://schema.org',
            '@type' => 'ItemList',
            'name' => $name,
            'url' => $url,
            'numberOfItems' => count($products),
            'itemListElement' => array_map(fn (array $product, int $index): array => [
                '@type' => 'ListItem',
                'position' => $index + 1,
                'name' => $product['name'],
                'url' => url($product['href']),
            ], $products, array_keys($products)),
        ]];
    }

    /**
     * The homepage URL with its trailing slash.
     */
    private function homeUrl(): string
    {
        return rtrim(route('home'), '/').'/';
    }

    /**
     * Build the Organization and WebSite schema for the homepage.
     *
     * @return array<string, mixed>
     */
    private function homeJsonLd(): array
    {
        $homeUrl = $this->homeUrl();

        return [
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'Organization',
                    '@id' => $homeUrl.'#organization',
                    'name' => config('app.name'),
                    'url' => $homeUrl,
                    'description' => config('seo.default_description'),
                    'logo' => url(config('seo.organization.logo')),
                    'sameAs' => config('seo.organization.same_as'),
                    'contactPoint' => [
                        '@type' => 'ContactPoint',
                        'contactType' => 'customer service',
                        'email' => config('seo.organization.contact_email'),
                        'areaServed' => 'ID',
                    ],
                    'areaServed' => 'ID',
                ],
                [
                    '@type' => 'WebSite',
                    '@id' => $homeUrl.'#website',
                    'name' => config('app.name'),
                    'url' => $homeUrl,
                    'publisher' => ['@id' => $homeUrl.'#organization'],
                    'potentialAction' => [
                        '@type' => 'SearchAction',
                        'target' => [
                            '@type' => 'EntryPoint',
                            'urlTemplate' => route('shop').'?q={search_term_string}',
                        ],
                        'query-input' => 'required name=search_term_string',
                    ],
                ],
            ],
        ];
    }

    /**
     * Build the schema.org Product and BreadcrumbList graph for a product page.
     *
     * @return array<string, mixed>
     */
    private function productJsonLd(Product $product, ?EventPromo $event): array
    {
        $variants = $product->variants;
        $calculator = app(PromotionCalculator::class);
        $prices = $variants->map(fn ($variant) => $calculator->unitPrice($product, $variant->price, $event));
        $lowPrice = $prices->min() ?? $product->base_price;
        $highPrice = $prices->max() ?? $product->base_price;
        $inStock = $variants->sum('stock') > 0;
        $productUrl = route('shop.show', $product);

        $productNode = array_filter([
            '@type' => 'Product',
            'name' => $product->name,
            'description' => $product->description,
            'category' => $product->category->name,
            'image' => $product->images->map(fn ($image) => url($image->path))->values()->all(),
            'sku' => $variants->first()?->sku,
            'brand' => [
                '@type' => 'Brand',
                'name' => config('app.name'),
            ],
            'itemCondition' => 'https://schema.org/NewCondition',
            'offers' => [
                '@type' => 'AggregateOffer',
                'url' => $productUrl,
                'lowPrice' => (string) $lowPrice,
                'highPrice' => (string) $highPrice,
                'offerCount' => max($variants->count(), 1),
                'priceCurrency' => 'IDR',
                'priceValidUntil' => now()->addYear()->toDateString(),
                'availability' => $inStock
                    ? 'https://schema.org/InStock'
                    : 'https://schema.org/OutOfStock',
            ],
            'hasMerchantReturnPolicy' => [
                '@type' => 'MerchantReturnPolicy',
                'applicableCountry' => 'ID',
                'returnPolicyCategory' => 'https://schema.org/MerchantReturnFiniteReturnWindow',
                'merchantReturnDays' => self::RETURN_WINDOW_DAYS,
                'returnMethod' => 'https://schema.org/ReturnByMail',
                'returnFees' => 'https://schema.org/ReturnFeesCustomerResponsibility',
                'merchantReturnLink' => route('shipping-returns'),
            ],
        ], fn ($value) => $value !== null);

        return [
            '@context' => 'https://schema.org',
            '@graph' => [
                $productNode,
                [
                    '@type' => 'BreadcrumbList',
                    'itemListElement' => [
                        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $this->homeUrl()],
                        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Shop', 'item' => route('shop')],
                        ['@type' => 'ListItem', 'position' => 3, 'name' => $product->category->name, 'item' => route('shop.category', $product->category->slug)],
                        ['@type' => 'ListItem', 'position' => 4, 'name' => $product->name, 'item' => $productUrl],
                    ],
                ],
            ],
        ];
    }

    /**
     * Load the products picked for the homepage.
     *
     * @return Collection<int, Product>
     */
    private function featuredProducts(): Collection
    {
        $featuredIds = StoreContentSetting::value('featured_product_ids');

        return Product::query()
            ->active()
            ->when($featuredIds !== null,
                fn ($query) => $query->whereIn('id', $featuredIds),
                fn ($query) => $query->where('is_featured', true))
            ->whereHas('category', fn ($query) => $query->active())
            ->with($this->listingRelations())
            ->orderBy('name')
            ->limit(8)
            ->get();
    }

    /**
     * Relations every product card in a listing needs.
     *
     * @return array<int|string, mixed>
     */
    private function listingRelations(): array
    {
        return [
            'category:id,name,slug',
            'primaryImage:id,product_id,path,alt_text',
            'variants' => fn ($query) => $query->active()->orderBy('size')->orderBy('color'),
        ];
    }

    /**
     * @param  Collection<int, Product>  $products
     * @return list<array<string, mixed>>
     */
    private function presentProducts(Collection $products, ?EventPromo $event): array
    {
        return $products->map(fn (Product $product) => $this->presentProduct($product, $event))->values()->all();
    }

    /**
     * @return array<string, mixed>
     */
    private function presentProduct(Product $product, ?EventPromo $event): array
    {
        $variants = $product->variants;
        $stock = $variants->sum('stock');
        $originalPrice = $variants->min('price') ?? $product->base_price;
        $price = app(PromotionCalculator::class)->unitPrice($product, $originalPrice, $event);

        return [
            'id' => $product->id,
            'name' => $product->name,
            'slug' => $product->slug,
            'category' => [
                'name' => $product->category->name,
                'slug' => $product->category->slug,
            ],
            'price' => $price,
            'original_price' => $originalPrice,
            'href' => route('shop.show', $product, absolute: false),
            'image' => $product->primaryImage?->path ?? '/images/lette/stitch-product-dress.jpg',
            'swatches' => $variants->pluck('color_hex')->filter()->unique()->values(),
            'available_sizes' => $variants->where('stock', '>', 0)->pluck('size')->unique()->values(),
            'stock' => $stock,
            'stock_label' => match (true) {
                $stock === 0 => 'Sold out',
                $stock <= 3 => 'Low stock',
                default => 'In stock',
            },
            'is_low_stock' => $stock > 0 && $stock <= 3,
        ];
    }
}
