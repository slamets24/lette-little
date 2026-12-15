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
    eyebrow?: string;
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
        class="auth-storybook min-h-svh lg:grid lg:grid-cols-[43fr_57fr] lg:gap-9 lg:p-11"
        :style="{ '--auth-direction': direction }"
    >
        <aside
            class="relative h-40 overflow-hidden rounded-b-[30px] bg-[var(--auth-sage)] lg:h-auto lg:min-h-[640px] lg:rounded-[36px] max-[480px]:[@media(max-height:700px)]:hidden"
            aria-hidden="true"
        >
            <AuthIllustration />
        </aside>

        <main
            class="flex items-center px-5 py-6 sm:px-10 lg:justify-center lg:p-0"
        >
            <div
                class="auth-card mx-auto w-full max-w-[540px] rounded-[24px] bg-[var(--auth-ivory)] px-[22px] py-7 sm:px-12 sm:py-12 lg:rounded-[32px] lg:px-[62px] lg:py-[58px]"
            >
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
                        <p
                            v-if="eyebrow"
                            class="mb-3 text-[13px] tracking-[0.12em] uppercase"
                        >
                            {{ eyebrow }}
                        </p>
                        <h1
                            class="auth-heading text-4xl leading-tight font-semibold text-[var(--auth-ink)] sm:text-5xl"
                        >
                            {{ title }}
                        </h1>
                        <p class="mt-3 mb-8 text-base">{{ description }}</p>
                        <slot />
                    </div>
                </Transition>
            </div>
        </main>
    </div>
</template>
