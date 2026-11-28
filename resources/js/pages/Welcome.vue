<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { Cloud, Gift, Heart, Leaf, Package } from '@lucide/vue';
import { computed, ref } from 'vue';
import ProductCard from '@/components/lette/ProductCard.vue';
import type { ProductCardProduct } from '@/components/lette/ProductCard.vue';
import StorefrontLayout from '@/components/lette/StorefrontLayout.vue';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogTitle,
} from '@/components/ui/dialog';
import { asset, benefits, categories } from '@/data/lette';
import { shop } from '@/routes';
import { category as shopCategory } from '@/routes/shop';

const props = defineProps<{
    featuredProducts: ProductCardProduct[];
    approvedReviews?: {
        id: number;
        customer_name: string;
        rating: number;
        comment: string;
        product_name: string;
        product_url: string;
    }[];
    storeContent?: {
        hero: {
            id: string;
            link: string | null;
            desktop_url: string;
            mobile_url: string;
        }[];
        promoPopup: {
            title: string;
            subtitle: string;
            cta_text: string;
            cta_url: string;
            image_url: string;
            version: number;
        } | null;
    };
}>();

const bannerIndex = ref(0);
const currentBanner = computed(
    () => props.storeContent?.hero[bannerIndex.value],
);
const popupOpen = ref(Boolean(props.storeContent?.promoPopup));

const benefitIcons = [Leaf, Cloud, Heart, Gift];
const instagramImages = [
    asset('stitch-dresses.jpg'),
    asset('stitch-rompers.jpg'),
    asset('stitch-sets.jpg'),
    asset('stitch-product-luna.jpg'),
    asset('stitch-story.jpg'),
    asset('stitch-insta-clouds.jpg'),
];
</script>

