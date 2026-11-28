<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { Cloud } from '@lucide/vue';
import LetteButton from '@/components/lette/LetteButton.vue';
import StorefrontLayout from '@/components/lette/StorefrontLayout.vue';
import { collection, faq, home, shop, sizeGuide } from '@/routes';

const suggestions = [
    { label: 'Size guide', href: sizeGuide.url() },
    { label: 'Collection', href: collection.url() },
    { label: 'FAQ', href: faq.url() },
];
</script>

<template>
    <StorefrontLayout active="info">
        <Head :title="$page.props.seo.title" />

        <section class="not-found">
            <Cloud class="not-found-icon" aria-hidden="true" />
            <p class="not-found-eyebrow">404 · PAGE NOT FOUND</p>
            <h1>This page wandered off</h1>
            <p class="not-found-intro">
                The link may be old, or the category is not open yet. Try one of
                these instead.
            </p>
            <div class="not-found-actions">
                <LetteButton :href="shop.url()">Shop all products</LetteButton>
                <LetteButton variant="secondary" :href="home.url()">
                    Back to home
                </LetteButton>
            </div>
            <nav class="not-found-links" aria-label="Suggested pages">
                <LetteButton
                    v-for="suggestion in suggestions"
                    :key="suggestion.href"
                    variant="chip"
                    :href="suggestion.href"
                >
                    {{ suggestion.label }}
                </LetteButton>
            </nav>
        </section>
    </StorefrontLayout>
</template>

<style scoped>
.not-found {
    display: grid;
    justify-items: center;
    gap: var(--lette-page-head-gap);
    width: min(100% - 2 * var(--lette-page-gutter), var(--lette-reading-width));
    margin: 0 auto;
    padding: var(--lette-page-head-top) 0 var(--lette-section-gap);
    text-align: center;
}

.not-found-icon {
    width: 40px;
    height: 40px;
    color: var(--lette-border);
    fill: var(--lette-border);
}

.not-found-eyebrow {
    color: var(--lette-muted);
    font-size: var(--lette-eyebrow-size);
    font-weight: 700;
    line-height: 16px;
    letter-spacing: var(--lette-eyebrow-tracking);
}

h1 {
    max-width: 560px;
    color: var(--lette-brand);
    font-family: var(--lette-heading-font);
    font-size: var(--lette-h1-size);
    font-weight: 400;
    line-height: var(--lette-h1-line);
}

.not-found-intro {
    max-width: 44ch;
    color: var(--lette-text);
    font-size: var(--lette-body-size);
    line-height: var(--lette-body-line);
}

.not-found-actions {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 12px;
    margin-top: 16px;
}

.not-found-links {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 8px;
    margin-top: 8px;
}

@media (max-width: 767px) {
    .not-found-actions {
        display: grid;
        grid-template-columns: minmax(0, 1fr);
        width: 100%;
    }

    /* LetteButton sizes itself to its label, so phones stretch it here. */
    .not-found-actions > .lette-button {
        width: 100%;
    }
}
</style>
