<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import { ref, watch } from 'vue';
import AuthIllustration from '@/components/auth/AuthIllustration.vue';
import { home } from '@/routes';

const REGISTER_COMPONENT = 'auth/Register';
const FORWARD = 1;
const BACKWARD = -1;

defineProps<{
    title?: string;
    description?: string;
}>();

const page = usePage();
const direction = ref(FORWARD);

watch(
    () => page.component,
    (next, previous) => {
        if (previous === REGISTER_COMPONENT) {
            direction.value = BACKWARD;

            return;
        }

        direction.value = next === REGISTER_COMPONENT ? FORWARD : BACKWARD;
    },
    { flush: 'sync' },
);
</script>

<template>
    <div
        class="auth-storybook flex min-h-svh flex-col lg:grid lg:grid-cols-2"
        :style="{ '--auth-direction': direction }"
    >
        <aside
            class="auth-board h-[190px] flex-none lg:h-auto"
            aria-hidden="true"
        >
            <AuthIllustration />
        </aside>

        <main
            class="relative -mt-[22px] flex flex-1 justify-center rounded-t-[30px] bg-[var(--lette-canvas)] px-[22px] pt-[30px] pb-9 shadow-[0_-8px_24px_rgb(108_91_78/8%)] lg:mt-0 lg:items-center lg:rounded-none lg:p-12 lg:shadow-none"
        >
            <div class="w-full max-w-[420px]">
                <Link :href="home()" class="mb-11 hidden lg:inline-block">
                    <img
                        src="/images/lette/logo-navbar.png"
                        alt="Lette Little"
                        width="68"
                        height="44"
                        class="h-11 w-auto"
                    />
                </Link>

                <Transition name="auth-page" mode="out-in">
                    <div :key="page.component">
                        <h1
                            class="auth-heading text-[30px] leading-[1.1] text-[var(--lette-brand)] lg:text-5xl"
                        >
                            {{ title }}
                        </h1>
                        <p
                            class="mt-1.5 mb-[22px] text-[15px] text-[var(--lette-muted)] lg:mt-2.5 lg:mb-8 lg:text-base"
                        >
                            {{ description }}
                        </p>
                        <slot />
                    </div>
                </Transition>
            </div>
        </main>
    </div>
</template>
