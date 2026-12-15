<script setup lang="ts">
defineProps<{ size?: number }>();
</script>

<template>
    <svg
        :width="size ?? 40"
        :height="((size ?? 40) * 28) / 40"
        viewBox="0 0 40 28"
        fill="none"
        aria-hidden="true"
        focusable="false"
    >
        <path
            d="M10 25a7 7 0 0 1-1.2-13.9A9 9 0 0 1 26 8.5 8 8 0 0 1 31 25z"
            fill="#F7F3EC"
            stroke="#5E625B"
            stroke-width="2"
            stroke-linejoin="round"
        />
        <path
            d="M14 16q1.5 1.6 3 0M23 16q1.5 1.6 3 0M18.5 20q1.5 1.4 3 0"
            stroke="#5E625B"
            stroke-width="1.5"
            stroke-linecap="round"
        />
    </svg>
</template>
