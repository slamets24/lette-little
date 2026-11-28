<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import LetteButton from '@/components/lette/LetteButton.vue';
import PageHeader from '@/components/lette/PageHeader.vue';
import StatusBadge from '@/components/lette/StatusBadge.vue';
import StorefrontLayout from '@/components/lette/StorefrontLayout.vue';
import { useCart } from '@/composables/useCart';
import {
    isAwaitingPayment,
    orderStatusBadge,
    paymentStatusBadge,
} from '@/lib/orderStatus';
import { logout, shop } from '@/routes';
import { show as orderShow } from '@/routes/orders';

type OrderSummary = {
    id: number;
    order_number: string;
    status: string;
    subtotal: number;
    shipping_cost: number;
    total: number;
    created_at: string | null;
    items_count: number;
    items_summary: string;
    payment: {
        provider: string | null;
        status: string | null;
        amount: number | null;
        snap_url: string | null;
    };
};

type PaginationLink = {
    url: string | null;
    label: string;
    active: boolean;
};

type PaginatedOrders = {
    data: OrderSummary[];
    links: PaginationLink[];
    current_page: number;
    last_page: number;
    from: number | null;
    to: number | null;
    total: number;
};

defineProps<{
    orders: PaginatedOrders;
}>();

const { formatMoney } = useCart();

const dateFormatter = new Intl.DateTimeFormat('id-ID', {
    dateStyle: 'medium',
});

function formatDate(value: string | null) {
    return value ? dateFormatter.format(new Date(value)) : 'No date';
}

function paginationLabel(label: string) {
    return label
        .replace('&laquo; Previous', 'Previous')
        .replace('Next &raquo;', 'Next');
}
</script>

<template>
    <StorefrontLayout active="orders">
        <Head :title="$page.props.seo.title" />

        <PageHeader
            class="orders-hero"
            align="start"
            eyebrow="MY ORDERS"
            title="Your orders"
            intro="Payment status, delivery progress, and order details in one place."
        >
            <LetteButton
                variant="secondary"
                :href="logout()"
                as="button"
                @click="router.flushAll()"
            >
                Log out
            </LetteButton>
        </PageHeader>

        <section class="orders-shell">
            <ul v-if="orders.data.length" class="orders-list">
                <li
                    v-for="order in orders.data"
                    :key="order.id"
                    class="order-row"
                >
                    <div class="order-main">
                        <p class="order-number">{{ order.order_number }}</p>
                        <p class="order-meta">
                            {{ formatDate(order.created_at) }} ·
                            {{ order.items_count }}
                            {{ order.items_count === 1 ? 'item' : 'items' }}
                        </p>
                        <p v-if="order.items_summary" class="order-items">
                            {{ order.items_summary }}
                        </p>
                    </div>
                    <div class="order-badges">
                        <StatusBadge
                            :badge="paymentStatusBadge(order.payment.status)"
                        />
                        <StatusBadge
                            v-if="
                                !isAwaitingPayment(
                                    order.status,
                                    order.payment.status,
                                )
                            "
                            :badge="orderStatusBadge(order.status)"
                        />
                    </div>
                    <strong class="order-total">{{
                        formatMoney(order.total)
                    }}</strong>
                    <div class="order-actions">
                        <LetteButton
                            v-if="
                                order.payment.status === 'pending' &&
                                order.payment.snap_url
                            "
                            :href="order.payment.snap_url"
                            external
                        >
                            Continue payment
                        </LetteButton>
                        <LetteButton
                            variant="text"
                            :href="orderShow.url(order.order_number)"
                            :aria-label="`View order ${order.order_number}`"
                        >
                            View
                        </LetteButton>
                    </div>
                </li>
            </ul>

            <div v-else class="empty-orders">
                <h2>No orders yet</h2>
                <p>
                    Orders you place while signed in will appear here with their
                    payment and delivery status.
                </p>
                <LetteButton :href="shop.url()">Shop all products</LetteButton>
            </div>

            <nav
                v-if="orders.last_page > 1"
                class="pagination-row"
                aria-label="Order pages"
            >
                <LetteButton
                    v-for="link in orders.links"
                    :key="link.label"
                    variant="chip"
                    :href="link.url ?? '#'"
                    :selected="link.active"
                    :aria-current="link.active ? 'page' : undefined"
                    :aria-disabled="link.url ? undefined : 'true'"
                    preserve-scroll
                >
                    {{ paginationLabel(link.label) }}
                </LetteButton>
            </nav>
        </section>
    </StorefrontLayout>
</template>

<style scoped>
.orders-hero,
.orders-shell {
    width: min(100% - 2 * var(--lette-page-gutter), var(--lette-shop-width));
    margin: 0 auto;
}

.orders-shell {
    padding-bottom: var(--lette-section-gap);
}

.orders-list {
    border-top: 1px solid var(--lette-line);
}

.order-row {
    display: grid;
    grid-template-columns: minmax(0, 1fr) auto 140px auto;
    gap: 24px;
    align-items: center;
    border-bottom: 1px solid var(--lette-line);
    padding: 20px 0;
}

.order-number {
    color: var(--lette-brand);
    font-family: var(--lette-heading-font);
    font-size: var(--lette-h3-size);
    line-height: var(--lette-h3-line);
}

.order-meta,
.order-items {
    color: var(--lette-muted);
    font-size: var(--lette-small-size);
    line-height: var(--lette-small-line);
}

.order-items {
    color: var(--lette-text);
}

.order-badges {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
}

.order-total {
    color: var(--lette-ink);
    font-size: var(--lette-body-size);
    font-weight: 600;
    text-align: right;
}

.order-actions {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 16px;
}

.empty-orders {
    display: grid;
    justify-items: start;
    gap: 16px;
    border-top: 1px solid var(--lette-line);
    padding-top: 32px;
}

.empty-orders h2 {
    color: var(--lette-brand);
    font-family: var(--lette-heading-font);
    font-size: var(--lette-h2-size);
    font-weight: 400;
    line-height: var(--lette-h2-line);
}

.empty-orders p {
    max-width: 60ch;
    color: var(--lette-text);
    font-size: var(--lette-body-size);
    line-height: var(--lette-body-line);
}

.pagination-row {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    margin-top: 32px;
}

@media (max-width: 767px) {
    .order-row {
        grid-template-columns: minmax(0, 1fr) auto;
        gap: 12px 16px;
    }

    .order-badges {
        grid-column: 1 / -1;
        grid-row: 2;
    }

    .order-total {
        grid-column: 2;
        grid-row: 1;
        align-self: start;
    }

    .order-actions {
        grid-column: 1 / -1;
        justify-content: flex-start;
    }
}
</style>
