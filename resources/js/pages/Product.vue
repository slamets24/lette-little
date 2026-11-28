<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import LetteButton from '@/components/lette/LetteButton.vue';
import ProductCard from '@/components/lette/ProductCard.vue';
import type { ProductCardProduct } from '@/components/lette/ProductCard.vue';
import StorefrontLayout from '@/components/lette/StorefrontLayout.vue';
import { useCart } from '@/composables/useCart';
import {
    colorOptions,
    initialVariantId,
    isSoldOut,
    stockMessage,
    variantIdForColor,
    variantsForColor,
} from '@/lib/productVariants';
import { openSupportChat } from '@/lib/supportChat';
import { careGuide, cart, shop, sizeGuide } from '@/routes';
import { store as reviewStore } from '@/routes/reviews';
import { category as shopCategory } from '@/routes/shop';

type ProductImage = {
    id: number;
    path: string;
    alt_text: string;
    is_primary: boolean;
};

type ProductVariant = {
    id: number;
    sku: string;
    size: string;
    color: string;
    color_hex: string | null;
    price: number;
    original_price?: number;
    stock: number;
    is_available: boolean;
};

type ProductDetail = {
    id: number;
    name: string;
    slug: string;
    description: string | null;
    materials: string | null;
    care_instructions: string | null;
    category: {
        name: string;
        slug: string;
        size_chart_url?: string | null;
    };
    images: ProductImage[];
    variants: ProductVariant[];
};

const props = defineProps<{
    product: ProductDetail;
    relatedProducts: ProductCardProduct[];
    reviews: {
        total: number;
        average: number | null;
        data: {
            id: number;
            customer_name: string;
            rating: number;
            comment: string;
            created_at: string;
        }[];
        eligibleItems: { id: number; order_number: string; variant: string }[];
    };
}>();

const reviewForm = useForm({
    order_item_id: props.reviews.eligibleItems[0]?.id ?? '',
    rating: 5,
    comment: '',
});
function submitReview(): void {
    if (!reviewForm.order_item_id) {
        return;
    }

    reviewForm.post(reviewStore.url(reviewForm.order_item_id), {
        preserveScroll: true,
        onSuccess: () => reviewForm.reset('comment'),
    });
}

const fallbackImage = '/images/lette/stitch-product-dress.jpg';
const swatchFallback = '#e8dfd4';
const galleryImages = computed(() =>
    props.product.images.length
        ? props.product.images.map((image) => ({
              id: image.id,
              path: image.path,
              alt: image.alt_text || props.product.name,
          }))
        : [{ id: 0, path: fallbackImage, alt: props.product.name }],
);
const activeImageIndex = ref(0);
const galleryTrack = ref<HTMLElement | null>(null);

const quantity = ref(1);
const justAdded = ref(false);
const { addItem } = useCart();

const selectedVariantId = ref<number | null>(
    initialVariantId(props.product.variants),
);
const soldOut = computed(() => isSoldOut(props.product.variants));
const selectedVariant = computed(
    () =>
        props.product.variants.find(
            (variant) => variant.id === selectedVariantId.value,
        ) ?? null,
);
const colors = computed(() => colorOptions(props.product.variants));
const selectedColor = ref<string | null>(
    selectedVariant.value?.color ?? colors.value[0]?.color ?? null,
);
const sizeVariants = computed(() =>
    variantsForColor(props.product.variants, selectedColor.value),
);
const displayPrice = computed(
    () => selectedVariant.value?.price ?? props.product.variants[0]?.price ?? 0,
);
const originalPrice = computed(() => {
    const original = selectedVariant.value?.original_price;

    return original && original > displayPrice.value ? original : null;
});
const stock = computed(() =>
    stockMessage(selectedVariant.value, soldOut.value),
);
const soldOutSizesNote = computed(() => {
    if (soldOut.value) {
        return '';
    }

    const sizes = sizeVariants.value
        .filter((variant) => !variant.is_available)
        .map((variant) => variant.size);

    return sizes.length
        ? `(${sizes.join(', ')} ${selectedColor.value} sold out)`
        : '';
});
const maxQuantity = computed(() => selectedVariant.value?.stock ?? 1);
const canAddToCart = computed(
    () => Boolean(selectedVariant.value?.is_available) && maxQuantity.value > 0,
);