<template>
    <StorefrontLayout active="home">
        <Head :title="$page.props.seo.title" />

        <section class="home-hero">
            <picture v-if="currentBanner">
                <source
                    media="(max-width: 680px)"
                    :srcset="currentBanner.mobile_url"
                />
                <img
                    :src="currentBanner.desktop_url"
                    alt="Lette Little collection"
                    width="1920"
                    height="800"
                    fetchpriority="high"
                />
            </picture>
            <img
                v-else
                :src="asset('stitch-hero.jpg')"
                alt="Lette Little soft baby essentials"
                width="444"
                height="291"
                fetchpriority="high"
                decoding="async"
            />
            <a
                v-if="currentBanner?.link"
                :href="currentBanner.link"
                class="banner-link"
                aria-label="View banner collection"
            ></a>
            <div v-if="!currentBanner" class="hero-content">
                <p>Lette Little</p>
                <h1>Made Light.<br />Made Gentle.</h1>
                <span>Soft essentials for little beginnings.</span>
                <Link :href="shop.url()">SHOP COLLECTION</Link>
            </div>
            <div
                v-if="(storeContent?.hero.length ?? 0) > 1"
                class="banner-controls"
            >
                <button
                    v-for="(banner, i) in storeContent?.hero"
                    :key="banner.id"
                    type="button"
                    :aria-label="`Banner ${i + 1}`"
                    :aria-pressed="bannerIndex === i"
                    @click="bannerIndex = i"
                >
                    {{ i + 1 }}
                </button>
            </div>
        </section>

        <Dialog v-if="storeContent?.promoPopup" v-model:open="popupOpen">
            <DialogContent class="overflow-hidden bg-background p-6">
                <img
                    :src="storeContent.promoPopup.image_url"
                    :alt="storeContent.promoPopup.title"
                    width="800"
                    height="600"
                    class="aspect-4/3 w-full object-cover"
                />
                <DialogTitle>{{ storeContent.promoPopup.title }}</DialogTitle>
                <DialogDescription>{{
                    storeContent.promoPopup.subtitle
                }}</DialogDescription>
                <a
                    :href="storeContent.promoPopup.cta_url"
                    class="inline-flex min-h-11 items-center justify-center border bg-primary px-4 text-primary-foreground"
                    >{{ storeContent.promoPopup.cta_text }}</a
                >
            </DialogContent>
        </Dialog>

        <section class="collection-section section-shell">
            <div class="section-title">
                <Cloud />
                <h2>Cloud Beginning Collection</h2>
            </div>
            <div class="category-grid">
                <article
                    v-for="category in categories"
                    :key="category.slug"
                    class="category-card"
                >
                    <Link
                        :href="shopCategory.url(category.slug)"
                        class="category-image"
                    >
                        <img
                            :src="category.image"
                            :alt="category.name"
                            width="166"
                            height="166"
                        />
                    </Link>
                    <h3>{{ category.name }}</h3>
                    <Link :href="shopCategory.url(category.slug)"
                        >DISCOVER</Link
                    >
                </article>
            </div>
        </section>

        <section class="section-shell best-seller-section">
            <h2>Best Sellers</h2>
            <div v-if="featuredProducts.length" class="product-grid">
                <ProductCard
                    v-for="product in featuredProducts"
                    :key="product.name"
                    :product="product"
                />
            </div>
            <p v-else class="empty-featured">
                Featured pieces will appear here when they are published.
            </p>
            <Link class="outline-link" :href="shop.url()"
                >VIEW ALL PRODUCTS</Link
            >
        </section>

        <section class="story-band">
            <div class="story-copy">
                <p>OUR STORY</p>
                <h2>As light as love,<br />as gentle as a touch.</h2>
                <Cloud />
                <span>
                    Lette Little was born from a simple idea. To create clothing
                    that feels as gentle as a mother's touch and as light as a
                    cloud. For every little moment in your little one's world.
                </span>
                <Link href="/about">OUR STORY</Link>
            </div>
            <img
                :src="asset('stitch-story.jpg')"
                alt="Lette Little sketches and soft packaging"
                width="433"
                height="229"
            />
        </section>

        <section class="benefit-strip">
            <article v-for="(benefit, index) in benefits" :key="benefit.title">
                <component :is="benefitIcons[index] || Package" />
                <h3>{{ benefit.title }}</h3>
                <p>{{ benefit.body }}</p>
            </article>
        </section>

        <section
            v-if="approvedReviews?.length"
            class="section-shell space-y-6 py-12"
            aria-labelledby="home-reviews-title"
        >
            <h2 id="home-reviews-title" class="text-center text-3xl">
                Ulasan pembeli
            </h2>
            <div class="grid gap-x-8 gap-y-6 md:grid-cols-2">
                <figure
                    v-for="review in approvedReviews"
                    :key="review.id"
                    class="space-y-3 border-t border-[var(--lette-line)] py-5"
                >
                    <p class="text-sm">{{ review.rating }} dari 5 bintang</p>
                    <blockquote
                        class="text-sm leading-relaxed break-words whitespace-pre-wrap"
                    >
                        {{ review.comment }}
                    </blockquote>
                    <figcaption class="space-y-1 text-sm">
                        <p class="font-semibold">{{ review.customer_name }}</p>
                        <Link
                            :href="review.product_url"
                            class="underline underline-offset-4"
                            >{{ review.product_name }}</Link
                        >
                    </figcaption>
                </figure>
            </div>
        </section>

        <section class="instagram-section section-shell">
            <h2>@LETTELITTLE.ID</h2>
            <div class="instagram-grid">
                <img
                    v-for="(image, index) in instagramImages"
                    :key="`${image}-${index}`"
                    :src="image"
                    alt="Lette Little Instagram moment"
                    width="166"
                    height="166"
                    loading="lazy"
                />
            </div>
            <a href="https://instagram.com/lettelittle.id"
                >FOLLOW US ON INSTAGRAM</a
            >
        </section>
    </StorefrontLayout>
</template>

