<script setup lang="ts">
import { Form, Head, Link, useHttp } from '@inertiajs/vue3';
import { ArrowLeft, ChevronDown } from '@lucide/vue';
import { computed, nextTick, ref } from 'vue';
import CheckoutController from '@/actions/App/Http/Controllers/CheckoutController';
import FormField from '@/components/lette/FormField.vue';
import LetteButton from '@/components/lette/LetteButton.vue';
import PageHeader from '@/components/lette/PageHeader.vue';
import StorefrontLayout from '@/components/lette/StorefrontLayout.vue';
import type { CartItem } from '@/composables/useCart';
import { useCart } from '@/composables/useCart';
import { cart as cartRoute } from '@/routes';
import { rates as shippingRates } from '@/routes/shipping';

type Cart = {
    items: CartItem[];
    count: number;
    subtotal: number;
    discount?: number;
    total?: number;
    promo_name?: string | null;
};

type BankTransfer = {
    bank: string | null;
    account_name: string | null;
    account_number: string | null;
};

const props = defineProps<{
    cart: Cart;
    cartAdjustments?: string[];
    bankTransfer?: BankTransfer;
    paymentSettings?: { enabled: boolean; methods: string[] };
    shippingSettings?: {
        biteship_enabled: boolean;
        flat_shipping_cost: number;
        free_shipping_enabled: boolean;
        free_shipping_threshold: number;
        free_shipping_max_subsidy: number | null;
        free_shipping_window_open: boolean;
    };
}>();

const { formatMoney } = useCart();
type Rate = {
    courier_code: string;
    courier_name: string;
    courier_service_code: string;
    courier_service_name: string;
    duration: string;
    price: number;
};
const rates = ref<Rate[]>([]);
const selectedRate = ref('');
const quoteError = ref('');
const quote = useHttp<{ postal_code: string }, { rates: Rate[] }>({
    postal_code: '',
});
const chosenRate = computed(() =>
    rates.value.find(
        (rate) =>
            `${rate.courier_code}:${rate.courier_service_code}` ===
            selectedRate.value,
    ),
);
const netSubtotal = computed(() => props.cart.total ?? props.cart.subtotal);
const shippingCost = computed(() => {
    if (props.shippingSettings?.biteship_enabled) {
        return chosenRate.value?.price ?? 0;
    }

    const original = props.shippingSettings?.flat_shipping_cost ?? 0;
    const free =
        props.shippingSettings?.free_shipping_enabled &&
        props.shippingSettings.free_shipping_window_open &&
        netSubtotal.value >= props.shippingSettings.free_shipping_threshold;

    return free
        ? Math.max(
              0,
              original -
                  (props.shippingSettings?.free_shipping_max_subsidy ??
                      original),
          )
        : original;
});
const total = computed(() => netSubtotal.value + shippingCost.value);
const methods = computed(() =>
    props.paymentSettings?.enabled === false
        ? []
        : (props.paymentSettings?.methods ?? ['midtrans', 'bank_transfer']),
);
async function getRates() {
    quoteError.value = '';
    selectedRate.value = '';
    rates.value = [];

    try {
        const response = await quote.post(shippingRates.url());
        rates.value = response.rates;

        if (!rates.value.length) {
            quoteError.value =
                'No courier rates are available for this postal code.';
        }
    } catch {
        quoteError.value =
            'Shipping rates could not be loaded. Check your postal code and try again.';
    }
}
const summaryOpen = ref(false);

function errorMessages(errors: Record<string, string>): string[] {
    return Object.values(errors).filter(Boolean);
}

/**
 * After a failed submit, move focus to the first field the server rejected.
 */
function focusFirstInvalidField() {
    nextTick(() => {
        const invalid = document.querySelector<HTMLElement>(
            '.checkout-form [aria-invalid="true"]',
        );
        (
            invalid ?? document.querySelector<HTMLElement>('.error-summary')
        )?.focus();
    });
}
</script>