function showImage(index: number) {
    const track = galleryTrack.value;

    activeImageIndex.value = index;
    track?.scrollTo({ left: track.clientWidth * index, behavior: 'smooth' });
}

function onGalleryScroll() {
    const track = galleryTrack.value;

    if (!track || track.clientWidth === 0) {
        return;
    }

    activeImageIndex.value = Math.round(track.scrollLeft / track.clientWidth);
}

function changeQuantity(nextQuantity: number) {
    quantity.value = Math.min(
        Math.max(1, nextQuantity),
        maxQuantity.value || 1,
    );
}

function selectColor(color: string) {
    selectedColor.value = color;
    selectedVariantId.value = variantIdForColor(
        props.product.variants,
        color,
        selectedVariant.value?.size ?? null,
    );
    changeQuantity(quantity.value);
    justAdded.value = false;
}

function selectVariant(variant: ProductVariant) {
    selectedVariantId.value = variant.id;
    changeQuantity(quantity.value);
    justAdded.value = false;
}

function addToCart() {
    if (!selectedVariant.value || !canAddToCart.value) {
        return;
    }

    addItem(selectedVariant.value.id, quantity.value);
    justAdded.value = true;
}

function money(value: number) {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        maximumFractionDigits: 0,
    }).format(value);
}
</script>

