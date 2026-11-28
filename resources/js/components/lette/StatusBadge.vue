<script setup lang="ts">
import type { StatusBadgeInfo } from '@/lib/orderStatus';

defineProps<{
    badge: StatusBadgeInfo;
}>();
</script>

<template>
    <span class="status-badge" :class="`status-badge--${badge.tone}`">
        {{ badge.label }}
    </span>
</template>

<style scoped>
.status-badge {
    display: inline-flex;
    width: fit-content;
    align-items: center;
    gap: 6px;
    border: 1px solid currentColor;
    border-radius: 999px;
    padding: 2px 10px;
    font-size: var(--lette-small-size);
    line-height: var(--lette-small-line);
    white-space: nowrap;
}

.status-badge::before {
    width: 6px;
    height: 6px;
    border-radius: 999px;
    background: currentColor;
    content: '';
}

.status-badge--waiting {
    background: #fdf6e7;
    color: var(--lette-warning);
}

.status-badge--paid {
    background: #f1f4ec;
    color: var(--lette-success);
}

.status-badge--shipping {
    background: #eef2f6;
    color: #44607a;
}

.status-badge--cancelled {
    background: #fbefec;
    color: var(--lette-danger);
}

.status-badge--neutral {
    background: var(--lette-surface);
    color: var(--lette-muted);
}
</style>
