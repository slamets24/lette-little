<script setup lang="ts">
import type { LinkComponentBaseProps } from '@inertiajs/core';
import { Link } from '@inertiajs/vue3';
import { computed } from 'vue';

/**
 * The four storefront action styles: one light primary action per screen,
 * a quieter secondary action, an underlined text link with an arrow, and a
 * pill chip for filters and suggestions. Renders an Inertia link when given
 * `href`, a plain anchor when `external` is set, and a button otherwise.
 */
type ButtonVariant = 'primary' | 'secondary' | 'text' | 'chip';

const {
    variant = 'primary',
    href,
    external = false,
    selected = false,
    block = false,
    type = 'button',
} = defineProps<{
    variant?: ButtonVariant;
    href?: LinkComponentBaseProps['href'];
    external?: boolean;
    selected?: boolean;
    block?: boolean;
    type?: 'button' | 'submit' | 'reset';
}>();

const classes = computed(() => [
    'lette-button',
    `lette-button--${variant}`,
    { 'is-selected': selected, 'is-block': block },
]);

const isButton = computed(() => href === undefined);

const tag = computed(() => {
    if (isButton.value) {
        return 'button';
    }

    return external ? 'a' : Link;
});

const linkHref = computed(() =>
    typeof href === 'string' || !external ? href : href?.url,
);
</script>

<template>
    <component
        :is="tag"
        :href="isButton ? undefined : linkHref"
        :type="isButton ? type : undefined"
        :class="classes"
        :aria-pressed="isButton && variant === 'chip' ? selected : undefined"
    >
        <slot />
        <span v-if="variant === 'text'" aria-hidden="true">&nbsp;&nbsp;→</span>
    </component>
</template>

<style scoped>
.lette-button {
    position: relative;
    display: inline-flex;
    width: fit-content;
    min-height: var(--lette-cta-height);
    align-items: center;
    justify-content: center;
    gap: 8px;
    border: 1px solid var(--lette-brand-soft);
    border-radius: 0;
    background: transparent;
    padding: 0 var(--lette-button-padding);
    color: var(--lette-text);
    font-family: var(--lette-body-font);
    font-size: var(--lette-cta-size);
    font-weight: 700;
    line-height: 16px;
    letter-spacing: var(--lette-cta-tracking);
    text-align: center;
    text-transform: uppercase;
    transition:
        background 180ms ease,
        border-color 180ms ease,
        text-decoration-thickness 180ms ease;
}

.lette-button:focus-visible {
    outline: 2px solid var(--lette-brand);
    outline-offset: 2px;
}

.lette-button:disabled,
.lette-button[aria-disabled='true'] {
    cursor: not-allowed;
    opacity: 0.5;
}

.lette-button :deep(svg) {
    width: 16px;
    height: 16px;
    stroke-width: 1.5;
}

.is-block {
    width: 100%;
}

.lette-button--primary {
    background: var(--lette-surface);
}

.lette-button--primary:not(:disabled):hover {
    border-color: var(--lette-brand);
    background: var(--lette-sand);
}

.lette-button--secondary:not(:disabled):hover {
    background: var(--lette-surface);
}

.lette-button--text {
    gap: 0;
    border: 0;
    padding: 0;
    color: var(--lette-brand);
    text-decoration: underline;
    text-decoration-thickness: 1px;
    text-underline-offset: 5px;
}

.lette-button--text:not(:disabled):hover {
    text-decoration-thickness: 2px;
}

.lette-button--chip {
    min-height: 40px;
    border-color: var(--lette-border);
    border-radius: 999px;
    background: var(--lette-surface);
    padding: 0 16px;
    font-size: var(--lette-small-size);
    font-weight: 400;
    line-height: var(--lette-small-line);
    letter-spacing: 0;
    text-transform: none;
}

/* The chip stays 40px tall but its touch area reaches the 44px minimum. */
.lette-button--chip::after {
    position: absolute;
    inset: -3px 0;
    content: '';
}

.lette-button--chip:not(:disabled):hover {
    border-color: var(--lette-brand);
}

.lette-button--chip.is-selected {
    border-color: var(--lette-brand);
    background: var(--lette-brand);
    color: var(--lette-surface);
}
</style>