<template>
    <StorefrontLayout active="shop">
        <Head :title="$page.props.seo.title" />

        <section class="product-shell">
            <nav class="breadcrumb" aria-label="Breadcrumb">
                <Link :href="shop.url()">Shop</Link>
                <span aria-hidden="true">/</span>
                <Link :href="shopCategory.url(product.category.slug)">{{
                    product.category.name
                }}</Link>
                <span class="breadcrumb-current" aria-hidden="true">/</span>
                <span class="breadcrumb-current" aria-current="page">{{
                    product.name
                }}</span>
            </nav>

            <div class="media-column">
                <div
                    ref="galleryTrack"
                    class="gallery-track"
                    @scroll.passive="onGalleryScroll"
                >
                    <img
                        v-for="(image, index) in galleryImages"
                        :key="image.id"
                        :src="image.path"
                        :alt="image.alt"
                        width="600"
                        height="600"
                        :loading="index === 0 ? 'eager' : 'lazy'"
                    />
                </div>
                <div
                    v-if="galleryImages.length > 1"
                    class="gallery-dots"
                    role="group"
                    aria-label="Product images"
                >
                    <button
                        v-for="(image, index) in galleryImages"
                        :key="image.id"
                        type="button"
                        :aria-label="`Show image ${index + 1}`"
                        :aria-pressed="activeImageIndex === index"
                        @click="showImage(index)"
                    >
                        <span />
                    </button>
                </div>
                <div
                    v-if="galleryImages.length > 1"
                    class="thumbnail-row"
                    role="group"
                    aria-label="Product image thumbnails"
                >
                    <button
                        v-for="(image, index) in galleryImages"
                        :key="image.id"
                        type="button"
                        :aria-label="`Show image ${index + 1}`"
                        :aria-pressed="activeImageIndex === index"
                        @click="showImage(index)"
                    >
                        <img
                            :src="image.path"
                            alt=""
                            width="96"
                            height="96"
                            loading="lazy"
                        />
                    </button>
                </div>
            </div>

            <article class="product-copy">
                <p class="eyebrow">
                    {{ product.category.name
                    }}<template v-if="soldOut"> · Sold out</template>
                </p>
                <h1>{{ product.name }}</h1>
                <p class="price">
                    <del v-if="originalPrice"
                        ><span class="sr-only">Harga sebelum diskon</span
                        >{{ money(originalPrice) }}</del
                    >
                    {{ money(displayPrice) }}
                </p>
                <p v-if="product.description" class="description">
                    {{ product.description }}
                </p>

                <section class="options" aria-label="Product options">
                    <div v-if="colors.length" class="option-group">
                        <p id="color-label" class="option-label">
                            Color<template v-if="selectedColor">
                                · {{ selectedColor }}</template
                            >
                        </p>
                        <div
                            class="swatches"
                            role="group"
                            aria-labelledby="color-label"
                        >
                            <button
                                v-for="color in colors"
                                :key="color.color"
                                type="button"
                                :aria-label="color.color"
                                :aria-pressed="selectedColor === color.color"
                                :class="{ unavailable: !color.isAvailable }"
                                @click="selectColor(color.color)"
                            >
                                <span
                                    :style="{
                                        background: color.hex ?? swatchFallback,
                                    }"
                                />
                            </button>
                        </div>
                    </div>

                    <div class="option-group">
                        <div class="option-row">
                            <p id="size-label" class="option-label">
                                Size<template v-if="selectedVariant">
                                    · {{ selectedVariant.size }}</template
                                >
                            </p>
                            <a
                                v-if="product.category.size_chart_url"
                                :href="product.category.size_chart_url"
                                target="_blank"
                                rel="noopener"
                                class="size-guide-link"
                                >Size guide</a
                            >
                            <Link
                                v-else
                                :href="sizeGuide.url()"
                                class="size-guide-link"
                                >Size guide</Link
                            >
                        </div>
                        <div
                            class="sizes"
                            role="group"
                            aria-labelledby="size-label"
                        >
                            <button
                                v-for="variant in sizeVariants"
                                :key="variant.id"
                                type="button"
                                :aria-pressed="selectedVariantId === variant.id"
                                :disabled="!variant.is_available"
                                @click="selectVariant(variant)"
                            >
                                {{ variant.size }}
                            </button>
                        </div>
                    </div>

                    <p
                        class="stock-note"
                        :class="`stock-note--${stock.tone}`"
                        aria-live="polite"
                    >
                        {{ stock.text }}
                        <span v-if="soldOutSizesNote">{{
                            soldOutSizesNote
                        }}</span>
                    </p>
                </section>

                <div
                    class="buy-bar"
                    :class="{ 'buy-bar--sold-out': soldOut }"
                    data-sticky-buy-bar
                >
                    <template v-if="soldOut">
                        <LetteButton block disabled>Sold out</LetteButton>
                        <LetteButton
                            variant="secondary"
                            block
                            data-opens-chat
                            @click="openSupportChat"
                        >
                            Ask about restock
                        </LetteButton>
                    </template>
                    <template v-else>
                        <div
                            class="quantity-control"
                            role="group"
                            aria-label="Quantity"
                        >
                            <button
                                type="button"
                                aria-label="Decrease quantity"
                                @click="changeQuantity(quantity - 1)"
                            >
                                −
                            </button>
                            <span aria-live="polite">{{ quantity }}</span>
                            <button
                                type="button"
                                aria-label="Increase quantity"
                                @click="changeQuantity(quantity + 1)"
                            >
                                +
                            </button>
                        </div>
                        <LetteButton
                            block
                            :disabled="!canAddToCart"
                            @click="addToCart"
                        >
                            Add to cart · {{ money(displayPrice) }}
                        </LetteButton>
                    </template>
                </div>

                <p v-if="justAdded" class="cart-toast" role="status">
                    Added to cart ·
                    <Link :href="cart.url()">View cart</Link>
                </p>

                <p class="shipping-note">
                    Ships across Indonesia · courier quote after checkout ·
                    7-day returns on unworn pieces
                </p>

                <div class="details-accordion">
                    <details>
                        <summary><h2>Materials</h2></summary>
                        <p>{{ product.materials }}</p>
                    </details>
                    <details>
                        <summary><h2>Care</h2></summary>
                        <p>{{ product.care_instructions }}</p>
                        <Link :href="careGuide.url()">Full care guide</Link>
                    </details>
                    <details>
                        <summary><h2>Size &amp; fit</h2></summary>
                        <p>
                            Choose by baby's current height and weight. If
                            between sizes, pick the larger size for longer wear.
                        </p>
                        <Link :href="sizeGuide.url()">View size chart</Link>
                    </details>
                </div>
            </article>
        </section>

        <section
            class="reviews-section space-y-6"
            aria-labelledby="customer-reviews"
        >
            <div class="space-y-2">
                <h2 id="customer-reviews">Ulasan pembeli</h2>
                <p class="text-sm">
                    {{
                        reviews.total
                            ? reviews.average +
                              ' dari 5 · ' +
                              reviews.total +
                              ' ulasan'
                            : 'Belum ada ulasan pembeli.'
                    }}
                </p>
            </div>
            <div
                v-if="reviews.data.length"
                class="divide-y border-y border-[var(--lette-line)]"
            >
                <article
                    v-for="review in reviews.data"
                    :key="review.id"
                    class="space-y-2 py-5"
                >
                    <div
                        class="flex flex-wrap items-center justify-between gap-2"
                    >
                        <h3 class="font-semibold">
                            {{ review.customer_name }}
                        </h3>
                        <span class="text-sm"
                            >{{ review.rating }} dari 5 bintang</span
                        >
                    </div>
                    <p
                        class="text-sm leading-relaxed break-words whitespace-pre-wrap"
                    >
                        {{ review.comment }}
                    </p>
                    <time class="text-xs">{{ review.created_at }}</time>
                </article>
            </div>
            <form
                v-if="reviews.eligibleItems.length"
                class="grid max-w-xl gap-4 rounded-lg border border-[var(--lette-line)] p-5"
                @submit.prevent="submitReview"
            >
                <h3 class="text-lg">Bagikan pengalaman belanja Anda</h3>
                <label class="grid gap-2 text-sm"
                    >Produk pesanan<select
                        v-model="reviewForm.order_item_id"
                        required
                        class="h-11 min-w-0 rounded-md border border-input bg-background px-3 focus-visible:ring-2 focus-visible:ring-ring"
                    >
                        <option
                            v-for="item in reviews.eligibleItems"
                            :key="item.id"
                            :value="item.id"
                        >
                            {{ item.order_number }} · {{ item.variant }}
                        </option>
                    </select></label
                >
                <label class="grid gap-2 text-sm"
                    >Penilaian<select
                        v-model.number="reviewForm.rating"
                        required
                        class="h-11 rounded-md border border-input bg-background px-3 focus-visible:ring-2 focus-visible:ring-ring"
                    >
                        <option
                            v-for="rating in [1, 2, 3, 4, 5]"
                            :key="rating"
                            :value="rating"
                        >
                            {{ rating }} dari 5 bintang
                        </option>
                    </select></label
                >
                <label class="grid gap-2 text-sm"
                    >Ulasan<textarea
                        v-model="reviewForm.comment"
                        required
                        minlength="10"
                        maxlength="1000"
                        rows="4"
                        class="w-full rounded-md border border-input bg-background p-3 focus-visible:ring-2 focus-visible:ring-ring"
                    />
                </label>
                <p class="text-xs">
                    Ulasan akan tampil setelah diperiksa admin.
                </p>
                <div
                    v-if="reviewForm.hasErrors"
                    class="text-sm text-destructive"
                    role="alert"
                >
                    <p v-for="error in reviewForm.errors" :key="error">
                        {{ error }}
                    </p>
                </div>
                <p
                    v-if="reviewForm.recentlySuccessful"
                    class="text-sm"
                    role="status"
                >
                    Ulasan terkirim. Terima kasih.
                </p>
                <LetteButton type="submit" :disabled="reviewForm.processing">{{
                    reviewForm.processing ? 'Mengirim…' : 'Kirim ulasan'
                }}</LetteButton>
            </form>
        </section>

        <section v-if="relatedProducts.length" class="related-section">
            <div class="section-heading">
                <p>Related</p>
                <h2>More from {{ product.category.name }}</h2>
            </div>
            <div class="related-grid">
                <ProductCard
                    v-for="relatedProduct in relatedProducts"
                    :key="relatedProduct.name"
                    :product="relatedProduct"
                />
            </div>
        </section>
    </StorefrontLayout>
