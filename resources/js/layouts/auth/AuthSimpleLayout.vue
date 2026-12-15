<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import { ref, watch } from 'vue';
import AuthIllustration from '@/components/auth/AuthIllustration.vue';
import CloudMark from '@/components/auth/CloudMark.vue';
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
        class="auth-storybook min-h-svh lg:grid lg:grid-cols-[42fr_58fr]"
        :style="{ '--auth-direction': direction }"
    >
        <aside class="hidden bg-[#efe6da] lg:block" aria-hidden="true">
            <AuthIllustration />
        </aside>

        <main
            class="flex min-h-svh items-center px-5 py-8 sm:px-10 lg:px-[10vw]"
        >
            <div class="mx-auto w-full max-w-[440px] lg:mx-0">
                <Link
                    :href="home()"
                    class="auth-link mb-8 inline-flex items-center gap-2 no-underline"
                >
                    <CloudMark :size="32" />
                    <span
                        class="auth-wordmark text-lg font-semibold tracking-[0.18em] text-[var(--auth-ink)]"
                    >
                        LETTE LITTLE
                    </span>
                </Link>

                <Transition name="auth-page" mode="out-in">
                    <div :key="page.component">
                        <h1
                            class="auth-heading text-3xl leading-tight font-semibold text-[var(--auth-ink)] sm:text-4xl"
                        >
                            {{ title }}
                        </h1>
                        <p class="mt-2 mb-8 text-base">{{ description }}</p>
                        <slot />
                    </div>
                </Transition>

                <p class="mt-10 text-sm text-[var(--auth-ink)]/70">
                    Made light. Made gentle.
                </p>
            </div>
        </main>
    </div>
</template>
