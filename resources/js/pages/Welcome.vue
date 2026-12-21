<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { Cloud, Gift, Heart, Leaf, Package } from '@lucide/vue';
import { computed } from 'vue';
import CategoryArtwork from '@/components/lette/CategoryArtwork.vue';
import CloudOutline from '@/components/lette/CloudOutline.vue';
import ProductCard from '@/components/lette/ProductCard.vue';
import type { ProductCardProduct } from '@/components/lette/ProductCard.vue';
import StorefrontLayout from '@/components/lette/StorefrontLayout.vue';
import { asset, benefits, resolveCategories } from '@/data/lette';
import type { ServerCategory } from '@/data/lette';
import { shop } from '@/routes';
import { category as shopCategory } from '@/routes/shop';

const props = defineProps<{
    featuredProducts: ProductCardProduct[];
    categories?: ServerCategory[];
}>();

const categories = computed(() => resolveCategories(props.categories));

const benefitIcons = [Leaf, Cloud, Heart, Gift];
</script>

<template>
    <StorefrontLayout active="home">
        <Head
            title="Baby & Toddler Clothing Indonesia: Kids Clothes 0–5 Years"
        />

        <section class="home-hero">
            <CloudOutline class="hero-cloud hero-cloud-a" />
            <CloudOutline class="hero-cloud hero-cloud-b" />
            <CloudOutline class="hero-cloud hero-cloud-c" />
            <CloudOutline class="hero-cloud hero-cloud-d" />
            <div class="hero-content">
                <p>LETTE LITTLE</p>
                <h1>Baby & Toddler Clothing for Ages 0–5</h1>
                <span>Made light. Made gentle.</span>
                <span
                    >Koleksi baju bayi dan balita usia 0–5 tahun dengan desain
                    sederhana.</span
                >
                <Link :href="shop.url()">SHOP COLLECTION</Link>
            </div>
            <img
                class="hero-logo"
                :src="asset('hero-logo.webp')"
                alt="Lette Little logo, Made Light. Made Gentle."
                width="320"
                height="598"
                fetchpriority="high"
                decoding="async"
            />
        </section>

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
                        v-if="!category.image"
                        :href="shopCategory.url(category.slug)"
                        class="category-art-link"
                    >
                        <CategoryArtwork
                            :name="category.name"
                            :slug="category.slug"
                            show-labels
                        />
                    </Link>
                    <template v-else>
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
                            >DISCOVER {{ category.name.toUpperCase() }}</Link
                        >
                    </template>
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
                    cloud. For every little moment in your child's world.
                </span>
                <Link href="/about">OUR STORY</Link>
            </div>
            <div class="story-art" aria-hidden="true">
                <CloudOutline class="story-cloud story-cloud-a" />
                <CloudOutline class="story-cloud story-cloud-b" />
                <CloudOutline class="story-cloud story-cloud-c" />
                <img
                    :src="asset('cloud-mark.webp')"
                    alt=""
                    width="233"
                    height="154"
                    loading="lazy"
                    decoding="async"
                />
                <em>Made light. Made gentle.</em>
            </div>
        </section>

        <section class="benefit-strip">
            <article v-for="(benefit, index) in benefits" :key="benefit.title">
                <component :is="benefitIcons[index] || Package" />
                <h3>{{ benefit.title }}</h3>
                <p>{{ benefit.body }}</p>
            </article>
        </section>

        <section class="instagram-section section-shell">
            <h2>@LETTELITTLE.ID</h2>
            <a
                href="https://instagram.com/lettelittle.id"
                aria-label="Follow Lette Little on Instagram (@lettelittle.id)"
                >FOLLOW US ON INSTAGRAM</a
            >
        </section>
    </StorefrontLayout>
</template>

<style scoped>
.home-hero {
    position: relative;
    display: flex;
    min-height: clamp(430px, 45vw, 640px);
    align-items: center;
    justify-content: space-between;
    gap: 32px;
    overflow: hidden;
    padding: 0 clamp(24px, 12vw, 170px) 0 clamp(24px, 6.7vw, 96px);
    background: var(--lette-sand);
}

.hero-cloud {
    position: absolute;
    color: #a39689;
    opacity: 0.25;
    pointer-events: none;
}

.hero-cloud-a {
    top: 11%;
    left: 45%;
    width: clamp(90px, 12vw, 170px);
}

.hero-cloud-b {
    bottom: 11%;
    left: 51%;
    width: clamp(70px, 8vw, 120px);
}

.hero-cloud-c {
    top: 6%;
    right: 2%;
    width: clamp(100px, 14vw, 200px);
}

.hero-cloud-d {
    right: 4%;
    bottom: 9%;
    width: clamp(80px, 10vw, 140px);
}

.hero-logo {
    position: relative;
    z-index: 1;
    width: clamp(150px, 17vw, 250px);
    height: auto;
    flex-shrink: 0;
}

.hero-content {
    position: relative;
    z-index: 1;
    display: flex;
    max-width: 700px;
    flex-direction: column;
    justify-content: center;
    color: var(--lette-brand);
}

.hero-content p {
    margin-bottom: 18px;
    color: #a39689;
    font-size: var(--lette-eyebrow-size);
    letter-spacing: 0.2em;
}

.hero-content h1 {
    max-width: 560px;
    color: var(--lette-brand);
    font-family: var(--lette-serif-font);
    font-size: clamp(40px, 4.45vw, 64px);
    font-weight: 400;
    line-height: 1.08;
    text-wrap: balance;
}

.hero-content span {
    margin-top: 18px;
    max-width: 480px;
    color: #8b7d71;
    font-size: 17px;
    line-height: 1.5;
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
    border-color: var(--lette-brand);
    border-radius: 14px;
    background: var(--lette-brand);
    color: var(--lette-canvas);
}

.hero-content a:hover {
    background: var(--lette-ink);
    border-color: var(--lette-ink);
}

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

.category-art-link {
    display: block;
    width: 100%;
    transition: transform 240ms ease;
}

.category-art-link:hover {
    transform: translateY(-2px);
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

.category-card > a:last-child:not(.category-art-link),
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

.category-card > a:last-child:not(.category-art-link)::after {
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

.story-art {
    position: relative;
    display: flex;
    min-height: 365px;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    background: var(--lette-sand);
    color: var(--lette-brand);
}

.story-art img {
    width: 150px;
    height: auto;
}

.story-art em {
    margin-top: 20px;
    font-family: var(--lette-serif-font);
    font-size: 26px;
}

.story-cloud {
    position: absolute;
    color: #a39689;
    opacity: 0.25;
}

.story-cloud-a {
    top: 14%;
    left: 8%;
    width: 170px;
}

.story-cloud-b {
    top: 20%;
    right: 8%;
    width: 120px;
}

.story-cloud-c {
    right: 6%;
    bottom: 11%;
    width: 200px;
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

.instagram-section > a {
    margin-top: 22px;
}

@media (max-width: 680px) {
    .section-shell {
        width: min(100% - 32px, 1220px);
    }

    .home-hero {
        min-height: 0;
        flex-direction: column;
        align-items: flex-start;
        justify-content: center;
        gap: 28px;
        padding: 48px 24px 40px;
    }

    .hero-logo {
        align-self: center;
        width: 130px;
    }

    .category-grid,
    .benefit-strip {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .product-grid {
        grid-template-columns: repeat(3, minmax(0, 1fr));
    }

    .story-band {
        grid-template-columns: 1fr;
    }

    .story-art {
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
    .hero-content h1 {
        font-size: 38px;
    }

    .category-grid,
    .product-grid {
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