</template>

<style scoped>
.product-shell,
.reviews-section,
.related-section {
    width: min(100% - 2 * var(--lette-page-gutter), var(--lette-shop-width));
    margin: 0 auto;
}

.product-shell {
    display: grid;
    grid-template-columns: minmax(0, 580px) minmax(0, 576px);
    justify-content: space-between;
    gap: 32px 64px;
    align-items: start;
    padding: 24px 0 var(--lette-section-gap);
}

.breadcrumb {
    display: flex;
    flex-wrap: wrap;
    grid-column: 1 / -1;
    gap: 8px;
    align-items: center;
    color: var(--lette-muted);
    font-size: var(--lette-eyebrow-size);
    font-weight: 700;
    letter-spacing: var(--lette-eyebrow-tracking);
    text-transform: uppercase;
}

.breadcrumb a {
    display: inline-flex;
    min-height: 44px;
    align-items: center;
}

.breadcrumb a:hover {
    color: var(--lette-brand);
}

.gallery-track {
    display: flex;
    aspect-ratio: 1;
    overflow: hidden;
    background: var(--lette-placeholder);
    scroll-snap-type: x mandatory;
}

.gallery-track img {
    flex: 0 0 100%;
    width: 100%;
    height: 100%;
    object-fit: cover;
    scroll-snap-align: start;
}

