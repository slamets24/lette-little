<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { computed } from 'vue';
import type { Seo } from '@/types';

/**
 * Outermost persistent layout of every page. It keeps the page metadata in
 * the document head in step with the `seo` prop, so client-side visits never
 * keep the description, robots, canonical, social or JSON-LD tags of the
 * previous page. The head-key values match the data-inertia attributes that
 * app.blade.php renders for crawlers, so Inertia replaces those server tags
 * instead of adding a second copy. It renders no markup of its own.
 */
const props = defineProps<{ seo: Seo }>();

const jsonLdDocuments = computed<string[]>(() =>
    props.seo.json_ld.map((document) =>
        JSON.stringify(document)
            .replace(/</g, '\\u003c')
            .replace(/>/g, '\\u003e')
            .replace(/&/g, '\\u0026'),
    ),
);
</script>

<template>
    <Head>
        <meta
            head-key="description"
            name="description"
            :content="seo.description"
        />
        <meta head-key="robots" name="robots" :content="seo.robots" />
        <link head-key="canonical" rel="canonical" :href="seo.canonical" />
        <meta head-key="og:title" property="og:title" :content="seo.title" />
        <meta
            head-key="og:description"
            property="og:description"
            :content="seo.description"
        />
        <meta head-key="og:url" property="og:url" :content="seo.canonical" />
        <meta
            v-if="seo.og_image"
            head-key="og:image"
            property="og:image"
            :content="seo.og_image"
        />
        <meta
            head-key="twitter:title"
            name="twitter:title"
            :content="seo.title"
        />
        <meta
            head-key="twitter:description"
            name="twitter:description"
            :content="seo.description"
        />
        <component
            :is="'script'"
            v-for="(jsonLd, index) in jsonLdDocuments"
            :key="index"
            :head-key="`json-ld-${index}`"
            type="application/ld+json"
            >{{ jsonLd }}</component
        >
    </Head>
    <slot />
</template>
