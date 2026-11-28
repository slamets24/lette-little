<script setup lang="ts">
import StorefrontLayout from '@/components/lette/StorefrontLayout.vue';

defineProps<{
    title?: string;
    description?: string;
}>();
</script>

<template>
    <StorefrontLayout active="orders">
        <section class="auth-page">
            <p class="auth-eyebrow">ACCOUNT</p>
            <h1 class="auth-title">{{ title }}</h1>
            <p v-if="description" class="auth-intro">{{ description }}</p>
            <div class="auth-form">
                <slot />
            </div>
        </section>
    </StorefrontLayout>
</template>

<style scoped>
.auth-page {
    display: grid;
    width: min(100% - 2 * var(--lette-page-gutter), var(--lette-auth-width));
    margin: 0 auto;
    padding: var(--lette-page-head-top) 0 var(--lette-section-gap);
}

.auth-eyebrow {
    color: var(--lette-muted);
    font-size: var(--lette-eyebrow-size);
    font-weight: 700;
    line-height: 16px;
    letter-spacing: var(--lette-eyebrow-tracking);
}

/* The form title is the page's only H1 but uses the H2 size, as designed. */
.auth-title {
    margin-top: var(--lette-page-head-gap);
    color: var(--lette-brand);
    font-family: var(--lette-heading-font);
    font-size: var(--lette-h2-size);
    font-weight: 400;
    line-height: var(--lette-h2-line);
}

.auth-intro {
    margin-top: 12px;
    color: var(--lette-text);
    font-size: var(--lette-body-size);
    line-height: var(--lette-body-line);
}

.auth-form {
    margin-top: 24px;
    color: var(--lette-text);
    font-size: var(--lette-small-size);
    line-height: var(--lette-small-line);
}

.auth-form :deep(label) {
    color: var(--lette-text);
    font-size: var(--lette-small-size);
    font-weight: 700;
    line-height: var(--lette-small-line);
}

.auth-form :deep(input:not([type='hidden'], [type='checkbox'])) {
    height: var(--lette-cta-height);
    border: 1px solid var(--lette-border);
    border-radius: 0;
    background: var(--lette-surface);
    box-shadow: none;
    padding-inline: 14px;
    color: var(--lette-text);
    font-size: var(--lette-body-size);
}

.auth-form :deep(input::placeholder) {
    color: var(--lette-input-placeholder);
}

.auth-form :deep(input:focus-visible) {
    border-color: var(--lette-brand);
    outline: 2px solid var(--lette-brand-soft);
    outline-offset: 0;
    box-shadow: none;
}

.auth-form :deep(input[aria-invalid='true']) {
    border-color: var(--lette-input-error);
}

.auth-form :deep(.text-red-600) {
    color: var(--lette-input-error);
    font-size: var(--lette-small-size);
}

.auth-form :deep(.text-green-600) {
    color: var(--lette-success);
}

.auth-form :deep(button[role='checkbox']) {
    width: 18px;
    height: 18px;
    border-color: var(--lette-border);
    border-radius: 0;
    background: var(--lette-surface);
}

.auth-form :deep(button[role='checkbox'][data-state='checked']) {
    border-color: var(--lette-brand);
    background: var(--lette-brand);
    color: var(--lette-surface);
}

.auth-form :deep(a),
.auth-form :deep(form button.underline) {
    display: inline-flex;
    min-height: 44px;
    align-items: center;
    color: var(--lette-brand);
    text-decoration-color: currentColor;
}

.auth-form :deep(label:has(button[role='checkbox'])) {
    min-height: 44px;
}

/* Passkey sign-in renders as the secondary action, full width. */
.auth-form :deep(button[data-variant='outline']) {
    min-height: var(--lette-cta-height);
    border: 1px solid var(--lette-brand-soft);
    border-radius: 0;
    background: transparent;
    box-shadow: none;
    color: var(--lette-text);
    font-size: var(--lette-cta-size);
    font-weight: 700;
    letter-spacing: var(--lette-cta-tracking);
    text-transform: uppercase;
}

.auth-form :deep(button[data-variant='outline']:hover) {
    background: var(--lette-surface);
}

.auth-form :deep(span.bg-background) {
    background: var(--lette-canvas);
    color: var(--lette-muted);
    font-size: var(--lette-eyebrow-size);
    font-weight: 700;
    letter-spacing: var(--lette-eyebrow-tracking);
}

.auth-form :deep([data-slot='separator']) {
    background: var(--lette-line);
}
</style>