<template>
    <StorefrontLayout active="cart">
        <Head :title="$page.props.seo.title" />

        <section class="checkout-shell">
            <PageHeader
                align="start"
                eyebrow="Cart → Checkout → Payment"
                title="Checkout"
                intro="We reserve stock from your cart once you place the order."
            />

            <div
                v-if="cartAdjustments?.length"
                class="adjustment-list"
                role="status"
            >
                <p v-for="adjustment in cartAdjustments" :key="adjustment">
                    {{ adjustment }}
                </p>
            </div>

            <Form
                v-bind="CheckoutController.store.form()"
                class="checkout-layout"
                v-slot="{ errors, processing }"
                @error="focusFirstInvalidField"
            >
                <div class="checkout-form">
                    <div
                        v-if="errorMessages(errors).length"
                        class="error-summary"
                        role="alert"
                        tabindex="-1"
                    >
                        <p>Please check these details:</p>
                        <ul>
                            <li
                                v-for="message in errorMessages(errors)"
                                :key="message"
                            >
                                {{ message }}
                            </li>
                        </ul>
                    </div>

                    <section
                        class="checkout-step"
                        aria-labelledby="step-contact"
                    >
                        <h2 id="step-contact"><span>1</span> Contact</h2>
                        <div class="field-grid field-grid--two">
                            <FormField
                                label="Full name"
                                name="name"
                                :error="errors.name"
                                v-slot="field"
                            >
                                <input
                                    :id="field.fieldId"
                                    name="name"
                                    type="text"
                                    autocomplete="name"
                                    required
                                    placeholder="Maya Lestari"
                                    :aria-describedby="field.describedBy"
                                    :aria-invalid="field.invalid"
                                />
                            </FormField>
                            <FormField
                                label="WhatsApp number"
                                name="phone"
                                :error="errors.phone"
                                v-slot="field"
                            >
                                <input
                                    :id="field.fieldId"
                                    name="phone"
                                    type="tel"
                                    autocomplete="tel"
                                    inputmode="tel"
                                    required
                                    placeholder="0812 3456 7890"
                                    :aria-describedby="field.describedBy"
                                    :aria-invalid="field.invalid"
                                />
                            </FormField>
                        </div>
                        <FormField
                            label="Email"
                            name="email"
                            :error="errors.email"
                            v-slot="field"
                        >
                            <input
                                :id="field.fieldId"
                                name="email"
                                type="email"
                                autocomplete="email"
                                inputmode="email"
                                required
                                placeholder="maya@example.com"
                                :aria-describedby="field.describedBy"
                                :aria-invalid="field.invalid"
                            />
                        </FormField>
                    </section>

                    <section
                        class="checkout-step"
                        aria-labelledby="step-address"
                    >
                        <h2 id="step-address">
                            <span>2</span> Delivery address
                        </h2>
                        <FormField
                            label="Street address"
                            name="address_line_1"
                            :error="errors.address_line_1"
                            v-slot="field"
                        >
                            <input
                                :id="field.fieldId"
                                name="address_line_1"
                                type="text"
                                autocomplete="address-line1"
                                required
                                placeholder="Jl. Melati No. 10"
                                :aria-describedby="field.describedBy"
                                :aria-invalid="field.invalid"
                            />
                        </FormField>
                        <FormField
                            label="Apartment, landmark (optional)"
                            name="address_line_2"
                            :error="errors.address_line_2"
                            v-slot="field"
                        >
                            <input
                                :id="field.fieldId"
                                name="address_line_2"
                                type="text"
                                autocomplete="address-line2"
                                :aria-describedby="field.describedBy"
                                :aria-invalid="field.invalid"
                            />
                        </FormField>
                        <div class="field-grid field-grid--three">
                            <FormField
                                label="City"
                                name="city"
                                :error="errors.city"
                                v-slot="field"
                            >
                                <input
                                    :id="field.fieldId"
                                    name="city"
                                    type="text"
                                    autocomplete="address-level2"
                                    required
                                    placeholder="Bandung"
                                    :aria-describedby="field.describedBy"
                                    :aria-invalid="field.invalid"
                                />
                            </FormField>
                            <FormField
                                label="Province"
                                name="province"
                                :error="errors.province"
                                v-slot="field"
                            >
                                <input
                                    :id="field.fieldId"
                                    name="province"
                                    type="text"
                                    autocomplete="address-level1"
                                    required
                                    placeholder="Jawa Barat"
                                    :aria-describedby="field.describedBy"
                                    :aria-invalid="field.invalid"
                                />
                            </FormField>
                            <FormField
                                label="Postal code"
                                name="postal_code"
                                :error="errors.postal_code"
                                v-slot="field"
                            >
                                <input
                                    :id="field.fieldId"
                                    v-model="quote.postal_code"
                                    name="postal_code"
                                    type="text"
                                    autocomplete="postal-code"
                                    inputmode="numeric"
                                    required
                                    placeholder="40111"
                                    :aria-describedby="field.describedBy"
                                    :aria-invalid="field.invalid"
                                />
                            </FormField>
                        </div>
                        <p class="country-note">
                            Country: Indonesia
                            <input type="hidden" name="country" value="ID" />
                        </p>
                        <p v-if="errors.country" class="field-error">
                            {{ errors.country }}
                        </p>

                        <div
                            v-if="shippingSettings?.biteship_enabled"
                            class="shipping-rates"
                        >
                            <LetteButton
                                variant="secondary"
                                :disabled="
                                    quote.processing || !quote.postal_code
                                "
                                @click="getRates"
                            >
                                {{
                                    quote.processing
                                        ? 'Loading rates...'
                                        : 'Check shipping rates'
                                }}
                            </LetteButton>
                            <p
                                v-if="quoteError"
                                class="field-error"
                                role="alert"
                            >
                                {{ quoteError }}
                            </p>
                            <label
                                v-for="rate in rates"
                                :key="`${rate.courier_code}:${rate.courier_service_code}`"
                                class="choice-option"
                            >
                                <input
                                    v-model="selectedRate"
                                    type="radio"
                                    name="shipping_selection"
                                    :aria-invalid="
                                        !!(
                                            errors.courier_code ||
                                            errors.courier_service_code
                                        )
                                    "
                                    :aria-describedby="
                                        errors.courier_code ||
                                        errors.courier_service_code
                                            ? 'courier-error'
                                            : undefined
                                    "
                                    :value="`${rate.courier_code}:${rate.courier_service_code}`"
                                    required
                                />
                                <span>
                                    <strong
                                        >{{ rate.courier_name }}
                                        {{ rate.courier_service_name }}</strong
                                    >
                                    {{ rate.duration }} ·
                                    {{ formatMoney(rate.price) }}
                                </span>
                            </label>
                            <input
                                type="hidden"
                                name="courier_code"
                                :value="chosenRate?.courier_code ?? ''"
                            />
                            <input
                                type="hidden"
                                name="courier_service_code"
                                :value="chosenRate?.courier_service_code ?? ''"
                            />
                            <p
                                v-if="
                                    errors.courier_code ||
                                    errors.courier_service_code
                                "
                                id="courier-error"
                                class="field-error"
                            >
                                {{
                                    errors.courier_code ||
                                    errors.courier_service_code
                                }}
                            </p>
                        </div>

                        <FormField
                            label="Notes for the courier (optional)"
                            name="notes"
                            :error="errors.notes"
                            v-slot="field"
                        >
                            <textarea
                                :id="field.fieldId"
                                name="notes"
                                rows="3"
                                placeholder="Gift wrap, delivery notes, or anything we should know."
                                :aria-describedby="field.describedBy"
                                :aria-invalid="field.invalid"
                            />
                        </FormField>
                    </section>

                    <section
                        class="checkout-step"
                        aria-labelledby="step-payment"
                    >
                        <h2 id="step-payment"><span>3</span> Payment</h2>
                        <div
                            class="choice-list"
                            role="radiogroup"
                            aria-labelledby="step-payment"
                        >
                            <label
                                v-if="methods.includes('midtrans')"
                                class="choice-option"
                            >
                                <input
                                    type="radio"
                                    name="payment_method"
                                    :aria-invalid="!!errors.payment_method"
                                    :aria-describedby="
                                        errors.payment_method
                                            ? 'payment-error'
                                            : undefined
                                    "
                                    value="midtrans"
                                    :checked="methods[0] === 'midtrans'"
                                />
                                <span>
                                    <strong>Midtrans</strong>
                                    Cards, e-wallets, QRIS
                                </span>
                            </label>
                            <label
                                v-if="methods.includes('bank_transfer')"
                                class="choice-option"
                            >
                                <input
                                    type="radio"
                                    name="payment_method"
                                    :aria-invalid="!!errors.payment_method"
                                    :aria-describedby="
                                        errors.payment_method
                                            ? 'payment-error'
                                            : undefined
                                    "
                                    value="bank_transfer"
                                    :checked="methods[0] === 'bank_transfer'"
                                />
                                <span>
                                    <strong>Bank transfer</strong>
                                    Pay to
                                    {{ bankTransfer?.bank || 'our account' }}
                                    after the order is created. No gateway fee.
                                </span>
                            </label>
                        </div>
                        <p
                            v-if="!methods.length"
                            class="field-error"
                            role="alert"
                        >
                            Checkout is temporarily closed.
                        </p>
                        <p
                            v-if="errors.payment_method"
                            id="payment-error"
                            class="field-error"
                        >
                            {{ errors.payment_method }}
                        </p>
                    </section>

                    <p v-if="errors.cart" class="field-error" role="alert">
                        {{ errors.cart }}
                    </p>
                </div>

                <aside class="summary-card" aria-label="Order summary">
                    <button
                        type="button"
                        class="summary-toggle"
                        :aria-expanded="summaryOpen"
                        aria-controls="order-summary-body"
                        @click="summaryOpen = !summaryOpen"
                    >
                        <span
                            >Order summary · {{ cart.count }}
                            {{ cart.count === 1 ? 'item' : 'items' }}
                            <ChevronDown aria-hidden="true"
                        /></span>
                        <strong>{{ formatMoney(total) }}</strong>
                    </button>

                    <div
                        id="order-summary-body"
                        class="summary-body"
                        :class="{ 'is-open': summaryOpen }"
                    >
                        <p class="summary-title">
                            Order summary · {{ cart.count }}
                            {{ cart.count === 1 ? 'item' : 'items' }}
                        </p>
                        <ul class="summary-items">
                            <li v-for="item in cart.items" :key="item.id">
                                <img
                                    :src="item.product.image"
                                    :alt="item.product.name"
                                    width="56"
                                    height="56"
                                />
                                <span>
                                    {{ item.product.name }} —
                                    {{ item.variant.color }} /
                                    {{ item.variant.size }} ×
                                    {{ item.quantity }}
                                </span>
                                <strong>{{
                                    formatMoney(item.line_total)
                                }}</strong>
                            </li>
                        </ul>

                        <dl class="summary-rows">
                            <div>
                                <dt>Subtotal</dt>
                                <dd>{{ formatMoney(cart.subtotal) }}</dd>
                            </div>
                            <div v-if="cart.discount">
                                <dt>{{ cart.promo_name || 'Promotion' }}</dt>
                                <dd>-{{ formatMoney(cart.discount) }}</dd>
                            </div>
                            <div>
                                <dt>Shipping</dt>
                                <dd>
                                    {{
                                        shippingSettings?.biteship_enabled &&
                                        !chosenRate
                                            ? 'Select courier'
                                            : formatMoney(shippingCost)
                                    }}
                                </dd>
                            </div>
                            <div class="summary-total">
                                <dt>Total</dt>
                                <dd>{{ formatMoney(total) }}</dd>
                            </div>
                        </dl>
                    </div>

                    <div class="summary-submit" data-sticky-buy-bar>
                        <LetteButton
                            type="submit"
                            block
                            :disabled="
                                processing ||
                                !methods.length ||
                                (shippingSettings?.biteship_enabled &&
                                    !chosenRate)
                            "
                        >
                            {{
                                processing
                                    ? 'Creating order...'
                                    : `Place order · ${formatMoney(total)}`
                            }}
                        </LetteButton>
                    </div>

                    <Link :href="cartRoute.url()" class="back-link">
                        <ArrowLeft aria-hidden="true" /> Back to cart
                    </Link>
                </aside>
            </Form>
        </section>
    </StorefrontLayout>
