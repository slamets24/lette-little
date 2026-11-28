<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import { Search, SlidersHorizontal } from '@lucide/vue';
import { computed, onMounted, reactive, ref } from 'vue';
import LetteButton from '@/components/lette/LetteButton.vue';
import ProductCard from '@/components/lette/ProductCard.vue';
import type { ProductCardProduct } from '@/components/lette/ProductCard.vue';
import StorefrontLayout from '@/components/lette/StorefrontLayout.vue';
import {
    categories as fallbackCategories,
    products as fallbackProducts,
} from '@/data/lette';
import { shop } from '@/routes';

type CategoryOption = {
    id: number;
    name: string;
    slug: string;
};

type ShopFilters = {
    q: string;
    category: string;
    collection: string;
    size: string;
    in_stock: boolean;
    min_price: number | null;
    max_price: number | null;
};

const props = defineProps<{
    categories?: CategoryOption[];
    collections?: (CategoryOption & {
        subtitle?: string | null;
        description?: string | null;
        banner_image?: string | null;
    })[];
    products?: ProductCardProduct[];
    sizes?: string[];
    filters?: ShopFilters;
}>();

const defaultFilters: ShopFilters = {
    q: '',
    category: '',
    collection: '',
    size: '',
    in_stock: false,
    min_price: null,
    max_price: null,
};

const form = reactive<ShopFilters>({ ...defaultFilters, ...props.filters });
const selectedCollection = computed(() =>
    props.collections?.find(
        (collection) => collection.slug === form.collection,
    ),
);
function collectionImage(path: string) {
    return path.startsWith('/') || path.startsWith('http')
        ? path
        : '/storage/' + path;
}
const fallbackCategoryOptions = fallbackCategories.map((category, index) => ({
    id: index + 1,
    name: category.name,
    slug: category.slug,
}));
const categoryOptions = computed<CategoryOption[]>(
    () => props.categories ?? fallbackCategoryOptions,
);
const productOptions = computed<ProductCardProduct[]>(
    () => props.products ?? fallbackProducts,
);
const sizeOptions = computed(
    () => props.sizes ?? ['0-3M', '3-6M', '6-12M', '12-18M'],
);
const searchInput = ref<HTMLInputElement | null>(null);
const resultLabel = computed(() => {
    const total = productOptions.value.length;

    return total === 1 ? '1 piece' : `${total} pieces`;
});
const hasActiveFilters = computed(
    () =>
        Boolean(form.q) ||
        Boolean(form.category) ||
        Boolean(form.collection) ||
        Boolean(form.size) ||
        form.in_stock ||
        Boolean(form.min_price) ||
        Boolean(form.max_price),
);

onMounted(() => {
    if (window.location.hash === '#shop-search') {
        searchInput.value?.focus();
    }
});

function cleanFilters() {
    return Object.fromEntries(
        Object.entries(form).filter(
            ([, value]) => value !== '' && value !== null && value !== false,
        ),
    );
}

function applyFilters() {
    router.get(shop.url(), cleanFilters(), {
        preserveScroll: true,
        preserveState: true,
        replace: true,
    });
}

function setCategory(category: string) {
    form.category = category;
    applyFilters();
}

function setSize(size: string) {
    form.size = form.size === size ? '' : size;
    applyFilters();
}

function resetFilters() {
    form.q = '';
    form.category = '';
    form.collection = '';
    form.size = '';
    form.in_stock = false;
    form.min_price = null;
    form.max_price = null;
    applyFilters();
}
</script>

<template>
    <StorefrontLayout active="shop">
        <Head :title="$page.props.seo.title" />

        <section class="shop-hero">
            <p>{{ selectedCollection?.subtitle || 'SHOP' }}</p>
            <h1>
                {{
                    selectedCollection?.name ||
                    'Soft essentials for every little beginning.'
                }}
            </h1>
            <span>{{
                selectedCollection?.description ||
                'Browse calm, breathable pieces designed for newborn gifting, daily dressing, and slow family mornings.'
            }}</span>
            <img
                v-if="selectedCollection?.banner_image"
                :src="collectionImage(selectedCollection.banner_image)"
                :alt="selectedCollection.name"
                class="mt-6 aspect-[3/1] w-full object-cover"
            />
        </section>

        <form class="shop-toolbar" @submit.prevent="applyFilters">
            <label class="shop-search-field">
                <Search />
                <span class="sr-only">Search products</span>
                <input
                    id="shop-search"
                    ref="searchInput"
                    v-model="form.q"
                    type="search"
                    placeholder="Search dresses, rompers, sets..."
                />
            </label>

            <div class="price-field">
                <label>
                    <span class="sr-only">Minimum price</span>
                    <input
                        v-model="form.min_price"
                        type="number"
                        min="0"
                        step="10000"
                        inputmode="numeric"
                        placeholder="Min price"
                    />
                </label>
                <span aria-hidden="true">–</span>
                <label>
                    <span class="sr-only">Maximum price</span>
                    <input
                        v-model="form.max_price"
                        type="number"
                        min="0"
                        step="10000"
                        inputmode="numeric"
                        placeholder="Max price"
                    />
                </label>
            </div>

            <label class="stock-toggle">
                <input
                    v-model="form.in_stock"
                    type="checkbox"
                    @change="applyFilters"
                />
                In stock
            </label>

            <LetteButton type="submit"><SlidersHorizontal /> Apply</LetteButton>
        </form>

        <section class="category-tabs" aria-label="Product categories">
            <LetteButton
                variant="chip"
                :selected="form.category === ''"
                @click="setCategory('')"
            >
                All Products
            </LetteButton>
            <LetteButton
                v-for="category in categoryOptions"
                :key="category.slug"
                variant="chip"
                :selected="form.category === category.slug"
                @click="setCategory(category.slug)"
            >
                {{ category.name }}
            </LetteButton>
        </section>

        <section
            v-if="collections?.length"
            class="category-tabs"
            aria-label="Koleksi produk"
        >
            <LetteButton
                variant="chip"
                :selected="!form.collection"
                @click="
                    form.collection = '';
                    applyFilters();
                "
            >
                Semua koleksi
            </LetteButton>
            <LetteButton
                v-for="collection in collections"
                :key="collection.id"
                variant="chip"
                :selected="form.collection === collection.slug"
                @click="
                    form.collection = collection.slug;
                    applyFilters();
                "
            >
                {{ collection.name }}
            </LetteButton>
        </section>

        <section class="size-tabs" aria-label="Product sizes">
            <LetteButton
                v-for="size in sizeOptions"
                :key="size"
                variant="chip"
                :selected="form.size === size"
                @click="setSize(size)"
            >
                {{ size }}
            </LetteButton>
        </section>

        <div class="shop-results">
            <p aria-live="polite">Showing {{ resultLabel }}</p>
            <LetteButton
                v-if="hasActiveFilters"
                variant="secondary"
                @click="resetFilters"
            >
                Clear filters
            </LetteButton>
        </div>

        <section
            v-if="productOptions.length"
            class="product-grid"
            aria-label="All products"
        >
            <ProductCard
                v-for="product in productOptions"
                :key="product.name"
                :product="product"
            />
        </section>

        <section v-else class="empty-state">
            <h2>No products found.</h2>
            <p>Try a different category, size, or search term.</p>
            <LetteButton variant="secondary" @click="resetFilters">
                Reset filters
            </LetteButton>
        </section>
    </StorefrontLayout>
