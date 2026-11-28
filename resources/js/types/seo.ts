/**
 * Search engine metadata built by App\Services\Seo\PageMeta and rendered by
 * the server in app.blade.php. Pages reuse `title` in their <Head> tag.
 */
export type Seo = {
    title: string;
    description: string;
    canonical: string;
    og_image: string | null;
    robots: string;
    json_ld: Record<string, unknown>[];
};
