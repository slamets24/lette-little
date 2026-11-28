<script setup lang="ts">
import { ref } from 'vue';
import LetteButton from '@/components/lette/LetteButton.vue';
import { copyText } from '@/lib/copyText';

const { value, label } = defineProps<{
    value: string;
    label: string;
}>();

const status = ref('');

async function copy() {
    const clipboard =
        typeof navigator === 'undefined' ? undefined : navigator.clipboard;
    status.value = (await copyText(value, clipboard))
        ? 'Copied'
        : 'Could not copy. Please select and copy the text manually.';
}
</script>

<template>
    <div>
        <LetteButton
            variant="secondary"
            class="copy-button"
            :aria-label="`Copy ${label}`"
            @click="copy"
        >
            Copy
        </LetteButton>
        <span role="status">{{ status }}</span>
    </div>
</template>

<style scoped>
.copy-button {
    min-width: 88px;
    padding-inline: 16px;
}
</style>
