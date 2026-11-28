<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { Cloud } from '@lucide/vue';
import LetteButton from '@/components/lette/LetteButton.vue';
import PageHeader from '@/components/lette/PageHeader.vue';
import StorefrontLayout from '@/components/lette/StorefrontLayout.vue';
import { asset, benefits } from '@/data/lette';
import { collection } from '@/routes';
</script>

<template>
    <StorefrontLayout active="about">
        <Head :title="$page.props.seo.title" />

        <section class="about-hero">
            <PageHeader
                align="start"
                eyebrow="OUR STORY"
                title="As light as love, as gentle as a touch."
                intro="Lette Little was created for parents who want baby essentials that feel calm, refined, and deeply practical. Every piece starts with soft fabric, easy movement, and a promise to keep little beginnings beautifully simple."
            >
                <LetteButton :href="collection.url()"
                    >Explore collection</LetteButton
                >
            </PageHeader>
            <img
                :src="asset('story.jpg')"
                alt="Lette Little design notes and packaging"
                width="512"
                height="512"
            />
        </section>

        <section class="principles">
            <Cloud />
            <h2>Made light. Made gentle.</h2>
            <div>
                <article v-for="benefit in benefits" :key="benefit.title">
                    <h3>{{ benefit.title }}</h3>
                    <p>{{ benefit.body }}</p>
                </article>
            </div>
        </section>
    </StorefrontLayout>
</template>

<style scoped>
.about-hero,
.principles {
    width: min(100% - 48px, 1220px);
    margin: 0 auto;
}

.about-hero {
    display: grid;
    grid-template-columns: 0.92fr 1.08fr;
    gap: 52px;
    align-items: start;
    padding-bottom: var(--lette-page-head-bottom);
}

.principles h2 {
    color: var(--lette-brand);
    font-family: var(--lette-heading-font);
    font-size: var(--lette-h2-size);
    font-weight: 400;
    line-height: var(--lette-h2-line);
}

.about-hero .lette-button {
    margin-top: 16px;
}

.about-hero img {
    margin-top: var(--lette-page-head-top);
    width: 100%;
    height: auto;
    aspect-ratio: 1.15;
    object-fit: cover;
}

.principles {
    display: grid;
    justify-items: center;
    border-top: 1px solid var(--lette-line);
    padding: 58px 0 78px;
    text-align: center;
}

.principles > svg {
    width: 38px;
    height: 26px;
    color: var(--lette-brand);
    stroke-width: 1.2;
}

.principles h2 {
    max-width: 640px;
    margin-top: 16px;
}

.principles > div {
    display: grid;
    width: 100%;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 18px;
    margin-top: 38px;
}

.principles article {
    background: var(--lette-sand);
    padding: 28px 22px;
}

.principles h3 {
    color: var(--lette-brand);
    font-family: var(--lette-heading-font);
    font-size: var(--lette-h3-size);
    font-weight: 400;
    line-height: var(--lette-h3-line);
}

.principles p {
    margin-top: 10px;
    color: var(--lette-text);
    font-size: var(--lette-body-size);
    line-height: var(--lette-body-line);
}

@media (max-width: 900px) {
    .about-hero,
    .principles {
        width: min(100% - 32px, 1220px);
    }

    .about-hero,
    .principles > div {
        grid-template-columns: 1fr;
    }

    .about-hero img {
        margin-top: 0;
    }
}
</style>