</template>

<style scoped>
.checkout-shell {
    width: min(100% - 2 * var(--lette-page-gutter), var(--lette-shop-width));
    margin: 0 auto;
    padding-bottom: var(--lette-section-gap);
}

.adjustment-list,
.error-summary {
    display: grid;
    gap: 8px;
    margin-bottom: 24px;
    border: 1px solid var(--lette-border);
    background: var(--lette-surface);
    padding: 16px;
    color: var(--lette-text);
    font-size: var(--lette-small-size);
    line-height: var(--lette-small-line);
}

.error-summary {
    border-color: var(--lette-input-error);
    color: var(--lette-input-error);
}

.error-summary ul {
    padding-left: 18px;
    list-style: disc;
}

.checkout-layout {
    display: grid;
    grid-template-columns: minmax(0, 1fr) 380px;
    gap: 40px;
    align-items: start;
}

.checkout-form {
    display: grid;
    min-width: 0;
}

.checkout-step {
    display: grid;
    gap: 20px;
    border-bottom: 1px solid var(--lette-line);
    padding: 32px 0;
}

.checkout-step:first-of-type {
    padding-top: 0;
}

.checkout-step:last-of-type {
    border-bottom: 0;
}

.checkout-step h2 {
    color: var(--lette-brand);
    font-family: var(--lette-heading-font);
    font-size: var(--lette-h3-size);
    font-weight: 400;
    line-height: var(--lette-h3-line);
}

