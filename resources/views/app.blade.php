@php($isStorefront = ! Illuminate\Support\Str::startsWith($page['component'], ['auth/', 'admin/', 'settings/']) && $page['component'] !== 'Dashboard')
<!DOCTYPE html>
<html lang="{{ $isStorefront ? 'en' : str_replace('_', '-', app()->getLocale()) }}"  @class(['dark' => ($appearance ?? 'system') == 'dark'])>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        {{-- Inline script to detect system dark mode preference and apply it immediately --}}
        <script>
            (function() {
                const appearance = '{{ $appearance ?? "system" }}';

                if (appearance === 'system') {
                    const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;

                    if (prefersDark) {
                        document.documentElement.classList.add('dark');
                    }
                }
            })();
        </script>

        {{-- Inline style to set the HTML background color based on our theme in app.css --}}
        <style>
            html {
                background-color: oklch(1 0 0);
            }

            html.dark {
                background-color: oklch(0.145 0 0);
            }
        </style>

        <link rel="icon" href="/favicon.ico" sizes="any">
        <link rel="icon" href="/favicon.svg" type="image/svg+xml">
        <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
        <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
        <link rel="apple-touch-icon" href="/apple-touch-icon.png">

        @php($seo = $page['props']['seo'] ?? [])
        @php($siteName = config('seo.site_name'))
        @php($title = $seo['title'] ?? $siteName)
        @php($canonical = $seo['canonical'] ?? url()->current())

        <meta property="og:type" content="website">
        <meta property="og:site_name" content="{{ $siteName }}">
        <meta name="twitter:card" content="summary_large_image">

        {{-- Storefront and auth pages use the brand fonts; the admin and settings shells do not. --}}
        @if ($isStorefront || Illuminate\Support\Str::startsWith($page['component'], 'auth/'))
            <link rel="preconnect" href="https://fonts.googleapis.com">
            <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
            <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap">
        @endif

        @if ($page['component'] === 'Welcome')
            <link rel="preload" as="image" href="/images/lette/stitch-hero.jpg" fetchpriority="high">
        @endif

        @vite(['resources/css/app.css', 'resources/js/app.ts', "resources/js/pages/{$page['component']}.vue"])
        {{--
            Page metadata for crawlers that do not run JavaScript. Each tag carries
            the data-inertia key that resources/js/layouts/SeoLayout.vue gives it,
            so client-side visits replace or remove these tags instead of keeping
            the first page's values. With SSR enabled the SSR head renders them.
        --}}
        <x-inertia::head>
            <title>{{ $title }}</title>
            <meta name="description" content="{{ $seo['description'] ?? '' }}" data-inertia="description">
            <meta name="robots" content="{{ $seo['robots'] ?? 'index, follow' }}" data-inertia="robots">
            <link rel="canonical" href="{{ $canonical }}" data-inertia="canonical">
            <meta property="og:title" content="{{ $title }}" data-inertia="og:title">
            <meta property="og:description" content="{{ $seo['description'] ?? '' }}" data-inertia="og:description">
            <meta property="og:url" content="{{ $canonical }}" data-inertia="og:url">
            @if (! empty($seo['og_image']))
                <meta property="og:image" content="{{ $seo['og_image'] }}" data-inertia="og:image">
            @endif
            <meta name="twitter:title" content="{{ $title }}" data-inertia="twitter:title">
            <meta name="twitter:description" content="{{ $seo['description'] ?? '' }}" data-inertia="twitter:description">
            @foreach ($seo['json_ld'] ?? [] as $jsonLd)
                <script type="application/ld+json" data-inertia="json-ld-{{ $loop->index }}">{!! json_encode($jsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>
            @endforeach
        </x-inertia::head>
    </head>
    <body class="font-sans antialiased">
        <x-inertia::app />
    </body>
</html>
