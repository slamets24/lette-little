<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import {
    Check,
    Leaf,
    Package,
    Ruler,
    ShieldCheck,
    ShoppingBag,
} from '@lucide/vue';
import { computed, ref } from 'vue';
import LetteButton from '@/components/lette/LetteButton.vue';
import ProductCard from '@/components/lette/ProductCard.vue';
import type { ProductCardProduct } from '@/components/lette/ProductCard.vue';
import StorefrontLayout from '@/components/lette/StorefrontLayout.vue';
import { Button } from '@/components/ui/button';
import { useCart } from '@/composables/useCart';
import { initialVariantId, isSoldOut } from '@/lib/productVariants';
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
const currentImage = ref(props.product.images[0]?.path ?? fallbackImage);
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
const displayPrice = computed(
    () => selectedVariant.value?.price ?? props.product.variants[0]?.price ?? 0,
);
const totalStock = computed(() =>
    props.product.variants.reduce((total, variant) => total + variant.stock, 0),
);
const stockLabel = computed(() => {
    if (soldOut.value) {
        return 'Sold out';
    }

    if (!selectedVariant.value) {
        return 'Choose a size';
    }

    if (selectedVariant.value.stock === 0) {
        return 'Sold out';
    }

    if (selectedVariant.value.stock <= 3) {
        return `Only ${selectedVariant.value.stock} left`;
    }

    return 'In stock';
});
const maxQuantity = computed(() => selectedVariant.value?.stock ?? 1);
const canAddToCart = computed(
    () => Boolean(selectedVariant.value?.is_available) && maxQuantity.value > 0,
);

function changeQuantity(nextQuantity: number) {
    quantity.value = Math.min(
        Math.max(1, nextQuantity),
        maxQuantity.value || 1,
    );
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
                <span>/</span>
                <Link :href="shopCategory.url(product.category.slug)">{{
                    product.category.name
                }}</Link>
            </nav>

            <div class="product-layout">
                <div class="media-column">
                    <div class="main-image">
                        <img
                            :src="currentImage"
                            :alt="product.name"
                            width="600"
                            height="600"
                        />
                    </div>
                    <div
                        v-if="product.images.length > 1"
                        class="thumbnail-row"
                        aria-label="Product images"
                    >
                        <button
                            v-for="image in product.images"
                            :key="image.id"
                            type="button"
                            :class="{ active: currentImage === image.path }"
                            @click="currentImage = image.path"
                        >
                            <img
                                :src="image.path"
                                :alt="image.alt_text"
                                width="600"
                                height="600"
                            />
                        </button>
                    </div>
                </div>

                <article class="product-copy">
                    <p class="eyebrow">{{ product.category.name }}</p>
                    <h1>{{ product.name }}</h1>
                    <p
                        v-if="
                            selectedVariant?.original_price &&
                            selectedVariant.original_price >
                                selectedVariant.price
                        "
                        class="text-sm text-muted-foreground"
                    >
                        <span class="sr-only">Harga sebelum diskon</span
                        ><del>{{ money(selectedVariant.original_price) }}</del>
                    </p>
                    <strong>{{ money(displayPrice) }}</strong>
                    <p class="description">{{ product.description }}</p>

                    <section
                        class="variant-panel"
                        aria-label="Product variants"
                    >
                        <div class="option-heading">
                            <span>Choose Size & Color</span>
                            <em>{{ stockLabel }}</em>
                        </div>
                        <div class="variant-grid">
                            <button
                                v-for="variant in product.variants"
                                :key="variant.id"
                                type="button"
                                :class="{
                                    selected: selectedVariantId === variant.id,
                                }"
                                :disabled="!variant.is_available"
                                @click="selectVariant(variant)"
                            >
                                <span>
                                    <i
                                        v-if="variant.color_hex"
                                        :style="{
                                            background: variant.color_hex,
                                        }"
                                    />
                                    {{ variant.color }}
                                </span>
                                <strong>{{ variant.size }}</strong>
                                <small>{{
                                    variant.stock > 0
                                        ? `${variant.stock} pcs`
                                        : 'Sold out'
                                }}</small>
                            </button>
                        </div>
                    </section>

                    <div class="purchase-panel">
                        <div class="quantity-control" aria-label="Quantity">
                            <button
                                type="button"
                                aria-label="Decrease quantity"
                                @click="changeQuantity(quantity - 1)"
                            >
                                −
                            </button>
                            <span>{{ quantity }}</span>
                            <button
                                type="button"
                                aria-label="Increase quantity"
                                @click="changeQuantity(quantity + 1)"
                            >
                                +
                            </button>
                        </div>

                        <div class="action-row">
                            <button
                                type="button"
                                :disabled="!canAddToCart"
                                @click="addToCart"
                            >
                                <ShoppingBag /> Add to Cart
                            </button>
                            <Link :href="cart.url()">View Cart</Link>
                        </div>

                        <LetteButton
                            v-if="soldOut"
                            variant="secondary"
                            block
                            data-opens-chat
                            @click="openSupportChat"
                        >
                            Ask about restock
                        </LetteButton>

                        <p v-if="justAdded" class="cart-notice">
                            Added to cart. You can continue shopping or continue
                            to checkout.
                        </p>
                    </div>

                    <div class="trust-grid">
                        <article>
                            <ShieldCheck />
                            <span>{{
                                soldOut ? 'Sold out' : 'Checkout ready'
                            }}</span>
                        </article>
                        <article>
                            <Package />
                            <span>{{ totalStock }} total stock</span>
                        </article>
                    </div>
                </article>
            </div>
        </section>

        <section class="detail-info">
            <article>
                <Leaf />
                <h2>Materials</h2>
                <p>{{ product.materials }}</p>
            </article>
            <article>
                <Check />
                <h2>Care</h2>
                <p>{{ product.care_instructions }}</p>
                <Link :href="careGuide.url()">Full care guide</Link>
            </article>
            <article>
                <Ruler />
                <h2>Size Guide</h2>
                <p>
                    Choose by baby's current height and weight. If between
                    sizes, pick the larger size for longer wear.
                </p>
                <a
                    v-if="product.category.size_chart_url"
                    :href="product.category.size_chart_url"
                    target="_blank"
                    rel="noopener"
                    >Lihat panduan ukuran kategori</a
                >
                <Link v-else :href="sizeGuide.url()">View size chart</Link>
            </article>
        </section>

        <section
            class="related-section space-y-6"
            aria-labelledby="customer-reviews"
        >
            <div class="space-y-2">
                <h2 id="customer-reviews" class="text-2xl">Ulasan pembeli</h2>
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
                <Button
                    type="submit"
                    :disabled="reviewForm.processing"
                    class="w-fit"
                    >{{
                        reviewForm.processing ? 'Mengirim…' : 'Kirim ulasan'
                    }}</Button
                >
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
.detail-info,
.related-section {
    width: min(100% - 48px, 1220px);
    margin: 0 auto;
}

