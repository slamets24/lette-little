<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { home } from '@/routes';

const logoSrc = '/images/lette/logo-navbar.png';

defineProps<{
    title?: string;
    description?: string;
}>();
</script>

<template>
    <div class="auth-page">
        <div class="auth-panel w-full max-w-sm">
            <div class="flex flex-col gap-8">
                <div class="flex flex-col items-center gap-4">
                    <Link
                        :href="home()"
                        class="flex flex-col items-center gap-3 font-medium"
                    >
                        <img
                            :src="logoSrc"
                            alt="Lette Little"
                            class="h-auto w-28 object-contain"
                        />
                        <span class="sr-only">Lette Little</span>
                    </Link>
                    <div class="space-y-2 text-center">
                        <h1 class="auth-title">
                            {{ title }}
                        </h1>
                        <p
                            class="text-center text-sm leading-relaxed text-[var(--lette-muted)]"
                        >
                            {{ description }}
                        </p>
                    </div>
                </div>
                <slot />
            </div>
        </div>
    </div>
</template>

<style scoped>
.auth-page {
    display: flex;
    min-height: 100svh;
    align-items: center;
    justify-content: center;
    background: var(--lette-canvas);
    color: var(--lette-text);
    font-family: var(--lette-body-font);
    padding: 32px 20px;
}

.auth-panel {
    border: 1px solid var(--lette-border);
    background: var(--lette-surface);
    padding: 36px 28px;
}

.auth-title {
    color: var(--lette-brand);
    font-family: var(--lette-heading-font);
    font-size: 30px;
    font-weight: 400;
    line-height: 1.2;
}

@media (min-width: 640px) {
    .auth-panel {
        max-width: 440px;
        padding: 48px;
    }
}
</style>
