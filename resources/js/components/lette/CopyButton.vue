<script setup lang="ts">
import { useClipboard } from '@vueuse/core';
import LetteButton from '@/components/lette/LetteButton.vue';

const { value, label } = defineProps<{
    value: string;
    label: string;
}>();

const { copy, copied, isSupported } = useClipboard({ copiedDuring: 2000 });
</script>

<template>
    <LetteButton
        v-if="isSupported"
        variant="secondary"
        class="copy-button"
        :aria-label="`Copy ${label}`"
        @click="copy(value)"
    >
        <span aria-live="polite">{{ copied ? 'Copied' : 'Copy' }}</span>
    </LetteButton>
</template>

<style scoped>
.copy-button {
    min-width: 88px;
    padding-inline: 16px;
}
</style>