.product-shell {
    padding: 38px 0 52px;
}

.breadcrumb {
    display: flex;
    gap: 9px;
    margin-bottom: 24px;
    color: var(--lette-muted);
    font-size: 11px;
    font-weight: 600;
    letter-spacing: 0.08em;
    text-transform: uppercase;
}

.breadcrumb a:hover {
    color: var(--lette-ink);
}

.product-layout {
    display: grid;
    grid-template-columns: minmax(320px, 0.9fr) minmax(420px, 0.78fr);
    gap: clamp(28px, 4vw, 54px);
    align-items: start;
    justify-content: center;
}

.main-image {
    aspect-ratio: 1;
    max-height: min(68vh, 680px);
    overflow: hidden;
    background: var(--lette-placeholder);
}

.main-image img,
.thumbnail-row img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.thumbnail-row {
    display: grid;
    grid-template-columns: repeat(5, minmax(0, 1fr));
    gap: 10px;
    margin-top: 12px;
}

.thumbnail-row button {
    aspect-ratio: 1;
    overflow: hidden;
    border: 1px solid transparent;
    background: var(--lette-placeholder);
}

.thumbnail-row button.active {
    border-color: var(--lette-brand);
}

.product-copy {
    display: grid;
    gap: 18px;
    max-width: 620px;
    padding-top: 10px;
}

.eyebrow,
.section-heading p {
    color: var(--lette-muted);
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.18em;
    text-transform: uppercase;
}

.product-copy h1 {
    color: var(--lette-brand);
    font-family: var(--lette-heading-font);
    font-size: clamp(38px, 4vw, 58px);
    font-weight: 400;
    line-height: 1.1;
}

.product-copy > strong {
    color: var(--lette-ink);
    font-size: 20px;
    font-weight: 600;
}

.description {
    max-width: 560px;
    color: var(--lette-text);
    font-size: 15px;
    line-height: 1.85;
}

.variant-panel {
    display: grid;
    gap: 14px;
    border-top: 1px solid var(--lette-line);
    padding-top: 20px;
}

.option-heading {
    display: flex;
    justify-content: space-between;
    gap: 18px;
    color: var(--lette-text);
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 0.1em;
    text-transform: uppercase;
}

.option-heading em {
    color: var(--lette-muted);
    font-style: normal;
}

.variant-grid {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    align-items: stretch;
}

.variant-grid button {
    display: grid;
    flex: 0 0 112px;
    gap: 4px;
    width: 112px;
    min-height: 86px;
    box-sizing: border-box;
    border: 1px solid var(--lette-border);
    background: var(--lette-surface);
    padding: 13px;
    color: var(--lette-text);
    text-align: left;
}