<style scoped>
.banner-link {
    position: absolute;
    inset: 0;
    z-index: 2;
}
.banner-controls {
    position: absolute;
    bottom: 16px;
    right: 24px;
    z-index: 3;
    display: flex;
    gap: 8px;
}
.banner-controls button {
    width: 44px;
    height: 44px;
    border: 1px solid var(--lette-brand);
    background: var(--lette-surface);
    color: var(--lette-ink);
    cursor: pointer;
}
.banner-controls button[aria-pressed='true'] {
    background: var(--lette-brand);
    color: var(--lette-surface);
}
.banner-link:focus-visible,
.banner-controls button:focus-visible {
    outline: 3px solid var(--lette-ink);
    outline-offset: 2px;
}
.home-hero {
    position: relative;
    min-height: clamp(430px, 45vw, 560px);
    overflow: hidden;
    background: linear-gradient(90deg, #9a8b76 0%, #b5a68e 42%, #d6cbb7 100%);
}

.home-hero img {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center right;
}

.home-hero::after {
    position: absolute;
    inset: 0;
    content: '';
    background: linear-gradient(
        90deg,
        rgba(64, 50, 38, 0.46),
        rgba(64, 50, 38, 0.16) 46%,
        rgba(64, 50, 38, 0.02)
    );
}

.hero-content {
    position: relative;
    z-index: 1;
    display: flex;
    width: min(100% - 48px, 1220px);
    min-height: inherit;
    flex-direction: column;
    justify-content: center;
    margin: 0 auto;
    color: #fffaf1;
}

.hero-content p {
    margin-bottom: 18px;
    font-size: 13px;
    letter-spacing: 0.02em;
}

.hero-content h1 {
    max-width: 560px;
    color: #fffaf1;
    font-family: var(--lette-heading-font);
    font-size: clamp(42px, 5vw, 72px);
    font-weight: 400;
    line-height: 1.14;
}

.hero-content span {
    margin-top: 18px;
    font-size: 17px;
}

.hero-content a,
.story-copy a,
.outline-link {
    display: inline-flex;
    width: fit-content;
    min-height: var(--lette-cta-height);
    align-items: center;
    justify-content: center;
    border: 1px solid rgba(108, 91, 78, 0.34);
    background: var(--lette-surface);
    color: var(--lette-text);
    padding: 0 var(--lette-cta-padding);
    font-size: var(--lette-cta-size);
    font-weight: 700;
    letter-spacing: var(--lette-cta-tracking);
    text-transform: uppercase;
    transition:
        background 180ms ease,
        border-color 180ms ease,
        transform 180ms ease;
}

.hero-content a {
    margin-top: 32px;
    min-width: 200px;
}

.hero-content a:hover,
.story-copy a:hover,
.outline-link:hover {
    border-color: var(--lette-brand);
    background: var(--lette-sand);
    transform: translateY(-1px);
}

.section-shell {
    width: min(100% - 48px, 1220px);
    margin: 0 auto;
}

.collection-section {
    padding: 36px 0 22px;
}

.section-title {
    display: grid;
    justify-items: center;
    gap: 6px;
    margin-bottom: 26px;
    color: var(--lette-brand);
    text-align: center;
}

.section-title svg {
    width: 28px;
    height: 20px;
    stroke-width: 1.2;
}

.section-title h2,
.best-seller-section h2,
.instagram-section h2 {
    color: var(--lette-brand);
    font-family: var(--lette-heading-font);
    font-size: clamp(24px, 2.35vw, 32px);
    font-weight: 400;
    line-height: 1.25;
    text-align: center;
}

.category-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 14px;
}

.category-card {
    display: grid;
    justify-items: center;
    text-align: center;
}

.category-image {
    display: block;
    aspect-ratio: 1;
    width: 100%;
    overflow: hidden;
    background: var(--lette-placeholder);
}

.category-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 420ms ease;
}

.category-card:hover img {
    transform: scale(1.04);
}

.category-card h3 {
    margin-top: 13px;
    color: var(--lette-brand);
    font-family: var(--lette-heading-font);
    font-size: 17px;
    font-weight: 400;
}

.category-card > a:last-child,
.instagram-section > a {
    display: inline-flex;
    min-height: 32px;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    margin-top: 3px;
    color: var(--lette-text);
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 0.12em;
}

.category-card > a:last-child::after {
    display: block;
    width: 35px;
    height: 1px;
    margin: 7px auto 0;
    background: var(--lette-brand);
    content: '';
}

.best-seller-section {
    display: grid;
    justify-items: center;
    padding: 28px 0 44px;
}

.product-grid {
    display: grid;
    width: 100%;
    grid-template-columns: repeat(5, minmax(0, 1fr));
    gap: 16px;
    margin-top: 24px;
}

.empty-featured {
    margin-top: 24px;
    color: var(--lette-muted);
    font-size: 14px;
    text-align: center;
}

