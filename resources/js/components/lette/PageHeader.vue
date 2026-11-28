<script setup lang="ts">
/**
 * Shared page head for every content page except the homepage: eyebrow,
 * the page's single H1 and an optional intro, with the same distance from
 * the site header on every page. Shop-style pages centre it, reading pages
 * align it to the start.
 */
const { align = 'center' } = defineProps<{
    eyebrow: string;
    title: string;
    intro?: string;
    align?: 'center' | 'start';
}>();
</script>

<template>
    <header class="page-header" :class="`page-header--${align}`">
        <p class="page-header-eyebrow">{{ eyebrow }}</p>
        <h1>{{ title }}</h1>
        <p v-if="intro" class="page-header-intro">{{ intro }}</p>
        <slot />
    </header>
</template>

<style scoped>
.page-header {
    display: grid;
    gap: var(--lette-page-head-gap);
    padding: var(--lette-page-head-top) 0 var(--lette-page-head-bottom);
}

.page-header--center {
    justify-items: center;
    text-align: center;
}

.page-header--start {
    justify-items: start;
}

.page-header-eyebrow {
    color: var(--lette-muted);
    font-size: var(--lette-eyebrow-size);
    font-weight: 700;
    line-height: 16px;
    letter-spacing: var(--lette-eyebrow-tracking);
    text-transform: uppercase;
}

h1 {
    max-width: 780px;
    color: var(--lette-brand);
    font-family: var(--lette-heading-font);
    font-size: var(--lette-h1-size);
    font-weight: 400;
    line-height: var(--lette-h1-line);
}

.page-header-intro {
    max-width: 60ch;
    color: var(--lette-text);
    font-size: var(--lette-body-size);
    line-height: var(--lette-body-line);
}
</style>
