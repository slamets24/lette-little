<script setup lang="ts">
import { defineAsyncComponent, onMounted, onUnmounted, ref } from 'vue';
import { OPEN_SUPPORT_CHAT_EVENT } from '@/lib/supportChat';

const ready = ref(false);
const startOpen = ref(false);
const AIChatBubble = defineAsyncComponent(() => import('./AIChatBubble.vue'));

function wake() {
    startOpen.value = true;
    ready.value = true;
}

onMounted(() => {
    window.addEventListener(OPEN_SUPPORT_CHAT_EVENT, wake);

    if (typeof window !== 'undefined' && 'requestIdleCallback' in window) {
        window.requestIdleCallback(
            () => {
                ready.value = true;
            },
            { timeout: 3000 },
        );
    } else {
        setTimeout(() => {
            ready.value = true;
        }, 1500);
    }
});

onUnmounted(() => {
    window.removeEventListener(OPEN_SUPPORT_CHAT_EVENT, wake);
});
</script>

<template>
    <AIChatBubble v-if="ready" :start-open="startOpen" />
</template>