.outline-link {
    min-width: 200px;
    margin-top: 34px;
}

.story-band {
    display: grid;
    grid-template-columns: minmax(320px, 43%) minmax(0, 1fr);
    background: #ebe4dc;
}

.story-copy {
    position: relative;
    display: grid;
    align-content: center;
    justify-items: start;
    min-height: 365px;
    padding: 64px clamp(28px, 7vw, 96px);
}

.story-copy > p {
    color: var(--lette-text);
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.15em;
}

.story-copy h2 {
    margin-top: 20px;
    color: var(--lette-brand);
    font-family: var(--lette-heading-font);
    font-size: clamp(28px, 3vw, 40px);
    font-weight: 400;
    line-height: 1.22;
}

.story-copy svg {
    position: absolute;
    right: 20%;
    top: 42%;
    width: 34px;
    height: 24px;
    color: #a89485;
    stroke-width: 1.25;
}

.story-copy span {
    max-width: 330px;
    margin-top: 22px;
    color: var(--lette-text);
    font-size: 13px;
    line-height: 1.9;
}

.story-copy a {
    min-width: 160px;
    margin-top: 28px;
    background: transparent;
}

.story-band > img {
    width: 100%;
    height: 100%;
    min-height: 365px;
    object-fit: cover;
}

.benefit-strip {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    border-bottom: 1px solid var(--lette-line);
    background: var(--lette-canvas);
}

.benefit-strip article {
    display: grid;
    justify-items: center;
    min-height: 165px;
    align-content: center;
    border-right: 1px solid var(--lette-line);
    padding: 24px;
    text-align: center;
}

.benefit-strip article:last-child {
    border-right: 0;
}

.benefit-strip svg {
    width: 30px;
    height: 30px;
    margin-bottom: 11px;
    color: var(--lette-brand);
    stroke-width: 1.2;
}

.benefit-strip h3 {
    color: var(--lette-brand);
    font-family: var(--lette-heading-font);
    font-size: 15px;
    font-weight: 400;
}

.benefit-strip p {
    max-width: 170px;
    margin-top: 5px;
    color: var(--lette-text);
    font-size: 12px;
    line-height: 1.55;
}

.instagram-section {
    display: grid;
    justify-items: center;
    padding: 38px 0 48px;
}

.instagram-grid {
    display: grid;
    width: 100%;
    grid-template-columns: repeat(6, minmax(0, 1fr));
    gap: 10px;
    margin-top: 24px;
}

.instagram-grid img {
    aspect-ratio: 1;
    width: 100%;
    height: auto;
    object-fit: cover;
}

.instagram-section > a {
    margin-top: 22px;
}

@media (max-width: 680px) {
    .section-shell,
    .hero-content {
        width: min(100% - 32px, 1220px);
    }

    /* Keep the subject in frame instead of cropping it off the top. */
    .home-hero {
        min-height: 400px;
    }

    .home-hero img {
        object-position: 68% 25%;
    }

    .category-grid,
    .benefit-strip {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .product-grid,
    .instagram-grid {
        grid-template-columns: repeat(3, minmax(0, 1fr));
    }

    .story-band {
        grid-template-columns: 1fr;
    }

    .story-band > img {
        min-height: 280px;
    }

    .benefit-strip article:nth-child(2) {
        border-right: 0;
    }

    .benefit-strip article:nth-child(-n + 2) {
        border-bottom: 1px solid var(--lette-line);
    }
}

@media (max-width: 560px) {
    .home-hero {
        min-height: 520px;
    }

    .home-hero::after {
        background: linear-gradient(
            180deg,
            rgba(57, 46, 38, 0.05),
            rgba(57, 46, 38, 0.54)
        );
    }

    .home-hero img {
        width: 100%;
    }

    .hero-content {
        justify-content: end;
        padding-bottom: 54px;
    }

    .hero-content h1 {
        font-size: 42px;
    }

    .category-grid,
    .product-grid,
    .instagram-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .benefit-strip {
        grid-template-columns: 1fr;
    }

    .benefit-strip article,
    .benefit-strip article:nth-child(2) {
        border-right: 0;
    }

    .benefit-strip article:not(:last-child) {
        border-bottom: 1px solid var(--lette-line);
    }
}
</style>
