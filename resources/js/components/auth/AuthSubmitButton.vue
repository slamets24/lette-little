<script setup lang="ts">
import { Spinner } from '@/components/ui/spinner';

defineProps<{
    processing: boolean;
    label: string;
    loadingLabel: string;
    dataTest?: string;
}>();
</script>

<template>
    <button
        type="submit"
        class="auth-button"
        :disabled="processing"
        :aria-busy="processing"
        :data-test="dataTest"
    >
        <Spinner v-if="processing" class="size-4" aria-hidden="true" />
        <span aria-live="polite">{{ processing ? loadingLabel : label }}</span>
    </button>
</template>
