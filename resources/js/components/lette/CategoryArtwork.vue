<script setup lang="ts">
import { computed } from 'vue';
import CloudOutline from '@/components/lette/CloudOutline.vue';
import { asset } from '@/data/lette';

const props = withDefaults(
    defineProps<{
        name: string;
        slug: string;
        showLabels?: boolean;
    }>(),
    { showLabels: false },
);

const knownTones = ['dresses', 'rompers', 'sets', 'sleepwear'];

const tone = computed(() =>
    knownTones.includes(props.slug) ? props.slug : 'default',
);
</script>

<template>
    <div class="category-artwork" :class="`tone-${tone}`">
        <CloudOutline class="cloud cloud-top" />
        <CloudOutline class="cloud cloud-bottom" />
        <img
            :src="asset('cloud-mark.webp')"
            alt=""
            width="233"
            height="154"
            loading="lazy"
            decoding="async"
        />
        <template v-if="showLabels">
            <strong>{{ name }}</strong>
            <span>DISCOVER {{ name.toUpperCase() }}</span>
        </template>
    </div>
</template>

<style scoped>
.category-artwork {
    position: relative;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    aspect-ratio: 4 / 5;
    width: 100%;
    overflow: hidden;
    border-radius: 6px;
    background: var(--lette-placeholder);
    color: var(--lette-brand);
}

.tone-rompers {
    background: #efe7e0;
}

.tone-sets {
    background: #e9ede8;
}

.tone-sleepwear {
    background: #eee9f0;
}

.cloud {
    position: absolute;
    color: #a39689;
    opacity: 0.3;
}

.cloud-top {
    top: 5%;
    left: 5%;
    width: 28%;
}

.cloud-bottom {
    right: 6%;
    bottom: 6%;
    width: 22%;
}

.category-artwork img {
    width: 34%;
    height: auto;
    opacity: 0.9;
}

.category-artwork strong {
    margin-top: 16px;
    font-family: var(--lette-serif-font);
    font-size: clamp(18px, 2vw, 26px);
    font-weight: 400;
}

.category-artwork span {
    margin-top: 8px;
    color: var(--lette-muted);
    font-size: 11px;
    letter-spacing: var(--lette-eyebrow-tracking);
}
</style>
