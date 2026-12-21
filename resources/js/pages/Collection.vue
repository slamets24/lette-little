<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { computed } from 'vue';
import CategoryArtwork from '@/components/lette/CategoryArtwork.vue';
import StorefrontLayout from '@/components/lette/StorefrontLayout.vue';
import { resolveCategories } from '@/data/lette';
import type { ServerCategory } from '@/data/lette';
import { category as shopCategory } from '@/routes/shop';

const props = defineProps<{
    categories?: ServerCategory[];
}>();

const categories = computed(() => resolveCategories(props.categories));
</script>

<template>
    <StorefrontLayout active="collection">
        <Head title="Collection: Baby & Toddler Clothing 0–5 Years" />

        <section class="collection-hero">
            <p>CLOUD BEGINNING COLLECTION</p>
            <h1>Baby & Toddler Clothing Collection</h1>
            <span
                >Koleksi baju bayi dan balita usia 0–5 tahun, per
                kategori.</span
            >
        </section>

        <section class="collection-grid">
            <article
                v-for="category in categories"
                :key="category.slug"
                class="collection-card"
            >
                <img
                    v-if="category.image"
                    :src="category.image"
                    :alt="category.name"
                    width="166"
                    height="166"
                />
                <CategoryArtwork
                    v-else
                    :name="category.name"
                    :slug="category.slug"
                    aria-hidden="true"
                />
                <div>
                    <span>{{ category.name }}</span>
                    <p>{{ category.intro }}</p>
                    <Link :href="shopCategory.url(category.slug)"
                        >SHOP {{ category.name.toUpperCase() }}</Link
                    >
                </div>
            </article>
        </section>
    </StorefrontLayout>
</template>

<style scoped>
.collection-hero,
.collection-grid {
    width: min(100% - 48px, 1220px);
    margin: 0 auto;
}

.collection-hero {
    display: grid;
    justify-items: center;
    padding: 74px 0 42px;
    text-align: center;
}

.collection-hero p {
    color: var(--lette-muted);
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.18em;
}

.collection-hero h1 {
    max-width: 780px;
    margin-top: 18px;
    color: var(--lette-brand);
    font-family: var(--lette-heading-font);
    font-size: clamp(36px, 5vw, 62px);
    font-weight: 400;
    line-height: 1.16;
}

.collection-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 18px;
    padding-bottom: 74px;
}

.collection-card {
    display: grid;
    grid-template-columns: minmax(170px, 42%) 1fr;
    min-height: 290px;
    background: var(--lette-sand);
}

.collection-card img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.collection-card .category-artwork {
    display: flex;
    height: 100%;
    padding: 0;
    aspect-ratio: auto;
    border-radius: 0;
}

.collection-card div {
    display: grid;
    align-content: center;
    padding: 34px;
}

.collection-card span {
    color: var(--lette-brand);
    font-family: var(--lette-heading-font);
    font-size: 30px;
    font-weight: 400;
}

.collection-card p {
    margin-top: 14px;
    color: var(--lette-text);
    font-size: 13px;
    line-height: 1.8;
}

.collection-card a {
    width: fit-content;
    margin-top: 24px;
    border-bottom: 1px solid var(--lette-brand);
    color: var(--lette-text);
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 0.14em;
}

@media (max-width: 900px) {
    .collection-hero,
    .collection-grid {
        width: min(100% - 32px, 1220px);
    }

    .collection-grid,
    .collection-card {
        grid-template-columns: 1fr;
    }

    .collection-card img {
        aspect-ratio: 4 / 3;
    }
}
</style>
