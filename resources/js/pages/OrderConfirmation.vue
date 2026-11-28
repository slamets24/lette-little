<script setup lang="ts">
import { Head, usePage } from '@inertiajs/vue3';
import { Check } from '@lucide/vue';
import { computed } from 'vue';
import CopyButton from '@/components/lette/CopyButton.vue';
import LetteButton from '@/components/lette/LetteButton.vue';
import StatusBadge from '@/components/lette/StatusBadge.vue';
import StorefrontLayout from '@/components/lette/StorefrontLayout.vue';
import OrderPaymentProof from '@/components/OrderPaymentProof.vue';
import { useCart } from '@/composables/useCart';
import {
    isAwaitingPayment,
    orderStatusBadge,
    paymentStatusBadge,
} from '@/lib/orderStatus';
import { shop } from '@/routes';

type OrderItem = {
    id: number;
    product_name: string;
    variant_sku: string;
    variant_size: string;
    variant_color: string;
    unit_price: number;
    quantity: number;
    line_total: number;
};

type Order = {
    id: number;
    order_number: string;
    status: string;
    subtotal: number;
    shipping_cost: number;
    total: number;
    notes: string | null;
    created_at: string | null;
    courier: string | null;
    tracking_number: string | null;
    customer: {
        id: number;
        name: string;
        email: string;
        phone: string;
    };
    address: {
        id: number;
        address_line_1: string;
        address_line_2: string | null;
        city: string;
        province: string;
        postal_code: string;
        country: string;
    };
    items: OrderItem[];
    payment: {
        provider: string | null;
        status: string | null;
        amount: number | null;
        snap_url: string | null;
        bank_transfer: {
            bank: string | null;
            account_name: string | null;
            account_number: string | null;
        } | null;
    };
};

const props = defineProps<{
    order: Order;
    paymentProof: {
        uploaded_at: string | null;
        rejection_reason: string | null;
        download_url: string | null;
        can_upload: boolean;
    };
}>();

const { formatMoney } = useCart();
const page = usePage();

const firstName = computed(
    () => props.order.customer.name.trim().split(/\s+/)[0] || 'there',
);
const isBankTransfer = computed(
    () => props.order.payment.provider === 'bank_transfer',
);
const isPaymentPending = computed(
    () => props.order.payment.status === 'pending',
);
const showOrderBadge = computed(
    () => !isAwaitingPayment(props.order.status, props.order.payment.status),
);
const whatsappNumber = computed(
    () =>
        (page.props.storeSocial as { whatsappNumber?: string } | undefined)
            ?.whatsappNumber ?? '',
);
const proofWhatsappUrl = computed(() => {
    if (!whatsappNumber.value) {
        return null;
    }

    const message = `Hi Lette Little, here is my payment proof for order ${props.order.order_number} (${formatMoney(props.order.total)}).`;

    return `https://wa.me/${whatsappNumber.value}?text=${encodeURIComponent(message)}`;
});
const supportUrl = computed(() =>
    whatsappNumber.value
        ? `https://wa.me/${whatsappNumber.value}`
        : 'mailto:hello@lettelittle.com',
);

const addressLines = [
    props.order.address.address_line_1,
    props.order.address.address_line_2,
    `${props.order.address.city}, ${props.order.address.province} ${props.order.address.postal_code}`,
    props.order.address.country,
].filter((line): line is string => Boolean(line));
</script>

