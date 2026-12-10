@props(['page'])

@php
    $props = $page['props'] ?? [];
    $meta = $props['meta'] ?? [];
    $heading = $meta['heading'] ?? $meta['title'] ?? config('app.name');
    $product = $props['product'] ?? null;
    $categories = $props['categories'] ?? [];
    $faqs = $props['faqs'] ?? [];
    $productLists = array_filter([
        'featuredProducts' => $props['featuredProducts'] ?? [],
        'products' => $props['products'] ?? [],
        'relatedProducts' => $props['relatedProducts'] ?? [],
    ]);
    $navigation = [
        route('shop', absolute: false) => 'Belanja',
        route('collection', absolute: false) => 'Koleksi',
        route('about', absolute: false) => 'Tentang Kami',
        route('journal', absolute: false) => 'Jurnal',
        route('faq', absolute: false) => 'FAQ',
    ];
@endphp

<div data-seo-fallback style="max-width:960px;margin:0 auto;padding:24px 16px;font-family:system-ui,sans-serif;line-height:1.6">
    <header>
        <a href="{{ route('home') }}">{{ config('app.name') }}</a>
        <nav aria-label="Main">
            @foreach ($navigation as $href => $label)
                <a href="{{ $href }}">{{ $label }}</a>
            @endforeach
        </nav>
    </header>

    <main>
        <h1>{{ $heading }}</h1>

        @if (! empty($meta['description']))
            <p>{{ $meta['description'] }}</p>
        @endif

        @if ($product)
            <p>
                <a href="{{ route('shop.category', $product['category']['slug']) }}">{{ $product['category']['name'] }}</a>
            </p>
            @if (! empty($product['description']))
                <p>{{ $product['description'] }}</p>
            @endif
            @if (! empty($product['materials']))
                <p>{{ $product['materials'] }}</p>
            @endif
            @if (! empty($product['care_instructions']))
                <p>{{ $product['care_instructions'] }}</p>
            @endif
            <ul>
                @foreach ($product['variants'] ?? [] as $variant)
                    <li>{{ $variant['size'] }} {{ $variant['color'] }}: IDR {{ number_format((float) $variant['price'], 0, ',', '.') }}</li>
                @endforeach
            </ul>
        @endif

        @if ($categories)
            <ul>
                @foreach ($categories as $category)
                    <li><a href="{{ route('shop.category', $category['slug']) }}">{{ $category['name'] }}</a></li>
                @endforeach
            </ul>
        @endif

        @foreach ($productLists as $items)
            <ul>
                @foreach ($items as $item)
                    @continue(! isset($item['href'], $item['name'], $item['category']['name'], $item['price']))
                    <li>
                        <a href="{{ $item['href'] }}">{{ $item['name'] }}</a>
                        {{ $item['category']['name'] }}, IDR {{ number_format((float) $item['price'], 0, ',', '.') }}
                    </li>
                @endforeach
            </ul>
        @endforeach

        @foreach ($faqs as $faq)
            <h2>{{ $faq['question'] }}</h2>
            <p>{{ implode('', array_column($faq['answer'], 'text')) }}</p>
        @endforeach
    </main>
</div>