</template>

<style scoped>
.shop-hero,
.shop-toolbar,
.category-tabs,
.size-tabs,
.product-grid {
    width: min(100% - 48px, 1220px);
    margin: 0 auto;
}

.shop-hero {
    display: grid;
    justify-items: center;
    padding: 74px 0 38px;
    text-align: center;
}

.shop-hero p {
    color: var(--lette-muted);
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.18em;
}

.shop-hero h1 {
    max-width: 720px;
    margin-top: 18px;
    color: var(--lette-brand);
    font-family: var(--lette-heading-font);
    font-size: var(--lette-h1-size);
    font-weight: 400;
    line-height: var(--lette-h1-line);
}

.shop-hero span {
    max-width: 590px;
    margin-top: 18px;
    color: var(--lette-text);
    font-size: var(--lette-body-size);
    line-height: var(--lette-body-line);
}

.shop-toolbar {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    margin-bottom: 18px;
}

.shop-search-field,
.price-field label {
    border: 1px solid var(--lette-border);
    background: var(--lette-surface);
    color: var(--lette-text);
}

.shop-search-field,
.price-field label {
    display: flex;
    align-items: center;
    gap: 10px;
    min-height: var(--lette-cta-height);
    padding: 0 16px;
}

.shop-search-field {
    flex: 1 1 240px;
}

.price-field {
    display: flex;
    align-items: center;
    gap: 8px;
    color: var(--lette-muted);
}

.price-field label {
    width: 128px;
    padding: 0 12px;
}

.price-field input::-webkit-outer-spin-button,
.price-field input::-webkit-inner-spin-button {
    margin: 0;
    -webkit-appearance: none;
    appearance: none;
}

.shop-results {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    width: min(100% - 48px, 1220px);
    margin: 0 auto 20px;
    color: var(--lette-muted);
    font-size: var(--lette-small-size);
    line-height: var(--lette-small-line);
    letter-spacing: 0.04em;
}

.shop-toolbar svg {
    width: 18px;
    height: 18px;
    color: var(--lette-brand);
    stroke-width: 1.4;
}

.shop-toolbar input {
    min-width: 0;
    flex: 1;
    border: 0;
    background: transparent;
    color: var(--lette-text);
    font-size: 13px;
}

.stock-toggle {
    display: inline-flex;
    min-height: var(--lette-cta-height);
    align-items: center;
    gap: 8px;
    padding: 0 4px;
    color: var(--lette-text);
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.1em;
    text-transform: uppercase;
}

.stock-toggle input {
    width: 15px;
    height: 15px;
    accent-color: var(--lette-brand);
}

.category-tabs,
.size-tabs {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
}

.category-tabs {
    margin-bottom: 34px;
}

.size-tabs {
    margin-top: -18px;
    margin-bottom: 34px;
}

.product-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 28px 16px;
    padding-bottom: 72px;
}

.empty-state {
    display: grid;
    justify-items: center;
    gap: 12px;
    width: min(100% - 48px, 1220px);
    margin: 0 auto;
    padding: 64px 0 92px;
    text-align: center;
}

.empty-state h2 {
    color: var(--lette-brand);
    font-family: var(--lette-heading-font);
    font-size: var(--lette-h2-size);
    font-weight: 400;
    line-height: var(--lette-h2-line);
}

.empty-state p {
    color: var(--lette-text);
    font-size: var(--lette-body-size);
    line-height: var(--lette-body-line);
}

.empty-state .lette-button {
    margin-top: 8px;
}

@media (max-width: 780px) {
    .shop-hero,
    .shop-toolbar,
    .category-tabs,
    .size-tabs,
    .product-grid {
        width: min(100% - 32px, 1220px);
    }

    .shop-toolbar,
    .product-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .shop-toolbar label:not(.stock-toggle) {
        grid-column: 1 / -1;
    }

    .stock-toggle {
        min-height: var(--lette-cta-height);
    }
}
</style>