<template>
    <StorefrontLayout active="cart">
        <Head :title="$page.props.seo.title" />

        <section class="confirmation-shell">
            <div class="confirmation-top">
                <header class="confirmation-head">
                    <p class="received">
                        <Check aria-hidden="true" /> Order received ·
                        {{ order.order_number }}
                    </p>
                    <h1>Thank you, {{ firstName }}.</h1>
                    <div class="badges">
                        <StatusBadge
                            :badge="paymentStatusBadge(order.payment.status)"
                        />
                        <StatusBadge
                            v-if="showOrderBadge"
                            :badge="orderStatusBadge(order.status)"
                        />
                    </div>
                    <p v-if="isPaymentPending && isBankTransfer" class="intro">
                        Transfer {{ formatMoney(order.total) }} to the account
                        shown here. We confirm the payment, then quote your
                        courier shipping by WhatsApp.
                    </p>
                    <p
                        v-else-if="isPaymentPending && order.payment.snap_url"
                        class="intro"
                    >
                        Complete payment through the secure Midtrans page so we
                        can prepare your order. If you already paid, this page
                        updates after Midtrans confirms it.
                    </p>
                    <p v-else-if="isPaymentPending" class="intro">
                        The payment page is temporarily unavailable. Contact us
                        with your order number and we will help you finish the
                        payment.
                    </p>
                    <p
                        v-else-if="order.payment.status === 'failed'"
                        class="intro"
                    >
                        Payment was not completed. Contact us if you still want
                        to continue this order.
                    </p>
                    <p v-else class="intro">
                        Payment received. We will prepare your order and confirm
                        courier shipping before it leaves.
                    </p>
                </header>

                <aside class="payment-card" aria-label="Payment">
                    <template
                        v-if="
                            isBankTransfer &&
                            isPaymentPending &&
                            order.payment.bank_transfer
                        "
                    >
                        <p class="payment-eyebrow">
                            {{ order.payment.bank_transfer.bank || 'Bank' }} ·
                            {{
                                order.payment.bank_transfer.account_name ||
                                'Lette Little'
                            }}
                        </p>
                        <div class="copy-row">
                            <strong class="account-number">{{
                                order.payment.bank_transfer.account_number ||
                                'Contact us for the number'
                            }}</strong>
                            <CopyButton
                                v-if="
                                    order.payment.bank_transfer.account_number
                                "
                                :value="
                                    order.payment.bank_transfer.account_number
                                "
                                label="account number"
                            />
                        </div>
                        <div class="copy-row">
                            <span
                                >Amount
                                <strong>{{
                                    formatMoney(order.total)
                                }}</strong></span
                            >
                            <CopyButton
                                :value="String(order.total)"
                                label="amount"
                            />
                        </div>
                        <LetteButton
                            v-if="proofWhatsappUrl"
                            :href="proofWhatsappUrl"
                            external
                            block
                            target="_blank"
                            rel="noopener"
                        >
                            Send proof on WhatsApp
                        </LetteButton>
                    </template>

                    <template v-else>
                        <p class="payment-eyebrow">Total</p>
                        <strong class="account-number">{{
                            formatMoney(order.total)
                        }}</strong>
                        <LetteButton
                            v-if="isPaymentPending && order.payment.snap_url"
                            :href="order.payment.snap_url"
                            external
                            block
                        >
                            Continue payment
                        </LetteButton>
                        <LetteButton
                            v-else-if="
                                isPaymentPending ||
                                order.payment.status === 'failed'
                            "
                            :href="supportUrl"
                            external
                            block
                            target="_blank"
                            rel="noopener"
                        >
                            Contact us
                        </LetteButton>
                    </template>

                    <LetteButton
                        :variant="
                            isPaymentPending ||
                            order.payment.status === 'failed'
                                ? 'secondary'
                                : 'primary'
                        "
                        :href="shop.url()"
                        block
                    >
                        Continue shopping
                    </LetteButton>
                </aside>
            </div>

            <div class="confirmation-details">
                <OrderPaymentProof
                    :order-number="order.order_number"
                    :status="order.status"
                    :provider="order.payment.provider"
                    :payment-proof="paymentProof"
                />

                <section class="detail-block" aria-labelledby="order-items">
                    <h2 id="order-items">Your order</h2>
                    <ul class="item-list">
                        <li v-for="item in order.items" :key="item.id">
                            <span>
                                <strong>{{ item.product_name }}</strong>
                                {{ item.variant_color }} /
                                {{ item.variant_size }} ×
                                {{ item.quantity }}
                            </span>
                            <span>{{ formatMoney(item.line_total) }}</span>
                        </li>
                    </ul>
                    <dl class="totals">
                        <div>
                            <dt>Subtotal</dt>
                            <dd>{{ formatMoney(order.subtotal) }}</dd>
                        </div>
                        <div>
                            <dt>Shipping</dt>
                            <dd>
                                {{
                                    order.shipping_cost > 0
                                        ? formatMoney(order.shipping_cost)
                                        : 'Quoted after order'
                                }}
                            </dd>
                        </div>
                        <div class="totals-total">
                            <dt>Total</dt>
                            <dd>{{ formatMoney(order.total) }}</dd>
                        </div>
                    </dl>
                </section>

                <section class="detail-block" aria-labelledby="order-delivery">
                    <h2 id="order-delivery">Delivery</h2>
                    <p>
                        {{ order.customer.name }} · {{ order.customer.phone }} ·
                        {{ order.customer.email }}
                    </p>
                    <address>
                        <span v-for="line in addressLines" :key="line">
                            {{ line }}
                        </span>
                    </address>
                    <p v-if="order.courier && order.tracking_number">
                        Shipped with {{ order.courier }}. Tracking
                        {{ order.tracking_number }}.
                    </p>
                    <p v-else class="muted">
                        Courier shipping is confirmed after payment.
                    </p>
                    <p v-if="order.notes" class="muted">“{{ order.notes }}”</p>
                </section>
            </div>
        </section>
    </StorefrontLayout>