.field-grid {
    display: grid;
    gap: 20px;
}

.field-grid--two {
    grid-template-columns: repeat(2, minmax(0, 1fr));
}

.field-grid--three {
    grid-template-columns: repeat(3, minmax(0, 1fr));
}

.country-note {
    color: var(--lette-muted);
    font-size: var(--lette-small-size);
}

.field-error {
    color: var(--lette-input-error);
    font-size: var(--lette-small-size);
    line-height: var(--lette-small-line);
}

.shipping-rates,
.choice-list {
    display: grid;
    gap: 12px;
}

.choice-option {
    display: grid;
    grid-template-columns: 20px minmax(0, 1fr);
    gap: 12px;
    align-items: start;
    border: 1px solid var(--lette-border);
    background: var(--lette-surface);
    padding: 16px;
    color: var(--lette-text);
    font-size: var(--lette-body-size);
    line-height: var(--lette-body-line);
    cursor: pointer;
}

.choice-option:has(input:checked) {
    border: 2px solid var(--lette-brand);
    padding: 15px;
}

.choice-option:has(input:focus-visible) {
    outline: 2px solid var(--lette-brand);
    outline-offset: 2px;
}

.choice-option input {
    width: 20px;
    height: 20px;
    margin-top: 2px;
    accent-color: var(--lette-brand);
}