.variant-grid button.selected {
    border-color: var(--lette-brand);
    box-shadow: inset 0 0 0 1px var(--lette-brand);
}

.variant-grid button:disabled {
    cursor: not-allowed;
    opacity: 0.45;
}

.variant-grid span {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 12px;
}

.variant-grid i {
    width: 13px;
    height: 13px;
    border: 1px solid rgba(108, 91, 78, 0.18);
    border-radius: 999px;
}

.variant-grid strong {
    font-size: 16px;
    font-weight: 600;
}

.variant-grid small {
    color: var(--lette-muted);
    font-size: 11px;
}

.purchase-panel {
    display: grid;
    gap: 12px;
}

.quantity-control {
    display: inline-grid;
    grid-template-columns: 48px 60px 48px;
    width: 156px;
    height: 48px;
    border: 1px solid var(--lette-border);
    background: var(--lette-surface);
}

.quantity-control button,
.quantity-control span {
    display: grid;
    min-width: 0;
    place-items: center;
    color: var(--lette-text);
    font-size: 14px;
    font-weight: 700;
}

.quantity-control span {
    border-inline: 1px solid var(--lette-line);
}

.action-row {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
}

.action-row button,
.action-row a {
    display: inline-flex;
    min-height: var(--lette-cta-height);
    align-items: center;
    justify-content: center;
    border: 1px solid var(--lette-brand);
    padding: 0 var(--lette-cta-padding);
    font-size: var(--lette-cta-size);
    font-weight: 700;
    letter-spacing: var(--lette-cta-tracking);
    text-transform: uppercase;
}

.action-row button {
    min-width: 164px;
    gap: 8px;
    background: var(--lette-brand);
    color: var(--lette-surface);
}

.action-row button svg {
    width: 16px;
    height: 16px;
    stroke-width: 1.5;
}

.cart-notice {
    color: var(--lette-success);
    font-size: 12px;
    font-weight: 600;
    line-height: 1.6;
}

.action-row button:disabled {
    cursor: not-allowed;
    opacity: 0.46;
}

.action-row a {
    min-width: 150px;
    background: var(--lette-surface);
    color: var(--lette-text);
}

.trust-grid,
.detail-info {
    display: grid;
    gap: 12px;
}

.trust-grid {
    grid-template-columns: repeat(2, minmax(0, 170px));
}

.trust-grid article,
.detail-info article {
    border: 1px solid var(--lette-line);
    background: var(--lette-sand);
    color: var(--lette-text);
}

.trust-grid article {
    display: flex;
    align-items: center;
    gap: 9px;
    min-height: 52px;
    padding: 0 14px;
    font-size: 12px;
    font-weight: 600;
}

.trust-grid svg,
.detail-info svg {
    width: 18px;
    height: 18px;
    color: var(--lette-brand);
    stroke-width: 1.45;
}

.detail-info {
    grid-template-columns: repeat(3, minmax(0, 1fr));
    padding-bottom: 58px;
}

.detail-info article {
    display: grid;
    gap: 10px;
    align-content: start;
    padding: 24px;
}

.detail-info h2,
.section-heading h2 {
    color: var(--lette-brand);
    font-family: var(--lette-heading-font);
    font-weight: 400;
}

.detail-info h2 {
    font-size: 22px;
}

.detail-info p,
.detail-info a {
    color: var(--lette-text);
    font-size: 13px;
    line-height: 1.75;
}

.detail-info a {
    width: fit-content;
    text-decoration: underline;
    text-underline-offset: 3px;
}

.related-section {
    padding-bottom: 76px;
}

.section-heading {
    display: grid;
    justify-items: center;
    gap: 8px;
    margin-bottom: 28px;
    text-align: center;
}

.section-heading h2 {
    font-size: clamp(26px, 3vw, 36px);
}

.related-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 28px 16px;
}

@media (max-width: 900px) {
    .product-shell,
    .detail-info,
    .related-section {
        width: min(100% - 32px, 1220px);
    }

    .product-layout,
    .detail-info {
        grid-template-columns: 1fr;
    }

    .product-copy {
        max-width: none;
    }

    .main-image {
        max-height: none;
    }

    .related-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 560px) {
    .action-row,
    .trust-grid {
        grid-template-columns: 1fr;
    }

    .variant-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .variant-grid button {
        width: 100%;
    }

    .quantity-control {
        grid-template-columns: repeat(3, minmax(0, 1fr));
        width: 100%;
    }

    .action-row {
        display: grid;
    }

    .action-row button,
    .action-row a {
        width: 100%;
    }
}

@media (max-width: 380px) {
    .variant-grid {
        grid-template-columns: 1fr;
    }
}
</style>