</template>

<style scoped>
.confirmation-shell {
    width: min(100% - 2 * var(--lette-page-gutter), var(--lette-shop-width));
    margin: 0 auto;
    padding: var(--lette-page-head-top) 0 var(--lette-section-gap);
}

.confirmation-top {
    display: grid;
    grid-template-columns: minmax(0, 1fr) 380px;
    gap: 40px;
    align-items: start;
}

.confirmation-head {
    display: grid;
    gap: 16px;
    justify-items: start;
}

.received {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    color: var(--lette-success);
    font-size: var(--lette-eyebrow-size);
    font-weight: 700;
    line-height: 16px;
    letter-spacing: var(--lette-eyebrow-tracking);
    text-transform: uppercase;
}

.received svg {
    width: 14px;
    height: 14px;
}

.confirmation-head h1 {
    color: var(--lette-brand);
    font-family: var(--lette-heading-font);
    font-size: var(--lette-h1-size);
    font-weight: 400;
    line-height: var(--lette-h1-line);
}

.badges {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
}

.intro,
.detail-block p,
.detail-block address {
    max-width: 60ch;
    color: var(--lette-text);
    font-size: var(--lette-body-size);
    line-height: var(--lette-body-line);
}

.payment-card {
    display: grid;
    gap: 16px;
    border: 1px solid var(--lette-line);
    background: var(--lette-sand);
    padding: 24px;
}

.payment-eyebrow {
    color: var(--lette-muted);
    font-size: var(--lette-eyebrow-size);
    font-weight: 700;
    letter-spacing: var(--lette-eyebrow-tracking);
    text-transform: uppercase;
}

.copy-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    color: var(--lette-text);
    font-size: var(--lette-body-size);
}

.copy-row strong {
    color: var(--lette-ink);
    font-weight: 600;
}

.account-number,
.copy-row .account-number {
    color: var(--lette-brand);
    font-family: var(--lette-heading-font);
    font-size: 24px;
    font-weight: 400;
    line-height: 32px;
    letter-spacing: 0.04em;
}

.confirmation-details {
    display: grid;
    gap: 40px;
    max-width: 760px;
    margin-top: 56px;
}

.detail-block {
    display: grid;
    gap: 12px;
    border-top: 1px solid var(--lette-line);
    padding-top: 24px;
}

.detail-block h2 {
    color: var(--lette-brand);
    font-family: var(--lette-heading-font);
    font-size: var(--lette-h3-size);
    font-weight: 400;
    line-height: var(--lette-h3-line);
}

.detail-block address {
    display: grid;
    font-style: normal;
}

.detail-block .muted {
    color: var(--lette-muted);
}

.item-list {
    display: grid;
    gap: 8px;
}

.item-list li,
.totals div {
    display: flex;
    justify-content: space-between;
    gap: 16px;
    color: var(--lette-text);
    font-size: var(--lette-body-size);
    line-height: var(--lette-body-line);
}

.item-list strong {
    margin-right: 6px;
    color: var(--lette-ink);
    font-weight: 600;
}

.totals {
    display: grid;
    gap: 6px;
    border-top: 1px solid var(--lette-line);
    padding-top: 12px;
}

.totals .totals-total {
    color: var(--lette-brand);
    font-family: var(--lette-heading-font);
    font-size: var(--lette-h3-size);
    line-height: var(--lette-h3-line);
}

@media (max-width: 900px) {
    .confirmation-top {
        grid-template-columns: minmax(0, 1fr);
        gap: 32px;
    }
}
</style>
