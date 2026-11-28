<?php

namespace App\Services\Seo;

class PageMeta
{
    public const ROBOTS_INDEX = 'index, follow';

    public const ROBOTS_NOINDEX = 'noindex, nofollow';

    /**
     * Build the `seo` prop for a page whose text lives in config/seo.php.
     *
     * @param  list<array<string, mixed>>  $jsonLd
     * @return array{title: string, description: string, canonical: string, og_image: string|null, robots: string, json_ld: list<array<string, mixed>>}
     */
    public static function page(
        string $key,
        bool $noindex = false,
        array $jsonLd = [],
        ?string $canonical = null,
    ): array {
        return self::make(
            title: config("seo.pages.{$key}.title"),
            description: config("seo.pages.{$key}.description"),
            noindex: $noindex,
            jsonLd: $jsonLd,
            canonical: $canonical,
        );
    }

    /**
     * Build the search engine and social metadata for a page.
     *
     * When no canonical URL is given the page falls back to the current URL
     * without its query string. Each JSON-LD entry is rendered as its own
     * script tag.
     *
     * @param  list<array<string, mixed>>  $jsonLd
     * @return array{title: string, description: string, canonical: string, og_image: string|null, robots: string, json_ld: list<array<string, mixed>>}
     */
    public static function make(
        ?string $title = null,
        ?string $description = null,
        ?string $image = null,
        bool $noindex = false,
        array $jsonLd = [],
        ?string $canonical = null,
    ): array {
        return [
            'title' => self::fullTitle($title),
            'description' => self::trimDescription($description ?? config('seo.default_description')),
            'canonical' => $canonical ?? url()->current(),
            'og_image' => url($image ?? config('seo.default_image')),
            'robots' => $noindex ? self::ROBOTS_NOINDEX : self::ROBOTS_INDEX,
            'json_ld' => array_values($jsonLd),
        ];
    }

    /**
     * Append the site name unless the title already carries it.
     */
    public static function fullTitle(?string $title): string
    {
        $siteName = config('seo.site_name');

        if (blank($title) || $title === $siteName) {
            return $siteName;
        }

        if (str_contains($title, $siteName)) {
            return $title;
        }

        return $title.config('seo.title_separator').$siteName;
    }

    /**
     * Keep descriptions within the length search engines display.
     */
    private static function trimDescription(string $description): string
    {
        return str(strip_tags($description))->squish()->limit(config('seo.description_max_length'))->value();
    }
}