.gallery-dots {
    display: none;
}

.thumbnail-row {
    display: grid;
    grid-template-columns: repeat(auto-fill, 96px);
    gap: 12px;
    margin-top: 12px;
}

.thumbnail-row button {
    aspect-ratio: 1;
    overflow: hidden;
    border: 1px solid transparent;
    background: var(--lette-placeholder);
}

.thumbnail-row button[aria-pressed='true'] {
    border-color: var(--lette-brand);
}

.thumbnail-row img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.product-copy {
    display: grid;
    align-content: start;
}

.eyebrow,
.option-label,
.section-heading p {
    color: var(--lette-muted);
    font-size: var(--lette-eyebrow-size);
    font-weight: 700;
    line-height: 16px;
    letter-spacing: var(--lette-eyebrow-tracking);
    text-transform: uppercase;
}

.product-copy h1 {
    margin-top: 16px;
    color: var(--lette-brand);
    font-family: var(--lette-heading-font);
    font-size: var(--lette-h1-size);
    font-weight: 400;
    line-height: var(--lette-h1-line);
}

.price {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    align-items: baseline;
    margin-top: 16px;
    color: var(--lette-brand);
    font-size: 20px;
    font-weight: 600;
    line-height: 28px;
}

.price del {
    color: var(--lette-muted);
    font-size: var(--lette-small-size);
    font-weight: 400;
}

.description {
    margin-top: 16px;
    color: var(--lette-text);
    font-size: var(--lette-body-size);
    line-height: var(--lette-body-line);
}

.options {
    display: grid;
    gap: 24px;
    margin-top: 24px;
    border-top: 1px solid var(--lette-line);
    padding-top: 24px;
}

.option-group {
    display: grid;
    gap: 12px;
}

.option-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
}

.size-guide-link {
    display: inline-flex;
    min-height: 44px;
    align-items: center;
    color: var(--lette-brand);
    font-size: var(--lette-small-size);
    text-decoration: underline;
    text-underline-offset: 3px;
}

.swatches,
.sizes {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
}

.swatches button {
    display: grid;
    width: 44px;
    height: 44px;
    place-items: center;
    border: 1px solid transparent;
    border-radius: 999px;
}

.swatches button[aria-pressed='true'] {
    border-color: var(--lette-brand);
}

.swatches span {
    width: 34px;
    height: 34px;
    border: 1px solid var(--lette-brand-soft);
    border-radius: 999px;
}

.swatches button.unavailable span {
    opacity: 0.4;
}

.sizes button {
    min-width: 88px;
    min-height: var(--lette-cta-height);
    border: 1px solid var(--lette-border);
    background: var(--lette-surface);
    padding: 0 16px;
    color: var(--lette-text);
    font-size: var(--lette-small-size);
}

.sizes button[aria-pressed='true'] {
    border: 2px solid var(--lette-brand);
}

.sizes button:disabled {
    border-color: var(--lette-line);
    background: var(--lette-sand);
    color: var(--lette-muted);
    cursor: not-allowed;
    text-decoration: line-through;
}

.swatches button:focus-visible,
.sizes button:focus-visible,
.quantity-control button:focus-visible,
.thumbnail-row button:focus-visible,
.gallery-dots button:focus-visible,
.details-accordion summary:focus-visible {
    outline: 2px solid var(--lette-brand);
    outline-offset: 2px;
}

.stock-note {
    display: flex;
    flex-wrap: wrap;
    gap: 4px 16px;
    align-items: center;
    font-size: var(--lette-small-size);
    line-height: var(--lette-small-line);
}

.stock-note--ok {
    color: var(--lette-success);
}

.stock-note--low,
.stock-note--out {
    color: var(--lette-warning);
}

.stock-note--none {
    color: var(--lette-muted);
}

.stock-note--ok::before,
.stock-note--low::before {
    width: 8px;
    height: 8px;
    margin-right: -10px;
    border-radius: 999px;
    background: currentColor;
    content: '';
}

.buy-bar {
    display: grid;
    grid-template-columns: 144px minmax(0, 1fr);
    gap: 12px;
    margin-top: 24px;
}

