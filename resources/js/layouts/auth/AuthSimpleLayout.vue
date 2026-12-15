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
        class="auth-storybook min-h-svh lg:grid lg:grid-cols-2"
        :style="{ '--auth-direction': direction }"
    >
        <aside class="auth-board h-[300px] lg:h-auto" aria-hidden="true">
            <AuthIllustration />
        </aside>

        <main
            class="flex items-center justify-center px-[22px] pt-7 pb-10 lg:p-12"
        >
            <div class="w-full max-w-[420px]">
                <Link
                    :href="home()"
                    class="mb-6 inline-flex items-center gap-2.5 lg:mb-11"
                >
                    <img
                        src="/images/lette/auth/cloud-saku.webp"
                        alt=""
                        width="46"
                        height="26"
                        class="w-[38px] rounded-md lg:w-[46px]"
                    />
                    <span
                        class="auth-wordmark text-base font-semibold tracking-[0.16em] text-[var(--auth-taupe)] lg:text-[19px]"
                    >
                        LETTE LITTLE
                    </span>
                </Link>

                <Transition name="auth-page" mode="out-in">
                    <div :key="page.component">
                        <h1
                            class="auth-heading text-[34px] leading-[1.1] text-[var(--auth-ink)] lg:text-5xl"
                        >
                            {{ title }}
                        </h1>
                        <p
                            class="mt-2.5 mb-6 text-[15px] text-[var(--auth-muted)] lg:mb-8 lg:text-base"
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