.choice-option strong {
    display: block;
    color: var(--lette-ink);
    font-weight: 600;
}

.summary-card {
    position: sticky;
    top: 112px;
    display: grid;
    gap: 16px;
    border: 1px solid var(--lette-line);
    background: var(--lette-sand);
    padding: 24px;
}

.summary-toggle {
    display: none;
}

.summary-title {
    color: var(--lette-muted);
    font-size: var(--lette-eyebrow-size);
    font-weight: 700;
    letter-spacing: var(--lette-eyebrow-tracking);
    text-transform: uppercase;
}

.summary-items {
    display: grid;
    gap: 12px;
    margin-top: 16px;
    border-bottom: 1px solid var(--lette-line);
    padding-bottom: 16px;
}

.summary-items li {
    display: grid;
    grid-template-columns: 56px minmax(0, 1fr) auto;
    gap: 12px;
    align-items: center;
    color: var(--lette-text);
    font-size: var(--lette-small-size);
    line-height: var(--lette-small-line);
}

.summary-items img {
    width: 56px;
    height: 56px;
    object-fit: cover;
    background: var(--lette-placeholder);
}

.summary-items strong {
    color: var(--lette-ink);
    font-weight: 600;
}

.summary-rows {
    display: grid;
    gap: 8px;
    margin-top: 16px;
    color: var(--lette-text);
    font-size: var(--lette-small-size);
}

.summary-rows div {
    display: flex;
    justify-content: space-between;
    gap: 16px;
}

.summary-rows .summary-total {
    align-items: baseline;
    margin-top: 8px;
    color: var(--lette-brand);
    font-family: var(--lette-heading-font);
    font-size: 24px;
    line-height: 32px;
}

.back-link {
    display: inline-flex;
    width: fit-content;
    min-height: 44px;
    align-items: center;
    gap: 6px;
    color: var(--lette-brand);
    font-size: var(--lette-small-size);
    text-decoration: underline;
    text-underline-offset: 3px;
}

.back-link svg {
    width: 14px;
    height: 14px;
}

@media (max-width: 900px) {
    .checkout-layout {
        grid-template-columns: minmax(0, 1fr);
        gap: 24px;
    }

    .summary-card {
        position: static;
        order: -1;
        gap: 0;
        padding: 0;
    }

    .summary-toggle {
        display: flex;
        min-height: var(--lette-cta-height);
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 0 16px;
        color: var(--lette-text);
        font-size: var(--lette-small-size);
    }

    .summary-toggle span {
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .summary-toggle svg {
        width: 14px;
        height: 14px;
        transition: transform 180ms ease;
    }

    .summary-toggle[aria-expanded='true'] svg {
        transform: rotate(180deg);
    }

    .summary-body {
        display: none;
        padding: 0 16px 16px;
    }

    .summary-body.is-open {
        display: block;
    }

    .summary-title {
        display: none;
    }

    .back-link {
        display: none;
    }
}

@media (max-width: 767px) {
    .field-grid--two,
    .field-grid--three {
        grid-template-columns: minmax(0, 1fr);
    }

    /* Place order sticks to the bottom of the screen on phones. */
    .summary-submit {
        position: fixed;
        right: 0;
        bottom: 0;
        left: 0;
        z-index: 40;
        border-top: 1px solid var(--lette-line);
        background: var(--lette-canvas);
        padding: 12px var(--lette-page-gutter)
            calc(12px + env(safe-area-inset-bottom));
    }
}
</style>