.buy-bar--sold-out {
    grid-template-columns: repeat(2, minmax(0, 1fr));
}

.quantity-control {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    min-height: var(--lette-cta-height);
    border: 1px solid var(--lette-brand-soft);
    background: var(--lette-surface);
}

.quantity-control button,
.quantity-control span {
    display: grid;
    place-items: center;
    color: var(--lette-text);
    font-size: var(--lette-body-size);
}

.cart-toast {
    margin-top: 12px;
    color: var(--lette-success);
    font-size: var(--lette-small-size);
}

.cart-toast a {
    color: var(--lette-brand);
    text-decoration: underline;
    text-underline-offset: 3px;
}

.shipping-note {
    margin-top: 16px;
    color: var(--lette-muted);
    font-size: var(--lette-small-size);
    line-height: var(--lette-small-line);
}

.details-accordion {
    margin-top: 32px;
    border-top: 1px solid var(--lette-line);
}

.details-accordion details {
    border-bottom: 1px solid var(--lette-line);
}

.details-accordion summary {
    display: flex;
    min-height: 56px;
    align-items: center;
    justify-content: space-between;
    list-style: none;
}

.details-accordion summary::-webkit-details-marker {
    display: none;
}

.details-accordion summary::after {
    color: var(--lette-brand);
    font-size: 20px;
    content: '+';
}

.details-accordion details[open] summary::after {
    content: '−';
}

.details-accordion h2,
.section-heading h2,
.reviews-section h2 {
    color: var(--lette-brand);
    font-family: var(--lette-heading-font);
    font-weight: 400;
}

.details-accordion h2 {
    font-size: var(--lette-h3-size);
    line-height: var(--lette-h3-line);
}

.details-accordion details > p {
    color: var(--lette-text);
    font-size: var(--lette-body-size);
    line-height: var(--lette-body-line);
}

.details-accordion details > a {
    display: inline-flex;
    min-height: 44px;
    align-items: center;
    margin-bottom: 8px;
    color: var(--lette-brand);
    font-size: var(--lette-small-size);
    text-decoration: underline;
    text-underline-offset: 3px;
}

.section-heading h2,
.reviews-section h2 {
    font-size: var(--lette-h2-size);
    line-height: var(--lette-h2-line);
}

.reviews-section,
.related-section {
    padding-bottom: var(--lette-section-gap);
}

.section-heading {
    display: grid;
    gap: 16px;
    margin-bottom: 32px;
}

.related-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 32px 16px;
}

.related-grid :deep(h3) {
    font-size: var(--lette-body-size);
}

.related-grid :deep(.product-meta > p) {
    font-size: var(--lette-small-size);
    font-weight: 600;
}

@media (max-width: 767px) {
    .product-shell {
        grid-template-columns: minmax(0, 1fr);
        gap: 16px;
        padding-top: 0;
    }

    .media-column {
        order: -1;
        margin-inline: calc(-1 * var(--lette-page-gutter));
    }

    .breadcrumb .breadcrumb-current,
    .thumbnail-row {
        display: none;
    }

    .gallery-track {
        overflow-x: auto;
        scrollbar-width: none;
    }

    .gallery-dots {
        display: flex;
        justify-content: center;
    }

    .gallery-dots button {
        display: grid;
        width: 44px;
        height: 44px;
        place-items: center;
    }

    .gallery-dots span {
        width: 8px;
        height: 8px;
        border: 1px solid var(--lette-muted);
        border-radius: 999px;
    }

    .gallery-dots button[aria-pressed='true'] span {
        background: var(--lette-muted);
    }

    .product-copy h1 {
        margin-top: 8px;
    }

    .sizes button {
        flex: 1 1 0;
        min-width: 0;
    }

    /* The buy bar sticks to the bottom of the screen on phones. */
    .buy-bar {
        position: fixed;
        right: 0;
        bottom: 0;
        left: 0;
        z-index: 40;
        grid-template-columns: 96px minmax(0, 1fr);
        margin: 0;
        border-top: 1px solid var(--lette-line);
        background: var(--lette-canvas);
        padding: 12px var(--lette-page-gutter)
            calc(12px + env(safe-area-inset-bottom));
    }

    .buy-bar--sold-out {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .buy-bar .lette-button {
        padding-inline: 12px;
    }

    .related-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}
</style>
